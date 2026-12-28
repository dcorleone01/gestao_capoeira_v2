<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\ArbitroAuthController;
use App\Http\Controllers\ArbitroController;
use App\Http\Controllers\ArbitroPortalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Competicao\ArbitragemController;
use App\Http\Controllers\Competicao\SorteioController;
use App\Http\Controllers\CompeticaoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiarioAulaController;
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VivenciaController;
use Illuminate\Support\Facades\Route;

/* |--------------------------------------------------------------------------
| Rotas Públicas (Acessíveis sem login)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/login', function () {
    return view('auth.login'); 
})->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/* |--------------------------------------------------------------------------
| Autenticação e Portal Exclusivo de Árbitros (Isolado do Sistema Principal)
|--------------------------------------------------------------------------
*/
Route::get('/arbitro/login', [ArbitroAuthController::class, 'showLoginForm'])->name('arbitro.login');
Route::post('/arbitro/login', [ArbitroAuthController::class, 'login'])->name('arbitro.login.submit');
Route::post('/arbitro/logout', [ArbitroAuthController::class, 'logout'])->name('arbitro.logout');

Route::middleware(['auth:arbitro', 'arbitro.ativo'])->prefix('arbitro')->name('arbitro.')->group(function () {
    Route::get('/', [ArbitroPortalController::class, 'index'])->name('painel');
    Route::get('/competicoes/{id}', [ArbitroPortalController::class, 'competicao'])->name('competicao');
    Route::post('/competicoes/{id}/sumula', [ArbitroPortalController::class, 'salvarSumula'])->name('sumula.store');
    Route::get('/confrontos/{id}', [ArbitroPortalController::class, 'confronto'])->name('confronto');
    Route::post('/confrontos/{id}/sumula', [ArbitroPortalController::class, 'salvarConfrontoSumula'])->name('confronto.sumula.store');
});


