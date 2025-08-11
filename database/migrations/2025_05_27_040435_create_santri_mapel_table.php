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
        Schema::create('santri_mapel', function (Blueprint $table) {
            $table->unsignedBigInteger('id_santri');
            $table->unsignedBigInteger('kode_mapel');
            $table->timestamps();
            
            $table->primary(['id_santri', 'kode_mapel']);
            $table->foreign('id_santri')->references('id')->on('santris')->onDelete('cascade');
            $table->foreign('kode_mapel')->references('kode_mapel')->on('mapels')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('santri_mapel');
    }
};
