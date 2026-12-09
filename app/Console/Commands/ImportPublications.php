<?php

namespace App\Console\Commands;

use App\Models\Publication;
use App\Support\AdminRegistry;
use App\Support\PublicationImporter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ImportPublications extends Command
{
    protected $signature = 'publikasi:import {type?* : penelitian, pengabdian, kerjasama, jurnal, buku, hki (kosong = semua)} {--replace : hapus data jenis tersebut sebelum impor}';

    protected $description = 'Impor data Kinerja & Publikasi dari Google Sheets lama';

    public function handle(PublicationImporter $importer): int
    {
        $types = $this->argument('type') ?: array_keys(Publication::TYPES);
        foreach ($types as $t) {
            if (!isset(PublicationImporter::GIDS[$t])) {
                $this->error("Jenis tidak dikenal: $t");
                return self::FAILURE;
            }
            if (!$this->option('replace') && Publication::where('type', $t)->exists()) {
                $this->warn("Lewati $t: sudah ada data (pakai --replace untuk menimpa).");
                $types = array_diff($types, [$t]);
            }
        }

        foreach ($importer->run(array_values($types), (bool) $this->option('replace')) as $t => $n) {
            $this->info(str_pad(Publication::typeLabel($t), 32) . " $n data");
        }
        foreach (AdminRegistry::CACHE_KEYS as $k) {
            Cache::forget($k);
        }
        return self::SUCCESS;
    }
}
