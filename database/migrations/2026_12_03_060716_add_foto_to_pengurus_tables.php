<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_md_kwartirsdm') && ! Schema::hasColumn('app_md_kwartirsdm', 'foto')) {
            Schema::table('app_md_kwartirsdm', function (Blueprint $table): void {
                $table->string('foto')->nullable()->after('comt_kwartirsdm');
            });
        }

        if (Schema::hasTable('app_md_gudepsdm') && ! Schema::hasColumn('app_md_gudepsdm', 'foto')) {
            Schema::table('app_md_gudepsdm', function (Blueprint $table): void {
                $table->string('foto')->nullable()->after('comt_gudepsdm');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('app_md_kwartirsdm') && Schema::hasColumn('app_md_kwartirsdm', 'foto')) {
            Schema::table('app_md_kwartirsdm', function (Blueprint $table): void {
                $table->dropColumn('foto');
            });
        }

        if (Schema::hasTable('app_md_gudepsdm') && Schema::hasColumn('app_md_gudepsdm', 'foto')) {
            Schema::table('app_md_gudepsdm', function (Blueprint $table): void {
                $table->dropColumn('foto');
            });
        }
    }
};
