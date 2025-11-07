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
        Schema::create('cuentas', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->enum('plan', ['gratis', 'basico', 'pro', 'enterprise'])->default('gratis');
            $table->date('fecha_apertura')->nullable();
            $table->date('fecha_expiracion')->nullable();
            $table->enum('estado', ['activa', 'suspendida', 'eliminada'])->default('activa');
            $table->json('configuracion')->nullable();
            $table->json('propiedades_extra')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('cuenta_usuario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cuenta_id')->constrained('cuentas')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('tipo', ['dueño', 'administrador', 'vendedor'])->default('vendedor');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuenta_usuario');
        Schema::dropIfExists('cuentas');
    }
};
