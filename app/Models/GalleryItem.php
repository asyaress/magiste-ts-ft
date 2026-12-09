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
