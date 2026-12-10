<?php

namespace Tests;

use App\Enums\Perfil;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\EstoqueService;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    protected function admin(): User
    {
        return User::factory()->create(['role' => Perfil::Admin]);
    }

    protected function operador(): User
    {
        return User::factory()->create();
    }

    protected function produto(int $saldo = 0, array $dados = []): Product
    {
        $produto = Product::create([
            'code' => 'P-'.fake()->unique()->numberBetween(1, 99999),
            'name' => 'Produto de teste',
            'category_id' => Category::firstOrCreate(['name' => 'Geral'])->id,
            'unit' => 'unidade',
            'unit_price' => 10,
            'min_stock' => 0,
            ...$dados,
        ]);

        if ($saldo > 0) {
            app(EstoqueService::class)->entrada($produto, $saldo, $this->admin(), ['origin' => 'Teste']);
        }

        return $produto->refresh();
    }
}
