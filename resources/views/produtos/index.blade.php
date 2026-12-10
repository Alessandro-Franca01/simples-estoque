@extends('layouts.app')

@section('titulo', 'Produtos')

@section('acoes')
    <a href="{{ route('produtos.create') }}" class="btn btn-primario">Novo produto</a>
@endsection

@section('conteudo')
<form method="GET" class="cartao mb-4 grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-4">
    <x-campo nome="busca" label="Nome ou código" tipo="search" :valor="request('busca')" />
    <x-campo nome="categoria" label="Categoria" :valor="request('categoria')" :opcoes="$categorias" vazio="Todas" />
    <x-campo nome="fornecedor" label="Fornecedor" :valor="request('fornecedor')" :opcoes="$fornecedores" vazio="Todos" />
    <div class="flex flex-wrap items-center gap-3 text-sm">
        <label class="flex items-center gap-1"><input type="checkbox" name="baixo" value="1" @checked(request('baixo'))> Estoque baixo</label>
        <label class="flex items-center gap-1"><input type="checkbox" name="inativos" value="1" @checked(request('inativos'))> Incluir inativos</label>
        <button class="btn">Filtrar</button>
    </div>
</form>

<div class="tabela-box">
    <table class="tabela">
        <thead><tr><th>Código</th><th>Produto</th><th>Categoria</th><th>Saldo</th><th>Mínimo</th><th>Valor unit.</th><th></th></tr></thead>
        <tbody>
            @forelse ($produtos as $produto)
                <tr @class(['bg-rose-50' => $produto->active && $produto->estoqueBaixo()])>
                    <td>{{ $produto->code }}</td>
                    <td>
                        <a class="link" href="{{ route('produtos.show', $produto) }}">{{ $produto->name }}</a>
                        @unless ($produto->active) <span class="etiqueta bg-slate-200 text-slate-700">Inativo</span> @endunless
                        @if ($produto->active && $produto->estoqueBaixo()) <span class="etiqueta bg-rose-100 text-rose-800">Estoque baixo</span> @endif
                    </td>
                    <td>{{ $produto->category->name }}</td>
                    <td class="whitespace-nowrap">{{ $produto->stock }} {{ $produto->unit }}</td>
                    <td>{{ $produto->min_stock }}</td>
                    <td class="whitespace-nowrap">R$ {{ number_format((float) $produto->unit_price, 2, ',', '.') }}</td>
                    <td class="text-right"><a class="link" href="{{ route('produtos.edit', $produto) }}">Editar</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-slate-500">Nenhum produto encontrado.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $produtos->links() }}
@endsection
