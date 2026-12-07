<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany; // Importez ceci

class Post extends Model
{
    protected $fillable = [
        'category_id', 'title', 'slug', 'content', 'image', 
        'is_published', 'published_at', 'seo'
    ];

    protected $casts = [
        'seo' => 'array',
        'published_at' => 'datetime',
        'is_published' => 'boolean',
    ];

    /**
     * Relation : Un article appartient à une catégorie.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relation : Un article peut avoir plusieurs tags.
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * NOUVEAU - Relation : Un article possède plusieurs commentaires.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}