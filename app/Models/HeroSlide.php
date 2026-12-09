<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class HeroSlide extends Model
{
    protected $fillable = ['sub_title', 'title', 'text', 'image_path', 'btn1_text', 'btn1_url', 'btn2_text', 'btn2_url', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getImageUrlAttribute(): ?string
    {
        $p = $this->image_path;
        return $p ? (Str::startsWith($p, ['http://', 'https://', '/']) ? $p : asset($p)) : null;
    }

    /** Tautan eksternal dibuka di tab baru. */
    public static function isExternal(?string $url): bool
    {
        return (bool) preg_match('~^https?://~i', (string) $url) && !Str::startsWith($url, url('/'));
    }
}
