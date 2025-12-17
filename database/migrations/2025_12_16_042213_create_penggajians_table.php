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
        Schema::create('penggajians', function (Blueprint $table) {
            $table->id();
    $table->foreignId('pegawai_id')->constrained('pegawai')->cascadeOnDelete();

    $table->integer('bulan');
    $table->integer('tahun');

    $table->decimal('gaji_pokok',12,2)->default(0);
    $table->decimal('tunjangan',12,2)->default(0);
    $table->decimal('bonus',12,2)->default(0);
    $table->decimal('potongan',12,2)->default(0);
    $table->decimal('total_gaji',12,2)->default(0);

    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penggajians');
    }
};
