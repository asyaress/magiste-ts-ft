<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class VideoGallerySection extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'subtitle',
        'background_image_path',
        'background_image_alt',
        'is_active',
        'sort_order',
    ];

    protected $appends = ['background_image_url'];

    public function items(): HasMany
    {
        return $this->hasMany(VideoGalleryItem::class)
            ->where('is_active', true)
            ->orderBy('sort_order');
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function getBackgroundImageUrlAttribute(): ?string
    {
        if (!$this->background_image_path)
            return null;
        $p = $this->background_image_path;
        return Str::startsWith($p, ['http://', 'https://', '/']) ? $p : asset($p);
    }
}
