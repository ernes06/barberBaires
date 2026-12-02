<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'telefono', 'email'];

    // visitas (turnos completados) a partir de las cuales un cliente es frecuente
    public const VISITAS_FRECUENTE = 10;

    // los clientes con al menos VISITAS_FRECUENTE turnos completados
    public function scopeFrecuentes($query)
    {
        $query->whereHas('turnos', function ($query) {
            $query->where('estado', 'completado');
        }, '>=', self::VISITAS_FRECUENTE);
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
}


