<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Livewire\Front\Concerns\GuardsPublicForm;
use App\Models\JobPost;
use App\Support\Seo;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Models\Candidate;
use App\Services\PrivateFileStorage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
class JobDetails extends Component
{
    use WithFileUploads;
    use GuardsPublicForm;

    public JobPost $job;

    // --- Champs Formulaire ---
    public string $surname = '', $firstname = '', $email = '', $phone = '';
    public int $experience_total = 0;
    public array $educations = [['diploma_title' => '', 'option' => '', 'year_start' => '', 'year_end' => '', 'school_name' => '']];
    public array $experiences = [['company' => '', 'post_title' => '', 'tasks' => '', 'results' => '', 'year_start' => '', 'year_end' => '', 'is_current' => false]];
    public array $languages = [['name' => '', 'read' => 'Moyen', 'write' => 'Moyen', 'speak' => 'Moyen']];
    public array $skills = ['computer' => '', 'soft' => '', 'job' => ''];
    public $cv, $motivation_letter, $id_card;

    public bool $submitted = false;

    public function mount(string $slug)
    {
        // Slug en priorité ; ancien id numérique en repli (anciennes URL /recrutement/offre/{id}).
        $job = JobPost::findByPublicSlug($slug);
        abort_if($job === null, 404);
        $this->job = $job;

        // Ancienne URL (id) : redirection permanente vers l'URL canonique (slug), si l'offre en a un.
        if (! empty($job->slug) && $job->slug !== $slug) {
            throw new HttpResponseException(
                redirect()->route('front.jobs.show', ['slug' => $job->slug], 301)
            );
        }

        // Offre brouillon, clôturée ou dont la date limite est dépassée : introuvable pour le public
        // (même règle que la liste /recrutement).
        abort_unless($this->isOpen(), 404);
    }

    /** Offre publiée et date limite non dépassée (le jour de la date limite reste ouvert). */
    private function isOpen(): bool
    {
        return $this->job->status === 'published'
            && now()->startOfDay()->lte(\Illuminate\Support\Carbon::parse($this->job->deadline)->startOfDay());
    }

    public function addEducation() { $this->educations[] = ['diploma_title' => '', 'option' => '', 'year_start' => '', 'year_end' => '', 'school_name' => '']; }
    public function addExperience() { $this->experiences[] = ['company' => '', 'post_title' => '', 'tasks' => '', 'results' => '', 'year_start' => '', 'year_end' => '', 'is_current' => false]; }

    /** Retire une ligne de diplôme (il en reste toujours au moins une). */
    public function removeEducation(int $index): void
    {
        if (count($this->educations) > 1) {
            unset($this->educations[$index]);
            $this->educations = array_values($this->educations);
            $this->resetErrorBag();
        }
    }

    /** Retire une ligne d'expérience (il en reste toujours au moins une). */
    public function removeExperience(int $index): void
    {
        if (count($this->experiences) > 1) {
            unset($this->experiences[$index]);
            $this->experiences = array_values($this->experiences);
            $this->resetErrorBag();
        }
    }

    public function submitApplication()
    {
        // L'état Livewire est modifiable côté client : on revérifie que l'offre est toujours ouverte.
        if (!$this->isOpen()) {
            $this->dispatch('notify', ['type' => 'error', 'message' => "Cette offre n'accepte plus de candidatures."]);
            return;
        }

        // Honeypot : on fait semblant d'accepter, sans rien enregistrer ni téléverser.
        if ($this->honeypotTripped()) {
            $this->submitted = true;

            return;
        }

        // Limite d'envois par IP (dépôt de fichiers lourds) : 5 candidatures par heure.
        if ($this->throttled('job-apply', 'form')) {
            return;
        }

        $this->validate([
            'surname' => 'required|string|max:100',
            'firstname' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:30',
            'cv' => 'required|mimes:pdf|max:3072',
            'motivation_letter' => 'nullable|mimes:pdf|max:3072',
            // Pièce d'identité : scan PDF ou photo.
            'id_card' => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'surname.required' => 'Veuillez indiquer votre nom.',
            'firstname.required' => 'Veuillez indiquer votre prénom.',
            'email.required' => 'Veuillez indiquer votre adresse e-mail.',
            'email.email' => 'Cette adresse e-mail ne semble pas valide.',
            'phone.required' => 'Veuillez indiquer votre numéro de téléphone.',
            'cv.required' => 'Le CV est obligatoire (PDF, 3 Mo maximum).',
            'cv.mimes' => 'Le CV doit être au format PDF.',
            'cv.max' => 'Le CV ne doit pas dépasser 3 Mo.',
            'motivation_letter.mimes' => 'La lettre de motivation doit être au format PDF.',
            'motivation_letter.max' => 'La lettre de motivation ne doit pas dépasser 3 Mo.',
            'id_card.required' => "La pièce d'identité est obligatoire (PDF, JPG ou PNG, 2 Mo maximum).",
            'id_card.mimes' => "La pièce d'identité doit être un PDF, un JPG ou un PNG.",
            'id_card.max' => "La pièce d'identité ne doit pas dépasser 2 Mo.",
        ]);

        // Les lignes entièrement vides sont ignorées ; les lignes incomplètes sont signalées.
        $educations = $this->cleanEducations();
        $experiences = $this->cleanExperiences();

        if ($this->getErrorBag()->isNotEmpty()) {
            return;
        }

        $this->hitThrottle('job-apply');

        // Une même adresse ne peut postuler qu'une fois à la même offre.
        if (Candidate::where('job_post_id', $this->job->id)->where('email', $this->email)->exists()) {
            $this->addError('email', 'Une candidature a déjà été enregistrée avec cette adresse e-mail pour cette offre.');

            return;
        }

        $stored = [];

        try {
            DB::transaction(function () use (&$stored, $educations, $experiences) {
                $stored[] = $cvPath = PrivateFileStorage::store($this->cv, 'recruitment/cvs');
                $stored[] = $idPath = PrivateFileStorage::store($this->id_card, 'recruitment/ids');
                $letterPath = null;
                if ($this->motivation_letter) {
                    $stored[] = $letterPath = PrivateFileStorage::store($this->motivation_letter, 'recruitment/letters');
                }

                $candidate = Candidate::create([
                    'job_post_id' => $this->job->id,
                    'full_name' => trim($this->firstname . ' ' . $this->surname),
                    'surname' => $this->surname,
                    'firstname' => $this->firstname,
                    'email' => $this->email,
                    'phone' => $this->phone,
                    'experience_total' => $this->experience_total,
                    'skills_json' => ['skills' => $this->skills, 'languages' => $this->languages],
                    'cv_path' => $cvPath,
                    'motivation_letter_path' => $letterPath,
                    'id_card_path' => $idPath,
                    'status' => 'applied',
                ]);

                foreach ($educations as $education) {
                    $candidate->educations()->create($education);
                }
                foreach ($experiences as $experience) {
                    $candidate->experiences()->create($experience);
                }
            });
        } catch (Throwable $e) {
            // Pas de fichiers orphelins si l'enregistrement échoue.
            foreach ($stored as $path) {
                PrivateFileStorage::delete($path);
            }
            Log::error('Candidature : enregistrement impossible', ['job_post_id' => $this->job->id, 'exception' => $e->getMessage()]);
            $this->addError('cv', "Une erreur technique est survenue : votre candidature n'a pas été enregistrée. Merci de réessayer dans quelques instants.");

            return;
        }

        $this->submitted = true;
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Candidature transmise !']);
    }

