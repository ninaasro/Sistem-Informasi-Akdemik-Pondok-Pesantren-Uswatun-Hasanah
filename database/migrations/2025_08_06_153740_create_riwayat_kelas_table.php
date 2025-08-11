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
    Schema::create('riwayat_kelas', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('santri_id');
        $table->unsignedBigInteger('kelas_id');
        $table->date('mulai')->nullable();
        $table->date('selesai')->nullable();
        $table->timestamps();

        $table->foreign('santri_id')->references('id')->on('santris')->onDelete('cascade');
        $table->foreign('kelas_id')->references('id')->on('kelas')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('riwayat_kelas');
    }
};
