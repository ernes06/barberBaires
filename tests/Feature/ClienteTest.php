<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Turno;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClienteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // todas las pruebas de clientes son del panel, así que entran logueadas
        $this->actingAs(User::factory()->create());
    }

    /**
     * Con datos válidos, el cliente se guarda y vuelve al listado.
     */
    public function test_se_puede_crear_un_cliente(): void
    {
        $respuesta = $this->post(route('clientes.store'), [
            'nombre' => 'Lionel Gómez',
            'telefono' => '11-5555-1234',
            'email' => 'lionel@example.com',
        ]);

        $respuesta->assertRedirect(route('clientes.index'));
        $respuesta->assertSessionHas('success');
        $this->assertDatabaseHas('clientes', [
            'nombre' => 'Lionel Gómez',
            'telefono' => '11-5555-1234',
            'email' => 'lionel@example.com',
        ]);
    }

    /**
     * Sin nombre ni teléfono, la validación lo frena y no se guarda nada.
     */
    public function test_no_se_puede_crear_un_cliente_sin_nombre_ni_telefono(): void
    {
        $respuesta = $this->post(route('clientes.store'), [
            'nombre' => '',
            'telefono' => '',
        ]);

        $respuesta->assertSessionHasErrors(['nombre', 'telefono']);
        $this->assertDatabaseCount('clientes', 0);
    }

    /**
     * Un cliente con turnos no se borra: el controlador avisa con un error.
     */
    public function test_no_se_puede_borrar_un_cliente_con_turnos(): void
    {
        $cliente = Cliente::factory()->create();
        Turno::factory()->for($cliente)->create();

        $respuesta = $this->from(route('clientes.show', $cliente))
            ->delete(route('clientes.destroy', $cliente));

        $respuesta->assertRedirect(route('clientes.show', $cliente));
        $respuesta->assertSessionHas('error');
        $this->assertModelExists($cliente);
    }

    /**
     * Un cliente sin turnos sí se puede borrar.
     */
    public function test_se_puede_borrar_un_cliente_sin_turnos(): void
    {
        $cliente = Cliente::factory()->create();

        $respuesta = $this->delete(route('clientes.destroy', $cliente));

        $respuesta->assertRedirect(route('clientes.index'));
        $this->assertModelMissing($cliente);
    }
}
