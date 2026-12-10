@extends('layouts.app')

@section('titulo', 'Detalhe da auditoria')

@section('acoes')
    <a href="{{ route('auditoria.index') }}" class="btn">Voltar</a>
@endsection

@section('conteudo')
@php
    $nomes = [
        'name' => 'Nome', 'email' => 'E-mail', 'password' => 'Senha', 'role' => 'Perfil', 'active' => 'Ativo',
        'must_change_password' => 'Trocar senha no próximo acesso', 'document' => 'CNPJ/CPF', 'phone' => 'Telefone',
        'acronym' => 'Sigla', 'type' => 'Tipo', 'department_id' => 'Setor (nº)', 'code' => 'Código',
        'category_id' => 'Categoria (nº)', 'supplier_id' => 'Fornecedor (nº)', 'unit' => 'Unidade',
        'unit_price' => 'Valor unitário', 'min_stock' => 'Estoque mínimo', 'product_id' => 'Produto (nº)',
        'quantity' => 'Quantidade', 'stock_before' => 'Saldo anterior', 'stock_after' => 'Saldo posterior',
        'origin' => 'Origem', 'recipient_id' => 'Quem retirou (nº)', 'reason' => 'Observação',
        'user_id' => 'Usuário (nº)', 'inventory_id' => 'Inventário (nº)', 'description' => 'Descrição',
        'status' => 'Situação', 'opened_by' => 'Aberto por (nº)', 'closed_by' => 'Encerrado por (nº)',
        'closed_at' => 'Encerrado em', 'system_stock' => 'Saldo do sistema', 'counted_quantity' => 'Quantidade contada',
    ];
    $antes = $registro->old_values ?? [];
    $depois = $registro->new_values ?? [];
    $chaves = array_keys($antes + $depois);
    $mostrar = fn ($valor) => match (true) {
        $valor === null || $valor === '' => '—',
        is_bool($valor) => $valor ? 'Sim' : 'Não',
        default => (string) $valor,
    };
@endphp

<dl class="cartao mb-4 grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-4">
    <div><dt class="text-slate-500">Data</dt><dd class="font-medium">{{ $registro->created_at->format('d/m/Y H:i:s') }}</dd></div>
    <div><dt class="text-slate-500">Usuário</dt><dd class="font-medium">{{ $registro->user?->name ?? '—' }}</dd></div>
    <div><dt class="text-slate-500">Ação</dt><dd class="font-medium">{{ \App\Models\AuditLog::ACOES[$registro->action] ?? $registro->action }}</dd></div>
    <div><dt class="text-slate-500">IP</dt><dd class="font-medium">{{ $registro->ip_address }}</dd></div>
    <div class="sm:col-span-2 lg:col-span-4"><dt class="text-slate-500">Registro</dt><dd class="font-medium">{{ $registro->description }}</dd></div>
</dl>

@if ($chaves)
    <div class="tabela-box">
        <table class="tabela">
            <thead><tr><th>Campo</th><th>Antes</th><th>Depois</th></tr></thead>
            <tbody>
                @foreach ($chaves as $chave)
                    <tr>
                        <td>{{ $nomes[$chave] ?? $chave }}</td>
                        <td>{{ $mostrar($antes[$chave] ?? null) }}</td>
                        <td>{{ $mostrar($depois[$chave] ?? null) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
