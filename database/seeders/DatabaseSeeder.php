<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Unit;
use App\Models\Activity;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tạo Đơn vị (Khoa & Trường)
        $school = Unit::create(['name' => 'Đoàn Trường Đại học X', 'code' => 'SCHOOL', 'type' => 'SCHOOL']);
        $facultyIT = Unit::create(['name' => 'Khoa Công nghệ Thông tin', 'code' => 'FIT', 'type' => 'FACULTY']);
        $facultyEco = Unit::create(['name' => 'Khoa Kinh tế', 'code' => 'ECO', 'type' => 'FACULTY']);

        // 2. Tạo Users (Mật khẩu chung là: 123456)
        $password = Hash::make('123456');

        // ADMIN (Đoàn trường)
        User::create([
            'username' => 'admin',
            'full_name' => 'Admin Đoàn Trường',
            'email' => 'admin@school.edu.vn',
            'password' => $password,
            'role' => 2, // Admin
            'unit_id' => $school->id
        ]);

        // MANAGER (Khoa CNTT)
        User::create([
            'username' => 'manager_it',
            'full_name' => 'Bí thư Khoa CNTT',
            'email' => 'it@school.edu.vn',
            'password' => $password,
            'role' => 1, // Manager
            'unit_id' => $facultyIT->id
        ]);

        // SINH VIÊN (Tạo mẫu 2 bạn)
        // SV1: Thuộc Khoa CNTT
        User::create([
            'username' => '20110001',
            'full_name' => 'Nguyễn Văn A (IT)',
            'email' => 'sv1@school.edu.vn',
            'password' => $password,
            'role' => 0, // User
            'unit_id' => $facultyIT->id
        ]);

        // SV2: Thuộc Khoa Kinh tế
        User::create([
            'username' => '20110002',
            'full_name' => 'Trần Thị B (Kinh Tế)',
            'email' => 'sv2@school.edu.vn',
            'password' => $password,
            'role' => 0, // User
            'unit_id' => $facultyEco->id
        ]);

        // 3. Tạo Hoạt động Mẫu

        // HĐ 1: PUBLIC (Ai cũng thấy) - Đang mở đăng ký
        Activity::create([
            'title' => 'Ngày hội Chào Tân Sinh Viên 2025',
            'description' => 'Sự kiện lớn nhất năm dành cho K25.',
            'start_time' => Carbon::now()->addDays(5)->setTime(7, 0),
            'end_time' => Carbon::now()->addDays(5)->setTime(11, 0),
            'registration_deadline' => Carbon::now()->addDays(4),
            'max_slots' => 500,
            'type' => 'PUBLIC',
            'score_points' => 10,
            'penalty_points' => 5,
            'status' => 'APPROVED',
            'created_by' => 1 // ID của Admin
        ]);

        // HĐ 2: PRIVATE (Chỉ cho Khoa CNTT)
        Activity::create([
            'title' => 'Seminar: Trí tuệ nhân tạo AI',
            'description' => 'Chuyên đề học thuật bắt buộc cho SV Khoa IT.',
            'start_time' => Carbon::now()->addDays(10)->setTime(13, 0),
            'end_time' => Carbon::now()->addDays(10)->setTime(16, 0),
            'registration_deadline' => Carbon::now()->addDays(9),
            'max_slots' => 100,
            'type' => 'PRIVATE',
            'allowed_unit_id' => $facultyIT->id, // Chỉ Khoa IT
            'score_points' => 5,
            'status' => 'APPROVED',
            'created_by' => 2 // ID của Manager IT
        ]);

        // HĐ 3: PROTECTED (Cần xét duyệt)
        Activity::create([
            'title' => 'Tuyển Cộng tác viên Mùa Hè Xanh',
            'description' => 'Phỏng vấn tuyển chọn chiến sĩ tình nguyện.',
            'start_time' => Carbon::now()->addDays(20),
            'end_time' => Carbon::now()->addDays(20),
            'registration_deadline' => Carbon::now()->addDays(15),
            'max_slots' => 50,
            'type' => 'PROTECTED',
            'criteria_description' => 'Điểm rèn luyện > 80, Có sức khỏe tốt',
            'score_points' => 20,
            'status' => 'APPROVED',
            'created_by' => 1
        ]);
    }
}


// <?php

// namespace Database\Seeders;

// use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
// use Illuminate\Database\Seeder;

// class DatabaseSeeder extends Seeder
// {
//     use WithoutModelEvents;

//     /**
//      * Seed the application's database.
//      */
//     public function run(): void
//     {
//         // User::factory(10)->create();

//         User::factory()->create([
//             'name' => 'Test User',
//             'email' => 'test@example.com',
//         ]);
//     }
// } 
