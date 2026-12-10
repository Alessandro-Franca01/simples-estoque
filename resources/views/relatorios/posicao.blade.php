@extends('layouts.app')

@section('titulo', 'Posição de estoque')

@section('acoes')
    <a href="{{ route('relatorios.posicao', [...request()->query(), 'formato' => 'csv']) }}" class="btn btn-primario">Exportar CSV</a>
@endsection

@section('conteudo')
<form method="GET" class="cartao mb-4 flex flex-wrap items-end gap-3 print:hidden">
    <x-campo nome="categoria" label="Categoria" :valor="request('categoria')" :opcoes="$categorias" vazio="Todas" />
    <label class="flex items-center gap-1 pb-2 text-sm"><input type="checkbox" name="baixo" value="1" @checked(request('baixo'))> Somente estoque baixo</label>
    <button class="btn">Filtrar</button>
</form>

<p class="mb-3 text-sm">Gerado em {{ now()->format('d/m/Y H:i') }} · {{ $produtos->count() }} produtos · Valor estimado: <strong>R$ {{ number_format($total, 2, ',', '.') }}</strong></p>

<div class="tabela-box">
    <table class="tabela">
        <thead><tr><th>Código</th><th>Produto</th><th>Categoria</th><th>Saldo</th><th>Mínimo</th><th>Valor unit.</th><th>Valor estimado</th></tr></thead>
        <tbody>
            @forelse ($produtos as $produto)
                <tr @class(['bg-rose-50' => $produto->estoqueBaixo()])>
                    <td>{{ $produto->code }}</td>
                    <td>{{ $produto->name }}</td>
                    <td>{{ $produto->category->name }}</td>
                    <td class="whitespace-nowrap">{{ $produto->stock }} {{ $produto->unit }}</td>
                    <td>{{ $produto->min_stock }}</td>
                    <td class="whitespace-nowrap">R$ {{ number_format((float) $produto->unit_price, 2, ',', '.') }}</td>
                    <td class="whitespace-nowrap">R$ {{ number_format($produto->stock * $produto->unit_price, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-slate-500">Nenhum produto encontrado.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
