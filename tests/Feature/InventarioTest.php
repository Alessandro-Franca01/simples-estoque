<?php

namespace Tests\Feature;

use App\Enums\StatusInventario;
use App\Models\Inventory;
use App\Services\EstoqueService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventarioTest extends TestCase
{
    use RefreshDatabase;

    public function test_finalizar_ajusta_somente_os_itens_contados(): void
    {
        $contado = $this->produto(10);
        $naoContado = $this->produto(5);
        $admin = $this->admin();

        $this->actingAs($admin)->post('/inventarios', ['description' => 'Inicial'])->assertSessionHasNoErrors();
        $inventario = Inventory::firstOrFail();
        $item = $inventario->items()->where('product_id', $contado->id)->firstOrFail();

        $this->actingAs($this->operador())->put("/inventarios/{$inventario->id}/contagens", [
            'contagens' => [$item->id => 8],
        ])->assertSessionHasNoErrors();

        $this->assertSame(10, $contado->refresh()->stock);

        $this->actingAs($admin)->post("/inventarios/{$inventario->id}/finalizar");

        $this->assertSame(8, $contado->refresh()->stock);
        $this->assertSame(5, $naoContado->refresh()->stock);
        $this->assertSame(StatusInventario::Finalizado, $inventario->refresh()->status);
    }

    public function test_movimentacao_depois_da_contagem_e_preservada(): void
    {
        $produto = $this->produto(10);
        $admin = $this->admin();

        $this->actingAs($admin)->post('/inventarios', ['description' => 'Teste']);
        $inventario = Inventory::firstOrFail();
        $item = $inventario->items()->firstOrFail();
        $this->put("/inventarios/{$inventario->id}/contagens", ['contagens' => [$item->id => 9]]);

        app(EstoqueService::class)->entrada($produto, 5, $admin, ['origin' => 'Compra']);
        $this->post("/inventarios/{$inventario->id}/finalizar");

        // 15 no sistema, com 1 unidade faltando na contagem.
        $this->assertSame(14, $produto->refresh()->stock);
    }

    public function test_so_um_inventario_aberto_e_cancelar_nao_altera_saldo(): void
    {
        $produto = $this->produto(4);
        $this->actingAs($this->admin());

        $this->post('/inventarios', ['description' => 'Um']);
        $this->post('/inventarios', ['description' => 'Dois'])->assertSessionHas('erro');
        $this->assertSame(1, Inventory::count());

        $inventario = Inventory::firstOrFail();
        $this->post("/inventarios/{$inventario->id}/cancelar");
        $this->post("/inventarios/{$inventario->id}/finalizar")->assertSessionHas('erro');

        $this->assertSame(4, $produto->refresh()->stock);
    }
}
