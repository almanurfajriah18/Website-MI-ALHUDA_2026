<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('program_unggulans', function (Blueprint $table) {
            $table->string('name')->after('id');
            $table->string('slug')->unique()->after('name');
            $table->text('description')->nullable()->after('slug');
            $table->string('status')->default('aktif')->after('description');
            $table->json('days')->nullable()->after('status');
            $table->string('image')->nullable()->after('days');
            $table->string('instagram_link')->nullable()->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('program_unggulans', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'slug',
                'description',
                'status',
                'days',
                'image',
                'instagram_link',
            ]);
        });
    }
};
