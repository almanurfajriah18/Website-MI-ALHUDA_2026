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
        Schema::table('sepatah_katas', function (Blueprint $table) {
            $table->string('nama')->nullable()->after('id');
            $table->string('jabatan')->nullable()->after('nama');
            $table->string('foto')->nullable()->after('jabatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sepatah_katas', function (Blueprint $table) {
            $table->dropColumn(['nama', 'jabatan', 'foto']);
        });
    }
};
