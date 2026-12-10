@extends('layouts.app')

@section('titulo', 'Movimentações')

@section('acoes')
    <a href="{{ route('movimentacoes.create', 'entrada') }}" class="btn btn-primario">Entrada</a>
    <a href="{{ route('movimentacoes.create', 'saida') }}" class="btn">Saída</a>
    <a href="{{ route('movimentacoes.create', 'ajuste') }}" class="btn">Ajuste</a>
@endsection

@section('conteudo')
<form method="GET" class="cartao mb-4 grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-4">
    @include('movimentacoes.filtros')
    <div class="flex gap-2">
        <button class="btn">Filtrar</button>
        <a href="{{ route('movimentacoes.index') }}" class="btn">Limpar</a>
    </div>
</form>

@include('movimentacoes.tabela')
{{ $movimentacoes->links() }}
@endsection
