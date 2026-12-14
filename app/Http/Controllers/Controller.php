<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

abstract class Controller
{
    /**
     * Hitung jumlah Pembina (id_pandulevel = 6) dan Pelatih (id_pandulevel = 7)
     * per Gudep langsung dari tabel app_md_anggota.
     *
     * @param  Collection<int, object>  $gudeps
     * @return Collection<int, object>
     */
    protected function attachGudepPembinaPelatihCounts(string $connection, Collection $gudeps): Collection
    {
        if ($gudeps->isEmpty() || ! Schema::connection($connection)->hasTable('app_md_anggota')) {
            return $gudeps;
        }

        $gudepIds = $gudeps->pluck('id_gudep')
            ->filter(fn ($id): bool => (int) $id > 0)
            ->map(fn ($id): int => (int) $id)
            ->unique()
            ->values()
            ->all();

        if ($gudepIds === []) {
            return $gudeps;
        }

        $countsByGudep = DB::connection($connection)
            ->table('app_md_anggota')
            ->where('flag_del', 0)
            ->whereIn('id_gudep', $gudepIds)
            ->whereIn('id_pandulevel', [6, 7])
            ->selectRaw('id_gudep, SUM(CASE WHEN id_pandulevel = 6 THEN 1 ELSE 0 END) as pembina_count, SUM(CASE WHEN id_pandulevel = 7 THEN 1 ELSE 0 END) as pelatih_count')
            ->groupBy('id_gudep')
            ->get()
            ->keyBy('id_gudep');

        return $gudeps->map(function (object $gudep) use ($countsByGudep): object {
            $row = $countsByGudep->get($gudep->id_gudep);
            $gudep->jum_pembina = (int) ($row->pembina_count ?? 0);
            $gudep->jum_pelatih = (int) ($row->pelatih_count ?? 0);

            return $gudep;
        });
    }
}
