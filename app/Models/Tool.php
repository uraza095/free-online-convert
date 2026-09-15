<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'platform_id',
    'image_style_category_id',
    'slug',
    'label',
    'description',
    'is_active',
    'sort_order',
    'views',
    'feature_image_path',
    'image_prompt',
    'button_link',
    'page_title',
    'page_intro',
    'page_how_heading',
    'page_how_steps',
    'page_features_heading',
    'page_features',
    'page_faq_heading',
    'page_faqs',
    'page_related_heading',
    'page_related_slugs',
    'seo_title',
    'seo_description',
    'seo_keywords',
    'seo_canonical_url',
    'seo_robots',
    'og_title',
    'og_description',
    'og_image_url',
    'twitter_title',
    'twitter_description',
    'twitter_image_url',
])]
class Tool extends Model
{
    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }

    public function imageStyleCategory(): BelongsTo
    {
        return $this->belongsTo(ImageStyleCategory::class);
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'page_how_steps' => 'array',
            'page_features' => 'array',
            'page_faqs' => 'array',
            'page_related_slugs' => 'array',
        ];
    }
}
