@extends('layouts.app')

@section('titulo', $produto->exists ? 'Editar produto' : 'Novo produto')

@section('conteudo')
@if ($categorias->isEmpty())
    <div class="mb-4 rounded-md border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-800">
        Antes de cadastrar produtos, <a class="link" href="{{ route('categorias.create') }}">crie uma categoria</a>.
    </div>
@endif

<form method="POST" action="{{ $produto->exists ? route('produtos.update', $produto) : route('produtos.store') }}" class="cartao grid max-w-3xl gap-4 sm:grid-cols-2">
    @csrf
    @if ($produto->exists) @method('PUT') @endif

    <x-campo nome="code" label="Código" :valor="$produto->code" obrigatorio />
    <x-campo nome="name" label="Nome" :valor="$produto->name" obrigatorio />
    <x-campo nome="category_id" label="Categoria" :valor="$produto->category_id" :opcoes="$categorias" obrigatorio />
    <x-campo nome="supplier_id" label="Fornecedor (opcional)" :valor="$produto->supplier_id" :opcoes="$fornecedores" vazio="Nenhum" />
    <x-campo nome="unit" label="Unidade de medida" :valor="$produto->unit ?? 'unidade'" obrigatorio ajuda="Ex.: unidade, caixa, resma, litro." />
    <x-campo nome="unit_price" label="Valor unitário (R$)" :valor="number_format((float) $produto->unit_price, 2, ',', '')" inputmode="decimal" obrigatorio />
    <x-campo nome="min_stock" label="Estoque mínimo" tipo="number" min="0" :valor="$produto->min_stock ?? 0" obrigatorio />

    @if ($produto->exists)
        <label class="flex items-center gap-2 self-end pb-2 text-sm">
            <input type="checkbox" name="active" value="1" @checked(old('_token') ? old('active') : $produto->active)> Produto ativo
        </label>
    @else
        <x-campo nome="estoque_inicial" label="Estoque inicial (opcional)" tipo="number" min="0" ajuda="Quantidade que já existe hoje." />
    @endif

    <div class="flex gap-2 sm:col-span-2">
        <button class="btn btn-primario">Salvar</button>
        <a href="{{ route('produtos.index') }}" class="btn">Cancelar</a>
    </div>
</form>
@endsection