    /**
     * Retourne les diplômes prêts à être enregistrés (colonnes NOT NULL de candidate_educations :
     * diploma_title, option, year_start, school_name). Le formulaire ne demande qu'une année
     * (année d'obtention) : elle alimente year_start et year_end.
     *
     * @return array<int, array<string, mixed>>
     */
    private function cleanEducations(): array
    {
        $rows = [];

        foreach ($this->educations as $i => $edu) {
            $title = trim((string) ($edu['diploma_title'] ?? ''));
            $school = trim((string) ($edu['school_name'] ?? ''));
            $year = trim((string) ($edu['year_end'] ?? ''));

            if ($title === '' && $school === '' && $year === '') {
                continue;
            }

            if ($title === '' || $school === '') {
                $this->addError("educations.$i.diploma_title", "Renseignez le diplôme et l'école, ou laissez la ligne entièrement vide.");
                continue;
            }

            if (! $this->isValidYear($year)) {
                $this->addError("educations.$i.year_end", 'Indiquez une année valide (ex. 2018).');
                continue;
            }

            $rows[] = [
                'diploma_title' => $title,
                'option' => trim((string) ($edu['option'] ?? '')),
                'school_name' => $school,
                'year_start' => (int) $year,
                'year_end' => (int) $year,
            ];
        }

        return $rows;
    }

    /**
     * Retourne les expériences prêtes à être enregistrées (company, post_title, tasks, results
     * et year_start sont NOT NULL dans candidate_experiences).
     *
     * @return array<int, array<string, mixed>>
     */
    private function cleanExperiences(): array
    {
        $rows = [];

        foreach ($this->experiences as $i => $exp) {
            $company = trim((string) ($exp['company'] ?? ''));
            $post = trim((string) ($exp['post_title'] ?? ''));
            $start = trim((string) ($exp['year_start'] ?? ''));
            $end = trim((string) ($exp['year_end'] ?? ''));

            if ($company === '' && $post === '' && $start === '' && $end === '') {
                continue;
            }

            if ($company === '' || $post === '') {
                $this->addError("experiences.$i.company", "Renseignez l'entreprise et le poste, ou laissez la ligne entièrement vide.");
                continue;
            }

            if (! $this->isValidYear($start)) {
                $this->addError("experiences.$i.year_start", "Indiquez l'année de début (ex. 2019).");
                continue;
            }

            if ($end !== '' && (! $this->isValidYear($end) || (int) $end < (int) $start)) {
                $this->addError("experiences.$i.year_end", "L'année de fin doit être valide et postérieure au début.");
                continue;
            }

            $rows[] = [
                'company' => $company,
                'post_title' => $post,
                'tasks' => trim((string) ($exp['tasks'] ?? '')),
                'results' => trim((string) ($exp['results'] ?? '')),
                'year_start' => (int) $start,
                'year_end' => $end !== '' ? (int) $end : null,
                'is_current' => (bool) ($exp['is_current'] ?? false),
            ];
        }

        return $rows;
    }

    private function isValidYear(string $year): bool
    {
        return ctype_digit($year) && (int) $year >= 1950 && (int) $year <= ((int) date('Y') + 1);
    }

    public function render()
    {
        $url = rtrim((string) config('app.url'), '/') . route('front.jobs.show', $this->job->public_slug, false);

        $summary = Seo::excerpt($this->job->description, 120);
        app(Seo::class)
            ->set([
                'title' => $this->job->title . ' – Offre d’emploi',
                'description' => trim("Offre {$this->job->title} à {$this->job->location}. " . $summary),
            ])
            ->schema(Seo::jobPostingSchema($this->job, $url));

        return view('livewire.front.job-details')->title($this->job->title);
    }
}