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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->increments('idusuario');          // PK autoincrement
            $table->string('usuario')->unique();      // nombre de usuario
            $table->string('email')->unique();        // email
            $table->string('clave');                  // password hasheado
            $table->string('rol')->default('usuario'); // o integer si usas IDs
            $table->boolean('estado')->default(true); // 1 = activo, 0 = inactivo
            // Si quieres campos de timestamps, descomenta:
            // $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};