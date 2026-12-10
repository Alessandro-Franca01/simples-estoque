<?php

namespace App\Http\Controllers\Cadastros;

use App\Models\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class DepartmentController extends CadastroController
{
    protected string $model = Department::class;

    protected string $rota = 'setores';

    protected string $titulo = 'Setores';

    protected string $singular = 'setor';

    protected array $dependencias = ['recipients', 'movements'];

    protected function campos(): array
    {
        return [
            'name' => ['label' => 'Nome', 'required' => true],
            'acronym' => ['label' => 'Sigla', 'required' => true],
        ];
    }

    protected function regras(Model $registro): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('departments')->ignore($registro)],
            'acronym' => ['required', 'string', 'max:20', Rule::unique('departments')->ignore($registro)],
        ];
    }
}
