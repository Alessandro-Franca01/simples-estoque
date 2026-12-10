<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Derruba usuários desativados e obriga a troca da senha provisória. */
class UsuarioAtivo
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user->active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'Este usuário está desativado.']);
        }

        if ($user->must_change_password && ! $request->routeIs('senha.*', 'logout')) {
            return redirect()->route('senha.edit')->with('aviso', 'Defina uma nova senha para continuar.');
        }

        return $next($request);
    }
}
