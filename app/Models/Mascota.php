<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
    protected $fillable = [
        'cliente_id',
        'nombre',
        'especie',
        'raza',
        'sexo',
        'fecha_nacimiento',
        'notas',
    ];

    // Relación: una mascota pertenece a un cliente (dueño)
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
