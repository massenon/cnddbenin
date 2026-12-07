<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    protected $fillable = ['branch_id', 'name', 'description', 'status'];

    /**
     * Relation : Un département possède plusieurs membres du staff.
     */
    public function members(): HasMany
    {
        // Assurez-vous que le nom de la classe est bien TeamMember
        return $this->hasMany(TeamMember::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}