/* |--------------------------------------------------------------------------
| Rotas Protegidas (Apenas usuários autenticados)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:web'])->group(function () {
        
    // Dashboard: TODOS os logados têm acesso (Aluno, Docente e Admin)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Inscrição em Competições: Alunos e Docentes podem se inscrever
    Route::get('competicoes/{id}/inscrever', [CompeticaoController::class, 'formInscricao'])->name('competicoes.inscrever');
    Route::post('competicoes/{id}/inscrever', [CompeticaoController::class, 'processarInscricao'])->name('competicoes.salvar_inscricao');

    // Listagem do Acervo (Vivências) e Competições: Alunos podem ver a listagem
    Route::get('/vivencias', [VivenciaController::class, 'index'])->name('vivencias.index');
    Route::get('/competicoes', [CompeticaoController::class, 'index'])->name('competicoes.index');


    /* ------------------------------------------------------------------------
    | PAINEL ADMINISTRATIVO CENTRALIZADO
    | ------------------------------------------------------------------------ */
    Route::middleware(['nivel:admin,docente'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    });


    /* ------------------------------------------------------------------------
    | GRUPO EXCLUSIVO: Apenas ADMINISTRADORES e DOCENTES
    | ------------------------------------------------------------------------ */
    Route::middleware(['nivel:admin,docente'])->group(function () {
        
        // Diários de Aula
        Route::get('/diarios', [DiarioAulaController::class, 'index'])->name('diarios.index');
        Route::get('/diarios/novo', [DiarioAulaController::class, 'create'])->name('diarios.create');
        Route::post('/diarios/salvar', [DiarioAulaController::class, 'store'])->name('diarios.store');
        Route::get('/diarios/{id}', [DiarioAulaController::class, 'show'])->name('diarios.show');
        Route::get('/diarios/{id}/editar', [DiarioAulaController::class, 'edit'])->name('diarios.edit');
        Route::put('/diarios/{id}/atualizar', [DiarioAulaController::class, 'update'])->name('diarios.update');
        Route::get('/diarios/{id}/imprimir', [DiarioAulaController::class, 'imprimir'])->name('diarios.imprimir');
        Route::delete('/diarios/{id}/excluir', [DiarioAulaController::class, 'destroy'])->name('diarios.destroy');

        // Escrita e Edição de Materiais (Vivências)
        Route::get('/vivencias/create', [VivenciaController::class, 'create'])->name('vivencias.create');
        Route::post('/vivencias', [VivenciaController::class, 'store'])->name('vivencias.store');
        Route::get('/vivencias/{vivencia}/edit', [VivenciaController::class, 'edit'])->name('vivencias.edit');
        Route::put('/vivencias/{vivencia}', [VivenciaController::class, 'update'])->name('vivencias.update');
        Route::delete('/vivencias/{vivencia}', [VivenciaController::class, 'destroy'])->name('vivencias.destroy');

        // Escrita e Edição de Competições
        Route::get('/competicoes/create', [CompeticaoController::class, 'create'])->name('competicoes.create');
        Route::post('/competicoes', [CompeticaoController::class, 'store'])->name('competicoes.store');
        Route::get('/competicoes/{id}/edit', [CompeticaoController::class, 'edit'])->name('competicoes.edit');
        Route::put('/competicoes/{id}', [CompeticaoController::class, 'update'])->name('competicoes.update');
        Route::delete('/competicoes/{id}', [CompeticaoController::class, 'destroy'])->name('competicoes.destroy');

        // ROTAS DE ARBITRAGEM (Módulo Isolado com Confrontos Sorteados)
        Route::get('/arbitragem', [ArbitragemController::class, 'indexList'])->name('competicoes.arbitragem.index');
        Route::get('/confrontos/{confronto_id}/arbitragem', [ArbitragemController::class, 'index'])->name('competicoes.arbitragem');
        Route::post('/confrontos/{confronto_id}/arbitragem', [ArbitragemController::class, 'store'])->name('competicoes.arbitragem.store');

        // ROTA DE SORTEIO AUTOMÁTICO (Módulo Isolado - Art. 26)
        Route::get('/competicao/sorteio/{categoria_id}', [SorteioController::class, 'gerar'])->name('competicao.sorteio.gerar');

    });


    /* ------------------------------------------------------------------------
    | GRUPO ULTRA-RESTRITO: Apenas ADMINISTRADORES
    | ------------------------------------------------------------------------ */
    Route::middleware(['nivel:admin'])->group(function () {
        
        // Gestão de Alunos (Apenas administradores matriculam/excluem)
        Route::get('/alunos', [AlunoController::class, 'index'])->name('alunos.index');
        Route::get('/alunos/novo', [AlunoController::class, 'create'])->name('alunos.create');
        Route::post('/alunos/salvar', [AlunoController::class, 'store'])->name('alunos.store');
        Route::get('/alunos/{id}', [AlunoController::class, 'show'])->name('alunos.show');
        Route::get('/alunos/{id}/editar', [AlunoController::class, 'edit'])->name('alunos.edit');
        Route::put('/alunos/{id}/atualizar', [AlunoController::class, 'update'])->name('alunos.update');
        Route::get('/alunos/{id}/imprimir', [AlunoController::class, 'imprimir'])->name('alunos.imprimir');
        Route::delete('/alunos/{id}', [AlunoController::class, 'destroy'])->name('alunos.destroy');

        // Gestão de Docentes
        Route::get('/docentes', [DocenteController::class, 'index'])->name('docentes.index');
        Route::get('/docentes/novo', [DocenteController::class, 'create'])->name('docentes.create');
        Route::post('/docentes/salvar', [DocenteController::class, 'store'])->name('docentes.store');
        Route::get('/docentes/{id}', [DocenteController::class, 'show'])->name('docentes.show');
        Route::get('/docentes/{id}/editar', [DocenteController::class, 'edit'])->name('docentes.edit');
        Route::put('/docentes/{id}/atualizar', [DocenteController::class, 'update'])->name('docentes.update');
        Route::get('/docentes/{id}/imprimir', [DocenteController::class, 'imprimir'])->name('docentes.imprimir');

        // Gestão de Árbitros (Tabela à parte, login próprio)
        Route::get('/arbitros', [ArbitroController::class, 'index'])->name('arbitros.index');
        Route::get('/arbitros/novo', [ArbitroController::class, 'create'])->name('arbitros.create');
        Route::post('/arbitros/salvar', [ArbitroController::class, 'store'])->name('arbitros.store');
        Route::get('/arbitros/{id}', [ArbitroController::class, 'show'])->name('arbitros.show');
        Route::get('/arbitros/{id}/editar', [ArbitroController::class, 'edit'])->name('arbitros.edit');
        Route::put('/arbitros/{id}/atualizar', [ArbitroController::class, 'update'])->name('arbitros.update');
        Route::delete('/arbitros/{id}/excluir', [ArbitroController::class, 'destroy'])->name('arbitros.destroy');

        // Gestão de Usuários e Contas do Sistema
        Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/novo', [UserController::class, 'create'])->name('usuarios.create');
        Route::post('/usuarios/salvar', [UserController::class, 'store'])->name('usuarios.store');
        Route::get('/usuarios/{id}', [UserController::class, 'show'])->name('usuarios.show');
        Route::get('/usuarios/{id}/editar', [UserController::class, 'edit'])->name('usuarios.edit');
        Route::put('/usuarios/{id}/atualizar', [UserController::class, 'update'])->name('usuarios.update');
        Route::delete('/usuarios/{id}/excluir', [UserController::class, 'destroy'])->name('usuarios.destroy');
        
        // Cadastro de Perfis
        Route::get('/usuarios/config/novo', [UsuarioController::class, 'create'])->name('usuarios.config.create');
        Route::post('/usuarios/config/salvar', [UsuarioController::class, 'store'])->name('usuarios.config.store');
    });

});