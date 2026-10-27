<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    use HasFactory;

    protected $fillable = ['cliente_id', 'fecha', 'hora', 'servicio', 'estado', 'notas'];


    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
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
