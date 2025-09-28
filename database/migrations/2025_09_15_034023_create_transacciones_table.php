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
        Schema::create('transacciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_transferidor');
            $table->text('descripcion');
            $table->decimal('monto', 15, 2);
            $table->string('codigo_seguridad');
            $table->timestamp('fecha_transaccion');
            $table->timestamp('hora_transaccion');
            $table->foreignId('google_account_id')->constrained('google_accounts')->onDelete('cascade');
            $table->timestamps();

            $table->index('google_account_id');
            $table->index('fecha_transaccion');
            $table->index('codigo_seguridad');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transacciones');
    }
};
