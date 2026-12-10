@foreach (['sucesso' => 'border-emerald-300 bg-emerald-50 text-emerald-800', 'aviso' => 'border-amber-300 bg-amber-50 text-amber-800', 'erro' => 'border-rose-300 bg-rose-50 text-rose-800'] as $chave => $classes)
    @if (session($chave))
        <div class="mb-4 rounded-md border px-4 py-3 text-sm {{ $classes }}" role="alert">{{ session($chave) }}</div>
    @endif
@endforeach

@if ($errors->any())
    <div class="mb-4 rounded-md border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-800" role="alert">
        <ul class="list-inside list-disc">
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif
