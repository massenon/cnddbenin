<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\TeamMember;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Title('Mon Profil - CNDD ERP')]
#[Layout('layouts.admin')]
class ProfileManager extends Component
{
    use WithFileUploads;

    // Informations Utilisateur (Table Users)
    public string $name = '';
    public string $email = '';
    public string $role = '';

    // Informations Profil (Table TeamMembers liée)
    public string $phone = '';
    public string $bio = '';
    public string $location = '';
    public ?string $date_of_birth = null;
    public ?string $joined_date = null;
    
    // Réseaux Sociaux & Expertise (JSON)
    public array $social_links = [
        'facebook' => '', 'twitter' => '', 'instagram' => '', 'linkedin' => ''
    ];
    public array $expertise = [];

    // Sécurité
    public string $new_password = '';
    public string $new_password_confirmation = '';

    // Médias
    public $photo;
    public ?string $existingPhoto = null;

    public function mount(): void
    {
        $user = auth()->user();
        $member = $user->teamMember; // Relation définie dans le modèle User

        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;

        if ($member) {
            $this->phone = $member->phone ?? '';
            $this->bio = $member->bio ?? '';
            $this->location = $member->address_info['city'] ?? '';
            $this->date_of_birth = $member->date_of_birth ? $member->date_of_birth->format('Y-m-d') : null;
            $this->joined_date = $member->date_of_joining ? $member->date_of_joining->format('d M Y') : 'Non définie';
            $this->social_links = array_merge($this->social_links, $member->social_links ?? []);
            $this->existingPhoto = $member->photo;
            // Exemple de données expertise si stockées en JSON
            $this->expertise = $member->expertise ?? [
                ['name' => 'Management', 'level' => 90],
                ['name' => 'Plannification', 'level' => 85]
            ];
        }
    }

    public function updateProfile(): void
    {
        $this->validate([
            'name' => 'required|string|min:3',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'phone' => 'nullable|string',
            'photo' => 'nullable|image|max:1024',
        ]);

        $user = auth()->user();
        $user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        $member = $user->teamMember;
        if ($member) {
            $photoPath = $this->existingPhoto;
            if ($this->photo) {
                if ($this->existingPhoto) Storage::disk('public')->delete($this->existingPhoto);
                $photoPath = app(\App\Support\ImageOptimizer::class)->store($this->photo, 'employees', 700);
            }

            $member->update([
                'phone' => $this->phone,
                'bio' => $this->bio,
                'photo' => $photoPath,
                'social_links' => $this->social_links,
                'address_info' => array_merge($member->address_info ?? [], ['city' => $this->location])
            ]);
        }

        if ($this->new_password) {
            $this->validate(['new_password' => ['confirmed', Password::min(8)]]);
            $user->update(['password' => Hash::make($this->new_password)]);
            $this->reset(['new_password', 'new_password_confirmation']);
        }

        $this->dispatch('notify', ['type' => 'success', 'message' => 'Profil mis à jour avec succès.']);
    }

    public function render()
    {
        return view('livewire.admin.profile-manager')->layout('layouts.admin');
    }
}