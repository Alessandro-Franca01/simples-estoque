<?php

namespace App\Http\Controllers;

use App\Enums\Perfil;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        return view('usuarios.index', ['usuarios' => User::orderBy('name')->paginate(20)]);
    }

    public function create()
    {
        return view('usuarios.form', ['usuario' => new User]);
    }

    public function store(Request $request)
    {
        $dados = $this->validar($request, new User);
        User::create([...$dados, 'must_change_password' => true]);

        return redirect()->route('usuarios.index')->with('sucesso', 'Usuário criado. A senha deverá ser trocada no primeiro acesso.');
    }

    public function edit(User $usuario)
    {
        return view('usuarios.form', compact('usuario'));
    }

    public function update(Request $request, User $usuario)
    {
        $dados = $this->validar($request, $usuario);

        // Impede o administrador de se trancar para fora do sistema.
        if ($usuario->is($request->user()) && (! $dados['active'] || $dados['role'] !== Perfil::Admin->value)) {
            return back()->withInput()->with('erro', 'Você não pode desativar nem rebaixar o seu próprio usuário.');
        }

        if (empty($dados['password'])) {
            unset($dados['password']);
        } elseif (! $usuario->is($request->user())) {
            $dados['must_change_password'] = true;
        }

        $usuario->update($dados);

        return redirect()->route('usuarios.index')->with('sucesso', 'Usuário atualizado.');
    }

    private function validar(Request $request, User $usuario): array
    {
        $request->merge(['active' => $request->boolean('active')]);

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($usuario)],
            'role' => ['required', Rule::enum(Perfil::class)],
            'active' => ['boolean'],
            'password' => [$usuario->exists ? 'nullable' : 'required', Password::min(8)],
        ]);
    }
}
