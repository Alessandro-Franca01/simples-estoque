@extends('layouts.app')

@section('titulo', 'Inventário')

@section('conteudo')
<p class="mb-4 max-w-3xl text-sm text-slate-600">O inventário é opcional. Use quando quiser conferir o estoque físico: abra um inventário, lance as quantidades contadas e finalize para ajustar os saldos.</p>

@can('admin')
    <form method="POST" action="{{ route('inventarios.store') }}" class="cartao mb-4 flex max-w-2xl flex-wrap items-end gap-3">
        @csrf
        <div class="min-w-60 flex-1">
            <x-campo nome="description" label="Descrição" :valor="'Inventário de '.now()->format('d/m/Y')" obrigatorio />
        </div>
        <button class="btn btn-primario">Abrir inventário</button>
    </form>
@endcan

<div class="tabela-box">
    <table class="tabela">
        <thead><tr><th>Nº</th><th>Descrição</th><th>Situação</th><th>Itens contados</th><th>Aberto por</th><th>Aberto em</th></tr></thead>
        <tbody>
            @forelse ($inventarios as $inventario)
                <tr>
                    <td>{{ $inventario->id }}</td>
                    <td><a class="link" href="{{ route('inventarios.show', $inventario) }}">{{ $inventario->description }}</a></td>
                    <td><span class="etiqueta {{ $inventario->status->cor() }}">{{ $inventario->status->label() }}</span></td>
                    <td>{{ $inventario->contados_count }} de {{ $inventario->items_count }}</td>
                    <td>{{ $inventario->openedBy->name }}</td>
                    <td>{{ $inventario->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-slate-500">Nenhum inventário realizado.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $inventarios->links() }}
@endsection
