<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes'; // Nombre de la tabla
    protected $fillable = ['nombre', 'telefono', 'email', 'direccion']; // Campos que se pueden llenar

    // Un cliente puede tener muchas mascotas
    public function mascotas()
    {
        return $this->hasMany(Mascota::class, 'cliente_id');
    }
}
