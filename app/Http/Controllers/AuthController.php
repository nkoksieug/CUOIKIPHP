<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Hiển thị form đăng nhập
    public function showLogin() {
        return view('login');
    }

    // 2. Xử lý đăng nhập
    public function login(Request $request) {
        // Validate dữ liệu
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password
        ];

        // Auth::attempt tự động mã hóa password và so sánh với DB
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Logic chuyển hướng theo Role
            if ($user->role == 2 || $user->role == 1) {
                // Nếu là Admin hoặc Manager -> Vào trang quản lý
                return redirect()->intended('/admin/dashboard');
            } else {
                // Nếu là Sinh viên -> Vào trang chủ
                return redirect()->intended('/');
            }
        }

        return back()->withErrors([
            'username' => 'Thông tin đăng nhập không chính xác.',
        ]);
    }

    // 3. Đăng xuất
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
