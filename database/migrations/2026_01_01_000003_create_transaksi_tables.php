<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pemesanan_tiket', function (Blueprint $t) {
            $t->id();
            $t->string('kode_booking')->unique();
            $t->foreignId('user_id')->constrained('users');                  // User 1 -- * Pemesanan
            $t->foreignId('destinasi_id')->constrained('destinasi');         // Destinasi 1 -- * Pemesanan
            $t->string('nama_pemesan');
            $t->string('email');
            $t->string('no_hp')->nullable();
            $t->date('tanggal_kunjungan');
            $t->unsignedInteger('jumlah_tiket');
            $t->decimal('total_bayar', 12, 2);
            $t->string('status')->default('menunggu_bayar');                // menunggu_bayar | lunas | batal | selesai
            $t->timestamp('kedaluwarsa_at')->nullable();
            $t->timestamps();
            $t->index(['destinasi_id', 'tanggal_kunjungan', 'status']);
        });

        Schema::create('pembayaran', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pemesanan_id')->unique()->constrained('pemesanan_tiket')->cascadeOnDelete(); // 1 -- 0..1
            $t->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete(); // Admin memverifikasi
            $t->string('order_id')->unique();
            $t->decimal('jumlah', 12, 2);
            $t->string('metode')->nullable();
            $t->string('status')->default('pending');                       // pending | lunas | gagal | kedaluwarsa
            $t->string('snap_token')->nullable();
            $t->string('payment_url')->nullable();
            $t->string('bukti_bayar')->nullable();
            $t->text('catatan')->nullable();
            $t->timestamp('dibayar_at')->nullable();
            $t->timestamps();
        });

        Schema::create('etiket', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pemesanan_id')->unique()->constrained('pemesanan_tiket')->cascadeOnDelete(); // 1 -- 0..1
            $t->string('kode_tiket')->unique();
            $t->date('tanggal_terbit');
            $t->timestamp('digunakan_at')->nullable();                       // diisi saat divalidasi pengelola
            $t->timestamps();
        });

        Schema::create('ulasan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('destinasi_id')->constrained('destinasi')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users');
            $t->unsignedTinyInteger('rating');                               // 1-5
            $t->text('komentar')->nullable();
            $t->string('status')->default('terbit');                         // terbit | disembunyikan
            $t->timestamps();
            $t->unique(['destinasi_id', 'user_id']);
        });

        Schema::create('notifikasi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->string('jenis');
            $t->string('status_kirim')->default('antrean');                 // antrean | terkirim | gagal
            $t->json('payload')->nullable();
            $t->timestamps();
        });

        Schema::create('audit_log', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('aksi');
            $t->string('nama_tabel');
            $t->unsignedBigInteger('record_id')->nullable();
            $t->json('data_lama')->nullable();
            $t->json('data_baru')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['audit_log', 'notifikasi', 'ulasan', 'etiket', 'pembayaran', 'pemesanan_tiket'] as $tbl) Schema::dropIfExists($tbl);
    }
};
