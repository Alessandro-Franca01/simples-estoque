@extends('layouts.app')

@section('titulo', ($registro->exists ? 'Editar ' : 'Adicionar ').$singular)

@section('conteudo')
<form method="POST" action="{{ $registro->exists ? route("$rota.update", $registro->id) : route("$rota.store") }}" class="cartao max-w-lg space-y-4">
    @csrf
    @if ($registro->exists) @method('PUT') @endif

    @foreach ($campos as $nome => $campo)
        @php
            $valor = $registro->{$nome};
            $valor = $valor instanceof \BackedEnum ? $valor->value : $valor;
        @endphp
        <x-campo :nome="$nome" :label="$campo['label']" :tipo="$campo['type'] ?? 'text'" :valor="$valor" :opcoes="$campo['options'] ?? null" :obrigatorio="$campo['required'] ?? false" />
    @endforeach

    <div class="flex gap-2">
        <button class="btn btn-primario">Salvar</button>
        <a href="{{ route("$rota.index") }}" class="btn">Cancelar</a>
    </div>
</form>
@endsection
