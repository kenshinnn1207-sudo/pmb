<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false);
        });

        Schema::create('gelombang', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->date('mulai');
            $table->date('selesai');
            $table->unsignedInteger('biaya_formulir')->nullable(); // 0 = gratis, null = belum ditentukan
            $table->unsignedInteger('biaya_masuk')->nullable();
            $table->timestamps();
        });

        Schema::create('pendaftar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('gelombang_id')->nullable()->constrained('gelombang');
            $table->string('nomor')->nullable()->unique();
            $table->string('nama_lengkap');
            $table->string('nisn', 10)->unique();
            $table->string('nik', 16);
            $table->string('jenis_kelamin', 1);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->string('asal_sekolah');
            $table->string('nama_ayah');
            $table->string('nama_ibu');
            $table->string('pekerjaan_ortu')->nullable();
            $table->string('wa_ortu', 20);
            $table->string('keterampilan');
            $table->string('beasiswa')->nullable();
            $table->string('status')->default('draf');
            $table->text('catatan')->nullable();
            $table->timestamp('dikirim_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('berkas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftar_id')->constrained('pendaftar')->cascadeOnDelete();
            $table->string('jenis');
            $table->string('path');
            $table->timestamps();
            $table->unique(['pendaftar_id', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berkas');
        Schema::dropIfExists('pendaftar');
        Schema::dropIfExists('gelombang');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_admin'));
    }
};
