<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'setting_key')) {
                $table->string('setting_key')->nullable()->unique()->after('id');
            }

            if (!Schema::hasColumn('settings', 'setting_value')) {
                $table->text('setting_value')->nullable()->after('setting_key');
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (Schema::hasColumn('settings', 'setting_value')) {
                $table->dropColumn('setting_value');
            }

            if (Schema::hasColumn('settings', 'setting_key')) {
                $table->dropColumn('setting_key');
            }
        });
    }
};