<?php
namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
class Leave extends Model {
    use Auditable;

    protected $fillable = ['team_member_id', 'leave_type', 'start_date', 'end_date', 'reason', 'status'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];
    public function member() { return $this->belongsTo(TeamMember::class, 'team_member_id'); }
}