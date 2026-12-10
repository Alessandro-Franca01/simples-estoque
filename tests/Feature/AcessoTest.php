<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcessoTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitante_vai_para_o_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk();
    }

    public function test_login_e_logout_sao_auditados(): void
    {
        $user = $this->operador();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->assertDatabaseHas('audit_logs', ['action' => 'login', 'user_id' => $user->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'logout', 'user_id' => $user->id]);
    }

    public function test_senha_errada_e_usuario_desativado_nao_entram(): void
    {
        $user = $this->operador();
        $this->post('/login', ['email' => $user->email, 'password' => 'errada'])->assertSessionHasErrors('email');

        $inativo = User::factory()->create(['active' => false]);
        $this->post('/login', ['email' => $inativo->email, 'password' => 'password'])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertSame(2, AuditLog::where('action', 'login_falhou')->count());
    }

    public function test_senha_provisoria_precisa_ser_trocada(): void
    {
        $user = User::factory()->create(['must_change_password' => true]);

        $this->actingAs($user)->get('/')->assertRedirect('/senha');

        $this->actingAs($user)->put('/senha', [
            'senha_atual' => 'password',
            'password' => 'nova-senha-123',
            'password_confirmation' => 'nova-senha-123',
        ])->assertRedirect('/');

        $this->assertFalse($user->refresh()->must_change_password);
    }

    public function test_operador_nao_acessa_area_do_administrador(): void
    {
        $produto = $this->produto();
        $this->actingAs($this->operador());

        $this->get('/usuarios')->assertForbidden();
        $this->get('/auditoria')->assertForbidden();
        $this->post('/inventarios', ['description' => 'x'])->assertForbidden();
        $this->delete("/produtos/{$produto->id}")->assertForbidden();
        $this->delete("/categorias/{$produto->category_id}")->assertForbidden();
    }

    public function test_administrador_nao_rebaixa_a_si_mesmo(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put("/usuarios/{$admin->id}", [
            'name' => $admin->name, 'email' => $admin->email, 'role' => 'operador', 'active' => 1,
        ])->assertSessionHas('erro');

        $this->assertTrue($admin->refresh()->isAdmin());
    }
}
