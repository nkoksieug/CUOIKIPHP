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
        Schema::create('participations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('activity_id')->constrained();
            
            $table->dateTime('check_in_at')->nullable();
            $table->dateTime('check_out_at')->nullable();
            
            $table->string('proof_image')->nullable(); // Minh chứng (nếu cần)
            
            // CHỈNH SỬA: Các trạng thái chi tiết
            // PENDING_APPROVAL: Đăng ký Protected, chờ Manager duyệt
            // REGISTERED: Đã có slot chính thức
            // PRESENT: Đã check-in vào
            // COMPLETED: Đã check-out (Đã cộng điểm)
            // ABSENT: Không đi (Bị trừ điểm)
            // CANCELLED: Đã hủy
            $table->enum('status', ['PENDING_APPROVAL', 'REGISTERED', 'PRESENT', 'COMPLETED', 'ABSENT', 'CANCELLED'])->default('REGISTERED');
            
            $table->timestamps();
            
            $table->unique(['user_id', 'activity_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participations');
    }
};
