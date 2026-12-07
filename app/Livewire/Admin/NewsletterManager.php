<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Newsletter;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewsletterMail;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Title('Gestion des Abonnés - CNDD ONG')]
#[Layout('layouts.admin')]
class NewsletterManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'selectedId';

    protected $paginationTheme = 'bootstrap';

    // State Table
    #[Url] public string $search = '';
    public int $perPage = 10;

    // Propriétés Abonnés
    public string $subscriber_email = '';
    public ?int $selectedId = null;

    // Propriétés Campagne (Envoi de masse)
    public string $subject = '';
    public string $content = ''; // Quill
    public ?string $scheduled_at = null; // Pour planification

    protected function rules(): array
    {
        return [
            'subscriber_email' => 'required|email|unique:newsletters,email,' . $this->selectedId,
        ];
    }

    // --- GESTION DES ABONNÉS ---

    public function saveSubscriber(): void
    {
        $this->validate(['subscriber_email' => 'required|email|unique:newsletters,email']);
        
        Newsletter::create([
            'email' => $this->subscriber_email,
            'token' => bin2hex(random_bytes(16)),
            'is_active' => true
        ]);

        $this->notify('success', 'Abonné ajouté manuellement.');
        $this->subscriber_email = '';
    }

    public function toggleStatus(int $id): void
    {
        $sub = Newsletter::findOrFail($id);
        $sub->update(['is_active' => !$sub->is_active]);
        $this->notify('info', 'Statut mis à jour.');
    }


    public function delete(): void
    {
        Newsletter::findOrFail($this->selectedId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Abonné supprimé.');
        $this->selectedId = null;
    }

    // --- ENVOI DE MASSE (CAMPAIGN) ---

    public function openMassEmailModal(): void
    {
        $this->reset(['subject', 'content', 'scheduled_at']);
        $this->dispatch('openEmailModal', content: '');
    }


    public function sendCampaign(): void
    {
        $this->validate([
            'subject' => 'required|string|min:5',
            'content' => 'required|string|min:20',
            'scheduled_at' => 'nullable|date|after:now'
        ]);

        // Récupérer les abonnés actifs
        $subscribers = Newsletter::where('is_active', true)->get();

        foreach ($subscribers as $subscriber) {
            // Jeton de désinscription (rempli à l'inscription ; comblé ici pour les anciens abonnés).
            if (empty($subscriber->token)) {
                $subscriber->update(['token' => \App\Livewire\Front\NewsletterForm::newToken()]);
            }
            $unsubscribeUrl = \Illuminate\Support\Facades\URL::signedRoute('front.newsletter.unsubscribe', ['token' => $subscriber->token]);
            $mail = new NewsletterMail($this->subject, $this->content, $unsubscribeUrl);

            if ($this->scheduled_at) {
                // ENVOI PLANIFIÉ : Ajoute le mail à la file d'attente pour plus tard
                Mail::to($subscriber->email)->later(
                    Carbon::parse($this->scheduled_at), 
                    $mail
                );
            } else {
                // ENVOI INSTANTANÉ (via Queue) : Ajoute à la file d'attente immédiatement
                // On utilise queue() au lieu de send() pour que l'admin ne freeze pas
                Mail::to($subscriber->email)->queue($mail);
            }
        }

        $statusMsg = $this->scheduled_at 
            ? "Campagne planifiée avec succès pour le " . Carbon::parse($this->scheduled_at)->format('d/m/Y H:i')
            : "L'envoi de la campagne aux " . $subscribers->count() . " abonnés a commencé en arrière-plan.";

        $this->dispatch('closeEmailModal');
        $this->notify('success', $statusMsg);
        $this->reset(['subject', 'content', 'scheduled_at']);
    }

    public function render()
    {
        return view('livewire.admin.newsletter-manager', [
            'subscribers' => Newsletter::where('email', 'like', "%{$this->search}%")
                ->latest()
                ->paginate($this->perPage),
            'activeCount' => Newsletter::where('is_active', true)->count()
        ])->layout('layouts.admin');
    }
}