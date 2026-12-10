<?php

namespace App\Http\Controllers\Cadastros;

use App\Enums\TipoRetirante;
use App\Models\Department;
use App\Models\Recipient;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class RecipientController extends CadastroController
{
    protected string $model = Recipient::class;

    protected string $rota = 'retirantes';

    protected string $titulo = 'Pessoas que retiram';

    protected string $singular = 'pessoa';

    protected array $dependencias = ['movements'];

    protected function relacoes(): array
    {
        return ['department'];
    }

    protected function campos(): array
    {
        return [
            'name' => ['label' => 'Nome', 'required' => true],
            'type' => [
                'label' => 'Tipo',
                'type' => 'select',
                'required' => true,
                'options' => collect(TipoRetirante::cases())->mapWithKeys(fn ($t) => [$t->value => $t->label()])->all(),
            ],
            'department_id' => [
                'label' => 'Setor',
                'type' => 'select',
                'options' => Department::orderBy('name')->get()->mapWithKeys(fn ($d) => [$d->id => "{$d->acronym} - {$d->name}"])->all(),
            ],
        ];
    }

    protected function regras(Model $registro): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::enum(TipoRetirante::class)],
            'department_id' => ['nullable', 'exists:departments,id'],
        ];
    }
}
