<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $baseDir = storage_path('app/public/upl');
        if (! is_dir($baseDir)) {
            $fallbackDir = base_path('upl');
            if (! is_dir($fallbackDir)) {
                return;
            }
            $baseDir = $fallbackDir;
        }

        $mappings = [
            [
                'folder' => 'kwartir_foto',
                'table' => 'app_md_instansi',
                'pk' => 'id_instansi',
                'pattern' => '/^kwartir(?:([123]))?_(\d+)\.(png|jpe?g|webp|bmp|gif)$/i',
                'has_slot' => true,
            ],
            [
                'folder' => 'kwartirsdm_foto',
                'table' => 'app_md_kwartirsdm',
                'pk' => 'id_kwartirsdm',
                'pattern' => '/^kwartirsdm_(\d+)\.(png|jpe?g|webp|bmp|gif)$/i',
                'has_slot' => false,
            ],
            [
                'folder' => 'gudep_foto',
                'table' => 'app_md_gudep',
                'pk' => 'id_gudep',
                'pattern' => '/^gudep(?:([123]))?_(\d+)\.(png|jpe?g|webp|bmp|gif)$/i',
                'has_slot' => true,
            ],
            [
                'folder' => 'gudepsdm_foto',
                'table' => 'app_md_gudepsdm',
                'pk' => 'id_gudepsdm',
                'pattern' => '/^gudepsdm_(\d+)\.(png|jpe?g|webp|bmp|gif)$/i',
                'has_slot' => false,
            ],
        ];

        foreach ($mappings as $cfg) {
            $this->importFolderPhotos($baseDir, $cfg);
        }
    }

    /**
     * @param  array{folder: string, table: string, pk: string, pattern: string, has_slot: bool}  $cfg
     */
    private function importFolderPhotos(string $baseDir, array $cfg): void
    {
        $folderPath = $baseDir.DIRECTORY_SEPARATOR.$cfg['folder'];
        if (! is_dir($folderPath)) {
            return;
        }

        if (! Schema::hasTable($cfg['table']) || ! Schema::hasColumn($cfg['table'], 'foto')) {
            return;
        }

        $files = scandir($folderPath);
        if (! is_array($files)) {
            return;
        }

        /** @var array<int, array{priority: int, path: string}> $bestById */
        $bestById = [];
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }
            if (! preg_match($cfg['pattern'], $file, $m)) {
                continue;
            }
            if (@getimagesize($folderPath.DIRECTORY_SEPARATOR.$file) === false) {
                continue;
            }

            if ($cfg['has_slot']) {
                $priority = $m[1] === '' ? 0 : (int) $m[1];
                $recordId = (int) $m[2];
            } else {
                $priority = 0;
                $recordId = (int) $m[1];
            }

            if ($recordId <= 0) {
                continue;
            }

            if (! isset($bestById[$recordId]) || $priority < $bestById[$recordId]['priority']) {
                $bestById[$recordId] = [
                    'priority' => $priority,
                    'path' => 'upl/'.$cfg['folder'].'/'.$file,
                ];
            }
        }

        foreach ($bestById as $recordId => $info) {
            DB::table($cfg['table'])
                ->where($cfg['pk'], $recordId)
                ->where(function ($q): void {
                    $q->whereNull('foto')
                        ->orWhere('foto', '')
                        ->orWhere('foto', '-');
                })
                ->update(['foto' => $info['path']]);
        }
    }

    public function down(): void
    {
        // Non-destructive photo import; intentionally left empty.
    }
};
