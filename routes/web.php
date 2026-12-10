<?php

use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Cadastros\CategoryController;
use App\Http\Controllers\Cadastros\DepartmentController;
use App\Http\Controllers\Cadastros\RecipientController;
use App\Http\Controllers\Cadastros\SupplierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\UsuarioAtivo;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:6,1');
});

Route::middleware(['auth', UsuarioAtivo::class])->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('senha', [AuthController::class, 'editSenha'])->name('senha.edit');
    Route::put('senha', [AuthController::class, 'updateSenha'])->name('senha.update');

    Route::get('/', DashboardController::class)->name('painel');

    // Cadastros: todos consultam e editam; excluir é só do administrador.
    $cadastros = [
        'categorias' => CategoryController::class,
        'fornecedores' => SupplierController::class,
        'setores' => DepartmentController::class,
        'retirantes' => RecipientController::class,
    ];

    foreach ($cadastros as $uri => $controller) {
        Route::resource($uri, $controller)->parameters([$uri => 'id'])->except('show', 'destroy');
        Route::delete("{$uri}/{id}", [$controller, 'destroy'])->middleware('can:admin')->name("{$uri}.destroy");
    }

    Route::resource('produtos', ProductController::class)->except('destroy');
    Route::delete('produtos/{produto}', [ProductController::class, 'destroy'])->middleware('can:admin')->name('produtos.destroy');

    Route::get('movimentacoes', [MovementController::class, 'index'])->name('movimentacoes.index');
    Route::get('movimentacoes/{tipo}', [MovementController::class, 'create'])->whereIn('tipo', ['entrada', 'saida', 'ajuste'])->name('movimentacoes.create');
    Route::post('movimentacoes/{tipo}', [MovementController::class, 'store'])->whereIn('tipo', ['entrada', 'saida', 'ajuste'])->name('movimentacoes.store');

    Route::get('relatorios/posicao', [ReportController::class, 'posicao'])->name('relatorios.posicao');
    Route::get('relatorios/movimentacoes', [ReportController::class, 'movimentacoes'])->name('relatorios.movimentacoes');

    Route::get('inventarios', [InventoryController::class, 'index'])->name('inventarios.index');
    Route::get('inventarios/{inventario}', [InventoryController::class, 'show'])->name('inventarios.show');
    Route::put('inventarios/{inventario}/contagens', [InventoryController::class, 'contagens'])->name('inventarios.contagens');

    Route::middleware('can:admin')->group(function () {
        Route::post('inventarios', [InventoryController::class, 'store'])->name('inventarios.store');
        Route::post('inventarios/{inventario}/finalizar', [InventoryController::class, 'finalizar'])->name('inventarios.finalizar');
        Route::post('inventarios/{inventario}/cancelar', [InventoryController::class, 'cancelar'])->name('inventarios.cancelar');

        Route::resource('usuarios', UserController::class)->except('show', 'destroy');

        Route::get('auditoria', [AuditController::class, 'index'])->name('auditoria.index');
        Route::get('auditoria/{registro}', [AuditController::class, 'show'])->name('auditoria.show');
    });
});
