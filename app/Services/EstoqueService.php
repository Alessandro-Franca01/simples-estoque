<?php

namespace App\Services;

use App\Enums\TipoMovimentacao;
use App\Exceptions\EstoqueException;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Único ponto do sistema que altera o saldo dos produtos.
 */
class EstoqueService
{
    public function entrada(Product $product, int $quantidade, User $user, array $dados = []): StockMovement
    {
        $this->exigirPositivo($quantidade);

        return $this->movimentar($product, TipoMovimentacao::Entrada, fn (int $saldo) => $saldo + $quantidade, $user, $dados);
    }

    public function saida(Product $product, int $quantidade, User $user, array $dados = []): StockMovement
    {
        $this->exigirPositivo($quantidade);

        return $this->movimentar($product, TipoMovimentacao::Saida, fn (int $saldo) => $saldo - $quantidade, $user, $dados);
    }

    /** Define o saldo do produto para o valor informado. */
    public function ajuste(Product $product, int $novoSaldo, User $user, array $dados = []): StockMovement
    {
        return $this->movimentar($product, TipoMovimentacao::Ajuste, fn () => $novoSaldo, $user, $dados);
    }

    private function exigirPositivo(int $quantidade): void
    {
        if ($quantidade <= 0) {
            throw new EstoqueException('A quantidade deve ser maior que zero.');
        }
    }

    private function movimentar(Product $product, TipoMovimentacao $tipo, callable $calcular, User $user, array $dados): StockMovement
    {
        return DB::transaction(function () use ($product, $tipo, $calcular, $user, $dados) {
            $atual = Product::lockForUpdate()->findOrFail($product->id);
            $antes = $atual->stock;
            $depois = $calcular($antes);

            if ($depois < 0) {
                throw new EstoqueException("Saldo insuficiente de \"{$atual->name}\": há {$antes} em estoque.");
            }

            if ($depois === $antes) {
                throw new EstoqueException('O saldo informado é igual ao atual; nada a ajustar.');
            }

            $atual->update(['stock' => $depois]);
            $product->setAttribute('stock', $depois)->syncOriginalAttribute('stock');

            return StockMovement::create([
                ...$dados,
                'product_id' => $atual->id,
                'type' => $tipo,
                'quantity' => abs($depois - $antes),
                'stock_before' => $antes,
                'stock_after' => $depois,
                'user_id' => $user->id,
            ]);
        });
    }
}
