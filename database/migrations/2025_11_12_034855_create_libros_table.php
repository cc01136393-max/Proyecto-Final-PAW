<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('libros', function (Blueprint $table) {
            $table->id('idlibro');
            $table->string('titulo',120);
            $table->string('genero',100);
            $table->string('ubicacion',100);
            $table->string('autor',100);
            $table->string('editorial',100);
            $table->text('detalle')->nullable();
            $table->enum('estado', ['vigente','dado_de_baja'])->default('vigente');
            $table->enum('disponibilidad', ['disponible', 'en_uso', 'reservado'])->default('disponible');
            $table->date('fecharegistro')->default(DB::raw('CURRENT_DATE'));
            $table->string('isbn', 20)->nullable();
            $table->integer('anio')->nullable();
            $table->integer('ejemplares_total')->default(0);
            $table->integer('ejemplares_disponibles')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
