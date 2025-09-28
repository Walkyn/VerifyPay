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
        Schema::create('notification_views', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('transaction_id');
            $table->timestamp('viewed_at');
            $table->boolean('overlay_viewed')->default(false)->comment('Indica si la notificación del overlay fue vista por el usuario');
            $table->boolean('header_viewed')->default(false)->comment('Indica si la notificación del header fue vista por el usuario');
            $table->timestamps();
            
            // Índices para optimizar consultas
            $table->index(['user_id', 'transaction_id']);
            $table->index('viewed_at');
            
            // Clave foránea
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('transaction_id')->references('id')->on('transacciones')->onDelete('cascade');
            
            // Evitar duplicados
            $table->unique(['user_id', 'transaction_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_views');
    }
};
