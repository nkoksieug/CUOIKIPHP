<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Participation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'activity_id', 'check_in_at', 'check_out_at', 
        'proof_image', 'status'
    ];

    // Sinh viên nào tham gia?
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Tham gia hoạt động nào?
    public function activity() {
        return $this->belongsTo(Activity::class);
    }
}
