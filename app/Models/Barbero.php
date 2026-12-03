<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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
     * La URL de su foto (public/img/barberos/lucas.jpg, con el nombre de pila sin tildes),
     * o null si no hay foto: en ese caso la home muestra las iniciales.
     */
    public function foto()
    {
        $archivo = 'img/barberos/'.Str::slug($this->nombreCorto()).'.jpg';

        return file_exists(public_path($archivo)) ? asset($archivo) : null;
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
