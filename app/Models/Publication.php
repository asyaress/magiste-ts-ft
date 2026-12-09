<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/** Data kinerja & publikasi prodi (pengganti Google Sheets). */
class Publication extends Model
{
    protected $fillable = [
        'type', 'title', 'authors', 'year', 'funding_source', 'funding_amount', 'students',
        'activity', 'field', 'level', 'benefit', 'citations', 'link', 'is_active', 'sort_order',
    ];

    protected $casts = ['is_active' => 'boolean', 'year' => 'integer', 'funding_amount' => 'integer', 'citations' => 'integer'];

    public const LEVELS = ['Lokal', 'Wilayah', 'Nasional', 'Internasional'];

    /**
     * Konfigurasi tiap jenis: label, ikon, isian di form admin, label kolom.
     * fields: kolom yang dipakai jenis ini (selain title).
     */
    public const TYPES = [
        'penelitian' => [
            'label' => 'Penelitian', 'icon' => 'fa-flask', 'title' => 'Judul penelitian', 'authors' => 'Tim peneliti',
            'fields' => ['authors', 'year', 'funding_source', 'funding_amount', 'students', 'link'],
        ],
        'pengabdian' => [
            'label' => 'Pengabdian kepada Masyarakat', 'short' => 'Pengabdian', 'icon' => 'fa-hands-helping', 'title' => 'Judul kegiatan', 'authors' => 'Tim pelaksana',
            'fields' => ['authors', 'year', 'funding_source', 'funding_amount', 'students', 'link'],
        ],
        'kerjasama' => [
            'label' => 'Kerjasama', 'icon' => 'fa-handshake', 'title' => 'Mitra / judul kerjasama', 'authors' => 'Penanggung jawab',
            'fields' => ['activity', 'field', 'level', 'year', 'benefit', 'link'],
        ],
        'jurnal' => [
            'label' => 'Publikasi Jurnal & Sitasi', 'short' => 'Jurnal', 'icon' => 'fa-file-alt', 'title' => 'Judul publikasi', 'authors' => 'Penulis',
            'fields' => ['authors', 'year', 'citations', 'link'],
        ],
        'buku' => [
            'label' => 'Publikasi Buku', 'short' => 'Buku', 'icon' => 'fa-book', 'title' => 'Judul buku', 'authors' => 'Penulis',
            'fields' => ['authors', 'year', 'link'],
        ],
        'hki' => [
            'label' => 'Hak Kekayaan Intelektual', 'short' => 'HKI', 'icon' => 'fa-certificate', 'title' => 'Judul HKI', 'authors' => 'Pemegang / penulis',
            'fields' => ['authors', 'year', 'link'],
        ],
    ];

    /** Label kolom (dipakai form admin, tabel publik, ekspor). */
    public const FIELD_LABELS = [
        'authors' => 'Penulis', 'year' => 'Tahun', 'funding_source' => 'Sumber dana', 'funding_amount' => 'Jumlah dana (Rp)',
        'students' => 'Mahasiswa terlibat', 'activity' => 'Bentuk kegiatan', 'field' => 'Bidang', 'level' => 'Tingkat',
        'benefit' => 'Manfaat', 'citations' => 'Jumlah sitasi', 'link' => 'Link bukti',
    ];

    public static function typeLabel(string $type, bool $short = false): string
    {
        $t = self::TYPES[$type] ?? null;
        return $t ? ($short ? ($t['short'] ?? $t['label']) : $t['label']) : $type;
    }

    public static function fieldLabel(string $type, string $field): string
    {
        if ($field === 'authors') {
            return self::TYPES[$type]['authors'] ?? 'Penulis';
        }
        return self::FIELD_LABELS[$field] ?? $field;
    }

    public static function uses(string $type, string $field): bool
    {
        return in_array($field, self::TYPES[$type]['fields'] ?? [], true);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }

    /** Daftar nama dari isian multi-baris. */
    public function listOf(string $field): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->{$field}))));
    }

    public function getRupiahAttribute(): ?string
    {
        return $this->funding_amount ? 'Rp ' . number_format($this->funding_amount, 0, ',', '.') : null;
    }

    /** Angka ringkasan untuk satu jenis (dihitung dari data, bukan diketik manual). */
    public static function summary(string $type, ?Collection $items = null): array
    {
        $items ??= static::active()->where('type', $type)->get();
        $n = $items->count();
        $out = [['value' => $n, 'label' => 'Jumlah ' . strtolower(self::typeLabel($type, true))]];

        if (in_array($type, ['penelitian', 'pengabdian'], true)) {
            // Rumus sama dengan tabel LKPS lama: jumlah mahasiswa terlibat ÷ jumlah judul × 100%
            $students = $items->sum(fn ($p) => count($p->listOf('students')));
            $out[] = ['value' => $students, 'label' => 'Mahasiswa terlibat'];
            $out[] = ['value' => $n ? str_replace('.', ',', (string) round($students / $n * 100, 1)) . '%' : '0%', 'label' => 'Persentase pelibatan mahasiswa', 'hint' => 'jumlah mahasiswa terlibat ÷ jumlah judul'];
            $total = $items->sum('funding_amount');
            $out[] = ['value' => $total ? 'Rp ' . self::shortMoney($total) : '-', 'label' => 'Total dana'];
        } elseif ($type === 'jurnal') {
            $out[] = ['value' => (int) $items->sum('citations'), 'label' => 'Total sitasi'];
        } elseif ($type === 'kerjasama') {
            foreach (self::LEVELS as $lv) {
                $c = $items->where('level', $lv)->count();
                if ($c) {
                    $out[] = ['value' => $c, 'label' => 'Tingkat ' . strtolower($lv)];
                }
            }
        }
        return $out;
    }

    public static function shortMoney(int $v): string
    {
        if ($v >= 1_000_000_000) {
            return rtrim(rtrim(number_format($v / 1_000_000_000, 2, ',', '.'), '0'), ',') . ' M';
        }
        if ($v >= 1_000_000) {
            return rtrim(rtrim(number_format($v / 1_000_000, 1, ',', '.'), '0'), ',') . ' jt';
        }
        return number_format($v, 0, ',', '.');
    }

    /** Hitungan semua jenis sekaligus (untuk strip capaian di beranda). */
    public static function counts(): array
    {
        $rows = static::active()->selectRaw('type, count(*) c, coalesce(sum(citations),0) s')->groupBy('type')->get()->keyBy('type');
        $out = [];
        foreach (array_keys(self::TYPES) as $t) {
            $out[$t] = (int) ($rows[$t]->c ?? 0);
        }
        $out['sitasi'] = (int) ($rows['jurnal']->s ?? 0);
        return $out;
    }
}
