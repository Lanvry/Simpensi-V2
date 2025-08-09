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
         Schema::create('letters', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->unique();
            $table->string('nomor_agenda')->nullable();
            $table->string('pengirim');
            $table->string('penerima');
            $table->date('tanggal_surat');
            $table->date('tanggal_terima')->nullable();
            $table->string('lampiran')->nullable();
            $table->string('jenis');
            $table->int('responded')->default(0); 
            $table->string('lokasi')->nullable();
            $table->string('alamat')->nullable();
            $table->integer('balasan_surat')->nullable(); // Jika bukan wajib, sebaiknya nullable

            // ✅ Relasi dengan tabel `classifications`
            $table->foreignId('klasifikasi_kode')
                ->constrained('classifications')
                ->onDelete('cascade');

            // ❌ Typo: `string9` harusnya `string`
            $table->string('keterangan')->nullable();
            $table->string('author')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('letters');
    }
};
