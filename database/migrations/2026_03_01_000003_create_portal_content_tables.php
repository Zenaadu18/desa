<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('beritas')) {
            Schema::create('beritas', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->string('slug')->unique();
                $table->text('konten');
                $table->string('gambar')->nullable();
                $table->integer('view_count')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('galeris')) {
            Schema::create('galeris', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->string('foto');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('announcements')) {
            Schema::create('announcements', function (Blueprint $table) {
                $table->id();
                $table->string('content');
                $table->boolean('is_active')->default(true);
                $table->integer('order')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('peraturans')) {
            Schema::create('peraturans', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->string('nomor');
                $table->integer('tahun');
                $table->enum('jenis', ['PERDA', 'PERGUB', 'UU', 'SK']);
                $table->string('file_path');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('info_publiks')) {
            Schema::create('info_publiks', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->enum('kategori', ['PKB', 'NJKB', 'PAD', 'ASET']);
                $table->text('keterangan')->nullable();
                $table->string('file_lampiran')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('info_publiks');
        Schema::dropIfExists('peraturans');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('galeris');
        Schema::dropIfExists('beritas');
    }
};

