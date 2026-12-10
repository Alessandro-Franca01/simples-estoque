@extends('layouts.app')

@section('titulo', $usuario->exists ? 'Editar usuário' : 'Novo usuário')

@section('conteudo')
<form method="POST" action="{{ $usuario->exists ? route('usuarios.update', $usuario) : route('usuarios.store') }}" class="cartao max-w-lg space-y-4">
    @csrf
    @if ($usuario->exists) @method('PUT') @endif

    <x-campo nome="name" label="Nome" :valor="$usuario->name" obrigatorio />
    <x-campo nome="email" label="E-mail" tipo="email" :valor="$usuario->email" obrigatorio />
    <x-campo nome="role" label="Perfil" :valor="$usuario->role?->value" :opcoes="collect(\App\Enums\Perfil::cases())->mapWithKeys(fn ($p) => [$p->value => $p->label()])" obrigatorio />
    <x-campo nome="password" label="Senha provisória" tipo="password" :obrigatorio="! $usuario->exists" autocomplete="new-password"
        :ajuda="$usuario->exists ? 'Preencha apenas para redefinir a senha.' : 'Mínimo de 8 caracteres. Será trocada no primeiro acesso.'" />
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="active" value="1" @checked(old('_token') ? old('active') : $usuario->active)> Usuário ativo
    </label>

    <div class="flex gap-2">
        <button class="btn btn-primario">Salvar</button>
        <a href="{{ route('usuarios.index') }}" class="btn">Cancelar</a>
    </div>
</form>
@endsection
