<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // التحقق من الصلاحيات
        if ($role === 'admin' && $user->role !== 'admin') {
            abort(403, 'غير مصرح لك بالوصول لهذه الصفحة');
        }
        
        if ($role === 'manager' && !in_array($user->role, ['admin', 'manager'])) {
            abort(403, 'غير مصرح لك بالوصول لهذه الصفحة');
        }
        
        if ($role === 'customer' && !in_array($user->role, ['admin', 'manager', 'customer'])) {
            abort(403, 'غير مصرح لك بالوصول لهذه الصفحة');
        }

        return $next($request);
    }
}

