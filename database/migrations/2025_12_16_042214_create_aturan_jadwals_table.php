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
        Schema::create('aturan_jadwals', function (Blueprint $table) {
            $table->id();
    $table->date('tanggal');
    $table->enum('status_hari',['kerja','libur']);
    $table->time('jam_masuk')->nullable();
    $table->time('jam_pulang')->nullable();
    $table->string('keterangan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aturan_jadwals');
    }
};
