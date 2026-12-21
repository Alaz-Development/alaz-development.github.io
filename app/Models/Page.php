<?php

namespace App\Models;

use App\Enums\PageType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'type',
        'app_id',
        'subtitle',
        'content',
        'last_updated_label',
        'show_in_header',
        'show_in_footer',
        'footer_group',
        'is_published',
        'sort_order',
        'meta_title',
        'meta_description',
        'og_image',
        'json_ld',
    ];

    protected function casts(): array
    {
        return [
            'type' => PageType::class,
            'show_in_header' => 'boolean',
            'show_in_footer' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function appItem(): BelongsTo
    {
        return $this->belongsTo(AppItem::class, 'app_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
