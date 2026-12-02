<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'telefono', 'email'];

    // visitas (turnos atendidos) a partir de las cuales un cliente es frecuente
    public const VISITAS_FRECUENTE = 10;

    // días sin turnos a partir de los cuales un cliente pasa a inactivo
    public const DIAS_INACTIVO = 90;

    // los clientes con al menos VISITAS_FRECUENTE turnos atendidos
    public function scopeFrecuentes($query)
    {
        $query->whereHas('turnos', function ($query) {
            $query->where('estado', 'completado');
        }, '>=', self::VISITAS_FRECUENTE);
    }

    // activo: tiene algún turno (no cancelado) en los últimos DIAS_INACTIVO días o más adelante
    public function scopeActivos($query)
    {
        $query->whereHas('turnos', fn ($query) => self::turnosRecientes($query));
    }

    public function scopeInactivos($query)
    {
        $query->whereDoesntHave('turnos', fn ($query) => self::turnosRecientes($query));
    }

    // la condición que comparten activos, inactivos y la columna "activo" del listado
    public static function turnosRecientes($query)
    {
        return $query->where('estado', '!=', 'cancelado')
            ->whereDate('fecha', '>=', today()->subDays(self::DIAS_INACTIVO));
    }

    // las iniciales del nombre, para el cuadrado de la tabla: "Lautaro Gómez" → "LG"
    public function iniciales()
    {
        return collect(explode(' ', $this->nombre))
            ->filter()
            ->take(2)
            ->map(fn ($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))
            ->implode('');
    }

    // color del cuadrado de las iniciales: se alterna según el id, para que la lista no sea monótona
    public function colorIniciales()
    {
        return ['iniciales-negro', 'iniciales-gris', 'iniciales-naranja'][$this->id % 3];
    }

    public function turnos()
    {
        return $this->hasMany(Turno::class);
    }

    // el turno pendiente más cercano, de hoy en adelante
    public function proximoTurno()
    {
        return $this->hasOne(Turno::class)
            ->where('estado', 'pendiente')
            ->whereDate('fecha', '>=', today())
            ->orderBy('fecha')
            ->orderBy('hora');
    }

    // el último turno no cancelado (o el próximo, si tiene uno agendado): de ahí sale su barbero habitual
    public function ultimoTurno()
    {
        return $this->hasOne(Turno::class)->ofMany(
            ['fecha' => 'max', 'id' => 'max'],
            fn ($query) => $query->where('estado', '!=', 'cancelado')
        );
    }
}
