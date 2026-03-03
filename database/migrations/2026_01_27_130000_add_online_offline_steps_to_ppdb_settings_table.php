<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ppdb_settings', function (Blueprint $table) {
            $table->text('requirements_online')->nullable()->after('requirements');
            $table->text('requirements_offline')->nullable()->after('requirements_online');
            $table->text('steps_online')->nullable()->after('steps');
            $table->text('steps_offline')->nullable()->after('steps_online');
        });
    }

    public function down(): void
    {
        Schema::table('ppdb_settings', function (Blueprint $table) {
            $table->dropColumn([
                'requirements_online',
                'requirements_offline',
                'steps_online',
                'steps_offline',
            ]);
        });
    }
};
