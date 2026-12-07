<?php

declare(strict_types=1);

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use App\Support\Seo;
use Illuminate\Contracts\View\View;

/**
 * Désinscription de la newsletter par lien signé.
 *
 * - GET  : page de confirmation (aucune modification : les prélecteurs de liens des messageries
 *          ne doivent pas désabonner par erreur) ;
 * - POST : désactive l'abonnement. La réponse est identique si le jeton est inconnu (pas d'énumération).
 */
class NewsletterUnsubscribeController extends Controller
{
    public function show(string $token): View
    {
        $this->noindex('Se désinscrire de la newsletter');

        return view('front.newsletter-unsubscribe', [
            'token' => $token,
            'done' => false,
        ]);
    }

    public function confirm(string $token): View
    {
        $this->noindex('Désinscription de la newsletter');

        Newsletter::where('token', $token)->where('is_active', true)->update(['is_active' => false]);

        return view('front.newsletter-unsubscribe', [
            'token' => $token,
            'done' => true,
        ]);
    }

    private function noindex(string $title): void
    {
        app(Seo::class)->set([
            'title' => $title,
            'description' => 'Gérez votre abonnement à la newsletter de CNDD Bénin.',
            'noindex' => true,
        ]);
    }
}
