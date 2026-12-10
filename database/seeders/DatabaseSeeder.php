<?php

namespace Database\Seeders;

use App\Enums\Perfil;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /** Cria o administrador inicial. A senha precisa ser trocada no primeiro acesso. */
    public function run(): void
    {
        User::firstOrCreate(['email' => config('estoque.admin.email')], [
            'name' => 'Administrador',
            'password' => config('estoque.admin.password'),
            'role' => Perfil::Admin,
            'must_change_password' => true,
        ]);
    }
}
