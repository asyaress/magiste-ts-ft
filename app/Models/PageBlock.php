<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PageBlock extends Model
{
    public const TYPES = [
        'pdf' => 'Dokumen PDF (pratinjau + unduh)',
        'image' => 'Gambar',
        'embed' => 'Embed (Google Sheets / Drive / YouTube)',
        'text' => 'Teks',
        'data' => 'Tabel data (Kinerja & Publikasi)',
    ];

    protected $fillable = ['page_id', 'type', 'source', 'title', 'subtitle', 'body', 'file_path', 'url', 'height', 'sort_order'];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    /** URL sumber: file yang diupload, atau URL yang diisi. */
    public function getSrcAttribute(): ?string
    {
        $p = $this->file_path ?: $this->url;
        if (!$p) {
            return null;
        }
        return Str::startsWith($p, ['http://', 'https://', '/']) ? $p : asset($p);
    }
}
