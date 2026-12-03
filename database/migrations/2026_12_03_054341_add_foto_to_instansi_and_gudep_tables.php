<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_md_instansi') && ! Schema::hasColumn('app_md_instansi', 'foto')) {
            Schema::table('app_md_instansi', function (Blueprint $table): void {
                $table->string('foto')->nullable()->after('media_tiktok');
            });
        }

        if (Schema::hasTable('app_md_gudep') && ! Schema::hasColumn('app_md_gudep', 'foto')) {
            Schema::table('app_md_gudep', function (Blueprint $table): void {
                $table->string('foto')->nullable()->after('media_tiktok');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('app_md_instansi') && Schema::hasColumn('app_md_instansi', 'foto')) {
            Schema::table('app_md_instansi', function (Blueprint $table): void {
                $table->dropColumn('foto');
            });
        }

        if (Schema::hasTable('app_md_gudep') && Schema::hasColumn('app_md_gudep', 'foto')) {
            Schema::table('app_md_gudep', function (Blueprint $table): void {
                $table->dropColumn('foto');
            });
        }
    }
};
