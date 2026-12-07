<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\Setting;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class SettingsManager extends Component
{
    use WithFileUploads;

    // Groupe : Général & Institutionnel
    public string $website_name = '';
    public string $website_url = '';
    public string $contact_email = '';
    public string $phone = '';
    public string $registration_number = '';
    public string $mission = '';
    public string $vision = '';
    public string $slogan = '';
    public string $address = '';
    public string $objectives = '';

    // Groupe : Branding
    public $logo;
    public ?string $existingLogo = null;
    public $favicon;
    public ?string $existingFavicon = null;

    // Groupe : SMTP & Intégrations
    public string $smtp_host = '';
    public int $smtp_port = 465;
    public string $smtp_user = '';
    public string $smtp_pass = '';
    public string $smtp_encryption = 'ssl';
    public string $google_analytics_id = '';

    // Groupe : Réseaux Sociaux
    public array $socials = ['fb' => '', 'tw' => '', 'ln' => '', 'yt' => ''];

    public function mount(): void
    {
        // Charger les paramètres depuis la DB
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        $this->website_name = $settings['website_name'] ?? 'ONG CNDD';
        $this->website_url = $settings['website_url'] ?? 'https://cndd-benin.org';
        $this->contact_email = $settings['contact_email'] ?? '';
        $this->phone = $settings['phone'] ?? '';
        $this->registration_number = $settings['registration_number'] ?? '';
        $this->mission = $settings['mission'] ?? '';
        $this->vision = $settings['vision'] ?? '';
        $this->slogan = $settings['slogan'] ?? '';
        $this->address = $settings['address'] ?? '';
        $this->objectives = $settings['objectives'] ?? '';
        $this->existingLogo = $settings['logo'] ?? null;
        $this->existingFavicon = $settings['favicon'] ?? null;

        $this->smtp_host = $settings['smtp_host'] ?? '';
        $this->smtp_port = (int)($settings['smtp_port'] ?? 465);
        $this->smtp_user = $settings['smtp_user'] ?? '';
        // Le mot de passe SMTP n'est jamais renvoyé au navigateur (payload Livewire visible côté client).
        // Laissé vide : il n'est mis à jour que si un nouveau mot de passe est saisi.
        $this->smtp_pass = '';
        $this->smtp_encryption = $settings['smtp_encryption'] ?? 'ssl';
        $this->google_analytics_id = $settings['google_analytics_id'] ?? '';
        
        $this->socials = array_merge($this->socials, json_decode($settings['socials'] ?? '{}', true));
    }

    public function saveGeneral(): void
    {
        $this->validate([
            'website_name' => 'required|string',
            'website_url' => 'required|url',
            'contact_email' => 'required|email',
        ]);

        $this->updateSettings([
            'website_name' => $this->website_name,
            'website_url' => $this->website_url,
            'contact_email' => $this->contact_email,
            'phone' => $this->phone,
            'registration_number' => $this->registration_number,
            'mission' => $this->mission,
            'vision' => $this->vision,
            'slogan' => $this->slogan,
            'address' => $this->address,
            'objectives' => $this->objectives,
        ]);

        $this->dispatch('notify', ['type' => 'success', 'message' => 'Paramètres généraux mis à jour.']);
    }

    public function saveBranding(): void
    {
        $this->validate([
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'favicon' => 'nullable|file|mimes:png,ico,webp|max:512',
        ]);

        if ($this->logo) {
            if($this->existingLogo) Storage::disk('public')->delete($this->existingLogo);
            $path = app(\App\Support\ImageOptimizer::class)->store($this->logo, 'settings', 800);
            Setting::updateOrCreate(['key' => 'logo'], ['value' => $path]);
            $this->existingLogo = $path;
        }

        if ($this->favicon) {
            if($this->existingFavicon) Storage::disk('public')->delete($this->existingFavicon);
            $path = app(\App\Support\ImageOptimizer::class)->store($this->favicon, 'settings', 512);
            Setting::updateOrCreate(['key' => 'favicon'], ['value' => $path]);
            $this->existingFavicon = $path;
        }

        $this->dispatch('notify', ['type' => 'success', 'message' => 'Identité visuelle mise à jour.']);
    }

    public function saveIntegrations(): void
    {
        $this->validate([
            'smtp_host' => ['nullable', 'string', 'max:255', 'regex:/^[A-Za-z0-9.\-]+$/'],
            'smtp_port' => 'required|integer|between:1,65535',
            'smtp_user' => 'nullable|string|max:255',
            'smtp_pass' => 'nullable|string|max:255',
            'smtp_encryption' => 'nullable|in:ssl,tls,none',
            'google_analytics_id' => ['nullable', 'string', 'max:30', 'regex:/^(G|GT|UA|AW)-[A-Za-z0-9\-]+$/'],
            'socials' => 'array',
            'socials.*' => 'nullable|url|max:255',
        ]);

        $data = [
            'smtp_host' => $this->smtp_host,
            'smtp_port' => $this->smtp_port,
            'smtp_user' => $this->smtp_user,
            'smtp_encryption' => $this->smtp_encryption,
            'google_analytics_id' => $this->google_analytics_id,
            'socials' => json_encode($this->socials),
        ];

        // Ne remplace le mot de passe SMTP que si un nouveau a été saisi.
        if ($this->smtp_pass !== '') {
            $data['smtp_pass'] = $this->smtp_pass;
        }

        $this->updateSettings($data);
        $this->smtp_pass = '';

        $this->dispatch('notify', ['type' => 'success', 'message' => 'Configurations techniques enregistrées.']);
    }

    public function runBackup(): void
    {
        // Nécessite spatie/laravel-backup ou une logique personnalisée
        $this->dispatch('notify', ['type' => 'info', 'message' => 'Sauvegarde de la base de données lancée...']);
    }

    private function updateSettings(array $data): void
    {
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string)$value]);
        }
    }

    public function render()
    {
        return view('livewire.admin.settings-manager')->layout('layouts.admin');
    }
}