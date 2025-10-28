<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Обработка входящего запроса
     * Проверка, является ли пользователь администратором
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Проверяем, авторизован ли пользователь
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Необходимо авторизоваться для доступа к этой странице.');
        }

        // Проверяем, является ли пользователь администратором
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('products.index')
                ->with('error', 'У вас нет прав доступа к этой странице. Требуются права администратора.');
        }

        return $next($request);
    }
}

