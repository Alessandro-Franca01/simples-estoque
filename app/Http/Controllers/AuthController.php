<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $dados = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([...$dados, 'active' => true], $request->boolean('lembrar'))) {
            $user = User::where('email', $dados['email'])->first();
            AuditLog::registrar('login_falhou', "Tentativa de acesso: {$dados['email']}", $user, userId: $user?->id);

            return back()->withErrors(['email' => 'E-mail ou senha incorretos.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        AuditLog::registrar('login', 'Usuário: '.Auth::user()->name, Auth::user());

        return redirect()->intended(route('painel'));
    }

    public function logout(Request $request)
    {
        AuditLog::registrar('logout', 'Usuário: '.$request->user()->name, $request->user());

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function editSenha()
    {
        return view('auth.senha');
    }

    public function updateSenha(Request $request)
    {
        $dados = $request->validate([
            'senha_atual' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:senha_atual', Password::min(8)],
        ]);

        $request->user()->update(['password' => $dados['password'], 'must_change_password' => false]);

        return redirect()->route('painel')->with('sucesso', 'Senha alterada.');
    }
}
