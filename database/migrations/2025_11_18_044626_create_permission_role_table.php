<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('permission_role', function (Blueprint $table) {
        $table->id(); // id de la fila (opcional pero útil)

        // permiso asignado
        $table->foreignId('permission_id')   // columna permission_id
              ->constrained('permissions')   // apunta a la tabla permissions (columna id)
              ->cascadeOnDelete();           // si borro un permiso, se borran estos registros

        // rol al que pertenece ese permiso
        $table->foreignId('role_id')         // columna role_id
              ->constrained('roles')         // apunta a la tabla roles (columna id)
              ->cascadeOnDelete();           // si borro un rol, se borran estos registros

        $table->timestamps();                // created_at y updated_at

        // para no repetir el mismo permiso dos veces en el mismo rol
        $table->unique(['permission_id', 'role_id']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permission_role');
    }
};
