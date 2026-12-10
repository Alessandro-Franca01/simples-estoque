<?php

namespace Database\Seeders;

use App\Enums\TipoRetirante;
use App\Models\Category;
use App\Models\Department;
use App\Models\Product;
use App\Models\Recipient;
use App\Models\User;
use App\Services\EstoqueService;
use Illuminate\Database\Seeder;

/** Dados fictícios, só para experimentar: php artisan db:seed --class=ExemploSeeder */
class ExemploSeeder extends Seeder
{
    public function run(EstoqueService $estoque): void
    {
        $this->call(DatabaseSeeder::class);
        $admin = User::where('role', 'admin')->firstOrFail();

        $setor = Department::firstOrCreate(['acronym' => 'ADM'], ['name' => 'Administração']);
        Department::firstOrCreate(['acronym' => 'SEG'], ['name' => 'Segurança']);
        Recipient::firstOrCreate(['name' => 'Pessoa de Exemplo'], ['type' => TipoRetirante::Servidor, 'department_id' => $setor->id]);

        $produtos = [
            ['MAT-001', 'Papel A4', 'Material de escritório', 'resma', 28.90, 10, 40],
            ['MAT-002', 'Caneta azul', 'Material de escritório', 'caixa', 35.00, 5, 3],
            ['LIM-001', 'Água sanitária 1L', 'Limpeza', 'unidade', 4.50, 12, 30],
        ];

        foreach ($produtos as [$codigo, $nome, $categoria, $unidade, $valor, $minimo, $inicial]) {
            $produto = Product::firstOrCreate(['code' => $codigo], [
                'name' => $nome,
                'category_id' => Category::firstOrCreate(['name' => $categoria])->id,
                'unit' => $unidade,
                'unit_price' => $valor,
                'min_stock' => $minimo,
            ]);

            if ($produto->wasRecentlyCreated) {
                $estoque->entrada($produto, $inicial, $admin, ['origin' => 'Estoque inicial']);
            }
        }
    }
}
