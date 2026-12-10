<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Department;
use App\Models\Product;
use App\Models\Recipient;
use App\Models\StockMovement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EstoqueTest extends TestCase
{
    use RefreshDatabase;

    public function test_produto_com_estoque_inicial_gera_entrada(): void
    {
        $categoria = Category::create(['name' => 'Limpeza']);

        $this->actingAs($this->operador())->post('/produtos', [
            'code' => 'A1', 'name' => 'Sabão', 'category_id' => $categoria->id, 'unit' => 'caixa',
            'unit_price' => '1.234,50', 'min_stock' => 2, 'estoque_inicial' => 7,
        ])->assertSessionHasNoErrors();

        $produto = Product::where('code', 'A1')->firstOrFail();
        $this->assertSame(7, $produto->stock);
        $this->assertSame('1234.50', $produto->unit_price);
        $this->assertNull($produto->supplier_id);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $produto->id, 'origin' => 'Estoque inicial']);
    }

    public function test_entrada_e_saida_atualizam_o_saldo(): void
    {
        $produto = $this->produto(10);
        $setor = Department::create(['name' => 'Administração', 'acronym' => 'ADM']);
        $pessoa = Recipient::create(['name' => 'Fulano', 'type' => 'GUARDA']);
        $operador = $this->operador();

        $this->actingAs($operador)->post('/movimentacoes/entrada', [
            'product_id' => $produto->id, 'quantidade' => 5, 'origin' => 'Compra',
        ])->assertSessionHasNoErrors();

        $this->actingAs($operador)->post('/movimentacoes/saida', [
            'product_id' => $produto->id, 'quantidade' => 4, 'department_id' => $setor->id, 'recipient_id' => $pessoa->id,
        ])->assertSessionHasNoErrors();

        $this->assertSame(11, $produto->refresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'type' => 'saida', 'quantity' => 4, 'stock_before' => 15, 'stock_after' => 11,
            'recipient_id' => $pessoa->id, 'user_id' => $operador->id,
        ]);
    }

    public function test_quem_retira_e_opcional(): void
    {
        $produto = $this->produto(3);
        $setor = Department::create(['name' => 'Administração', 'acronym' => 'ADM']);

        $this->actingAs($this->operador())->post('/movimentacoes/saida', [
            'product_id' => $produto->id, 'quantidade' => 1, 'department_id' => $setor->id,
        ])->assertSessionHasNoErrors();

        $this->assertSame(2, $produto->refresh()->stock);
    }

    public function test_saldo_nunca_fica_negativo(): void
    {
        $produto = $this->produto(3);
        $setor = Department::create(['name' => 'Administração', 'acronym' => 'ADM']);

        $this->actingAs($this->operador())->post('/movimentacoes/saida', [
            'product_id' => $produto->id, 'quantidade' => 4, 'department_id' => $setor->id,
        ])->assertSessionHas('erro');

        $this->assertSame(3, $produto->refresh()->stock);
        $this->assertSame(1, StockMovement::count());
    }

    public function test_ajuste_define_o_saldo_e_exige_motivo(): void
    {
        $produto = $this->produto(10);
        $this->actingAs($this->operador());

        $this->post('/movimentacoes/ajuste', ['product_id' => $produto->id, 'quantidade' => 6])->assertSessionHasErrors('reason');
        $this->post('/movimentacoes/ajuste', ['product_id' => $produto->id, 'quantidade' => 6, 'reason' => 'Avaria'])->assertSessionHasNoErrors();

        $this->assertSame(6, $produto->refresh()->stock);
    }

    public function test_produto_com_historico_e_desativado_em_vez_de_excluido(): void
    {
        $comHistorico = $this->produto(1);
        $semHistorico = $this->produto();
        $this->actingAs($this->admin());

        $this->delete("/produtos/{$comHistorico->id}");
        $this->delete("/produtos/{$semHistorico->id}");

        $this->assertFalse($comHistorico->refresh()->active);
        $this->assertModelMissing($semHistorico);
    }

    public function test_alteracao_e_auditada_com_antes_e_depois(): void
    {
        $this->actingAs($this->admin());
        $categoria = Category::create(['name' => 'Antiga']);

        $this->put("/categorias/{$categoria->id}", ['name' => 'Nova'])->assertSessionHasNoErrors();

        $log = AuditLog::where('action', 'alterou')->where('subject_type', 'Category')->firstOrFail();
        $this->assertSame('Antiga', $log->old_values['name']);
        $this->assertSame('Nova', $log->new_values['name']);
    }

    public function test_senha_nao_aparece_na_auditoria(): void
    {
        $this->actingAs($this->admin())->post('/usuarios', [
            'name' => 'Novo', 'email' => 'novo@exemplo.test', 'role' => 'operador', 'active' => 1, 'password' => 'segredo-123',
        ])->assertSessionHasNoErrors();

        $log = AuditLog::where('action', 'criou')->where('description', 'Usuário: Novo')->firstOrFail();
        $this->assertSame('********', $log->new_values['password']);
    }
}
