<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * La home es pública.
     */
    public function test_la_home_es_publica(): void
    {
        $this->get('/')->assertOk()->assertSee('Acceso barberos');
    }

    /**
     * Sin sesión, el panel manda al login.
     */
    public function test_sin_sesion_el_panel_redirige_al_login(): void
    {
        $this->get('/turnos/hoy')->assertRedirect(route('login'));
    }

    /**
     * Con sesión, el panel carga.
     */
    public function test_con_sesion_el_panel_carga(): void
    {
        $this->actingAs(User::factory()->create())->get('/turnos/hoy')->assertOk();
    }
}
