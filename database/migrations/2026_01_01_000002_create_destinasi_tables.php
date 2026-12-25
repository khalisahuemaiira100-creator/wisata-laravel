<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $t) {
            $t->id();
            $t->string('nama_kategori')->unique();
            $t->text('deskripsi')->nullable();
            $t->timestamps();
        });

        Schema::create('destinasi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kategori_id')->constrained('kategori');           // Kategori 1 -- * Destinasi
            $t->foreignId('pengelola_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('nama_destinasi');
            $t->string('slug')->unique();
            $t->text('deskripsi')->nullable();
            $t->string('lokasi')->nullable();
            $t->string('jam_buka')->nullable();
            $t->string('gambar')->nullable();
            $t->text('peta_embed')->nullable();
            $t->decimal('harga_tiket', 12, 2)->default(0);
            $t->unsignedInteger('kuota')->default(0);                        // kuota per hari
            $t->string('status')->default('draft');                          // draft | menunggu_verifikasi | terbit
            $t->timestamps();
        });

        Schema::create('media', function (Blueprint $t) {
            $t->id();
            $t->foreignId('destinasi_id')->constrained('destinasi')->cascadeOnDelete();
            $t->string('tipe');                                              // foto | video | lokasi
            $t->string('url')->nullable();
            $t->decimal('latitude', 10, 7)->nullable();
            $t->decimal('longitude', 10, 7)->nullable();
            $t->timestamps();
        });

        Schema::create('promosi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('destinasi_id')->constrained('destinasi')->cascadeOnDelete();
            $t->string('judul');
            $t->text('isi')->nullable();
            $t->date('tanggal_mulai');
            $t->date('tanggal_selesai');
            $t->string('status')->default('draft');                         // draft | terbit | berakhir
            $t->timestamps();
        });

        Schema::create('popularitas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('destinasi_id')->unique()->constrained('destinasi')->cascadeOnDelete(); // 1 -- 0..1
            $t->unsignedInteger('jumlah_view')->default(0);
            $t->unsignedInteger('jumlah_kunjungan')->default(0);
            $t->decimal('rata_rating', 3, 2)->default(0);
            $t->unsignedInteger('peringkat')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['popularitas', 'promosi', 'media', 'destinasi', 'kategori'] as $tbl) Schema::dropIfExists($tbl);
    }
};
