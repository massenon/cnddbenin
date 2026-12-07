<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StaffPerformance extends Model {
    protected $fillable = ['team_member_id', 'goal_title', 'description', 'progress', 'rating', 'status', 'review_date'];
    protected $casts = ['review_date' => 'date'];
    public function member() { return $this->belongsTo(TeamMember::class, 'team_member_id'); }
}