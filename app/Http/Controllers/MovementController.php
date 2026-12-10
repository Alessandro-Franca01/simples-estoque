<?php

namespace App\Http\Controllers;

use App\Enums\TipoMovimentacao;
use App\Models\Department;
use App\Models\Product;
use App\Models\Recipient;
use App\Models\StockMovement;
use App\Services\EstoqueService;
use Illuminate\Http\Request;

class MovementController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->validate(self::regrasFiltro());

        return view('movimentacoes.index', [
            'movimentacoes' => StockMovement::with('product', 'user', 'department', 'recipient')
                ->filtrar($filtros)->latest('id')->paginate(20)->withQueryString(),
            ...self::opcoesFiltro(),
        ]);
    }

    public function create(Request $request, string $tipo)
    {
        return view('movimentacoes.form', [
            'tipo' => TipoMovimentacao::from($tipo),
            'produtos' => Product::ativos()->orderBy('name')->get(),
            'setores' => Department::orderBy('name')->get(),
            'retirantes' => Recipient::with('department')->orderBy('name')->get(),
            'produtoSelecionado' => $request->query('produto'),
        ]);
    }

    public function store(Request $request, EstoqueService $estoque, string $tipo)
    {
        $tipo = TipoMovimentacao::from($tipo);

        $regras = ['product_id' => ['required', 'exists:products,id,active,1']];
        $regras += match ($tipo) {
            TipoMovimentacao::Entrada => [
                'quantidade' => ['required', 'integer', 'min:1', 'max:1000000000'],
                'origin' => ['required', 'string', 'max:255'],
                'reason' => ['nullable', 'string', 'max:500'],
            ],
            TipoMovimentacao::Saida => [
                'quantidade' => ['required', 'integer', 'min:1', 'max:1000000000'],
                'department_id' => ['required', 'exists:departments,id'],
                'recipient_id' => ['nullable', 'exists:recipients,id'],
                'reason' => ['nullable', 'string', 'max:500'],
            ],
            TipoMovimentacao::Ajuste => [
                'quantidade' => ['required', 'integer', 'min:0', 'max:1000000000'],
                'reason' => ['required', 'string', 'max:500'],
            ],
        };

        $dados = $request->validate($regras, [], ['quantidade' => $tipo === TipoMovimentacao::Ajuste ? 'novo saldo' : 'quantidade']);

        $produto = Product::findOrFail($dados['product_id']);
        $quantidade = (int) $dados['quantidade'];
        unset($dados['product_id'], $dados['quantidade']);

        match ($tipo) {
            TipoMovimentacao::Entrada => $estoque->entrada($produto, $quantidade, $request->user(), $dados),
            TipoMovimentacao::Saida => $estoque->saida($produto, $quantidade, $request->user(), $dados),
            TipoMovimentacao::Ajuste => $estoque->ajuste($produto, $quantidade, $request->user(), $dados),
        };

        return redirect()->route('movimentacoes.index')
            ->with('sucesso', "{$tipo->label()} registrada. Saldo de \"{$produto->name}\": {$produto->stock}.");
    }

    public static function regrasFiltro(): array
    {
        return [
            'de' => ['nullable', 'date'],
            'ate' => ['nullable', 'date'],
            'tipo' => ['nullable', 'in:entrada,saida,ajuste'],
            'produto' => ['nullable', 'integer'],
            'setor' => ['nullable', 'integer'],
            'retirante' => ['nullable', 'integer'],
        ];
    }

    public static function opcoesFiltro(): array
    {
        return [
            'produtos' => Product::orderBy('name')->pluck('name', 'id'),
            'setores' => Department::orderBy('name')->pluck('name', 'id'),
            'retirantes' => Recipient::orderBy('name')->pluck('name', 'id'),
        ];
    }
}
