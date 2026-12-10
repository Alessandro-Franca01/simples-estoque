<?php

namespace App\Services;

use App\Enums\StatusInventario;
use App\Exceptions\EstoqueException;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class InventarioService
{
    public function __construct(private EstoqueService $estoque) {}

    public function abrir(string $descricao, User $user): Inventory
    {
        return DB::transaction(function () use ($descricao, $user) {
            if (Inventory::where('status', StatusInventario::Aberto)->exists()) {
                throw new EstoqueException('Já existe um inventário aberto. Finalize ou cancele antes de abrir outro.');
            }

            $produtos = Product::ativos()->get(['id', 'stock']);

            if ($produtos->isEmpty()) {
                throw new EstoqueException('Cadastre produtos antes de abrir um inventário.');
            }

            $inventario = Inventory::create(['description' => $descricao, 'opened_by' => $user->id]);

            // Inserção em lote: a auditoria registra apenas a abertura e as contagens.
            $agora = now();
            foreach ($produtos->chunk(100) as $lote) {
                $inventario->items()->insert($lote->map(fn (Product $p) => [
                    'inventory_id' => $inventario->id,
                    'product_id' => $p->id,
                    'system_stock' => $p->stock,
                    'created_at' => $agora,
                    'updated_at' => $agora,
                ])->values()->all());
            }

            return $inventario;
        });
    }

    /**
     * @param  array<int, int|string|null>  $contagens  id do item => quantidade contada
     */
    public function lancarContagens(Inventory $inventario, array $contagens): void
    {
        DB::transaction(function () use ($inventario, $contagens) {
            $this->exigirAberto($inventario->refresh());

            $itens = $inventario->items()->with('product')->whereIn('id', array_keys($contagens))->get();

            foreach ($itens as $item) {
                $valor = $contagens[$item->id];
                $valor = $valor === null || $valor === '' ? null : (int) $valor;

                if ($valor === $item->counted_quantity) {
                    continue;
                }

                // Guarda o saldo do sistema no momento da contagem.
                $item->update(['counted_quantity' => $valor, 'system_stock' => $item->product->stock]);
            }
        });
    }

    /** Aplica as diferenças sobre o saldo atual. Itens não contados não mudam. */
    public function finalizar(Inventory $inventario, User $user): int
    {
        return DB::transaction(function () use ($inventario, $user) {
            $this->exigirAberto($inventario->refresh());

            $ajustes = 0;

            foreach ($inventario->items()->with('product')->whereNotNull('counted_quantity')->get() as $item) {
                if ($item->diferenca() === 0) {
                    continue;
                }

                $this->estoque->ajuste($item->product, $item->product->stock + $item->diferenca(), $user, [
                    'reason' => "Inventário #{$inventario->id}: {$inventario->description}",
                    'inventory_id' => $inventario->id,
                ]);
                $ajustes++;
            }

            $inventario->update(['status' => StatusInventario::Finalizado, 'closed_by' => $user->id, 'closed_at' => now()]);

            return $ajustes;
        });
    }

    public function cancelar(Inventory $inventario, User $user): void
    {
        DB::transaction(function () use ($inventario, $user) {
            $this->exigirAberto($inventario->refresh());
            $inventario->update(['status' => StatusInventario::Cancelado, 'closed_by' => $user->id, 'closed_at' => now()]);
        });
    }

    private function exigirAberto(Inventory $inventario): void
    {
        if (! $inventario->aberto()) {
            throw new EstoqueException('Este inventário já foi encerrado.');
        }
    }
}
