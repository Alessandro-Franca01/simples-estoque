<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Inventory;
use Database\Seeders\ExemploSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Abre todas as telas com dados, para pegar erros de renderização. */
class TelasTest extends TestCase
{
    use RefreshDatabase;

    public function test_todas_as_telas_abrem(): void
    {
        $this->seed(ExemploSeeder::class);
        $admin = $this->admin();
        $this->actingAs($admin);
        $this->post('/fornecedores', ['name' => 'Fornecedor'])->assertSessionHasNoErrors();
        $this->post('/inventarios', ['description' => 'Teste']);
        $inventario = Inventory::firstOrFail();

        $urls = ['/', '/senha', '/produtos', '/produtos/create', '/produtos/1', '/produtos/1/edit',
            '/movimentacoes', '/movimentacoes/entrada', '/movimentacoes/saida', '/movimentacoes/ajuste',
            '/relatorios/posicao', '/relatorios/movimentacoes', '/usuarios', '/usuarios/create', "/usuarios/{$admin->id}/edit",
            '/auditoria', '/auditoria/'.AuditLog::max('id'), '/inventarios', "/inventarios/{$inventario->id}",
        ];

        foreach (['categorias', 'fornecedores', 'setores', 'retirantes'] as $cadastro) {
            array_push($urls, "/{$cadastro}", "/{$cadastro}/create", "/{$cadastro}/1/edit");
        }

        foreach ($urls as $url) {
            $this->assertSame(200, $this->get($url)->getStatusCode(), "Falha em {$url}");
        }
    }

    public function test_painel_mostra_a_semana_sem_valor_em_dinheiro(): void
    {
        $this->seed(ExemploSeeder::class);

        $this->actingAs($this->operador())->get('/')
            ->assertOk()
            ->assertSee('Movimentações da semana')
            ->assertViewHas('entradasSemana', 3)
            ->assertViewHas('saidasSemana', 0)
            ->assertDontSee('R$');
    }

    public function test_relatorios_exportam_csv(): void
    {
        $this->seed(ExemploSeeder::class);
        $this->actingAs($this->operador());

        $posicao = $this->get('/relatorios/posicao?formato=csv')->assertOk()->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $posicao);
        $this->assertStringContainsString('Papel A4', $posicao);

        $movimentacoes = $this->get('/relatorios/movimentacoes?formato=csv')->assertOk()->streamedContent();
        $this->assertStringContainsString('Estoque inicial', $movimentacoes);
    }
}
