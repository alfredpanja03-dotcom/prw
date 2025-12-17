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
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id(); // BIGINT AUTO
    $table->string('nik')->unique();
    $table->string('nama');
    $table->enum('jenis_kelamin',['L','P'])->nullable();
    $table->date('tanggal_lahir')->nullable();
    $table->text('alamat')->nullable();
    $table->string('no_hp')->nullable();
    $table->date('tanggal_masuk')->nullable();
    $table->enum('status_pegawai',['aktif','nonaktif'])->default('aktif');

    // login & role
    $table->string('email')->unique();
    $table->string('password');
    $table->enum('role',['pegawai','hrd','manajerial'])->default('pegawai');
    $table->enum('status_akun',['aktif','nonaktif'])->default('aktif');

    $table->string('foto')->nullable();
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};
