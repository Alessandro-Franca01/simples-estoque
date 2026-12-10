<div class="tabela-box">
    <table class="tabela">
        <thead><tr><th>Data</th><th>Tipo</th><th>Produto</th><th>Qtd.</th><th>Saldo</th><th>Origem / Destino</th><th>Quem retirou</th><th>Observação</th><th>Registrado por</th></tr></thead>
        <tbody>
            @forelse ($movimentacoes as $mov)
                <tr>
                    <td class="whitespace-nowrap">{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                    <td><span class="etiqueta {{ $mov->type->cor() }}">{{ $mov->type->label() }}</span></td>
                    <td><a class="link" href="{{ route('produtos.show', $mov->product_id) }}">{{ $mov->product->name }}</a></td>
                    <td class="font-semibold">{{ $mov->variacao() }}</td>
                    <td class="whitespace-nowrap">{{ $mov->stock_before }} → {{ $mov->stock_after }}</td>
                    <td>{{ $mov->department?->acronym ?? $mov->origin ?? '—' }}</td>
                    <td>{{ $mov->recipient?->name ?? '—' }}</td>
                    <td>{{ $mov->reason ?? '—' }}</td>
                    <td>{{ $mov->user->name }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-slate-500">Nenhuma movimentação encontrada.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
