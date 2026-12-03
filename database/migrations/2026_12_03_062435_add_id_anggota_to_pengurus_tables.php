<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_md_kwartirsdm') && ! Schema::hasColumn('app_md_kwartirsdm', 'id_anggota')) {
            Schema::table('app_md_kwartirsdm', function (Blueprint $table): void {
                $table->unsignedBigInteger('id_anggota')->nullable()->index()->after('id_instansi');
            });
        }

        if (Schema::hasTable('app_md_gudepsdm') && ! Schema::hasColumn('app_md_gudepsdm', 'id_anggota')) {
            Schema::table('app_md_gudepsdm', function (Blueprint $table): void {
                $table->unsignedBigInteger('id_anggota')->nullable()->index()->after('id_gudep');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('app_md_kwartirsdm') && Schema::hasColumn('app_md_kwartirsdm', 'id_anggota')) {
            Schema::table('app_md_kwartirsdm', function (Blueprint $table): void {
                $table->dropIndex(['id_anggota']);
                $table->dropColumn('id_anggota');
            });
        }

        if (Schema::hasTable('app_md_gudepsdm') && Schema::hasColumn('app_md_gudepsdm', 'id_anggota')) {
            Schema::table('app_md_gudepsdm', function (Blueprint $table): void {
                $table->dropIndex(['id_anggota']);
                $table->dropColumn('id_anggota');
            });
        }
    }
};
