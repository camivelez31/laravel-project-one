<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    // Campos que puedo llenar en esta tabla
    protected $fillable = [
        'name',
        'description',
    ];

    // Un permiso puede pertenecer a muchos roles
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'permission_role');
    }
}
