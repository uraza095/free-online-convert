<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'key',
    'label',
    'page_title',
    'page_intro',
    'intro_content',
    'description',
    'rich_content',
    'faq_content',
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
    'schema_markup',
    'sort_order',
    'views',
])]
class Platform extends Model
{
    public function tools(): HasMany
    {
        return $this->hasMany(Tool::class);
    }
}
