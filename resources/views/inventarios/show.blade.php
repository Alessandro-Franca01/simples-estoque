@extends('layouts.app')

@section('titulo', $inventario->description)

@section('acoes')
    <a href="{{ route('inventarios.index') }}" class="btn">Voltar</a>
    @if ($inventario->aberto())
        @can('admin')
            <form method="POST" action="{{ route('inventarios.finalizar', $inventario) }}" data-confirmar="Finalizar o inventário? Os saldos serão ajustados conforme as contagens SALVAS. Itens não contados não mudam.">
                @csrf
                <button class="btn btn-primario">Finalizar</button>
            </form>
            <form method="POST" action="{{ route('inventarios.cancelar', $inventario) }}" data-confirmar="Cancelar o inventário? Nenhum saldo será alterado.">
                @csrf
                <button class="btn btn-perigo">Cancelar inventário</button>
            </form>
        @endcan
    @endif
@endsection

@section('conteudo')
<p class="mb-4 text-sm">
    <span class="etiqueta {{ $inventario->status->cor() }}">{{ $inventario->status->label() }}</span>
    Aberto por {{ $inventario->openedBy->name }} em {{ $inventario->created_at->format('d/m/Y H:i') }}.
    @if ($inventario->closed_at)
        Encerrado por {{ $inventario->closedBy->name }} em {{ $inventario->closed_at->format('d/m/Y H:i') }}.
    @endif
    Contados: <strong>{{ $contados }} de {{ $total }}</strong> · Com diferença: <strong>{{ $diferencas }}</strong>
</p>

<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input type="search" name="busca" value="{{ request('busca') }}" placeholder="Buscar produto" class="campo max-w-xs" aria-label="Buscar produto">
    <select name="filtro" class="campo max-w-52" aria-label="Filtro">
        <option value="">Todos os itens</option>
        <option value="pendentes" @selected(request('filtro') === 'pendentes')>Ainda não contados</option>
        <option value="diferencas" @selected(request('filtro') === 'diferencas')>Com diferença</option>
    </select>
    <button class="btn">Filtrar</button>
</form>

<form method="POST" action="{{ route('inventarios.contagens', $inventario) }}">
    @csrf
    @method('PUT')
    <div class="tabela-box">
        <table class="tabela">
            <thead><tr><th>Código</th><th>Produto</th><th>Saldo no sistema</th><th>Quantidade contada</th><th>Diferença</th></tr></thead>
            <tbody>
                @forelse ($itens as $item)
                    @php
                        // Item ainda não contado mostra o saldo atual do produto.
                        $saldo = $item->counted_quantity === null && $inventario->aberto() ? $item->product->stock : $item->system_stock;
                        $diferenca = $item->diferenca();
                    @endphp
                    <tr>
                        <td>{{ $item->product->code }}</td>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $saldo }} {{ $item->product->unit }}</td>
                        <td>
                            @if ($inventario->aberto())
                                <input type="number" min="0" name="contagens[{{ $item->id }}]" value="{{ old("contagens.{$item->id}", $item->counted_quantity) }}" class="campo w-32" aria-label="Quantidade contada de {{ $item->product->name }}">
                            @else
                                {{ $item->counted_quantity ?? 'Não contado' }}
                            @endif
                        </td>
                        <td @class(['font-semibold', 'text-rose-700' => $diferenca < 0, 'text-emerald-700' => $diferenca > 0])>
                            {{ $diferenca === null ? '—' : ($diferenca > 0 ? '+'.$diferenca : $diferenca) }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-slate-500">Nenhum item encontrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($inventario->aberto() && $itens->isNotEmpty())
        <button class="btn btn-primario mt-4">Salvar contagens</button>
        @if ($itens->hasPages())
            <span class="ml-2 text-sm text-slate-500">Salve antes de mudar de página.</span>
        @endif
    @endif
</form>
{{ $itens->links() }}
@endsection
