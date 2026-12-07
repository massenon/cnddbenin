<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeContract extends Model {
    use Auditable;

    protected $fillable = [
        'team_member_id', 'project_id', 'contract_type', 'start_date', 
        'end_date', 'base_salary', 'terms_conditions', 'file_path', 'status'
    ];

    public function project() { return $this->belongsTo(Project::class); }
    public function member() { return $this->belongsTo(TeamMember::class, 'team_member_id'); }
}