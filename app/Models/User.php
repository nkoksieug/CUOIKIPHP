<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    // /** @use HasFactory<\Database\Factories\UserFactory> */
    // use HasFactory, Notifiable;

    // /**
    //  * The attributes that are mass assignable.
    //  *
    //  * @var list<string>
    //  */
    // protected $fillable = [
    //     'name',
    //     'email',
    //     'password',
    // ];

    // /**
    //  * The attributes that should be hidden for serialization.
    //  *
    //  * @var list<string>
    //  */
    // protected $hidden = [
    //     'password',
    //     'remember_token',
    // ];

    // /**
    //  * Get the attributes that should be cast.
    //  *
    //  * @return array<string, string>
    //  */
    // protected function casts(): array
    // {
    //     return [
    //         'email_verified_at' => 'datetime',
    //         'password' => 'hashed',
    //     ];
    // }

    // BỎ chữ HasApiTokens ở trong này luôn
    use HasFactory, Notifiable; 

    /**
     * Các trường cho phép thêm dữ liệu (Quan trọng: Cần cập nhật theo Database mới)
     */
    protected $fillable = [
        'username',      // <-- Thêm cái này
        'full_name',     // <-- Thêm cái này
        'email',
        'password',
        'role',          // <-- Thêm cái này
        'unit_id',       // <-- Thêm cái này
        'total_score',   // <-- Thêm cái này
        'student_code',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    
    // Khai báo mối quan hệ với Unit (để sau này gọi $user->unit->name cho dễ)
    public function unit() {
        return $this->belongsTo(Unit::class);
    }

    public function participations() {
        return $this->hasMany(Participation::class);
    }
}
