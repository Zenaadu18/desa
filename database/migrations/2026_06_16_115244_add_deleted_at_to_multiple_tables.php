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
        if (!Schema::hasColumn('users', 'deleted_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
        if (!Schema::hasColumn('pengajuan', 'deleted_at')) {
            Schema::table('pengajuan', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
        if (!Schema::hasColumn('pengaduans', 'deleted_at')) {
            Schema::table('pengaduans', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('pengajuan', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('pengaduans', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
