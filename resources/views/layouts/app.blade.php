@extends('layouts.base')

@section('corpo')
@php
    $menu = [
        'Estoque' => [
            ['painel', 'painel', 'Painel'],
            ['produtos.index', 'produtos.*', 'Produtos'],
            ['movimentacoes.index', 'movimentacoes.*', 'Movimentações'],
            ['inventarios.index', 'inventarios.*', 'Inventário'],
        ],
        'Relatórios' => [
            ['relatorios.posicao', 'relatorios.posicao', 'Posição de estoque'],
            ['relatorios.movimentacoes', 'relatorios.movimentacoes', 'Movimentações por período'],
        ],
        'Cadastros' => [
            ['categorias.index', 'categorias.*', 'Categorias'],
            ['setores.index', 'setores.*', 'Setores'],
            ['retirantes.index', 'retirantes.*', 'Pessoas que retiram'],
            ['fornecedores.index', 'fornecedores.*', 'Fornecedores'],
        ],
    ];

    if (auth()->user()->isAdmin()) {
        $menu['Administração'] = [
            ['usuarios.index', 'usuarios.*', 'Usuários'],
            ['auditoria.index', 'auditoria.*', 'Auditoria'],
        ];
    }
@endphp

<div class="md:flex md:min-h-screen">
    <aside class="bg-slate-900 text-slate-200 md:w-60 md:shrink-0 print:hidden">
        <div class="flex items-center justify-between px-4 py-4">
            <a href="{{ route('painel') }}" class="text-lg font-bold text-white">{{ config('app.name') }}</a>
            <button type="button" class="rounded border border-slate-600 px-3 py-1 text-sm md:hidden" data-abrir-menu>Menu</button>
        </div>

        <nav class="hidden px-2 pb-4 md:block" data-menu>
            @foreach ($menu as $grupo => $itens)
                <p class="mt-3 px-2 text-xs font-semibold tracking-wide text-slate-400 uppercase">{{ $grupo }}</p>
                @foreach ($itens as [$rota, $padrao, $texto])
                    <a href="{{ route($rota) }}" @class(['block rounded px-2 py-1.5 text-sm', 'bg-blue-700 text-white' => request()->routeIs($padrao), 'hover:bg-slate-800' => ! request()->routeIs($padrao)])>{{ $texto }}</a>
                @endforeach
            @endforeach

            <div class="mt-6 border-t border-slate-700 px-2 pt-3 text-sm">
                <p class="font-medium text-white">{{ auth()->user()->name }}</p>
                <p class="text-slate-400">{{ auth()->user()->role->label() }}</p>
                <a href="{{ route('senha.edit') }}" class="mt-2 block hover:underline">Alterar senha</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="mt-1 cursor-pointer hover:underline">Sair</button>
                </form>
            </div>
        </nav>
    </aside>

    <main class="min-w-0 flex-1 p-4 md:p-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-bold">@yield('titulo')</h1>
            <div class="flex flex-wrap gap-2 print:hidden">@yield('acoes')</div>
        </div>

        @include('partials.avisos')
        @yield('conteudo')
    </main>
</div>
@endsection
