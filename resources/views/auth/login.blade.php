@extends('layouts.base')

@section('titulo', 'Entrar')

@section('corpo')
<main class="flex min-h-screen items-center justify-center p-4">
    <div class="cartao w-full max-w-sm p-6">
        <h1 class="mb-1 text-xl font-bold">{{ config('app.name') }}</h1>
        <p class="mb-5 text-sm text-slate-500">Controle de material em estoque</p>

        @include('partials.avisos')

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <x-campo nome="email" label="E-mail" tipo="email" obrigatorio autofocus autocomplete="username" />
            <x-campo nome="password" label="Senha" tipo="password" obrigatorio autocomplete="current-password" />
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="lembrar" value="1"> Manter conectado</label>
            <button class="btn btn-primario w-full">Entrar</button>
        </form>
    </div>
</main>
@endsection
