@extends('layouts.app')

@section('titulo', $produto->name)

@section('acoes')
    @if ($produto->active)
        <a href="{{ route('movimentacoes.create', ['tipo' => 'entrada', 'produto' => $produto->id]) }}" class="btn btn-primario">Entrada</a>
        <a href="{{ route('movimentacoes.create', ['tipo' => 'saida', 'produto' => $produto->id]) }}" class="btn">Saída</a>
        <a href="{{ route('movimentacoes.create', ['tipo' => 'ajuste', 'produto' => $produto->id]) }}" class="btn">Ajuste</a>
    @endif
    <a href="{{ route('produtos.edit', $produto) }}" class="btn">Editar</a>
    @can('admin')
        <form method="POST" action="{{ route('produtos.destroy', $produto) }}" data-confirmar="Excluir este produto? Se ele tiver histórico, será apenas desativado.">
            @csrf
            @method('DELETE')
            <button class="btn btn-perigo">Excluir</button>
        </form>
    @endcan
@endsection

@section('conteudo')
<dl class="cartao mb-6 grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-4">
    <div><dt class="text-slate-500">Código</dt><dd class="font-medium">{{ $produto->code }}</dd></div>
    <div><dt class="text-slate-500">Categoria</dt><dd class="font-medium">{{ $produto->category->name }}</dd></div>
    <div><dt class="text-slate-500">Fornecedor</dt><dd class="font-medium">{{ $produto->supplier?->name ?? '—' }}</dd></div>
    <div><dt class="text-slate-500">Situação</dt><dd class="font-medium">{{ $produto->active ? 'Ativo' : 'Inativo' }}</dd></div>
    <div><dt class="text-slate-500">Saldo</dt><dd @class(['text-xl font-bold', 'text-rose-700' => $produto->estoqueBaixo()])>{{ $produto->stock }} {{ $produto->unit }}</dd></div>
    <div><dt class="text-slate-500">Estoque mínimo</dt><dd class="font-medium">{{ $produto->min_stock }}</dd></div>
    <div><dt class="text-slate-500">Valor unitário</dt><dd class="font-medium">R$ {{ number_format((float) $produto->unit_price, 2, ',', '.') }}</dd></div>
    <div><dt class="text-slate-500">Valor em estoque</dt><dd class="font-medium">R$ {{ number_format($produto->stock * $produto->unit_price, 2, ',', '.') }}</dd></div>
</dl>

<h2 class="mb-2 font-semibold">Histórico</h2>
@include('movimentacoes.tabela')
{{ $movimentacoes->links() }}
@endsection
