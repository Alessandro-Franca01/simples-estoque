<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Support\Csv;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function posicao(Request $request)
    {
        $consulta = Product::with('category')->ativos()
            ->filtrar($request->only('categoria', 'baixo'))
            ->orderBy('name');

        if ($request->query('formato') === 'csv') {
            return Csv::download(
                'posicao-estoque-'.now()->format('Y-m-d').'.csv',
                ['Código', 'Produto', 'Categoria', 'Unidade', 'Saldo', 'Estoque mínimo', 'Valor unitário', 'Valor estimado'],
                $consulta->get()->map(fn (Product $p) => [
                    $p->code, $p->name, $p->category->name, $p->unit, $p->stock, $p->min_stock,
                    number_format((float) $p->unit_price, 2, ',', ''),
                    number_format($p->stock * $p->unit_price, 2, ',', ''),
                ]),
            );
        }

        $produtos = $consulta->get();

        return view('relatorios.posicao', [
            'produtos' => $produtos,
            'total' => $produtos->sum(fn (Product $p) => $p->stock * $p->unit_price),
            'categorias' => Category::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function movimentacoes(Request $request)
    {
        $filtros = $request->validate(MovementController::regrasFiltro());
        $filtros['de'] ??= now()->startOfMonth()->toDateString();
        $filtros['ate'] ??= now()->toDateString();

        $consulta = StockMovement::with('product', 'user', 'department', 'recipient')->filtrar($filtros)->latest('id');

        if ($request->query('formato') === 'csv') {
            return Csv::download(
                "movimentacoes-{$filtros['de']}-a-{$filtros['ate']}.csv",
                ['Data', 'Tipo', 'Código', 'Produto', 'Quantidade', 'Saldo anterior', 'Saldo posterior', 'Origem', 'Setor de destino', 'Quem retirou', 'Observação', 'Registrado por'],
                $consulta->get()->map(fn (StockMovement $m) => [
                    $m->created_at->format('d/m/Y H:i'), $m->type->label(), $m->product->code, $m->product->name,
                    $m->variacao(), $m->stock_before, $m->stock_after, $m->origin,
                    $m->department?->acronym, $m->recipient?->name, $m->reason, $m->user->name,
                ]),
            );
        }

        $totais = StockMovement::filtrar($filtros)->selectRaw('type, SUM(quantity) as total')->groupBy('type')->toBase()->pluck('total', 'type');

        return view('relatorios.movimentacoes', [
            'movimentacoes' => $consulta->paginate(50)->withQueryString(),
            'totais' => $totais,
            'filtros' => $filtros,
            ...MovementController::opcoesFiltro(),
        ]);
    }
}
