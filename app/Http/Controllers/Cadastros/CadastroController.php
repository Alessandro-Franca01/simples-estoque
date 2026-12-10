<?php

namespace App\Http\Controllers\Cadastros;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * CRUD genérico dos cadastros simples (categorias, fornecedores, setores e pessoas que retiram).
 */
abstract class CadastroController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;

    protected string $rota;

    protected string $titulo;

    protected string $singular;

    /** Relações que impedem a exclusão do registro. */
    protected array $dependencias = [];

    /** Campos do formulário: nome => [label, type, options, required]. */
    abstract protected function campos(): array;

    abstract protected function regras(Model $registro): array;

    protected function relacoes(): array
    {
        return [];
    }

    public function index(Request $request)
    {
        $registros = $this->model::query()
            ->with($this->relacoes())
            ->when($request->query('busca'), fn ($q, $busca) => $q->where('name', 'like', "%{$busca}%"))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('cadastros.index', [...$this->dadosView(), 'registros' => $registros]);
    }

    public function create()
    {
        return view('cadastros.form', [...$this->dadosView(), 'registro' => new $this->model]);
    }

    public function store(Request $request)
    {
        $this->model::create($request->validate($this->regras(new $this->model), [], $this->atributos()));

        return redirect()->route("{$this->rota}.index")->with('sucesso', 'Cadastro salvo.');
    }

    public function edit(int $id)
    {
        return view('cadastros.form', [...$this->dadosView(), 'registro' => $this->model::findOrFail($id)]);
    }

    public function update(Request $request, int $id)
    {
        $registro = $this->model::findOrFail($id);
        $registro->update($request->validate($this->regras($registro), [], $this->atributos()));

        return redirect()->route("{$this->rota}.index")->with('sucesso', 'Cadastro atualizado.');
    }

    public function destroy(int $id)
    {
        $registro = $this->model::findOrFail($id);

        foreach ($this->dependencias as $relacao) {
            if ($registro->{$relacao}()->exists()) {
                return back()->with('erro', 'Não é possível excluir: o registro está em uso.');
            }
        }

        $registro->delete();

        return redirect()->route("{$this->rota}.index")->with('sucesso', 'Cadastro excluído.');
    }

    private function atributos(): array
    {
        return array_map(fn (array $campo) => mb_strtolower($campo['label']), $this->campos());
    }

    private function dadosView(): array
    {
        return [
            'rota' => $this->rota,
            'titulo' => $this->titulo,
            'singular' => $this->singular,
            'campos' => $this->campos(),
        ];
    }
}
