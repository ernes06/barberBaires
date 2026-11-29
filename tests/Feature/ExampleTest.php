<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Sin sesión, el inicio manda al login.
     */
    public function test_sin_sesion_redirige_al_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    /**
     * Con sesión, el inicio carga.
     */
    public function test_con_sesion_el_inicio_carga(): void
    {
        $this->actingAs(User::factory()->create())->get('/')->assertOk();
    }
}
