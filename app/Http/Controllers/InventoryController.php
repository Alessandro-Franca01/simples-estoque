<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Services\InventarioService;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function __construct(private InventarioService $service) {}

    public function index()
    {
        return view('inventarios.index', [
            'inventarios' => Inventory::with('openedBy')
                ->withCount(['items', 'items as contados_count' => fn ($q) => $q->whereNotNull('counted_quantity')])
                ->latest('id')->paginate(20),
        ]);
    }

    public function store(Request $request)
    {
        $dados = $request->validate(['description' => ['required', 'string', 'max:255']]);
        $inventario = $this->service->abrir($dados['description'], $request->user());

        return redirect()->route('inventarios.show', $inventario)->with('sucesso', 'Inventário aberto. Informe as quantidades contadas.');
    }

    public function show(Request $request, Inventory $inventario)
    {
        $itens = $inventario->items()
            ->with('product')
            ->join('products', 'products.id', '=', 'inventory_items.product_id')
            ->select('inventory_items.*')
            ->when($request->query('busca'), fn ($q, $busca) => $q->where(
                fn ($w) => $w->where('products.name', 'like', "%{$busca}%")->orWhere('products.code', 'like', "%{$busca}%")
            ))
            ->when($request->query('filtro') === 'pendentes', fn ($q) => $q->whereNull('counted_quantity'))
            ->when($request->query('filtro') === 'diferencas', fn ($q) => $q->whereNotNull('counted_quantity')->whereColumn('counted_quantity', '!=', 'system_stock'))
            ->orderBy('products.name')
            ->paginate(50)
            ->withQueryString();

        return view('inventarios.show', [
            'inventario' => $inventario->load('openedBy', 'closedBy'),
            'itens' => $itens,
            'total' => $inventario->items()->count(),
            'contados' => $inventario->items()->whereNotNull('counted_quantity')->count(),
            'diferencas' => $inventario->items()->whereNotNull('counted_quantity')->whereColumn('counted_quantity', '!=', 'system_stock')->count(),
        ]);
    }

    public function contagens(Request $request, Inventory $inventario)
    {
        $dados = $request->validate([
            'contagens' => ['required', 'array'],
            'contagens.*' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
        ], [], ['contagens.*' => 'quantidade contada']);

        $this->service->lancarContagens($inventario, $dados['contagens']);

        return back()->with('sucesso', 'Contagens salvas.');
    }

    public function finalizar(Request $request, Inventory $inventario)
    {
        $ajustes = $this->service->finalizar($inventario, $request->user());

        return redirect()->route('inventarios.show', $inventario)
            ->with('sucesso', "Inventário finalizado. Produtos ajustados: {$ajustes}.");
    }

    public function cancelar(Request $request, Inventory $inventario)
    {
        $this->service->cancelar($inventario, $request->user());

        return redirect()->route('inventarios.index')->with('sucesso', 'Inventário cancelado. Nenhum saldo foi alterado.');
    }
}
