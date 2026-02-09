<?php

namespace WebWagner\SeoModule\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SeoMeta extends Model
{
    protected $fillable = [
        'title',
        'description',
        'keywords',
        'og_title',
        'og_description',
        'og_image',
        'og_type',
        'twitter_card',
        'twitter_title',
        'twitter_description',
        'twitter_image',
        'canonical_url',
        'index',
        'follow',
    ];

    protected $casts = [
        'index' => 'boolean',
        'follow' => 'boolean',
    ];

    public function seoable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getRobotsAttribute(): string
    {
        $directives = [];
        $directives[] = $this->index ? 'index' : 'noindex';
        $directives[] = $this->follow ? 'follow' : 'nofollow';
        
        return implode(', ', $directives);
    }

    public function getOgTitleValueAttribute(): ?string
    {
        return $this->og_title ?? $this->title;
    }

    public function getOgDescriptionValueAttribute(): ?string
    {
        return $this->og_description ?? $this->description;
    }

    public function getTwitterTitleValueAttribute(): ?string
    {
        return $this->twitter_title ?? $this->og_title ?? $this->title;
    }

    public function getTwitterDescriptionValueAttribute(): ?string
    {
        return $this->twitter_description ?? $this->og_description ?? $this->description;
    }

    public function getTwitterImageValueAttribute(): ?string
    {
        return $this->twitter_image ?? $this->og_image;
    }
}