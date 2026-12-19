<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('situs', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('slug')->unique();
            $t->string('kategori');            // bangunan, situs, struktur, kawasan
            $t->smallInteger('tahun');         // tahun dibangun
            $t->string('gaya')->nullable();
            $t->string('status')->nullable();  // nasional / provinsi / kota
            $t->string('alamat')->nullable();
            $t->decimal('lat', 10, 7);
            $t->decimal('lng', 10, 7);
            $t->text('deskripsi');
            $t->text('cerita')->nullable();
            $t->string('foto')->nullable();    // nama file di public/img/ atau URL
            $t->string('jam_buka')->nullable();
            $t->string('tiket')->nullable();
            $t->timestamps();
        });

        Schema::create('rute', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('slug')->unique();
            $t->text('deskripsi');
            $t->unsignedSmallInteger('durasi_menit');
            $t->timestamps();
        });

        Schema::create('rute_situs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('rute_id')->constrained('rute')->cascadeOnDelete();
            $t->foreignId('situs_id')->constrained('situs')->cascadeOnDelete();
            $t->unsignedTinyInteger('urutan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rute_situs');
        Schema::dropIfExists('rute');
        Schema::dropIfExists('situs');
    }
};
