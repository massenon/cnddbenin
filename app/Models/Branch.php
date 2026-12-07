<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model {
    protected $fillable = ['name', 'address', 'city', 'state', 'country', 'zip_code', 'phone', 'email', 'status'];
    public function departments() { return $this->hasMany(Department::class); }
}
