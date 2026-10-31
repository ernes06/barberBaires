<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'telefono', 'email'];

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


