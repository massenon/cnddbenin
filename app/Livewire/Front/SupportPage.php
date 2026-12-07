<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Livewire\Front\Concerns\GuardsPublicForm;
use App\Models\Donation;
use App\Models\Project;
use App\Support\SiteSettings;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Throwable;

#[Layout('layouts.app')]
#[Title('Faire un don')]
class SupportPage extends Component
{
    use GuardsPublicForm;

    /** Montants proposés en un clic (FCFA). */
    public const AMOUNTS = [2000, 5000, 10000, 25000];

    // Propriétés du formulaire
    public string $firstname = '';
    public string $lastname = '';
    public string $email = '';
    public string $phone = '';
    public $amount = 5000; // Montant par défaut
    public ?int $project_id = null;
    public string $payment_method = 'momo';
    public string $message = '';

    public bool $success = false;

    protected function rules(): array
    {
        return [
            'firstname' => 'required|string|min:2|max:100',
            'lastname' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:150',
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+().\s-]{8,30}$/'],
            'amount' => 'required|numeric|min:500|max:100000000',
            'project_id' => 'nullable|exists:projects,id',
            'payment_method' => 'required|in:momo,card,virement',
            'message' => 'nullable|string|max:1000',
        ];
    }

    protected function messages(): array
    {
        return [
            'firstname.required' => 'Veuillez indiquer votre prénom.',
            'firstname.min' => 'Le prénom doit contenir au moins 2 caractères.',
            'lastname.required' => 'Veuillez indiquer votre nom.',
            'lastname.min' => 'Le nom doit contenir au moins 2 caractères.',
            'email.required' => 'Veuillez indiquer votre adresse e-mail.',
            'email.email' => 'Cette adresse e-mail ne semble pas valide.',
            'phone.required' => 'Veuillez indiquer votre numéro de téléphone (WhatsApp).',
            'phone.regex' => 'Le numéro de téléphone ne semble pas valide (chiffres, espaces et « + » uniquement, 8 caractères minimum).',
            'amount.required' => 'Veuillez indiquer un montant.',
            'amount.numeric' => 'Le montant doit être un nombre.',
            'amount.min' => 'Le montant minimum est de 500 FCFA.',
            'amount.max' => 'Ce montant est trop élevé. Contactez-nous pour un don exceptionnel.',
            'payment_method.in' => 'Veuillez choisir une méthode de paiement dans la liste.',
            'message.max' => 'Votre message est trop long (1000 caractères maximum).',
        ];
    }

    public function submitDonation(): void
    {
        $this->success = false;

        // Honeypot : on fait semblant d'accepter, sans rien enregistrer.
        if ($this->honeypotTripped()) {
            $this->success = true;
            $this->resetForm();

            return;
        }

        if ($this->throttled('donation', 'form')) {
            return;
        }

        $this->validate();
        $this->hitThrottle('donation');

        try {
            // Enregistrement en base de données (Module Donation Admin)
            Donation::create([
                'donor_name' => trim($this->firstname . ' ' . $this->lastname),
                'donor_email' => $this->email,
                'donor_phone' => $this->phone,
                'amount' => $this->amount,
                'payment_method' => $this->payment_method,
                'project_id' => $this->project_id,
                'message' => $this->message !== '' ? $this->message : null,
                'status' => 'en_attente',
                'transaction_id' => self::newReference(),
            ]);
        } catch (Throwable $e) {
            Log::error('Don : enregistrement impossible', ['exception' => $e->getMessage()]);
            $this->addError('form', "Une erreur technique est survenue : votre promesse de don n'a pas pu être enregistrée. Merci de réessayer ou de nous contacter directement.");

            return;
        }

        $this->success = true;
        $this->resetForm();

        // Notification SweetAlert2 via l'événement partagé
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Merci pour votre générosité ! Notre équipe vous contactera pour finaliser le transfert.']);
    }

    /** Référence de don unique, non devinable (la colonne transaction_id est unique). */
    public static function newReference(): string
    {
        do {
            $reference = 'DON-' . strtoupper(Str::random(12));
        } while (Donation::where('transaction_id', $reference)->exists());

        return $reference;
    }

    private function resetForm(): void
    {
        $this->reset(['firstname', 'lastname', 'email', 'phone', 'amount', 'project_id', 'message', 'website']);
        $this->payment_method = 'momo';
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.front.support-page', [
            'projects' => Project::where('status', 'En cours')->get(),
            'settings' => SiteSettings::all(),
        ]);
    }
}
