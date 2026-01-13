<?php

namespace App\Traits;

trait HasSeoFields
{
    /**
     * Get the SEO title (falls back to title if not set)
     *
     * @return string
     */
    public function getSeoTitleAttribute(): string
    {
        return $this->meta_title ?? $this->title ?? $this->name ?? $this->blog_name ?? '';
    }

    /**
     * Get the SEO description (falls back to description if not set)
     *
     * @return string
     */
    public function getSeoDescriptionAttribute(): string
    {
        if ($this->meta_description) {
            return $this->meta_description;
        }

        if ($this->description) {
            return \Illuminate\Support\Str::limit(strip_tags($this->description), 160);
        }

        return '';
    }

    /**
     * Get the SEO keywords as an array
     *
     * @return array
     */
    public function getSeoKeywordsArrayAttribute(): array
    {
        if (empty($this->meta_keywords)) {
            return [];
        }

        return array_map('trim', explode(',', $this->meta_keywords));
    }

    /**
     * Set SEO keywords from an array
     *
     * @param array $keywords
     * @return void
     */
    public function setSeoKeywords(array $keywords): void
    {
        $this->meta_keywords = implode(', ', array_filter($keywords));
    }
}
