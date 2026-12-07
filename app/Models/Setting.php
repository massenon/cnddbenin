<?php

namespace App\Models;

use App\Traits\Auditable;

use App\Support\SiteSettings;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use Auditable;

    /** Les valeurs des réglages (dont les identifiants SMTP) ne sont jamais écrites dans le journal. */
    protected array $auditRedact = ['value'];

    protected $fillable = ['group', 'key', 'value', 'type'];

    /**
     * Sécurité : Chiffrement automatique des valeurs sensibles
     * Laravel utilise votre APP_KEY pour crypter ces données en DB.
     */
    protected $casts = [
        'value' => 'encrypted',
    ];

    /**
     * Toute modification d'un paramètre invalide le cache public (SiteSettings).
     */
    protected static function booted(): void
    {
        static::saved(fn () => SiteSettings::forgetSettings());
        static::deleted(fn () => SiteSettings::forgetSettings());
    }
}
