<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kontaks')) {
            Schema::create('kontaks', function (Blueprint $table) {
                $table->id();
                $table->text('address')->nullable();
                $table->text('maps_embed_url')->nullable();
                $table->text('maps_link')->nullable();
                $table->string('phone')->nullable();
                $table->string('whatsapp')->nullable();
                $table->string('email')->nullable();
                $table->json('socials')->nullable();
                $table->timestamps();
            });

            return;
        }

        if (! Schema::hasColumn('kontaks', 'maps_link')) {
            Schema::table('kontaks', function (Blueprint $table) {
                $table->text('maps_link')->nullable()->after('maps_embed_url');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('kontaks', 'maps_link')) {
            Schema::table('kontaks', function (Blueprint $table) {
                $table->dropColumn('maps_link');
            });
        }
    }
};
