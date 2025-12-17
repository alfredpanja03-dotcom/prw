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
        Schema::create('izin', function (Blueprint $table)  {
            $table->id();
    $table->foreignId('pegawai_id')->constrained('pegawai')->cascadeOnDelete();

    $table->date('tanggal_mulai');
    $table->date('tanggal_selesai');
    $table->enum('jenis_izin',['izin','sakit','pulang_cepat','lainnya']);
    $table->text('alasan')->nullable();
    $table->enum('status',['menunggu','disetujui','ditolak'])->default('menunggu');

    $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('izins');
    }
};
