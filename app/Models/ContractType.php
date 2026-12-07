<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContractType extends Model
{
    protected $fillable = ['name', 'description', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /** Relation vers les contrats des employés */
    public function employeeContracts(): HasMany
    {
        return $this->hasMany(EmployeeContract::class);
    }
}