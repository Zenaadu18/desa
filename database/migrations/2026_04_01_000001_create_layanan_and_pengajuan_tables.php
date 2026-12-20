<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('layanan')) {
            Schema::create('layanan', function (Blueprint $table) {
                $table->id();
                $table->string('nama_layanan');
                $table->string('slug')->unique();
                $table->text('deskripsi')->nullable();
                $table->text('persyaratan')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('pengajuan')) {
            Schema::create('pengajuan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->unsignedBigInteger('layanan_id')->index();
                $table->string('kode_tracking')->index();
                $table->string('status')->default('pending');
                $table->string('no_hp')->nullable();
                $table->string('ttd_path')->nullable();
                $table->text('catatan_admin')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('detail_pengajuan')) {
            Schema::create('detail_pengajuan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pengajuan_id')->constrained('pengajuan')->cascadeOnDelete();
                $table->longText('data_form');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('lampiran_pengajuan')) {
            Schema::create('lampiran_pengajuan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pengajuan_id')->constrained('pengajuan')->cascadeOnDelete();
                $table->string('judul_file');
                $table->string('path_file');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('pengaduans')) {
            Schema::create('pengaduans', function (Blueprint $table) {
                $table->id();
                $table->string('nama_pelapor');
                $table->string('no_hp')->nullable();
                $table->string('judul');
                $table->string('kategori');
                $table->date('tanggal_kejadian');
                $table->text('isi_laporan');
                $table->string('foto_bukti')->nullable();
                $table->enum('status', ['pending', 'diproses', 'selesai'])->default('pending');
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
        Schema::dropIfExists('lampiran_pengajuan');
        Schema::dropIfExists('detail_pengajuan');
        Schema::dropIfExists('pengajuan');
        Schema::dropIfExists('layanan');
    }
};

