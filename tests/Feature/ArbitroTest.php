<?php

namespace Tests\Feature;

use App\Models\Arbitro;
use App\Models\Competicao;
use App\Models\Competicao\Atleta;
use App\Models\Competicao\Categoria;
use App\Models\Competicao\Confronto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ArbitroTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_arbitros_in_separate_table(): void
    {
        $admin = User::factory()->create(['nivel' => 'admin']);

        $this->actingAs($admin, 'web');

        $this->get(route('arbitros.index'))->assertOk();
        $this->get(route('arbitros.create'))->assertOk();

        $response = $this->post(route('arbitros.store'), [
            'nome' => 'Mestre João Árbitro',
            'apelido' => 'Joãozinho',
            'cpf' => '111.222.333-44',
            'celular' => '(11) 99999-9999',
            'graduacao' => 'Mestre',
            'unidade_origem' => 'Matriz',
            'email' => 'joao.arbitro@capoeira.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'ativo' => '1',
            'observacoes' => 'Árbitro oficial',
        ]);

        $response->assertRedirect(route('arbitros.index'));

        $this->assertDatabaseHas('arbitros', [
            'nome' => 'Mestre João Árbitro',
            'email' => 'joao.arbitro@capoeira.com',
            'ativo' => true,
        ]);

        $this->assertDatabaseMissing('users', [
            'email' => 'joao.arbitro@capoeira.com',
        ]);

        $arbitro = Arbitro::where('email', 'joao.arbitro@capoeira.com')->firstOrFail();

        $this->get(route('arbitros.show', $arbitro->id))->assertOk();
        $this->get(route('arbitros.edit', $arbitro->id))->assertOk();

        $this->put(route('arbitros.update', $arbitro->id), [
            'nome' => 'Mestre João Atualizado',
            'email' => 'joao.arbitro@capoeira.com',
            'ativo' => '0',
        ])->assertRedirect(route('arbitros.index'));

        $this->assertDatabaseHas('arbitros', [
            'id' => $arbitro->id,
            'nome' => 'Mestre João Atualizado',
            'ativo' => false,
        ]);

        $this->delete(route('arbitros.destroy', $arbitro->id))
            ->assertRedirect(route('arbitros.index'));

        $this->assertDatabaseMissing('arbitros', ['id' => $arbitro->id]);
    }

    public function test_non_admin_users_cannot_manage_arbitros(): void
    {
        $docente = User::factory()->create(['nivel' => 'docente']);
        $aluno = User::factory()->create(['nivel' => 'aluno']);

        $this->actingAs($docente, 'web')
            ->get(route('arbitros.index'))
            ->assertRedirect(route('dashboard'));

        $this->actingAs($aluno, 'web')
            ->get(route('arbitros.index'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_arbitro_can_login_with_own_credentials_and_cannot_access_main_system(): void
    {
        $arbitro = Arbitro::factory()->create([
            'email' => 'arbitro@capoeira.com',
            'password' => Hash::make('senha1234'),
            'ativo' => true,
        ]);

        // Cannot login via main system login
        $this->post('/login', [
            'email' => 'arbitro@capoeira.com',
            'password' => 'senha1234',
        ])->assertSessionHasErrors('email');
        $this->assertFalse(Auth::guard('web')->check());

        // Can login via own referee login
        $this->post(route('arbitro.login.submit'), [
            'email' => 'arbitro@capoeira.com',
            'password' => 'senha1234',
        ])->assertRedirect(route('arbitro.painel'));

        $this->assertTrue(Auth::guard('arbitro')->check());
        $this->assertFalse(Auth::guard('web')->check());

        // Can access isolated referee portal
        $this->get(route('arbitro.painel'))
            ->assertOk()
            ->assertSee($arbitro->nome);

        // Must NOT access any main system route
        $blockedRoutes = [
            '/dashboard',
            '/admin',
            '/alunos',
            '/docentes',
            '/usuarios',
            '/diarios',
            '/vivencias',
            '/competicoes',
            '/arbitros',
            '/arbitragem',
        ];

        foreach ($blockedRoutes as $route) {
            $res = $this->get($route);
            $this->assertTrue(
                $res->isRedirect(url('/login')),
                "Route {$route} returned status {$res->getStatusCode()} instead of redirecting to /login."
            );
        }
    }

    public function test_inactive_arbitro_cannot_login_or_access_portal(): void
    {
        $arbitro = Arbitro::factory()->inativo()->create([
            'email' => 'inativo@capoeira.com',
            'password' => Hash::make('senha1234'),
        ]);

        $this->post(route('arbitro.login.submit'), [
            'email' => 'inativo@capoeira.com',
            'password' => 'senha1234',
        ])->assertSessionHasErrors('email');

        $this->assertFalse(Auth::guard('arbitro')->check());

        // Even if deactivated while logged in, portal blocks access
        $this->actingAs($arbitro, 'arbitro')
            ->get(route('arbitro.painel'))
            ->assertRedirect(route('arbitro.login'));
    }

    public function test_main_system_user_cannot_access_arbitro_portal_without_arbitro_login(): void
    {
        $admin = User::factory()->create(['nivel' => 'admin']);

        $this->actingAs($admin, 'web')
            ->get(route('arbitro.painel'))
            ->assertRedirect(route('arbitro.login'));
    }

    public function test_arbitro_can_submit_sumulas_and_logout(): void
    {
        $arbitro = Arbitro::factory()->create(['ativo' => true]);

        $competicao = Competicao::create([
            'nome' => 'Campeonato Estadual',
            'data_evento' => '2026-12-20',
            'local' => 'Ginásio Central',
            'status' => 'Em Andamento',
        ]);

        $categoria = Categoria::create(['nome' => 'Absoluto']);
        $atleta1 = Atleta::create(['nome' => 'Atleta Um', 'cts_origem' => 'CTS A']);
        $atleta2 = Atleta::create(['nome' => 'Atleta Dois', 'cts_origem' => 'CTS B']);
        $confronto = Confronto::create([
            'categoria_id' => $categoria->id,
            'c1_id' => $atleta1->id,
            'c2_id' => $atleta2->id,
            'fase' => 'Final',
        ]);

        $this->actingAs($arbitro, 'arbitro');

        $this->get(route('arbitro.competicao', $competicao->id))->assertOk();

        $this->post(route('arbitro.sumula.store', $competicao->id), [
            'categoria' => 'Absoluto',
            'fase' => 'Final',
            'volta' => '1ª Volta',
            'c1_id' => 1,
            'c2_id' => 2,
            'c1_tecnica' => 9.0,
            'c1_ritmo' => 8.5,
            'c1_uniforme' => 9.5,
            'c2_tecnica' => 8.0,
            'c2_ritmo' => 8.0,
            'c2_uniforme' => 9.0,
        ])->assertRedirect(route('arbitro.competicao', $competicao->id));

        $this->assertDatabaseHas('sumulas', [
            'competicao_id' => $competicao->id,
            'arbitro_id' => $arbitro->id,
            'user_id' => null,
            'fase' => 'Final',
        ]);

        $this->get(route('arbitro.confronto', $confronto->id))->assertOk();

        $this->post(route('arbitro.confronto.sumula.store', $confronto->id), [
            'volta' => 1,
            'harmonia' => 9.0,
            'tecnica' => 9.5,
            'volume_jogo' => 8.5,
            'observacoes' => 'Excelente jogo',
        ])->assertRedirect(route('arbitro.confronto', $confronto->id));

        $this->assertDatabaseHas('comp_sumulas', [
            'confronto_id' => $confronto->id,
            'arbitro_id' => $arbitro->id,
            'volta' => 1,
        ]);

        $this->post(route('arbitro.logout'))
            ->assertRedirect(route('arbitro.login'));
        $this->assertFalse(Auth::guard('arbitro')->check());
    }
}
