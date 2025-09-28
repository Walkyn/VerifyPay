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
        Schema::create('google_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('google_id')->unique();
            $table->string('email')->unique();
            $table->string('nombre');
            $table->string('apellido');
            $table->string('avatar_url')->nullable(); // URL del avatar de Google
            $table->enum('estado', ['activo', 'inactivo'])->default('inactivo');
            $table->integer('dias_licencia')->default(0)->comment('Cantidad de días de licencia/suscripción');
            $table->timestamp('fecha_inicio_licencia')->nullable()->comment('Fecha de inicio de la licencia');
            $table->timestamp('fecha_fin_licencia')->nullable()->comment('Fecha de fin de la licencia');
            $table->timestamps();
            
            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('google_accounts');
    }
};