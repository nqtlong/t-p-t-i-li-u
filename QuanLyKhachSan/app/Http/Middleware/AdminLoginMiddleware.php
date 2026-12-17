<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminLoginMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        // Kiểm tra đăng nhập qua guard 'admin'
        if (Auth::guard('admin')->check()) {
            return $next($request);
        }

        // Nếu chưa đăng nhập admin → chuyển hướng về trang login admin
        return redirect()->route('admin.dangnhap')
            ->with('thongbao', 'Vui lòng đăng nhập với tư cách quản trị viên.');
    }
}
