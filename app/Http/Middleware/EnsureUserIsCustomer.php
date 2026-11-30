<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsCustomer
{
    /**
     * Chỉ cho khách hàng sử dụng các chức năng mua hàng.
     * Dùng sau middleware auth.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isAdmin()) {
            abort(403, 'Tài khoản quản trị không sử dụng giỏ hàng.');
        }

        return $next($request);
    }
}
