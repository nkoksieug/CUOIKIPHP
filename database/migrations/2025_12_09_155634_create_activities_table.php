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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable(); 
            
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->dateTime('registration_deadline');
            $table->integer('max_slots');
            
            $table->enum('type', ['PUBLIC', 'PRIVATE', 'PROTECTED']);
            
            // Nếu PRIVATE: Chỉ Khoa này được tham gia
            $table->foreignId('allowed_unit_id')->nullable()->constrained('units');
            
            // CHỈNH SỬA: Logic PROTECTED (Tiêu chí xét duyệt)
            // Lưu text mô tả tiêu chí để hiển thị cho SV (VD: "Điểm TB > 8.0")
            $table->string('criteria_description')->nullable(); 
            
            // Logic ĐIỂM SỐ
            $table->integer('score_points')->default(0); // Điểm cộng (VD: 10)
            // CHỈNH SỬA: Thêm điểm phạt
            $table->integer('penalty_points')->default(0); // Điểm phạt (VD: 5 -> Logic sẽ trừ 5)
            
            $table->enum('status', ['PENDING', 'APPROVED', 'CANCELLED'])->default('PENDING'); // Duyệt hoạt động
            $table->foreignId('created_by')->constrained('users');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
