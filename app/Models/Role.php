<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    // Campos que se pueden llenar
    protected $fillable = [
        'name',
        'description',
    ];

    // Relación: un rol tiene muchos permisos (muchos a muchos)
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'permission_role');
    }

    // Relación: un rol tiene muchos usuarios
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
