<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TeamMember extends Model {
    use Auditable;

    protected $fillable = [
        'employee_id', 'employee_code', 'full_name', 'email', 'password', 'phone',
        'date_of_birth', 'gender', 'photo', 'branch_id', 'department_id', 
        'designation_id', 'date_of_joining', 'employment_type', 'status',
        'cnss_number', 'ifu_number', 'bank_info', 'address_info', 'emergency_contact'
    ];

    protected $casts = [
        'bank_info' => 'array',
        'address_info' => 'array',
        'emergency_contact' => 'array',
        'date_of_birth' => 'date',
        'date_of_joining' => 'date'
    ];

    public function department() { return $this->belongsTo(Department::class); }
    public function designation() { return $this->belongsTo(Designation::class); }
    public function contracts() { return $this->hasMany(EmployeeContract::class); }
    
    // Projets affectés
    public function projects() {
        return $this->belongsToMany(Project::class, 'project_assignments');
    }

}