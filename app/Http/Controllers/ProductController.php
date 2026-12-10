<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Services\EstoqueService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $produtos = Product::with('category')
            ->filtrar($request->query())
            ->when(! $request->boolean('inativos'), fn ($q) => $q->ativos())
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('produtos.index', ['produtos' => $produtos, ...$this->opcoes()]);
    }

    public function create()
    {
        return view('produtos.form', ['produto' => new Product, ...$this->opcoes()]);
    }

    public function store(Request $request, EstoqueService $estoque)
    {
        $dados = $this->validar($request, new Product);
        $inicial = (int) ($dados['estoque_inicial'] ?? 0);
        unset($dados['estoque_inicial']);

        $produto = DB::transaction(function () use ($dados, $inicial, $estoque, $request) {
            $produto = Product::create($dados);

            if ($inicial > 0) {
                $estoque->entrada($produto, $inicial, $request->user(), ['origin' => 'Estoque inicial']);
            }

            return $produto;
        });

        return redirect()->route('produtos.show', $produto)->with('sucesso', 'Produto cadastrado.');
    }

    public function show(Product $produto)
    {
        return view('produtos.show', [
            'produto' => $produto->load('category', 'supplier'),
            'movimentacoes' => $produto->movements()->with('user', 'department', 'recipient', 'product')->latest('id')->paginate(15),
        ]);
    }

    public function edit(Product $produto)
    {
        return view('produtos.form', ['produto' => $produto, ...$this->opcoes()]);
    }

    public function update(Request $request, Product $produto)
    {
        $produto->update($this->validar($request, $produto));

        return redirect()->route('produtos.show', $produto)->with('sucesso', 'Produto atualizado.');
    }

    public function destroy(Product $produto)
    {
        if ($produto->movements()->exists() || $produto->inventoryItems()->exists()) {
            $produto->update(['active' => false]);

            return redirect()->route('produtos.index')->with('sucesso', 'O produto tem histórico, por isso foi desativado em vez de excluído.');
        }

        $produto->delete();

        return redirect()->route('produtos.index')->with('sucesso', 'Produto excluído.');
    }

    private function validar(Request $request, Product $produto): array
    {
        // Aceita valor no formato brasileiro (1.234,56).
        $valor = (string) $request->input('unit_price');
        if (str_contains($valor, ',')) {
            $request->merge(['unit_price' => str_replace(',', '.', str_replace('.', '', $valor))]);
        }

        $regras = [
            'code' => ['required', 'string', 'max:50', Rule::unique('products')->ignore($produto)],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'unit' => ['required', 'string', 'max:20'],
            'unit_price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'min_stock' => ['required', 'integer', 'min:0', 'max:1000000000'],
        ];

        if ($produto->exists) {
            $request->merge(['active' => $request->boolean('active')]);
            $regras['active'] = ['boolean'];
        } else {
            $regras['estoque_inicial'] = ['nullable', 'integer', 'min:0', 'max:1000000000'];
        }

        return $request->validate($regras);
    }

    private function opcoes(): array
    {
        return [
            'categorias' => Category::orderBy('name')->pluck('name', 'id'),
            'fornecedores' => Supplier::orderBy('name')->pluck('name', 'id'),
        ];
    }
}
