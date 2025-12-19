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
        Schema::create('reparacions', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_bicicleta', 50);
            $table->string('marca', 50);
            $table->text('reparacion');
            $table->string('dueno', 100);
            $table->string('telefono', 20);
            $table->enum('estado', [
                'Esperando',
                'Trabajando',
                'Lista',
                'Recogida'
            ])->default('Esperando');
            $table->timestamps(); // fecha ingreso automática
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reparacions');
    }
};
