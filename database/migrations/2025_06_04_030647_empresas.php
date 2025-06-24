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
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('ruc', 15);
            $table->string('plan', 25)->nullable();
            $table->string('direccion')->nullable();
            $table->string('email', 150);
            $table->string('pais', 50)->nullable();
            $table->string('telefono', 10)->nullable();
            $table->string('estado', 1)->default('A');
            $table->string('google_sheets_id', 150)->nullable();
            $table->string('google_sheet_name', 100)->nullable();
            $table->timestamps();
        });
        Schema::create('empresas_x_usuarios', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('empresa_id');
            $table->unsignedInteger('user_id');
            $table->foreign('empresa_id')->references('id')->on('empresas');
            $table->foreign('user_id')->references('id')->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empresas');

    }
};
