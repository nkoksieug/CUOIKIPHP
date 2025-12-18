<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\Participation;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ActivityController extends Controller
{
    // 1. HIỂN THỊ DANH SÁCH HOẠT ĐỘNG (Trang chủ)
    public function index() {
        $user = Auth::user();

        // Lấy danh sách hoạt động:
        // - Phải là hoạt động SẮP hoặc ĐANG diễn ra (chưa kết thúc)
        // - Sắp xếp theo thời gian gần nhất
        // - Logic hiển thị: Public + Protected (ai cũng thấy) + Private (chỉ thấy nếu đúng Khoa)
        
        $activities = Activity::where('end_time', '>', now()) // Chưa kết thúc
            ->where(function($query) use ($user) {
                $query->whereIn('type', ['PUBLIC', 'PROTECTED']) // Ai cũng thấy
                      ->orWhere(function($q) use ($user) {
                          // Nếu là Private thì phải đúng Khoa của User
                          $q->where('type', 'PRIVATE')
                            ->where('allowed_unit_id', $user->unit_id);
                      });
            })
            ->orderBy('start_time', 'asc')
            ->get();

        return view('client.index', compact('activities'));
    }

    // 2. XỬ LÝ ĐĂNG KÝ (Trái tim của hệ thống)
    public function register($activityId) {
        $user = Auth::user();
        $activity = Activity::findOrFail($activityId);

        // --- CHECK 1: Đã đăng ký chưa? ---
        $existing = Participation::where('user_id', $user->id)
                                 ->where('activity_id', $activity->id)
                                 ->first();
        if ($existing) {
            return back()->with('error', 'Bạn đã đăng ký hoạt động này rồi!');
        }

        // --- CHECK 2: Còn hạn đăng ký không? ---
        if (now()->greaterThan($activity->registration_deadline)) {
            return back()->with('error', 'Đã hết hạn đăng ký!');
        }

        // --- CHECK 3: Còn chỗ (Slot) không? ---
        // Đếm số lượng đã đăng ký (không tính những người đã hủy)
        $count = Participation::where('activity_id', $activity->id)
                              ->where('status', '!=', 'CANCELLED')
                              ->count();
        if ($count >= $activity->max_slots) {
            return back()->with('error', 'Hoạt động đã hết chỗ!');
        }

        // --- ĐOẠN CODE DEBUG (Dán đè vào phần CHECK 4) ---

        // 1. In ra thông tin hoạt động đang muốn đăng ký (Hoạt động A)
        // Để bạn kiểm tra xem giờ sửa trong DB code có nhận được không
        // dd($activity->title, $activity->start_time, $activity->end_time); 

        // 2. Query tìm hoạt động trùng
        $conflict = Participation::where('user_id', $user->id)
            ->where('status', '!=', 'CANCELLED')
            ->whereHas('activity', function($query) use ($activity) {
                // In ra câu SQL để debug nếu cần (Bỏ comment nếu muốn xem sâu)
                // dump($activity->start_time, $activity->end_time);
                
                $query->where('start_time', '<', $activity->end_time)
                    ->where('end_time', '>', $activity->start_time);
            })
            ->with('activity')
            ->first();

        // 3. Nếu tìm thấy trùng, code sẽ chạy vào đây
        if ($conflict) {
            // Thử return thẳng text để xem nó có vào đây không
            dd("Đã bắt được lỗi trùng với: " . $conflict->activity->title);
            
            return back()->with('error', 'Lỗi trùng lịch! ...');
        } else {
            // Nếu nó chạy xuống đây nghĩa là $conflict bị NULL (Không tìm thấy)
            // Hãy kiểm tra xem bạn đã Đăng ký hoạt động kia chưa? (Status phải là REGISTERED)
        }

        // --- CHECK 5: Logic riêng cho PROTECTED (Cần xét duyệt) ---
        $status = 'REGISTERED'; // Mặc định là thành công
        $msg = 'Đăng ký thành công!';

        if ($activity->type == 'PROTECTED') {
            $status = 'PENDING_APPROVAL'; // Chuyển sang chờ duyệt
            $msg = 'Đăng ký thành công! Vui lòng chờ Ban tổ chức xét duyệt tiêu chí.';
        }

        // --- LƯU VÀO DATABASE ---
        Participation::create([
            'user_id' => $user->id,
            'activity_id' => $activity->id,
            'status' => $status,
            'check_in_at' => null,
            'check_out_at' => null
        ]);

        return back()->with('success', $msg);
    }
}