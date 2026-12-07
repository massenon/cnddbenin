<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use Auditable;

    protected $fillable = ['title', 'file_path', 'type', 'is_public', 'metadata'];

    protected $casts = [
        'is_public' => 'boolean',
        'metadata' => 'array'
    ];
}