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
        Schema::create('clientes', function (Blueprint $table) {
            $table->id(); // Clave primaria
            
            // --- CAMPOS AGREGADOS PARA EL CRUD DE CLIENTES ---
            $table->string('nombre');    // Nombre completo del comprador
            $table->string('telefono');  // Número de teléfono o celular
            // --------------------------------------------------
            
            $table->timestamps(); // Registra fecha de creación y edición
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};