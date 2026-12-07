<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MissionReport extends Model {
    protected $fillable = ['mission_order_id', 'summary', 'file_path', 'status', 'submitted_at'];
    protected $casts = ['submitted_at' => 'datetime'];
    public function missionOrder() { return $this->belongsTo(MissionOrder::class); }
}