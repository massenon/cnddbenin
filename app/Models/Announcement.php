<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'target_type',
        'target_id',
        'priority',
        'send_email'
    ];

    /**
     * Relation : L'annonce est créée par un utilisateur (Admin).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : Si l'annonce cible un département spécifique.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'target_id');
    }
}