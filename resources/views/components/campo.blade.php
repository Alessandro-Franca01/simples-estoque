@props(['nome', 'label', 'tipo' => 'text', 'valor' => null, 'opcoes' => null, 'vazio' => 'Selecione...', 'obrigatorio' => false, 'ajuda' => null])

<div>
    <label for="{{ $nome }}" class="rotulo">{{ $label }}@if ($obrigatorio) <span class="text-rose-600">*</span>@endif</label>

    @if ($opcoes !== null)
        <select id="{{ $nome }}" name="{{ $nome }}" {{ $attributes->class('campo') }} @required($obrigatorio)>
            <option value="">{{ $vazio }}</option>
            @foreach ($opcoes as $chave => $texto)
                <option value="{{ $chave }}" @selected((string) old($nome, $valor) === (string) $chave)>{{ $texto }}</option>
            @endforeach
        </select>
    @else
        <input id="{{ $nome }}" name="{{ $nome }}" type="{{ $tipo }}" value="{{ $tipo === 'password' ? '' : old($nome, $valor) }}" {{ $attributes->class('campo') }} @required($obrigatorio)>
    @endif

    @if ($ajuda)
        <p class="mt-1 text-xs text-slate-500">{{ $ajuda }}</p>
    @endif
</div>
