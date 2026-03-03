<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ekstrakurikulers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // aktif | libur | nonaktif
            $table->string('status')->default('aktif');

            // senin | selasa | rabu | ...
            $table->string('day')->nullable();

            // kalau belum pakai relasi siswa, bisa isi manual dulu
            $table->unsignedInteger('members_count')->default(0);

            // path gambar (disimpan via FileUpload)
            $table->string('image')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ekstrakurikulers');
    }
};
