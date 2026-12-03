<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Kiểm tra đăng nhập
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Chỉ quản trị viên được phép truy cập
        if (auth()->user()->role?->role_name !== 'administrator') {
            abort(403, 'Bạn không có quyền truy cập chức năng này.');
        }

        return $next($request);
    }
}