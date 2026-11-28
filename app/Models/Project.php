<?php

namespace App\Models;

use App\Services\ImageProcessor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Project extends Model
{
    public const LAYOUTS = ['stack' => 'Stacked (one per row)', 'grid' => 'Two-column grid', 'columns' => 'Masonry columns'];

    public const VISIBILITIES = [
        'public' => 'Public: listed on the site',
        'unlisted' => 'Unlisted: only people with the private link',
        'draft' => 'Draft: only you',
    ];

    protected $fillable = [
        'title', 'slug', 'category', 'client', 'year', 'summary', 'description', 'tools',
        'brief', 'process', 'outcome', 'videos', 'layout', 'visibility', 'share_token', 'access_password',
        'cover_image', 'cover_thumb', 'external_url', 'is_featured', 'sort_order',
    ];

    protected $hidden = ['access_password'];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::creating(fn (Project $p) => $p->share_token ??= Str::random(32));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function getFinalImagesAttribute()
    {
        return $this->images->where('kind', 'final')->values();
    }

    public function getProcessImagesAttribute()
    {
        return $this->images->where('kind', 'process')->values();
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('visibility', 'public');
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderByDesc('id');
    }

    public function getIsPublishedAttribute(): bool
    {
        return $this->visibility === 'public';
    }

    public function getCoverUrlAttribute(): ?string
    {
        $path = $this->cover_image ?? $this->final_images->first()?->path;

        return $path ? Storage::disk('public')->url($path) : null;
    }

    /** Smaller image for cards/lists; falls back to the full image. */
    public function getThumbUrlAttribute(): ?string
    {
        if ($this->cover_image) {
            $path = $this->cover_thumb ?: $this->cover_image;
        } else {
            $first = $this->final_images->first();
            $path = $first ? ($first->thumb_path ?: $first->path) : null;
        }

        return $path ? Storage::disk('public')->url($path) : null;
    }

    public function getShareUrlAttribute(): string
    {
        return route('projects.share', $this->share_token);
    }

    public function getToolListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->tools))));
    }

    /** Embeddable URLs for YouTube / Vimeo links (one per line); other lines are ignored. */
    public function getVideoEmbedsAttribute(): array
    {
        $out = [];
        foreach (preg_split('/\R/', (string) $this->videos) as $line) {
            $line = trim($line);
            if (preg_match('~(?:youtube\.com/watch\?(?:.*&)?v=|youtu\.be/|youtube\.com/embed/)([\w-]{11})~', $line, $m)) {
                $out[] = 'https://www.youtube-nocookie.com/embed/'.$m[1];
            } elseif (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $line, $m)) {
                $out[] = 'https://player.vimeo.com/video/'.$m[1];
            }
        }

        return $out;
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'project';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function purgeFiles(): void
    {
        $processor = app(ImageProcessor::class);
        foreach ($this->images as $image) {
            $processor->delete($image->path, $image->thumb_path);
        }
        $processor->delete($this->cover_image, $this->cover_thumb);
    }
}
