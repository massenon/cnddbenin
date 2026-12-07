<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Livewire\Front\Concerns\GuardsPublicForm;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Throwable;

class CommentForm extends Component
{
    use GuardsPublicForm;

    /** Identifiant de l'article : fixé à l'affichage, non modifiable depuis le navigateur. */
    #[Locked]
    public int $postId = 0;

    public string $name = '';
    public string $email = '';
    public string $comment = '';

    public bool $submitted = false;

    public function postComment(): void
    {
        $this->submitted = false;

        // Honeypot : on fait semblant d'accepter, sans rien enregistrer.
        if ($this->honeypotTripped()) {
            $this->submitted = true;
            $this->reset(['name', 'email', 'comment', 'website']);

            return;
        }

        if ($this->throttled('comment', 'comment')) {
            return;
        }

        $this->validate([
            'name' => 'required|string|min:2|max:50',
            'email' => 'required|email|max:150',
            'comment' => 'required|string|min:5|max:2000',
        ], [
            'name.required' => 'Veuillez indiquer votre nom.',
            'name.min' => 'Votre nom doit contenir au moins 2 caractères.',
            'name.max' => 'Votre nom est trop long (50 caractères maximum).',
            'email.required' => 'Veuillez indiquer votre adresse e-mail (elle ne sera pas publiée).',
            'email.email' => 'Cette adresse e-mail ne semble pas valide.',
            'comment.required' => 'Veuillez écrire votre commentaire.',
            'comment.min' => 'Votre commentaire doit contenir au moins 5 caractères.',
            'comment.max' => 'Votre commentaire est trop long (2000 caractères maximum).',
        ]);

        // On ne commente qu'un article existant et publié.
        if (! Post::where('id', $this->postId)->where('is_published', true)->exists()) {
            $this->addError('comment', "Cet article n'accepte pas de commentaires.");

            return;
        }

        $this->hitThrottle('comment');

        try {
            Comment::create([
                'post_id' => $this->postId,
                'name' => $this->name,
                'email' => $this->email,
                'comment' => $this->comment,
                'status' => 'pending', // Modération par défaut
                'ip_address' => request()->ip(),
            ]);
        } catch (Throwable $e) {
            Log::error('Commentaire : enregistrement impossible', ['post_id' => $this->postId, 'exception' => $e->getMessage()]);
            $this->addError('comment', "Une erreur technique est survenue : votre commentaire n'a pas pu être enregistré. Merci de réessayer.");

            return;
        }

        $this->submitted = true;
        $this->reset(['name', 'email', 'comment', 'website']);
    }

    public function render()
    {
        return view('livewire.front.comment-form');
    }
}
