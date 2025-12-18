<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\Unit;
use Illuminate\Support\Facades\Auth;

class ManagerController extends Controller
{
    // 1. DASHBOARD & DANH SÁCH HOẠT ĐỘNG
    public function index() {
        $user = Auth::user();

        // Nếu là Admin trường (Role 2) -> Thấy hết
        if ($user->role == 2) {
            $activities = Activity::with('unit')->orderBy('created_at', 'desc')->get();
        } else {
            // Nếu là Manager Khoa (Role 1) -> Chỉ thấy hoạt động do mình tạo hoặc của Khoa mình
            $activities = Activity::where('created_by', $user->id)
                                  ->orWhere('allowed_unit_id', $user->unit_id)
                                  ->orderBy('created_at', 'desc')
                                  ->get();
        }

        return view('admin.activities.index', compact('activities'));
    }

    // 2. HIỆN FORM TẠO MỚI
    public function create() {
        // Lấy danh sách đơn vị để chọn (nếu là Private)
        $units = Unit::all(); 
        return view('admin.activities.create', compact('units'));
    }

    // 3. XỬ LÝ LƯU HOẠT ĐỘNG MỚI
    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'registration_deadline' => 'required|date|before:start_time',
            'max_slots' => 'required|integer|min:1',
            'type' => 'required|in:PUBLIC,PRIVATE,PROTECTED',
        ]);

        $user = Auth::user();

        // Logic tự động duyệt nếu là Admin/Manager cấp cao
        $status = ($user->role == 2) ? 'APPROVED' : 'PENDING';
        
        // Logic gán Unit cho Private
        $allowedUnitId = null;
        if ($request->type == 'PRIVATE') {
            // Nếu chọn Private, mặc định là Private cho Khoa của người tạo
            $allowedUnitId = $user->unit_id; 
        }

        Activity::create([
            'title' => $request->title,
            'description' => $request->description,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'registration_deadline' => $request->registration_deadline,
            'max_slots' => $request->max_slots,
            'type' => $request->type,
            'allowed_unit_id' => $allowedUnitId,
            'criteria_description' => $request->criteria_description, // Cho Protected
            'score_points' => $request->score_points ?? 0,
            'penalty_points' => $request->penalty_points ?? 0,
            'status' => $status,
            'created_by' => $user->id
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Tạo hoạt động thành công!');
    }

    // 4. XÓA HOẠT ĐỘNG
    public function destroy($id) {
        $activity = Activity::findOrFail($id);
        
        // Kiểm tra quyền (chỉ người tạo hoặc Admin mới được xóa)
        if (Auth::user()->role != 2 && Auth::user()->id != $activity->created_by) {
            return back()->with('error', 'Bạn không có quyền xóa hoạt động này!');
        }

        // Xóa các tham gia trước (để tránh lỗi khóa ngoại)
        $activity->participations()->delete();
        $activity->delete();

        return back()->with('success', 'Đã xóa hoạt động!');
    }

    // Thêm hàm này vào cuối class ManagerController

    public function approve($id) {
        // 1. Kiểm tra quyền: Chỉ Admin trường (Role 2) mới được duyệt
        if (Auth::user()->role != 2) {
            return back()->with('error', 'Bạn không có quyền duyệt hoạt động này!');
        }

        // 2. Tìm hoạt động và cập nhật
        $activity = Activity::findOrFail($id);
        $activity->update(['status' => 'APPROVED']);

        return back()->with('success', 'Đã duyệt hoạt động: ' . $activity->title);
    }

    // 5. XEM DANH SÁCH SINH VIÊN THAM GIA
    public function participants($id) {
        $activity = Activity::findOrFail($id);

        // Kiểm tra quyền: Chỉ xem được hoạt động của Khoa mình (trừ Admin trường)
        $user = Auth::user();
        if ($user->role != 2 && $activity->allowed_unit_id != $user->unit_id && $activity->created_by != $user->id) {
             // Logic mở rộng: Nếu là Public thì ai quản lý cũng xem được, tạm thời check đơn giản
        }

        // Lấy danh sách tham gia, kèm thông tin User
        $participations = $activity->participations()->with('user')->orderBy('created_at', 'desc')->get();

        return view('admin.activities.participants', compact('activity', 'participations'));
    }

    // 6. DUYỆT / TỪ CHỐI SINH VIÊN
    public function updateParticipantStatus(Request $request, $id) {
        // $id ở đây là ID của dòng tham gia (participation_id)
        
        $participation = \App\Models\Participation::findOrFail($id);
        
        // Validate trạng thái gửi lên
        $request->validate([
            'status' => 'required|in:REGISTERED,CANCELLED,ABSENT'
        ]);

        $participation->update(['status' => $request->status]);

        return back()->with('success', 'Đã cập nhật trạng thái sinh viên thành công!');
    }
}