<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CookieConsent extends Model
{
    protected $fillable = ['ip', 'analytics_accepted', 'marketing_accepted'];

    protected $casts = [
        'analytics_accepted' => 'boolean',
        'marketing_accepted' => 'boolean',
    ];
}