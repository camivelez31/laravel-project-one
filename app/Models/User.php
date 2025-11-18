<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // 🔹 Un usuario pertenece a un rol (admin, veterinario, etc.)
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // 🔹 Preguntar si el usuario tiene un permiso específico
    public function hasPermission($permissionName)
    {
        // Si el usuario no tiene rol, no tiene permisos
        if (!$this->role) {
            return false;
        }

        // Busca entre los permisos del rol si existe el nombre que pedimos
        return $this->role
                    ->permissions()
                    ->where('name', $permissionName)
                    ->exists();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
