@extends('layouts.app')

@section('titulo', 'Alterar senha')

@section('conteudo')
<form method="POST" action="{{ route('senha.update') }}" class="cartao max-w-md space-y-4">
    @csrf
    @method('PUT')
    <x-campo nome="senha_atual" label="Senha atual" tipo="password" obrigatorio autocomplete="current-password" />
    <x-campo nome="password" label="Nova senha" tipo="password" obrigatorio autocomplete="new-password" ajuda="Mínimo de 8 caracteres." />
    <x-campo nome="password_confirmation" label="Repita a nova senha" tipo="password" obrigatorio autocomplete="new-password" />
    <button class="btn btn-primario">Salvar</button>
</form>
@endsection
