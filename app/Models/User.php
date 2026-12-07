<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use Auditable;

    use HasFactory, Notifiable;

    /**
     * Les attributs qui peuvent être assignés en masse.
     * 
     * @var array<int, string>
     */
    protected $fillable = [
        'team_member_id', // Lien vers le profil Staff RH
        'name',
        'email',
        'password',
        'role',           // ex: admin, manager, staff, volunteer_lead
        'status',         // true = actif, false = suspendu
        'last_login_at',
        'last_login_ip',
    ];

    /**
     * Les attributs qui doivent être cachés pour la sérialisation.
     * 
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Les types de conversion (Casts) pour les attributs.
     * 
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Sécurité Laravel 11
            'last_login_at' => 'datetime',
            'status' => 'boolean',
        ];
    }

    /**
     * Relation vers le profil RH (Staff)
     * Permet de récupérer la photo, le département et la fonction de l'utilisateur.
     */
    public function teamMember(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class);
    }

    /**
     * Relation vers les logs d'audit (Sécurité & Traçabilité)
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    /** Rôles possibles (colonne users.role) et leur libellé. */
    public const ROLES = [
        'admin' => 'Administrateur',
        'manager' => 'Responsable',
        'staff' => 'Équipe',
        'volunteer_lead' => 'Coordinateur des volontaires',
    ];

    /**
     * Vrai si le compte est actif et possède l'un des rôles donnés (l'administrateur passe toujours).
     * Même règle que le middleware « role: » : à utiliser pour masquer les liens que la route refuserait.
     */
    public function hasRole(string ...$roles): bool
    {
        if (!$this->status) {
            return false;
        }

        return $this->role === 'admin' || in_array($this->role, $roles, true);
    }

    /**
     * Helper pour vérifier si l'utilisateur est un administrateur
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Helper pour vérifier si l'utilisateur est actif
     */
    public function isActive(): bool
    {
        return $this->status === true;
    }
}