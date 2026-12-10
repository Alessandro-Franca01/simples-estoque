@extends('layouts.app')

@php
    $ehSaida = $tipo === \App\Enums\TipoMovimentacao::Saida;
    $ehEntrada = $tipo === \App\Enums\TipoMovimentacao::Entrada;
    $ehAjuste = $tipo === \App\Enums\TipoMovimentacao::Ajuste;
@endphp

@section('titulo', 'Registrar '.mb_strtolower($tipo->label()))

@section('conteudo')
@if ($ehSaida && $setores->isEmpty())
    <div class="mb-4 rounded-md border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-800">
        Para registrar saídas, <a class="link" href="{{ route('setores.create') }}">cadastre um setor</a>.
    </div>
@endif

<form method="POST" action="{{ route('movimentacoes.store', $tipo->value) }}" class="cartao max-w-xl space-y-4">
    @csrf
    <x-campo nome="product_id" label="Produto" :valor="$produtoSelecionado" obrigatorio
        :opcoes="$produtos->mapWithKeys(fn ($p) => [$p->id => $p->code.' - '.$p->name.' (saldo: '.$p->stock.' '.$p->unit.')'])" />

    <x-campo nome="quantidade" :label="$ehAjuste ? 'Novo saldo' : 'Quantidade'" tipo="number" :min="$ehAjuste ? 0 : 1" obrigatorio
        :ajuda="$ehAjuste ? 'Informe a quantidade que realmente existe; o sistema calcula a diferença.' : null" />

    @if ($ehEntrada)
        <x-campo nome="origin" label="Origem" obrigatorio ajuda="Ex.: compra, doação, devolução, número do processo." />
    @endif

    @if ($ehSaida)
        <div>
            <label for="recipient_id" class="rotulo">Quem está retirando (opcional)</label>
            <select id="recipient_id" name="recipient_id" class="campo" data-retirante>
                <option value="">Não informado</option>
                @foreach ($retirantes as $pessoa)
                    <option value="{{ $pessoa->id }}" data-setor="{{ $pessoa->department_id }}" @selected(old('recipient_id') == $pessoa->id)>
                        {{ $pessoa->name }} ({{ $pessoa->type->label() }}{{ $pessoa->department ? ', '.$pessoa->department->acronym : '' }})
                    </option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-slate-500">Não está na lista? <a class="link" href="{{ route('retirantes.create') }}">Cadastrar pessoa</a></p>
        </div>

        <x-campo nome="department_id" label="Setor de destino" obrigatorio data-setor-destino
            :opcoes="$setores->mapWithKeys(fn ($s) => [$s->id => $s->acronym.' - '.$s->name])" />
    @endif

    <x-campo nome="reason" :label="$ehAjuste ? 'Motivo do ajuste' : 'Observação (opcional)'" :obrigatorio="$ehAjuste" maxlength="500" />

    <div class="flex gap-2">
        <button class="btn btn-primario">Registrar</button>
        <a href="{{ route('movimentacoes.index') }}" class="btn">Cancelar</a>
    </div>
</form>
@endsection
