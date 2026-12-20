<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('profiles')) {
            Schema::create('profiles', function (Blueprint $table) {
                $table->id();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('officials')) {
            Schema::create('officials', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('position');
                $table->enum('category', ['pemdes', 'bpd']);
                $table->string('photo')->nullable();
                $table->text('task_function')->nullable();
                $table->string('profile', 1000)->default('');
                $table->integer('order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('organization_structures')) {
            Schema::create('organization_structures', function (Blueprint $table) {
                $table->id();
                $table->string('image');
                $table->string('title')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_structures');
        Schema::dropIfExists('officials');
        Schema::dropIfExists('profiles');
    }
};

