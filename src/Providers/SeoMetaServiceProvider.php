<?php

namespace WebWagner\SeoModule\Traits;

use WebWagner\SeoModule\Models\SeoMeta;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HasSeoMeta
{
    public function seoMeta(): MorphOne
    {
        return $this->morphOne(SeoMeta::class, 'seoable');
    }

    public function updateSeoMeta(array $data): SeoMeta
    {
        return $this->seoMeta()->updateOrCreate(
            ['seoable_id' => $this->id, 'seoable_type' => get_class($this)],
            $data
        );
    }

    public function getSeoMeta(): SeoMeta
    {
        if ($this->seoMeta) {
            return $this->seoMeta;
        }

        return new SeoMeta([
            'title' => $this->getDefaultSeoTitle(),
            'description' => $this->getDefaultSeoDescription(),
        ]);
    }

    protected function getDefaultSeoTitle(): ?string
    {
        return $this->title ?? $this->name ?? null;
    }

    protected function getDefaultSeoDescription(): ?string
    {
        return $this->description ?? $this->excerpt ?? null;
    }
}