@extends('layouts.app')

@section('titulo', $titulo)

@section('acoes')
    <a href="{{ route("$rota.create") }}" class="btn btn-primario">Adicionar</a>
@endsection

@section('conteudo')
<form method="GET" class="mb-4 flex max-w-md gap-2">
    <input type="search" name="busca" value="{{ request('busca') }}" placeholder="Buscar por nome" class="campo" aria-label="Buscar por nome">
    <button class="btn">Buscar</button>
</form>

<div class="tabela-box">
    <table class="tabela">
        <thead>
            <tr>
                @foreach ($campos as $campo)
                    <th>{{ $campo['label'] }}</th>
                @endforeach
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($registros as $registro)
                <tr>
                    @foreach ($campos as $nome => $campo)
                        @php
                            $valor = $registro->{$nome};
                            $valor = $valor instanceof \BackedEnum ? $valor->value : $valor;
                        @endphp
                        <td>{{ isset($campo['options']) ? ($campo['options'][$valor] ?? '—') : ($valor ?: '—') }}</td>
                    @endforeach
                    <td class="text-right whitespace-nowrap">
                        <a class="link" href="{{ route("$rota.edit", $registro->id) }}">Editar</a>
                        @can('admin')
                            <form method="POST" action="{{ route("$rota.destroy", $registro->id) }}" class="ml-3 inline" data-confirmar="Excluir este cadastro?">
                                @csrf
                                @method('DELETE')
                                <button class="cursor-pointer font-medium text-rose-700 hover:underline">Excluir</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($campos) + 1 }}" class="text-center text-slate-500">Nenhum registro encontrado.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $registros->links() }}
@endsection
