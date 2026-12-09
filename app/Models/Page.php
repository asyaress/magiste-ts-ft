<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Page extends Model
{
    protected $fillable = ['slug', 'title', 'heading', 'intro', 'meta_description', 'banner_path', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    /** Slug → URL publik (mengikuti rute lama agar tautan tidak rusak). */
    public const ROUTES = [
        'akreditasi' => 'akreditasi.index',
        'kurikulum' => 'kurikulum.index',
        'mata-kuliah' => 'mata-kuliah.index',
        'jadwal' => 'jadwal.index',
        'kalender' => 'kalender.index',
        'struktur-organisasi' => 'struktur.index',
        'penelitian-pengabdian' => 'penelitiandanpengabdian.index',
        'kerjasama' => 'kerjasama.index',
        'jurnal' => 'jurnal.index',
        'buku' => 'buku.index',
        'hki' => 'hki.index',
    ];

    public function blocks(): HasMany
    {
        return $this->hasMany(PageBlock::class)->orderBy('sort_order')->orderBy('id');
    }

    public function getUrlAttribute(): string
    {
        $route = self::ROUTES[$this->slug] ?? null;
        return $route ? route($route) : url($this->slug);
    }
}
