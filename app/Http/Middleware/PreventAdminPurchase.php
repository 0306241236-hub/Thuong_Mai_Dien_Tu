<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PreventAdminPurchase
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect('/')->with('error', 'Tài khoản Admin chỉ dùng để quản trị, không được phép mua hàng!');
        }

        return $next($request);
    }
}