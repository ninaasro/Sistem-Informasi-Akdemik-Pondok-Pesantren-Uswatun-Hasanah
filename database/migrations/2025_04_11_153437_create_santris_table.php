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
        Schema::create('santris', function (Blueprint $table) {
            $table->id();
            $table->string('nis');
            $table->string('nama_santri');
            $table->enum('jk', ['Laki-laki', 'Perempuan']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->text('alamat');

            $table->unsignedBigInteger('wali_id');   // foreign key ke wali santri
            $table->unsignedBigInteger('kelas_id');  // foreign key ke kelas

            $table->string('no_hp');
            $table->string('foto')->nullable();
            $table->enum('jenjang', ['MI', 'MTS', 'MA']);
            $table->enum('status_aktif', ['Aktif', 'Tidak Aktif']);
            $table->timestamps();

            // Relasi ke wali santri
            $table->foreign('wali_id')->references('id')->on('wali_santris')->onDelete('cascade');

            // Relasi ke kelas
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
        Schema::dropIfExists('santris');
    }
};
