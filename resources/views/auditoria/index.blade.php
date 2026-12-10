@extends('layouts.app')

@section('titulo', 'Auditoria')

@section('conteudo')
<form method="GET" class="cartao mb-4 grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-5">
    <x-campo nome="usuario" label="Usuário" :valor="request('usuario')" :opcoes="$usuarios" vazio="Todos" />
    <x-campo nome="acao" label="Ação" :valor="request('acao')" :opcoes="\App\Models\AuditLog::ACOES" vazio="Todas" />
    <x-campo nome="de" label="De" tipo="date" :valor="request('de')" />
    <x-campo nome="ate" label="Até" tipo="date" :valor="request('ate')" />
    <div class="flex gap-2">
        <button class="btn">Filtrar</button>
        <a href="{{ route('auditoria.index') }}" class="btn">Limpar</a>
    </div>
</form>

<div class="tabela-box">
    <table class="tabela">
        <thead><tr><th>Data</th><th>Usuário</th><th>Ação</th><th>Registro</th><th>IP</th><th></th></tr></thead>
        <tbody>
            @forelse ($registros as $registro)
                <tr>
                    <td class="whitespace-nowrap">{{ $registro->created_at->format('d/m/Y H:i:s') }}</td>
                    <td>{{ $registro->user?->name ?? '—' }}</td>
                    <td>{{ \App\Models\AuditLog::ACOES[$registro->action] ?? $registro->action }}</td>
                    <td>{{ $registro->description }}</td>
                    <td>{{ $registro->ip_address }}</td>
                    <td class="text-right"><a class="link" href="{{ route('auditoria.show', $registro) }}">Detalhes</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-slate-500">Nenhum registro encontrado.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $registros->links() }}
@endsection
