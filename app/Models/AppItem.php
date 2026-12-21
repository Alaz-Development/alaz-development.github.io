<?php

namespace App\Models;

use App\Enums\AppStage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class AppItem extends Model
{
    protected $table = 'apps';

    protected $fillable = [
        'name',
        'slug',
        'tagline',
        'description',
        'logo',
        'platforms',
        'platform_label',
        'stage',
        'progress',
        'version',
        'changelog',
        'links',
        'privacy_page_slug',
        'terms_page_slug',
        'is_featured',
        'show_in_orbit',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'platforms' => 'array',
            'links' => 'array',
            'stage' => AppStage::class,
            'progress' => 'integer',
            'is_featured' => 'boolean',
            'show_in_orbit' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class, 'app_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @return array<int, array{label: string, type: string, url: string, is_active: bool}>
     */
    public function activeLinks(): array
    {
        return collect($this->links ?? [])
            ->filter(fn ($item): bool => is_array($item) && ! empty($item['url']) && ($item['is_active'] ?? true))
            ->values()
            ->all();
    }

    public function getLogoUrlAttribute(): string
    {
        if (blank($this->logo)) {
            return asset('assets/img/logo.png');
        }

        if (str_starts_with($this->logo, 'http://') || str_starts_with($this->logo, 'https://')) {
            return $this->logo;
        }

        if (str_starts_with($this->logo, 'assets/') || str_starts_with($this->logo, '/assets/')) {
            return asset(ltrim($this->logo, '/'));
        }

        return Storage::disk('public')->url($this->logo);
    }

    public function getComputedPlatformLabelAttribute(): string
    {
        if (filled($this->platform_label)) {
            return $this->platform_label;
        }

        $map = [
            'android' => 'Android',
            'ios' => 'iOS',
            'web' => 'Web',
            'desktop' => 'Masaüstü',
        ];

        return collect($this->platforms ?? [])
            ->map(fn ($p) => $map[strtolower((string) $p)] ?? (string) $p)
            ->filter()
            ->implode(' ve ');
    }
}
