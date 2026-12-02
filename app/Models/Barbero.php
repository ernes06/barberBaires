<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barbero extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'especialidad'];

    public function turnos()
    {
        return $this->hasMany(Turno::class);
    }

    // el nombre de pila: "Lucas Ferreyra" → "Lucas"
    public function nombreCorto()
    {
        return explode(' ', $this->nombre)[0];
    }

    // "Lucas Ferreyra" → "LF"
    public function iniciales()
    {
        return collect(explode(' ', $this->nombre))
            ->filter()
            ->take(2)
            ->map(fn ($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))
            ->implode('');
    }

    /**
     * El primer barbero (por id) que tiene libre ese horario, o null si están todos ocupados.
     */
    public static function primeroLibre($fecha, string $hora, int $duracion)
    {
        return self::query()->orderBy('id')->get()
            ->first(fn (Barbero $barbero) => ! Turno::ocupado($fecha, $hora, $duracion, $barbero->id));
    }
}
