<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pastikan database hasil import SQL lama di cPanel tetap sinkron
     * dengan kolom terbaru tanpa menghapus data yang sudah ada.
     */
    public function up(): void
    {
        if (Schema::hasTable('penduduks')) {
            Schema::table('penduduks', function (Blueprint $table) {
                if (!Schema::hasColumn('penduduks', 'no_kk')) {
                    $table->string('no_kk', 16)->nullable()->index()->after('nik');
                }
                if (!Schema::hasColumn('penduduks', 'tempat_lahir')) {
                    $table->string('tempat_lahir')->nullable()->after('nama');
                }
                if (!Schema::hasColumn('penduduks', 'tanggal_lahir')) {
                    $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
                }
                if (!Schema::hasColumn('penduduks', 'dusun')) {
                    $table->string('dusun', 50)->nullable()->index()->after('jenis_kelamin');
                }
                if (!Schema::hasColumn('penduduks', 'rw')) {
                    $table->string('rw', 10)->nullable()->after('dusun');
                }
                if (!Schema::hasColumn('penduduks', 'rt')) {
                    $table->string('rt', 10)->nullable()->after('rw');
                }
                if (!Schema::hasColumn('penduduks', 'status_dasar')) {
                    $table->string('status_dasar', 20)->default('hidup')->index()->after('penerima_blt_dd');
                }
                if (!Schema::hasColumn('penduduks', 'tanggal_peristiwa')) {
                    $table->date('tanggal_peristiwa')->nullable()->after('status_dasar');
                }
                if (!Schema::hasColumn('penduduks', 'keterangan')) {
                    $table->text('keterangan')->nullable()->after('tanggal_peristiwa');
                }
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'nik')) {
                    $table->string('nik', 16)->nullable()->index()->after('id');
                }
                if (!Schema::hasColumn('users', 'fcm_token')) {
                    $table->string('fcm_token')->nullable()->after('password');
                }
                if (!Schema::hasColumn('users', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }

        if (Schema::hasTable('pengajuan')) {
            Schema::table('pengajuan', function (Blueprint $table) {
                if (!Schema::hasColumn('pengajuan', 'no_hp')) {
                    $table->string('no_hp')->nullable()->after('status');
                }
                if (!Schema::hasColumn('pengajuan', 'ttd_path')) {
                    $table->string('ttd_path')->nullable()->after('no_hp');
                }
                if (!Schema::hasColumn('pengajuan', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }

        if (Schema::hasTable('pengaduans')) {
            Schema::table('pengaduans', function (Blueprint $table) {
                if (!Schema::hasColumn('pengaduans', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }
    }

    public function down(): void
    {
        // Sengaja dikosongkan agar tidak menghapus kolom data produksi saat rollback
    }
};

