<?php

namespace Database\Seeders;

use App\Enums\TipoRetirante;
use App\Models\Category;
use App\Models\Department;
use App\Models\Product;
use App\Models\Recipient;
use App\Models\Supplier;
use App\Models\User;
use App\Services\EstoqueService;
use App\Services\InventarioService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Dados fictícios para apresentar o sistema, com movimentações nas últimas duas semanas.
 *
 *     php artisan db:seed --class=DemonstracaoSeeder
 *
 * Só roda em um banco sem produtos.
 */
class DemonstracaoSeeder extends Seeder
{
    private User $admin;

    /** @var array<string, Product> */
    private array $produtos = [];

    /** @var array<string, int> */
    private array $setores = [];

    /** @var array<string, int> */
    private array $pessoas = [];

    public function __construct(private EstoqueService $estoque, private InventarioService $inventarios) {}

    public function run(): void
    {
        if (Product::exists()) {
            $this->command?->warn('O banco já tem produtos; os dados de demonstração não foram inseridos.');

            return;
        }

        $this->call(DatabaseSeeder::class);
        $this->admin = User::where('role', 'admin')->firstOrFail();
        Auth::setUser($this->admin);

        $hoje = Carbon::now();

        try {
            DB::transaction(function () use ($hoje) {
                $this->voltarPara($hoje, 15, '08:30');
                $this->criarCadastros();
                $this->criarMovimentacoes($hoje);
            });
        } finally {
            Carbon::setTestNow();
        }

        // O inventário usa o saldo atual, por isso é feito por último.
        $this->criarInventario();
    }

    private function criarCadastros(): void
    {
        $categorias = [];
        foreach (['Material de escritório', 'Limpeza', 'Copa e cozinha', 'Informática', 'Uniformes e EPI'] as $nome) {
            $categorias[] = Category::firstOrCreate(['name' => $nome])->id;
        }

        $papelaria = Supplier::create(['name' => 'Papelaria Modelo (exemplo)', 'email' => 'contato@papelaria.example'])->id;
        $distribuidora = Supplier::create(['name' => 'Distribuidora Exemplo', 'email' => 'vendas@distribuidora.example'])->id;

        foreach (['ADM' => 'Administração', 'SEG' => 'Segurança', 'RH' => 'Recursos Humanos', 'TI' => 'Tecnologia da Informação', 'SG' => 'Serviços Gerais'] as $sigla => $nome) {
            $this->setores[$sigla] = Department::firstOrCreate(['acronym' => $sigla], ['name' => $nome])->id;
        }

        foreach ([
            'ana' => ['Ana Exemplo', TipoRetirante::Servidor, 'ADM'],
            'bruno' => ['Bruno Modelo', TipoRetirante::Guarda, 'SEG'],
            'carla' => ['Carla Teste', TipoRetirante::Servidor, 'RH'],
            'diego' => ['Diego Amostra', TipoRetirante::Servidor, 'TI'],
            'elisa' => ['Elisa Fictícia', TipoRetirante::Terceirizado, 'SG'],
            'fabio' => ['Fábio Demonstração', TipoRetirante::Terceirizado, null],
        ] as $chave => [$nome, $tipo, $sigla]) {
            $this->pessoas[$chave] = Recipient::create([
                'name' => $nome,
                'type' => $tipo,
                'department_id' => $sigla ? $this->setores[$sigla] : null,
            ])->id;
        }

        // código => [nome, categoria, fornecedor, unidade, valor, mínimo, estoque inicial]
        foreach ([
            'ESC-001' => ['Papel A4', 0, $papelaria, 'resma', 28.90, 20, 80],
            'ESC-002' => ['Caneta esferográfica azul', 0, $papelaria, 'caixa', 35.00, 5, 12],
            'ESC-003' => ['Grampeador de mesa', 0, $papelaria, 'unidade', 24.50, 3, 10],
            'ESC-004' => ['Pasta suspensa', 0, null, 'unidade', 3.20, 50, 120],
            'LIM-001' => ['Água sanitária 1L', 1, $distribuidora, 'unidade', 4.50, 24, 60],
            'LIM-002' => ['Detergente 500ml', 1, $distribuidora, 'unidade', 2.80, 30, 72],
            'LIM-003' => ['Saco de lixo 100L', 1, $distribuidora, 'pacote', 22.00, 10, 25],
            'COP-001' => ['Café em pó 500g', 2, $distribuidora, 'pacote', 19.90, 15, 40],
            'COP-002' => ['Copo descartável 200ml', 2, $distribuidora, 'pacote', 7.40, 20, 50],
            'INF-001' => ['Mouse USB', 3, null, 'unidade', 32.00, 5, 15],
            'INF-002' => ['Toner para impressora', 3, null, 'unidade', 189.00, 4, 8],
            'EPI-001' => ['Lanterna recarregável', 4, null, 'unidade', 55.00, 6, 14],
            'EPI-002' => ['Colete refletivo', 4, null, 'unidade', 21.00, 10, 30],
            'EPI-003' => ['Luva de proteção', 4, $distribuidora, 'par', 6.50, 20, 45],
        ] as $codigo => [$nome, $categoria, $fornecedor, $unidade, $valor, $minimo, $inicial]) {
            $this->produtos[$codigo] = Product::create([
                'code' => $codigo,
                'name' => $nome,
                'category_id' => $categorias[$categoria],
                'supplier_id' => $fornecedor,
                'unit' => $unidade,
                'unit_price' => $valor,
                'min_stock' => $minimo,
            ]);
            $this->estoque->entrada($this->produtos[$codigo], $inicial, $this->admin, ['origin' => 'Estoque inicial']);
        }
    }

