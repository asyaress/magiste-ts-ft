<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/** Popup pengumuman yang muncul sekali per kunjungan di halaman beranda. */
class AdmissionAnnouncement extends Model
{
    public const CACHE_KEY = 'site:popup';

    protected $fillable = ['title', 'subtitle', 'image_path', 'image_alt', 'button_text', 'button_url', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function getImageUrlAttribute(): ?string
    {
        $p = $this->image_path;
        return $p ? (Str::startsWith($p, ['http://', 'https://', '/']) ? $p : asset($p)) : null;
    }

    /** Popup aktif teratas (atau null), di-cache sampai ada perubahan di admin. */
    public static function current(): ?self
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            if (!Schema::hasTable('admission_announcements')) {
                return null;
            }
            return static::active()->orderBy('sort_order')->orderByDesc('id')->first();
        });
    }
}
