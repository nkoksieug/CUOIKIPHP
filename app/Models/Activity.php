<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    // Các trường được phép thêm dữ liệu
    protected $fillable = [
        'title', 
        'description', 
        'start_time', 
        'end_time', 
        'registration_deadline', 
        'max_slots', 
        'type', 
        'allowed_unit_id', 
        'criteria_description', 
        'score_points', 
        'penalty_points', 
        'status', 
        'created_by'
    ];

    // Ép kiểu dữ liệu thời gian để Laravel hiểu (quan trọng để format ngày tháng)
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'registration_deadline' => 'datetime',
    ];

    // --- ĐÂY LÀ ĐOẠN BẠN ĐANG THIẾU ---
    public function unit() {
        // Liên kết với bảng units thông qua cột allowed_unit_id
        return $this->belongsTo(Unit::class, 'allowed_unit_id');
    }
    // ----------------------------------

    public function participations() {
        return $this->hasMany(Participation::class);
    }
}