<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sarana_prasaranas', function (Blueprint $table) {
            $table->string('name')->nullable()->after('id');
            $table->text('description')->nullable()->after('name');
            $table->string('image')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('sarana_prasaranas', function (Blueprint $table) {
            $table->dropColumn(['name', 'description', 'image']);
        });
    }
};
