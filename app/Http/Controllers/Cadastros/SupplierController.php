<?php

namespace App\Http\Controllers\Cadastros;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Model;

class SupplierController extends CadastroController
{
    protected string $model = Supplier::class;

    protected string $rota = 'fornecedores';

    protected string $titulo = 'Fornecedores';

    protected string $singular = 'fornecedor';

    protected array $dependencias = ['products'];

    protected function campos(): array
    {
        return [
            'name' => ['label' => 'Nome', 'required' => true],
            'document' => ['label' => 'CNPJ/CPF'],
            'phone' => ['label' => 'Telefone'],
            'email' => ['label' => 'E-mail', 'type' => 'email'],
        ];
    }

    protected function regras(Model $registro): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'document' => ['nullable', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
        ];
    }
}
