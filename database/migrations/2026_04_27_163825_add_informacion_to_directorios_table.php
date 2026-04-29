<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up()
{
    Schema::table('directorios', function (Blueprint $table) {
        $table->text('informacion')->nullable()->after('correo');
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
{
    Schema::table('directorios', function (Blueprint $table) {
        $table->dropColumn('informacion');
    });
}
};
