<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('produk_id')->nullable()->constrained('produk')->nullOnDelete();
            $table->string('nama_produk')->nullable();
            $table->string('jenis', 100);
            $table->string('desain', 255);
            $table->string('ukuran', 100);
            $table->text('teks_ucapan');
            $table->string('nama_pengirim', 150);
            $table->string('nama_penerima', 150);
            $table->string('telepon_penerima', 25)->nullable();
            $table->text('alamat_pengiriman');
            $table->date('tanggal_acara');
            $table->string('jam_kirim', 5)->nullable();
            $table->text('catatan')->nullable();
            $table->unsignedBigInteger('harga')->default(0);  // harga awal (estimasi)
            $table->unsignedBigInteger('total')->default(0);  // harga final setelah dikonfirmasi admin
            $table->string('status', 30)->default('menunggu_konfirmasi');
            $table->text('catatan_admin')->nullable();
            $table->string('foto_dokumentasi')->nullable();
            $table->timestamp('dokumentasi_diminta_at')->nullable();
            $table->timestamps();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->string('tipe', 20); // dp | penuh | pelunasan
            $table->unsignedBigInteger('jumlah');
            $table->string('bank_pengirim', 100)->nullable();
            $table->string('bukti');
            $table->string('status', 20)->default('menunggu'); // menunggu | terverifikasi | ditolak
            $table->text('catatan_admin')->nullable();
            $table->timestamp('diverifikasi_at')->nullable();
            $table->timestamps();
        });

        Schema::create('progres_pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 30);
            $table->text('keterangan')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });

        Schema::create('pesan_pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('isi');
            $table->timestamps();
        });

        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pesanan_id')->nullable()->constrained('pesanan')->cascadeOnDelete();
            $table->string('judul');
            $table->text('isi');
            $table->string('url')->nullable();
            $table->timestamp('dibaca_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('pesan_pesanan');
        Schema::dropIfExists('progres_pesanan');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('pesanan');
    }
};
