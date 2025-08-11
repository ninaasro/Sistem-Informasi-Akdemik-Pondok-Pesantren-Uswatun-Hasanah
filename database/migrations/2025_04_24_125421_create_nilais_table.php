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
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();

            // Foreign keys - bigint unsigned
            $table->unsignedBigInteger('kode_mapel');
            $table->unsignedBigInteger('kode_kelas');
            $table->unsignedBigInteger('id_guru');
            $table->unsignedBigInteger('id_santri');

            // Nilai
            $table->float('nilai_harian')->nullable();
            $table->float('nilai_uts')->nullable();
            $table->float('nilai_uas')->nullable();
            $table->float('rata_rata')->nullable();

            $table->timestamps();

            // Constraints
            $table->foreign('kode_mapel')->references('kode_mapel')->on('mapels')->onDelete('cascade');
            $table->foreign('kode_kelas')->references('id')->on('kelas')->onDelete('cascade');
            $table->foreign('id_guru')->references('id')->on('gurus')->onDelete('cascade');
            $table->foreign('id_santri')->references('id')->on('santris')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('nilais');
    }
};
