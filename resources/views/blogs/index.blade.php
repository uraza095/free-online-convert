@extends('layouts.app', [
    'title' => 'Blog & Guides - Free Online File Converters, Tools & Calculators',
    'meta_description' => 'Read expert guides, tutorials, and practical insights on file conversion, online calculators, color palettes, and developer utilities.'
])

@section('content')
<style>
    .blogContainer {
        max-width: 1200px;
        margin: 0 auto;
        padding: 48px 20px;
    }

    .blogHeader {
        text-align: center;
        margin-bottom: 56px;
    }

    .blogTitle {
        font-family: 'Outfit', sans-serif;
        font-size: 42px;
        font-weight: 800;
        letter-spacing: -0.03em;
        background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin: 0 0 16px 0;
    }

    .blogSub {
        font-size: 16px;
        color: var(--text-muted);
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .blogGrid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 32px;
        margin-bottom: 48px;
    }

    .blogCard {
        background: var(--card-bg);
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
    }

    .blogCard:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(79, 70, 229, 0.08);
        border-color: rgba(79, 70, 229, 0.3);
    }

    .blogCardImage {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: #f1f5f9;
        transition: transform 0.5s ease;
    }

    .blogCard:hover .blogCardImage {
        transform: scale(1.03);
    }

    .blogCardImageWrap {
        overflow: hidden;
        position: relative;
    }

    .blogCardContent {
        padding: 24px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .blogMeta {
        font-size: 13px;
        color: #4f46e5;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 12px;
    }

    .blogCardTitle {
        font-family: 'Outfit', sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: var(--text);
        margin: 0 0 12px 0;
        line-height: 1.4;
    }

    .blogCardTitle a:hover {
        color: #4f46e5;
    }

    .blogCardSummary {
        font-size: 14.5px;
        color: var(--text-muted);
        line-height: 1.6;
        margin-bottom: 20px;
        flex-grow: 1;
    }

    .blogReadMore {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 14px;
        font-weight: 700;
        color: #4f46e5;
        transition: gap 0.2s ease;
        margin-top: auto;
    }

    .blogCard:hover .blogReadMore {
        gap: 10px;
    }

    /* Pagination container */
    .blogPagination {
        display: flex;
        justify-content: center;
        margin-top: 32px;
    }

    .blogPagination nav {
        display: inline-flex;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
    }

    .blogPagination .page-link {
        padding: 10px 18px;
        background: #ffffff;
        color: #4f46e5;
        border: 0;
        font-weight: 600;
        font-size: 14.5px;
    }

    .blogPagination .page-item.active .page-link {
        background: #4f46e5;
        color: #ffffff;
    }

    .blogPagination .page-item.disabled .page-link {
        color: #94a3b8;
        background: #f8fafc;
    }

    @media (max-width: 600px) {
        .blogGrid {
            grid-template-columns: 1fr;
        }
        .blogTitle {
            font-size: 32px;
        }
    }
</style>

<div class="blogContainer">
    <div class="blogHeader">
        <h1 class="blogTitle">Free Online Convert Blog</h1>
        <p class="blogSub">Expert guides, social media insights, and conversion tips to help you stand out and grow your channel.</p>
    </div>

    @if($blogs->isEmpty())
        <div style="text-align: center; padding: 64px 20px; background: var(--border); border-radius: 20px;">
            <i class="fas fa-newspaper" style="font-size: 48px; color: #94a3b8; margin-bottom: 16px;"></i>
            <h3 style="font-family: 'Outfit', sans-serif; font-weight: 700; color: var(--text);">No articles published yet</h3>
            <p style="color: var(--text-muted);">Please check back later for exciting new content.</p>
        </div>
    @else
        <div class="blogGrid">
            @foreach ($blogs as $post)
                <article class="blogCard">
                    <div class="blogCardImageWrap">
                        <a href="{{ route('blog.show', $post->slug) }}">
                            @if ($post->featured_image)
                                <img src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}" class="blogCardImage">
                            @else
                                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-image" style="font-size: 40px; color: #4f46e5; opacity: 0.35;"></i>
                                </div>
                            @endif
                        </a>
                    </div>
                    <div class="blogCardContent">
                        <span class="blogMeta">{{ $post->created_at->format('M d, Y') }}</span>
                        <h2 class="blogCardTitle">
                            <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                        </h2>
                        <p class="blogCardSummary">{{ Str::limit($post->summary ?: strip_tags($post->description), 130) }}</p>
                        <a href="{{ route('blog.show', $post->slug) }}" class="blogReadMore">
                            Read Article <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="blogPagination">
            {{ $blogs->links('pagination::bootstrap-4') }}
        </div>
    @endif
</div>
@endsection
