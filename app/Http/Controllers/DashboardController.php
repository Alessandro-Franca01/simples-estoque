<?php

namespace App\Http\Controllers;

use App\Enums\TipoMovimentacao;
use App\Models\Product;
use App\Models\StockMovement;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $inicio = now()->subDays(6)->startOfDay();

        $daSemana = StockMovement::where('created_at', '>=', $inicio)->get(['type', 'created_at']);
        $porDia = $daSemana->groupBy(fn (StockMovement $m) => $m->created_at->toDateString());

        // Os 7 dias aparecem mesmo sem movimentação.
        $dias = collect(range(0, 6))->map(function (int $i) use ($inicio, $porDia) {
            $data = $inicio->copy()->addDays($i);
            $doDia = $porDia->get($data->toDateString(), collect());

            return [
                'data' => $data,
                'entradas' => $doDia->where('type', TipoMovimentacao::Entrada)->count(),
                'saidas' => $doDia->where('type', TipoMovimentacao::Saida)->count(),
                'ajustes' => $doDia->where('type', TipoMovimentacao::Ajuste)->count(),
            ];
        });

        return view('painel', [
            'totalProdutos' => Product::ativos()->count(),
            'entradasSemana' => $dias->sum('entradas'),
            'saidasSemana' => $dias->sum('saidas'),
            'dias' => $dias,
            'totalBaixo' => Product::ativos()->comEstoqueBaixo()->count(),
            'baixos' => Product::ativos()->comEstoqueBaixo()->orderBy('name')->limit(10)->get(),
            'ultimas' => StockMovement::with('product', 'user')->latest('id')->limit(8)->get(),
        ]);
    }
}
