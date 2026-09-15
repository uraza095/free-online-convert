<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Platform;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    private function getPlatforms()
    {
        $removedPlatformKeys = [
            'discord',
            'linkedin',
            'reddit',
            'snapchat',
            'twitch',
        ];

        return Platform::query()
            ->whereNotIn('key', $removedPlatformKeys)
            ->orderBy('sort_order')
            ->orderBy('label')
            ->get();
    }

    public function index(): View
    {
        $blogs = Blog::query()
            ->where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        return view('blogs.index', [
            'blogs' => $blogs,
            'platforms' => $this->getPlatforms(),
            'title' => 'Blog - Insights & Image Guides | ToolSpark',
            'meta_description' => 'Browse our latest blog posts on image processing, converter guides, social media insights, and design tips.',
        ]);
    }

    public function show(string $slug): View
    {
        $blog = Blog::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Track and increment blog views (session de-duped)
        try {
            $sessionKey = 'viewed_blog_' . $blog->id;
            if (!request()->session()->has($sessionKey)) {
                request()->session()->put($sessionKey, true);
                Blog::query()->where('id', $blog->id)->increment('views');
            }
        } catch (\Throwable) {
            // ignore safely
        }

        // Dynamically resolve meta fields, falling back to basic fields if empty
        $title = $blog->meta_title ?: $blog->title . ' | ToolSpark Blog';
        $metaDescription = $blog->meta_description ?: ($blog->summary ?: Str::limit(strip_tags($blog->description), 150));
        $metaKeywords = $blog->meta_keywords ?: 'blog, toolspark, social-media';

        return view('blogs.show', [
            'blog' => $blog,
            'platforms' => $this->getPlatforms(),
            'title' => $title,
            'meta_description' => $metaDescription,
            'meta_keywords' => $metaKeywords,
        ]);
    }
}
