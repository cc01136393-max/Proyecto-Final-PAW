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
        Schema::create('prestamos', function (Blueprint $table) {
        $table->increments('idprestamo');
        $table->Integer('idlibro');
        $table->Integer('idusuario');
        $table->Integer('estado')->default(1);
        $table->date('fecha_prestamo');
        $table->date('fecha_retorno')->nullable();
        $table->date('fecha_devolucion_max')->nullable();
        $table->text('observacion')->nullable();
        /* 
        $table->index('idequipo');
        $table->index('idusuario');
    
         //llaves foraneas
        $table->foreign('idequipo')->references('idequipo')->on('equipos')->onUpdate('cascade')-> onDelete('restrict');
        $table->foreign('idusuario')->references('idusuario')->on('usuarios')->onUpdate('cascade')-> onDelete('restrict');
        */
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};