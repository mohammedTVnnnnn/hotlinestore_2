<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // التحقق من وجود المستخدم المصادق عليه
        $user = $request->get('user');
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح. يرجى تسجيل الدخول أولاً'
            ], 401);
        }

        // التحقق من دور المستخدم
        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'تم رفض الوصول. مطلوب صلاحيات إدارية'
            ], 403);
        }

        return $next($request);
    }
}
