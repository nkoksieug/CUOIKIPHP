<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Nếu chưa đăng nhập -> về trang login
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    // Nếu là Sinh viên (role = 0) -> ĐÁ VỀ TRANG CHỦ NGAY
    if (auth()->user()->role == 0) {
        return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập trang Quản trị!');
    }

    // Nếu là Admin (2) hoặc Manager (1) -> Cho đi tiếp
    return $next($request);
    }
}
