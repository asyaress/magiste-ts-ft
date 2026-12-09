<?php

namespace App\Support;

use App\Models\Publication;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/**
 * Impor data dari Google Sheets lama (versi "publish to web", CSV).
 * Baris lanjutan (kolom judul kosong) digabung ke data sebelumnya: nama tim & mahasiswa yang ditulis bertumpuk.
 */
class PublicationImporter
{
    public const SHEET = 'https://docs.google.com/spreadsheets/d/e/2PACX-1vTFDQZ5DI-Q2ptRsZ-Vi1XQJuiGn74ox81uyNuIt0Qe0xnzwZm0T0qkkn5LkWxCiGJkguWPgx-1jDZM/pub?single=true&output=csv&gid=';

    public const GIDS = [
        'penelitian' => '1445544095',
        'pengabdian' => '1963231062',
        'kerjasama' => '131723672',
        'jurnal' => '1253389187',
        'buku' => '1773888539',
        'hki' => '463419090',
    ];

    /** @return array<string,int> jumlah data yang diimpor per jenis */
    public function run(array $types, bool $replace = false, ?callable $csvLoader = null): array
    {
        $result = [];
        foreach ($types as $type) {
            $csv = $csvLoader ? $csvLoader($type) : Http::timeout(30)->get(self::SHEET . self::GIDS[$type])->throw()->body();
            $records = $this->parse($type, $csv);

            DB::transaction(function () use ($type, $records, $replace) {
                if ($replace) {
                    Publication::where('type', $type)->delete();
                }
                $order = (int) Publication::where('type', $type)->max('sort_order');
                foreach ($records as $r) {
                    Publication::create($r + ['type' => $type, 'is_active' => true, 'sort_order' => ++$order]);
                }
            });
            $result[$type] = count($records);
        }
        return $result;
    }

    public function parse(string $type, string $csv): array
    {
        $rows = array_map(fn ($line) => array_map(fn ($c) => trim(str_replace("\u{00A0}", ' ', $c)), $line), $this->csvRows($csv));

        // Cari baris judul kolom (diawali "No")
        $start = null;
        foreach ($rows as $i => $row) {
            if (strcasecmp($row[0] ?? '', 'No') === 0) {
                $start = $i + 1;
                break;
            }
        }
        if ($start === null) {
            return [];
        }

        $records = [];
        $cur = null;
        foreach (array_slice($rows, $start) as $row) {
            $row = array_pad($row, 10, '');
            $title = $this->clean($row[1]);

            if ($type === 'kerjasama') {
                if ($title === '') {
                    continue; // kolom kanan berisi rekap per tingkat — dihitung otomatis sekarang
                }
                $records[] = [
                    'title' => $title,
                    'activity' => $this->clean($row[2]) ?: null,
                    'field' => $this->clean($row[3]) ?: null,
                    'level' => $this->level($row[4]),
                    'benefit' => $this->clean($row[5]) ?: null,
                    'link' => $this->url($row[6]),
                ];
                continue;
            }

            if (in_array($type, ['penelitian', 'pengabdian'], true)) {
                $team = array_filter([$this->name($row[2]), $this->name($row[8] ?? '')]);
                $student = $this->name($row[5]);
                if ($title !== '') {
                    if ($cur) {
                        $records[] = $cur;
                    }
                    $cur = [
                        'title' => $title,
                        'authors' => $team,
                        'funding_source' => $this->clean($row[3]) ?: null,
                        'funding_amount' => $this->money($row[4]),
                        'students' => $student ? [$student] : [],
                    ];
                } elseif ($cur) {
                    $cur['authors'] = array_merge($cur['authors'], $team);
                    if ($student) {
                        $cur['students'][] = $student;
                    }
                }
                continue;
            }

            // jurnal, buku, hki: satu baris = satu data
            if ($title === '') {
                continue;
            }
            $rec = ['title' => $title, 'authors' => $this->clean($row[2]) ?: null];
            if ($type === 'jurnal') {
                $rec['citations'] = is_numeric($row[3]) ? (int) $row[3] : null;
                $rec['link'] = $this->url($row[4]);
            } else {
                $rec['link'] = $this->url($row[3]);
            }
            $records[] = $rec;
        }
        if ($cur) {
            $records[] = $cur;
        }

        return array_map(function ($r) {
            foreach (['authors', 'students'] as $k) {
                if (isset($r[$k]) && is_array($r[$k])) {
                    $r[$k] = $r[$k] ? implode("\n", array_values(array_unique($r[$k]))) : null;
                }
            }
            return $r;
        }, $records);
    }

    private function csvRows(string $csv): array
    {
        $h = fopen('php://temp', 'r+');
        fwrite($h, preg_replace('/^\xEF\xBB\xBF/', '', $csv));
        rewind($h);
        $rows = [];
        while (($r = fgetcsv($h)) !== false) {
            $rows[] = $r;
        }
        fclose($h);
        return $rows;
    }

    private function clean(string $s): string
    {
        return trim(preg_replace('/[ \t]+/', ' ', preg_replace('/\s*\R\s*/', ' ', $s)));
    }

    /** "1.Dr. Ir. X" → "Dr. Ir. X" */
    private function name(string $s): string
    {
        return trim(preg_replace('/^\d+\s*\.\s*/', '', $this->clean($s)));
    }

    /** "10.000.000,00" / "119.370.000" → 10000000 / 119370000 */
    private function money(string $s): ?int
    {
        $s = preg_replace('/,\d{1,2}$/', '', trim($s));
        $d = preg_replace('/\D/', '', $s);
        return $d === '' ? null : (int) $d;
    }

    private function url(string $s): ?string
    {
        $s = trim($s);
        return preg_match('~^https?://~i', $s) ? $s : null;
    }

    private function level(string $s): ?string
    {
        foreach (Publication::LEVELS as $lv) {
            if (strcasecmp(trim($s), $lv) === 0) {
                return $lv;
            }
        }
        return $this->clean($s) ?: null;
    }
}