    private function criarMovimentacoes(Carbon $hoje): void
    {
        // [dias atrás, hora, produto, quantidade, setor, quem retirou, observação]
        $saidas = fn (array $linha) => $this->saida($hoje, ...$linha);
        $entradas = fn (array $linha) => $this->entrada($hoje, ...$linha);

        $saidas([12, '09:15', 'ESC-001', 15, 'ADM', 'ana']);
        $saidas([11, '14:40', 'LIM-001', 18, 'SG', 'elisa']);
        $saidas([9, '10:05', 'EPI-001', 6, 'SEG', 'bruno', 'Troca de turno']);
        $saidas([8, '16:20', 'COP-001', 12, 'RH', 'carla']);
        $saidas([6, '08:50', 'ESC-001', 20, 'RH', 'carla']);
        $saidas([6, '11:30', 'ESC-002', 8, 'ADM', 'ana']);
        $entradas([5, '09:00', 'LIM-002', 48, 'Compra (exemplo)']);
        $saidas([5, '15:10', 'LIM-002', 40, 'SG', 'elisa']);
        $saidas([4, '10:25', 'INF-001', 4, 'TI', 'diego', 'Reposição de equipamentos']);
        $saidas([4, '13:45', 'LIM-003', 18, 'SG', 'fabio']);
        $entradas([3, '08:40', 'ESC-001', 30, 'Compra (exemplo)']);
        $saidas([3, '14:00', 'EPI-002', 12, 'SEG', 'bruno']);
        $saidas([2, '09:35', 'INF-002', 5, 'TI', 'diego']);
        $saidas([2, '16:05', 'COP-002', 35, 'ADM']);
        $entradas([1, '10:15', 'EPI-003', 20, 'Doação (exemplo)']);
        $saidas([1, '11:50', 'EPI-001', 4, 'SEG', 'bruno']);
        $saidas([0, '08:20', 'COP-001', 16, 'ADM', 'ana']);
        $saidas([0, '09:05', 'ESC-004', 30, 'RH', 'carla']);

        $this->voltarPara($hoje, 0, '09:30');
        $this->estoque->ajuste($this->produtos['ESC-003'], 9, $this->admin, ['reason' => 'Item avariado']);
    }

    private function saida(Carbon $hoje, int $dias, string $hora, string $codigo, int $quantidade, string $setor, ?string $pessoa = null, ?string $observacao = null): void
    {
        $this->voltarPara($hoje, $dias, $hora);
        $this->estoque->saida($this->produtos[$codigo], $quantidade, $this->admin, [
            'department_id' => $this->setores[$setor],
            'recipient_id' => $pessoa ? $this->pessoas[$pessoa] : null,
            'reason' => $observacao,
        ]);
    }

    private function entrada(Carbon $hoje, int $dias, string $hora, string $codigo, int $quantidade, string $origem): void
    {
        $this->voltarPara($hoje, $dias, $hora);
        $this->estoque->entrada($this->produtos[$codigo], $quantidade, $this->admin, ['origin' => $origem]);
    }

    /** Faz o sistema registrar as próximas operações em uma data passada (nunca no futuro). */
    private function voltarPara(Carbon $hoje, int $dias, string $hora): void
    {
        $quando = $hoje->copy()->subDays($dias)->setTimeFromTimeString($hora);
        Carbon::setTestNow($quando->gt($hoje) ? $hoje : $quando);
    }

    /** Um inventário parcial já finalizado, com duas diferenças. */
    private function criarInventario(): void
    {
        $inventario = $this->inventarios->abrir('Conferência de material (demonstração)', $this->admin);
        $itens = $inventario->items()->with('product')->get()->keyBy('product.code');

        $contagens = [];
        foreach (['ESC-001' => 0, 'LIM-001' => -2, 'COP-002' => 0, 'EPI-003' => -1, 'ESC-004' => 0] as $codigo => $diferenca) {
            $contagens[$itens[$codigo]->id] = $itens[$codigo]->product->stock + $diferenca;
        }

        $this->inventarios->lancarContagens($inventario, $contagens);
        $this->inventarios->finalizar($inventario, $this->admin);
    }
}
