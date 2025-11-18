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
        Schema::create('permissions', function (Blueprint $table) {
        $table->id();                            // id único del permiso
        $table->string('name');                  // nombre técnico (clientes.index)
        $table->string('description')->nullable(); // texto explicando el permiso
        $table->string('module');                // a qué módulo pertenece (clientes, mascotas)
        $table->timestamps();                    // created_at y updated_at
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
