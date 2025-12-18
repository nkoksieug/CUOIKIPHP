<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'type'];

    // Một đơn vị có nhiều sinh viên
    public function users() {
        return $this->hasMany(User::class);
    }
    
    // Một đơn vị có thể tổ chức nhiều hoạt động (Private)
    public function activities() {
        return $this->hasMany(Activity::class, 'allowed_unit_id');
    }
}
