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
        Schema::create('generos', function (Blueprint $table) {
            $table->increments('idgenero'); // INT UNSIGNED AI PK
            $table->string('genero', 50)->unique(); // varchar(50) + unico
            $table->integer('estado')->default(1); // 1=activo, 0=inactivo (ajustalo a tu convencion)
            $table->timestamps(); // si no usas timestamps, dejalo comentado
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('generos');
    }
};
