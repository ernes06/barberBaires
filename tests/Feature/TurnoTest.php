<?php

namespace Tests\Feature;

use App\Models\Barbero;
use App\Models\Cliente;
use App\Models\Turno;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TurnoTest extends TestCase
{
    use RefreshDatabase;

    private Barbero $barbero;

    private string $fecha;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());

        $this->barbero = Barbero::factory()->create();

        // el próximo martes: siempre es un día abierto y en el futuro
        $this->fecha = now()->next(Carbon::TUESDAY)->format('Y-m-d');

        // ese día, el barbero ya tiene un corte + barba (45 min) a las 10:00
        Turno::factory()->for($this->barbero)->create([
            'fecha' => $this->fecha,
            'hora' => '10:00',
            'servicio' => 'corte_barba',
        ]);
    }

    /**
     * Arma los datos de un turno nuevo para el mismo barbero y día, cambiando lo que haga falta.
     */
    private function datosTurno(array $cambios = []): array
    {
        return array_merge([
            'cliente_id' => Cliente::factory()->create()->id,
            'barbero_id' => $this->barbero->id,
            'fecha' => $this->fecha,
            'hora' => '11:00',
            'servicio' => 'corte',
        ], $cambios);
    }

    /**
     * Misma hora y mismo barbero: no se puede.
     */
    public function test_no_se_puede_reservar_la_misma_hora_con_el_mismo_barbero(): void
    {
        $respuesta = $this->post(route('turnos.store'), $this->datosTurno(['hora' => '10:00']));

        $respuesta->assertSessionHasErrors('hora');
        $this->assertDatabaseCount('turnos', 1);
    }

    /**
     * El turno de las 10:00 dura 45 min, así que las 10:30 también están ocupadas.
     */
    public function test_no_se_puede_reservar_un_horario_que_pisa_la_duracion_de_otro_turno(): void
    {
        $respuesta = $this->post(route('turnos.store'), $this->datosTurno(['hora' => '10:30']));

        $respuesta->assertSessionHasErrors('hora');
        $this->assertDatabaseCount('turnos', 1);
    }

    /**
     * Un horario libre del mismo barbero se reserva sin problema.
     */
    public function test_se_puede_reservar_un_horario_libre(): void
    {
        $respuesta = $this->post(route('turnos.store'), $this->datosTurno(['hora' => '11:00']));

        $respuesta->assertSessionHasNoErrors();
        $this->assertDatabaseCount('turnos', 2);
    }

    /**
     * Otro barbero puede atender a la misma hora.
     */
    public function test_otro_barbero_puede_atender_a_la_misma_hora(): void
    {
        $otroBarbero = Barbero::factory()->create();

        $respuesta = $this->post(route('turnos.store'), $this->datosTurno([
            'hora' => '10:00',
            'barbero_id' => $otroBarbero->id,
        ]));

        $respuesta->assertSessionHasNoErrors();
        $this->assertDatabaseCount('turnos', 2);
    }

    /**
     * Un turno cancelado libera su horario.
     */
    public function test_un_turno_cancelado_libera_el_horario(): void
    {
        Turno::query()->update(['estado' => 'cancelado']);

        $respuesta = $this->post(route('turnos.store'), $this->datosTurno(['hora' => '10:00']));

        $respuesta->assertSessionHasNoErrors();
        $this->assertDatabaseCount('turnos', 2);
    }
}
