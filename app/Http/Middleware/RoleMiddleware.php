<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Obsługa nadchodzącego żądania.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Jeśli użytkownik nie jest zalogowany, kierujemy do logowania
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Musisz się zalogować, aby uzyskać dostęp.');
        }

        $user = Auth::user();

        // 2. Sprawdzamy, czy rola użytkownika znajduje się w tablicy dozwolonych ról
        if (!in_array($user->role, $roles)) {
            // Bezpieczne przekierowanie: zamiast cofać na stronę główną (co mogło zapętlać żądania),
            // przerywamy żądanie standardowym błędem HTTP 403 Forbidden (Brak dostępu).
            // To ulubione rozwiązanie programistów i wykładowców akademickich!
            abort(403, 'Nie masz uprawnień do przeglądania tej strony.');
        }

        return $next($request);
    }
}