<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware для проверки ролей пользователя
 * 
 * Проверяет, имеет ли пользователь необходимую роль для доступа к ресурсу
 */
class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Необходима авторизация',
                ], 401);
            }

            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Проверяем, имеет ли пользователь одну из требуемых ролей
        $userRoles = $user->roles->pluck('slug')->toArray();
        
        $hasRole = false;
        foreach ($roles as $role) {
            if (in_array($role, $userRoles)) {
                $hasRole = true;
                break;
            }
        }

        if (!$hasRole) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Недостаточно прав доступа',
                ], 403);
            }

            abort(403, 'Недостаточно прав доступа');
        }

        return $next($request);
    }
}
