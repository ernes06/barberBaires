<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    use HasFactory;

    protected $fillable = ['cliente_id', 'barbero_id', 'fecha', 'hora', 'servicio', 'estado', 'notas'];

    // servicios: clave => nombre, detalle, duración en minutos y precio en pesos
    public const SERVICIOS = [
        'corte' => ['nombre' => 'Corte clásico', 'detalle' => 'Tijera y máquina, lavado y peinado', 'duracion' => 30, 'precio' => 15000],
        'fade' => ['nombre' => 'Fade', 'detalle' => 'Degradado a navaja, terminación prolija', 'duracion' => 40, 'precio' => 17000],
        'fade_diseno' => ['nombre' => 'Fade + diseño', 'detalle' => 'Fade con dibujo a navaja', 'duracion' => 50, 'precio' => 19000],
        'barba' => ['nombre' => 'Barba completa', 'detalle' => 'Perfilado, toalla caliente y navaja', 'duracion' => 30, 'precio' => 10000],
        'corte_barba' => ['nombre' => 'Corte + barba', 'detalle' => 'El combo completo', 'duracion' => 45, 'precio' => 22000],
        'cejas' => ['nombre' => 'Perfilado de cejas', 'detalle' => 'Con navaja o pinza', 'duracion' => 10, 'precio' => 4000],
    ];

    // horario de atención: martes a sábado, de 9:30 a 20:00
    public const APERTURA = '09:30';

    public const CIERRE = '20:00';

    public const DIAS_ABIERTO = [2, 3, 4, 5, 6]; // Carbon: 0 = domingo … 6 = sábado

    // horarios en los que puede empezar un turno: cada media hora, de 9:30 a 19:30
    public const HORARIOS = [
        '09:30', '10:00', '10:30', '11:00', '11:30', '12:00',
        '12:30', '13:00', '13:30', '14:00', '14:30', '15:00',
        '15:30', '16:00', '16:30', '17:00', '17:30', '18:00',
        '18:30', '19:00', '19:30',
    ];

    // estados: clave => nombre en pantalla. "completado" se muestra como "Atendido"
    public const ESTADOS = [
        'pendiente' => 'Pendiente',
        'completado' => 'Atendido',
        'ausente' => 'Ausente',
        'cancelado' => 'Cancelado',
    ];

    // clase del pill y símbolo de cada estado (el estado nunca va solo por color)
    public const PILLS_ESTADO = [
        'pendiente' => ['clase' => 'pill-pendiente', 'simbolo' => '·'],
        'completado' => ['clase' => 'pill-ok', 'simbolo' => '✓'],
        'ausente' => ['clase' => 'pill-bad', 'simbolo' => '✕'],
        'cancelado' => ['clase' => 'pill-apagado', 'simbolo' => '–'],
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    // para mostrar en las vistas
    public function nombreServicio()
    {
        return self::SERVICIOS[$this->servicio]['nombre'] ?? $this->servicio;
    }

    public function duracion()
    {
        return self::SERVICIOS[$this->servicio]['duracion'] ?? 30;
    }

    public function precio()
    {
        return self::SERVICIOS[$this->servicio]['precio'] ?? null;
    }

    public function nombreEstado()
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }

    public function clasePill()
    {
        return self::PILLS_ESTADO[$this->estado]['clase'] ?? 'pill-pendiente';
    }

    public function simboloEstado()
    {
        return self::PILLS_ESTADO[$this->estado]['simbolo'] ?? '·';
    }

    public function horaCorta()
    {
        return $this->hora ? substr($this->hora, 0, 5) : null;
    }

    // "$ 15.000"
    public static function pesos($monto)
    {
        return '$ '.number_format($monto, 0, ',', '.');
    }

    // "14:30" → 870 (minutos desde las 0:00), para comparar horarios
    public static function minutos(string $hora)
    {
        [$h, $m] = explode(':', $hora);

        return (int) $h * 60 + (int) $m;
    }

    // 870 → "14:30"
    public static function horaDesdeMinutos(int $minutos)
    {
        return sprintf('%02d:%02d', intdiv($minutos, 60), $minutos % 60);
    }

    public static function abiertoEl(Carbon $fecha)
    {
        return in_array($fecha->dayOfWeek, self::DIAS_ABIERTO);
    }

    /**
     * ¿Ese barbero tiene algún turno (no cancelado) que se pise con el horario pedido?
     * Tiene en cuenta la duración de cada servicio: un corte + barba de 45 min a las 10:00
     * ocupa también las 10:30.
     */
    public static function ocupado($fecha, string $hora, int $duracion, $barberoId, $ignorarId = null)
    {
        $inicio = self::minutos($hora);
        $fin = $inicio + $duracion;

        return self::query()
            ->whereDate('fecha', $fecha)
            ->where('barbero_id', $barberoId)
            ->where('estado', '!=', 'cancelado')
            ->when($ignorarId, fn ($query) => $query->whereKeyNot($ignorarId))
            ->get()
            ->contains(function (Turno $turno) use ($inicio, $fin) {
                $otroInicio = self::minutos($turno->horaCorta());
                $otroFin = $otroInicio + $turno->duracion();

                // dos intervalos se pisan si cada uno empieza antes de que termine el otro
                return $inicio < $otroFin && $otroInicio < $fin;
            });
    }

    // estado
    public function estaPendiente()
    {
        return $this->estado === 'pendiente';
    }

    public function cancelar()
    {
        if ($this->estaPendiente()) {
            $this->update(['estado' => 'cancelado']);
        }
    }

    public function completar()
    {
        if ($this->estaPendiente()) {
            $this->update(['estado' => 'completado']);
        }
    }

    public function marcarAusente()
    {
        if ($this->estaPendiente()) {
            $this->update(['estado' => 'ausente']);
        }
    }

    // relaciones
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function barbero()
    {
        return $this->belongsTo(Barbero::class);
    }
}
