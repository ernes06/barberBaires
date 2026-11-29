<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    use HasFactory;

    protected $fillable = ['cliente_id', 'fecha', 'hora', 'servicio', 'estado', 'notas'];

    // nombres legibles de cada servicio
    public const SERVICIOS = [
        'corte' => 'Corte',
        'barba' => 'Barba',
        'corte_barba' => 'Corte y barba',
        'color' => 'Color',
    ];

    // horarios de atención: cada media hora, de 9:00 a 19:30
    public const HORARIOS = [
        '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
        '12:00', '12:30', '13:00', '13:30', '14:00', '14:30',
        '15:00', '15:30', '16:00', '16:30', '17:00', '17:30',
        '18:00', '18:30', '19:00', '19:30',
    ];

    public const ESTADOS = [
        'pendiente' => 'Pendiente',
        'completado' => 'Completado',
        'cancelado' => 'Cancelado',
    ];

    // clase de Bootstrap del badge de cada estado
    public const COLORES_ESTADO = [
        'pendiente' => 'text-bg-warning',
        'completado' => 'text-bg-success',
        'cancelado' => 'text-bg-secondary',
    ];


    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    //para mostrar en las vistas
    public function nombreServicio()
    {
        return self::SERVICIOS[$this->servicio] ?? $this->servicio;
    }

    public function nombreEstado()
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }

    public function colorEstado()
    {
        return self::COLORES_ESTADO[$this->estado] ?? 'text-bg-light';
    }

    public function horaCorta()
    {
        return $this->hora ? substr($this->hora, 0, 5) : null;
    }

    //estado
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

    //relacion
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
