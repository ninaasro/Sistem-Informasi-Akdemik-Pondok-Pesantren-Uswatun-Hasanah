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
        Schema::create('mapel_kelas', function (Blueprint $table) {
            $table->unsignedBigInteger('kode_mapel');
            $table->unsignedBigInteger('kelas_id');
            $table->timestamps();
            
            $table->primary(['kode_mapel', 'kelas_id']);
            
            $table->foreign('kode_mapel')
                  ->references('kode_mapel')
                  ->on('mapels')
                  ->onDelete('cascade');
                  
            $table->foreign('kelas_id')
                  ->references('id')
                  ->on('kelas')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mapel_kelas');
    }
};
