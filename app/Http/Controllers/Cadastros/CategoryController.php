<?php

namespace App\Http\Controllers\Cadastros;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class CategoryController extends CadastroController
{
    protected string $model = Category::class;

    protected string $rota = 'categorias';

    protected string $titulo = 'Categorias';

    protected string $singular = 'categoria';

    protected array $dependencias = ['products'];

    protected function campos(): array
    {
        return ['name' => ['label' => 'Nome', 'required' => true]];
    }

    protected function regras(Model $registro): array
    {
        return ['name' => ['required', 'string', 'max:255', Rule::unique('categories')->ignore($registro)]];
    }
}
