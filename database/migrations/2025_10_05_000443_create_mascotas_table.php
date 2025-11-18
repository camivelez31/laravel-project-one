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
         Schema::create('mascotas', function (Blueprint $table) {
        $table->id();

        // Relación con clientes
        $table->foreignId('cliente_id')
              ->constrained('clientes')
              ->cascadeOnDelete();

        // Datos de la mascota
        $table->string('nombre', 80);
        $table->string('especie', 40);          // perro, gato...
        $table->string('raza', 80)->nullable(); // puede ser nulo
        $table->enum('sexo', ['M', 'H'])->nullable(); // M: macho, H: hembra
        $table->date('fecha_nacimiento')->nullable();
        $table->text('notas')->nullable();

        // ⏱️ created_at y updated_at
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};
