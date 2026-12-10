@extends('layouts.app')

@section('titulo', 'Movimentações por período')

@section('acoes')
    <a href="{{ route('relatorios.movimentacoes', [...$filtros, 'formato' => 'csv']) }}" class="btn btn-primario">Exportar CSV</a>
@endsection

@section('conteudo')
<form method="GET" class="cartao mb-4 grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-4 print:hidden">
    @include('movimentacoes.filtros')
    <div><button class="btn">Filtrar</button></div>
</form>

<p class="mb-3 text-sm">
    Entradas: <strong>{{ $totais['entrada'] ?? 0 }}</strong> ·
    Saídas: <strong>{{ $totais['saida'] ?? 0 }}</strong> ·
    Unidades ajustadas: <strong>{{ $totais['ajuste'] ?? 0 }}</strong>
</p>

@include('movimentacoes.tabela')
{{ $movimentacoes->links() }}
@endsection
