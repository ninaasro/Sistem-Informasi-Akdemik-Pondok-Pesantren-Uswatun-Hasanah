<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTelegramChatIdToTables extends Migration
{
    public function up()
    {
        // Tambah telegram_chat_id ke tabel santris
        Schema::table('santris', function (Blueprint $table) {
            $table->string('telegram_chat_id')->nullable();
            $table->boolean('telegram_verified')->default(false);
        });

        // Tambah telegram_chat_id ke tabel wali_santris
        Schema::table('wali_santris', function (Blueprint $table) {
            $table->string('telegram_chat_id')->nullable();
            $table->boolean('telegram_verified')->default(false);
            $table->string('telegram_username')->nullable();
        });
    }

    public function down()
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->dropColumn(['telegram_chat_id', 'telegram_verified']);
        });

        Schema::table('wali_santris', function (Blueprint $table) {
            $table->dropColumn(['telegram_chat_id', 'telegram_verified', 'telegram_username']);
        });
    }
}