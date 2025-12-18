<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;

// --- KHÁCH (CHƯA ĐĂNG NHẬP) ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// --- NGƯỜI DÙNG ĐÃ ĐĂNG NHẬP (Middleware Auth) ---
// Route::middleware(['auth'])->group(function () {
    
//     // Trang chủ cho Sinh viên
//     Route::get('/', function () {
//         return "Xin chào sinh viên: " . Auth::user()->full_name;
//     });

//     // Trang Dashboard cho Admin/Manager (Sẽ bảo vệ kỹ hơn sau)
//     Route::get('/admin/dashboard', function () {
//         return "Đây là trang quản trị cho: " . Auth::user()->username;
//     });

// });

Route::middleware(['auth'])->group(function () {
    
    // Trang chủ: Hiển thị danh sách hoạt động
    Route::get('/', [App\Http\Controllers\ActivityController::class, 'index'])->name('home');

    // Xử lý đăng ký hoạt động
    Route::post('/activity/register/{id}', [App\Http\Controllers\ActivityController::class, 'register'])->name('activity.register');

    // Trang Admin (Giữ nguyên)
    Route::get('/admin/dashboard', function () {
        return "Đây là trang quản trị (Sẽ làm sau)";
    });

});

// --- ROUTE CHO ADMIN / MANAGER ---
// Trang Dashboard (Danh sách)
Route::get('/admin/dashboard', [App\Http\Controllers\ManagerController::class, 'index'])->name('admin.dashboard');

// Tạo mới
Route::get('/admin/activities/create', [App\Http\Controllers\ManagerController::class, 'create'])->name('admin.activities.create');
Route::post('/admin/activities/store', [App\Http\Controllers\ManagerController::class, 'store'])->name('admin.activities.store');

// Xóa
Route::delete('/admin/activities/{id}', [App\Http\Controllers\ManagerController::class, 'destroy'])->name('admin.activities.delete');

// Trong nhóm Route admin/manager:
Route::post('/admin/activities/{id}/approve', [App\Http\Controllers\ManagerController::class, 'approve'])->name('admin.activities.approve');

// --- ROUTE DEBUG CHECK TRÙNG (Xóa sau khi fix xong) ---
Route::get('/debug-conflict', function () {
    $user = Auth::user();
    if (!$user) return "Bạn chưa đăng nhập! Hãy đăng nhập trước.";

    // 1. Lấy hoạt động bạn đang muốn đăng ký (Giả sử là hoạt động ID số 2)
    // Bạn hãy chắc chắn trong DB có hoạt động ID = 2
    $targetActivity = \App\Models\Activity::find(2); 

    if (!$targetActivity) return "Không tìm thấy hoạt động ID=2 để test.";

    echo "<h3>Đang kiểm tra trùng lịch cho hoạt động: {$targetActivity->title}</h3>";
    echo "Thời gian: " . $targetActivity->start_time . " --- đến --- " . $targetActivity->end_time . "<br><br>";

    // 2. Chạy thử Query Check Trùng và IN RA SQL
    \Illuminate\Support\Facades\DB::enableQueryLog();

    $conflict = \App\Models\Participation::where('user_id', $user->id)
        ->whereIn('status', ['REGISTERED', 'PRESENT', 'PENDING_APPROVAL']) // Các trạng thái được coi là đang bận
        ->whereHas('activity', function($query) use ($targetActivity) {
            $query->where('start_time', '<', $targetActivity->end_time)
                  ->where('end_time', '>', $targetActivity->start_time);
        })
        ->with('activity')
        ->first();

    // 3. Xem kết quả
    if ($conflict) {
        echo "<h1 style='color:green'>✅ ĐÃ BẮT ĐƯỢC LỖI TRÙNG!</h1>";
        echo "Trùng với hoạt động: <strong>" . $conflict->activity->title . "</strong><br>";
        echo "Giờ của nó: " . $conflict->activity->start_time . " -> " . $conflict->activity->end_time;
    } else {
        echo "<h1 style='color:red'>❌ KHÔNG TÌM THẤY TRÙNG (LỖI)</h1>";
        echo "<h4>Nguyên nhân có thể:</h4>";
        echo "1. Bạn chưa đăng ký hoạt động nào khác trong khung giờ này.<br>";
        echo "2. Hoạt động cũ của bạn có status bị 'CANCELLED' hoặc 'ABSENT'?<br>";
        echo "3. Code Model Participation thiếu hàm activity().<br>";
        
        echo "<h4>Danh sách các hoạt động bạn đang tham gia:</h4>";
        $myParts = \App\Models\Participation::where('user_id', $user->id)->with('activity')->get();
        foreach($myParts as $p) {
            echo "- " . $p->activity->title . " (" . $p->status . ") | Time: " . $p->activity->start_time . " -> " . $p->activity->end_time . "<br>";
        }
    }
});

// --- QUẢN LÝ SINH VIÊN THAM GIA ---
// Xem danh sách
Route::get('/admin/activities/{id}/participants', [App\Http\Controllers\ManagerController::class, 'participants'])->name('admin.activities.participants');

// Update trạng thái (Duyệt/Hủy)
Route::post('/admin/participants/{id}/update', [App\Http\Controllers\ManagerController::class, 'updateParticipantStatus'])->name('admin.participants.update');