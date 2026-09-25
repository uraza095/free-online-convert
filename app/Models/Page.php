<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'name',
    'path',
    'description',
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
    'is_active',
    'sort_order',
    'views',
])]
class Page extends Model
{
    protected $table = 'pages';

    protected $fillable = [
        'slug',
        'name',
        'path',
        'description',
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
        'is_active',
        'sort_order',
        'views',
    ];

    /**
     * Get the full URL for this page.
     */
    public function getUrlAttribute(): string
    {
        $path = ltrim((string) $this->path, '/');
        return $path === '' ? url('/') : url('/' . $path);
    }
}
