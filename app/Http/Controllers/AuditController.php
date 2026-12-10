<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'usuario' => ['nullable', 'integer'],
            'acao' => ['nullable', 'string'],
            'de' => ['nullable', 'date'],
            'ate' => ['nullable', 'date'],
        ]);

        $registros = AuditLog::with('user')
            ->when($filtros['usuario'] ?? null, fn ($q, $id) => $q->where('user_id', $id))
            ->when($filtros['acao'] ?? null, fn ($q, $acao) => $q->where('action', $acao))
            ->when($filtros['de'] ?? null, fn ($q, $de) => $q->where('created_at', '>=', Carbon::parse($de)->startOfDay()))
            ->when($filtros['ate'] ?? null, fn ($q, $ate) => $q->where('created_at', '<=', Carbon::parse($ate)->endOfDay()))
            ->latest('id')
            ->paginate(30)
            ->withQueryString();

        return view('auditoria.index', [
            'registros' => $registros,
            'usuarios' => User::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function show(AuditLog $registro)
    {
        return view('auditoria.show', compact('registro'));
    }
}
