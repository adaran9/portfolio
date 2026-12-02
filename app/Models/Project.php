<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'summary', 'description', 'stack',
        'github_url', 'live_url', 'images', 'sort_order', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->latest();
    }

    public function imageUrls(): array
    {
        return array_map(fn (string $path) => Storage::disk('public')->url($path), $this->images ?? []);
    }

    public function coverUrl(): ?string
    {
        return $this->imageUrls()[0] ?? null;
    }

    public function stackItems(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->stack))));
    }

    public function descriptionHtml(): string
    {
        return Str::markdown((string) $this->description, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }
}
