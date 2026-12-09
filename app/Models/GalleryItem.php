<?php

namespace App\Models;

use Illuminate\Support\Str;
use App\Models\GallerySection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryItem extends Model
{
    protected $fillable = [
        'gallery_section_id',
        'title',
        'slug',
        'category_label',
        'icon_class',
        'icon_color_class',
        'image_path',
        'image_alt',
        'overlay_link_path',
        'col_classes',
        'is_active',
        'sort_order'
    ];

    protected $appends = ['image_url', 'overlay_url'];

    /** Foto aktif dari section galeri yang aktif, urut sesuai urutan di admin. */
    public function scopeVisible($q)
    {
        return $q->where('is_active', true)
            ->whereHas('section', fn ($s) => $s->where('is_active', true))
            ->orderBy('sort_order')->orderByDesc('id');
    }

    /** Kunci filter kategori, mis. "Wisuda 2026" -> "cat-wisuda-2026". */
    public function getFilterKeyAttribute(): string
    {
        return 'cat-' . (\Illuminate\Support\Str::slug($this->category_label ?: 'lainnya') ?: 'lainnya');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(GallerySection::class, 'gallery_section_id');
    }

    public function getImageUrlAttribute(): string
    {
        $p = $this->image_path;
        return Str::startsWith($p, ['http://', 'https://', '/']) ? $p : asset($p);
    }

    public function getOverlayUrlAttribute(): string
    {
        $p = $this->overlay_link_path ?: $this->image_path;
        return Str::startsWith($p, ['http://', 'https://', '/']) ? $p : asset($p);
    }
}
