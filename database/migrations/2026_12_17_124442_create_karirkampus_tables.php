<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin','perusahaan','pelamar'])->default('pelamar')->index();
        });

        Schema::create('bidang', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        Schema::create('perusahaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('nama');
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        Schema::create('pelamar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('no_hp', 20)->nullable();
            $table->string('cv_path')->nullable();
            $table->timestamps();
        });

        Schema::create('lowongan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perusahaan_id')->constrained('perusahaan')->cascadeOnDelete();
            $table->foreignId('bidang_id')->constrained('bidang')->restrictOnDelete();
            $table->string('judul')->index();
            $table->text('deskripsi');
            $table->enum('jenis', ['kerja','magang']);
            $table->dateTime('batas_waktu')->index();
            $table->timestamps();
        });

        Schema::create('lamaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lowongan_id')->constrained('lowongan')->cascadeOnDelete();
            $table->foreignId('pelamar_id')->constrained('pelamar')->cascadeOnDelete();
            $table->enum('status', ['menunggu','diterima','ditolak'])->default('menunggu');
            $table->timestamps();
            $table->unique(['lowongan_id','pelamar_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lamaran');
        Schema::dropIfExists('lowongan');
        Schema::dropIfExists('pelamar');
        Schema::dropIfExists('perusahaan');
        Schema::dropIfExists('bidang');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('role'));
    }
};