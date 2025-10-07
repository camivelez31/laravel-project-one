<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veterinario extends Model
{
    protected $table = 'veterinarios';
    protected $fillable = ['nombre', 'especialidad', 'telefono', 'email'];

    // Un veterinario puede atender muchas citas
    public function citas()
    {
        return $this->hasMany(Cita::class, 'veterinario_id');
    }
}
