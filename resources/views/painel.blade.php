@extends('layouts.app')

@section('titulo', 'Painel')

@section('acoes')
    <a href="{{ route('movimentacoes.create', 'entrada') }}" class="btn btn-primario">Registrar entrada</a>
    <a href="{{ route('movimentacoes.create', 'saida') }}" class="btn">Registrar saída</a>
@endsection

@section('conteudo')
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="cartao">
        <p class="text-sm text-slate-500">Produtos ativos</p>
        <p class="text-3xl font-bold">{{ $totalProdutos }}</p>
    </div>
    <div class="cartao">
        <p class="text-sm text-slate-500">Entradas nos últimos 7 dias</p>
        <p class="text-3xl font-bold text-emerald-700">{{ $entradasSemana }}</p>
    </div>
    <div class="cartao">
        <p class="text-sm text-slate-500">Saídas nos últimos 7 dias</p>
        <p class="text-3xl font-bold text-rose-700">{{ $saidasSemana }}</p>
    </div>
    <a href="{{ route('produtos.index', ['baixo' => 1]) }}" @class(['cartao', 'border-rose-300 bg-rose-50' => $totalBaixo > 0])>
        <p class="text-sm text-slate-500">Itens com estoque baixo</p>
        <p class="text-3xl font-bold">{{ $totalBaixo }}</p>
    </a>
</div>

<section class="mt-6">
    <h2 class="mb-2 font-semibold">Movimentações da semana</h2>
    <div class="tabela-box">
        <table class="tabela">
            <thead><tr><th>Dia</th><th>Entradas</th><th>Saídas</th><th>Ajustes</th></tr></thead>
            <tbody>
                @foreach ($dias as $dia)
                    <tr @class(['font-semibold' => $dia['data']->isToday()])>
                        <td class="whitespace-nowrap">{{ ucfirst($dia['data']->translatedFormat('D, d/m')) }}</td>
                        <td>{{ $dia['entradas'] }}</td>
                        <td>{{ $dia['saidas'] }}</td>
                        <td>{{ $dia['ajustes'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<div class="mt-6 grid gap-6 xl:grid-cols-2">
    <section>
        <h2 class="mb-2 font-semibold">Estoque baixo</h2>
        <div class="tabela-box">
            <table class="tabela">
                <thead><tr><th>Produto</th><th>Saldo</th><th>Mínimo</th></tr></thead>
                <tbody>
                    @forelse ($baixos as $produto)
                        <tr>
                            <td><a class="link" href="{{ route('produtos.show', $produto) }}">{{ $produto->name }}</a></td>
                            <td class="font-semibold text-rose-700">{{ $produto->stock }} {{ $produto->unit }}</td>
                            <td>{{ $produto->min_stock }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-slate-500">Nenhum item abaixo do mínimo.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section>
        <h2 class="mb-2 font-semibold">Últimas movimentações</h2>
        <div class="tabela-box">
            <table class="tabela">
                <thead><tr><th>Data</th><th>Tipo</th><th>Produto</th><th>Qtd.</th><th>Registrado por</th></tr></thead>
                <tbody>
                    @forelse ($ultimas as $mov)
                        <tr>
                            <td class="whitespace-nowrap">{{ $mov->created_at->format('d/m H:i') }}</td>
                            <td><span class="etiqueta {{ $mov->type->cor() }}">{{ $mov->type->label() }}</span></td>
                            <td>{{ $mov->product->name }}</td>
                            <td>{{ $mov->variacao() }}</td>
                            <td>{{ $mov->user->name }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-slate-500">Nenhuma movimentação ainda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
