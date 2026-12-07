<?php
namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
class Resignation extends Model {
    use Auditable;

    protected $fillable = ['team_member_id', 'resignation_date', 'last_working_day', 'notice_period', 'reason', 'document'];
    protected $casts = ['resignation_date' => 'date', 'last_working_day' => 'date'];
    public function member() { return $this->belongsTo(TeamMember::class, 'team_member_id'); }
}