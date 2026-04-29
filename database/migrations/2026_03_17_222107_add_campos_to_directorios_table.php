<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCamposToDirectoriosTable extends Migration
{
    public function up()
    {
        Schema::create('directorios', function (Blueprint $table) {
            $table->id();

            // Relaciones
            $table->foreignId('agencia_id')->constrained()->onDelete('cascade');
            $table->foreignId('puesto_id')->nullable()->constrained()->onDelete('cascade');

            // Campos
            $table->string('nombre');
            $table->string('puesto'); // puedes quitarlo después si solo usarás puesto_id
            $table->string('celular')->nullable();
            $table->string('extension')->nullable();
            $table->string('correo')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('directorios');
    }
}