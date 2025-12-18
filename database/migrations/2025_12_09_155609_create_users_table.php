<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Schema::create('users', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('name');
        //     $table->string('email')->unique();
        //     $table->timestamp('email_verified_at')->nullable();
        //     $table->string('password');
        //     $table->rememberToken();
        //     $table->timestamps();
        // });

        // Schema::create('password_reset_tokens', function (Blueprint $table) {
        //     $table->string('email')->primary();
        //     $table->string('token');
        //     $table->timestamp('created_at')->nullable();
        // });

        // Schema::create('sessions', function (Blueprint $table) {
        //     $table->string('id')->primary();
        //     $table->foreignId('user_id')->nullable()->index();
        //     $table->string('ip_address', 45)->nullable();
        //     $table->text('user_agent')->nullable();
        //     $table->longText('payload');
        //     $table->integer('last_activity')->index();
        // });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            
            // CHỈNH SỬA: Thay name bằng username để đăng nhập
            $table->string('username')->unique(); // MSSV hoặc Tên tài khoản Admin
            
            $table->string('full_name'); // Tên hiển thị
            $table->string('email')->unique(); // Để nhận mail thông báo
            $table->string('password');
            
            // Role: 0=User, 1=Manager, 2=Admin
            $table->tinyInteger('role')->default(0); 
            
            // Đơn vị quản lý (Khoa nào)
            $table->foreignId('unit_id')->nullable()->constrained('units');
            
            // Điểm rèn luyện (Có thể âm nếu bị trừ nhiều)
            $table->integer('total_score')->default(0); 
            
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
