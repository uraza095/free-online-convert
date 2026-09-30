@php
    $blogMetaDesc = trim((string) ($blog->meta_description ?: $blog->summary ?: ''));
    $bRawMetaTitle = trim((string) ($blog->meta_title ?: ''));
    if ($bRawMetaTitle !== '' && strcasecmp($bRawMetaTitle, $blog->title) !== 0) {
        $bDocTitle = $bRawMetaTitle;
    } else {
        $bDocTitle = $blog->title . ' | Free Online Convert';
    }
@endphp
@extends('layouts.app', [
    'title' => $bDocTitle,
    'meta_description' => $blogMetaDesc
])

@section('custom_meta')
@endsection

@push('head')
    @php
        $bTitle = $bDocTitle;
        $bDesc = trim((string) ($blog->meta_description ?: $blog->summary ?: ''));
        $bKeywords = trim((string) ($blog->meta_keywords ?: ''));
        $bCanonical = route('blog.show', $blog->slug);
        $bImage = $blog->featured_image ? asset($blog->featured_image) : asset('favicon.png');
    @endphp

    <meta name="description" content="{{ $bDesc }}">
    @if ($bKeywords !== '')
        <meta name="keywords" content="{{ $bKeywords }}">
    @endif
    <link rel="canonical" href="{{ $bCanonical }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="bingbot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="Free Online Convert">

    <!-- Open Graph -->
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $bTitle }}">
    <meta property="og:description" content="{{ $bDesc }}">
    <meta property="og:url" content="{{ $bCanonical }}">
    <meta property="og:site_name" content="Free Online Convert">
    <meta property="og:locale" content="en_US">
    @if ($bImage)
        <meta property="og:image" content="{{ $bImage }}">
        <meta property="og:image:alt" content="{{ $bTitle }}">
    @endif
    <meta property="article:published_time" content="{{ $blog->created_at->toIso8601String() }}">
    <meta property="article:modified_time" content="{{ $blog->updated_at->toIso8601String() }}">
    <meta property="og:updated_time" content="{{ $blog->updated_at->toIso8601String() }}">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $bTitle }}">
    <meta name="twitter:description" content="{{ $bDesc }}">
    @if ($bImage)
        <meta name="twitter:image" content="{{ $bImage }}">
        <meta name="twitter:image:alt" content="{{ $bTitle }}">
    @endif

    <!-- JSON-LD Structured Data for Blog Article (BlogPosting & BreadcrumbList) -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@graph": [
        {
          "@@type": "BlogPosting",
          "@@id": "{{ $bCanonical }}#article",
          "mainEntityOfPage": {
            "@@type": "WebPage",
            "@@id": "{{ $bCanonical }}"
          },
          "headline": {!! json_encode($bTitle) !!},
          "description": {!! json_encode($bDesc) !!},
          "image": [
            "{{ $bImage }}"
          ],
          "inLanguage": "en-US",
          "datePublished": "{{ $blog->created_at->toIso8601String() }}",
          "dateModified": "{{ $blog->updated_at->toIso8601String() }}",
          "author": {
            "@@type": "Organization",
            "name": "Free Online Convert",
            "url": "https://free-online-convert.com"
          },
          "publisher": {
            "@@type": "Organization",
            "name": "Free Online Convert",
            "logo": {
              "@@type": "ImageObject",
              "url": "https://free-online-convert.com/favicon.png",
              "width": 512,
              "height": 512
            }
          }
        },
        {
          "@@type": "BreadcrumbList",
          "@@id": "{{ $bCanonical }}#breadcrumb",
          "itemListElement": [
            {
              "@@type": "ListItem",
              "position": 1,
              "name": "Home",
              "item": "{{ url('/') }}"
            },
            {
              "@@type": "ListItem",
              "position": 2,
              "name": "Blog",
              "item": "{{ route('blog.index') }}"
            },
            {
              "@@type": "ListItem",
              "position": 3,
              "name": {!! json_encode($blog->title) !!},
              "item": "{{ $bCanonical }}"
            }
          ]
        }
      ]
    }
    </script>
@endpush

@section('content')
<style>
    .postContainer {
        max-width: 800px;
        margin: 0 auto;
        padding: 48px 20px;
    }

    .postHeader {
        margin-bottom: 32px;
        text-align: center;
    }

    .postMeta {
        font-size: 14px;
        color: #4f46e5;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 12px;
        display: block;
    }

    .postTitle {
        font-family: 'Outfit', sans-serif;
        font-size: 38px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--text);
        line-height: 1.3;
        margin: 0 0 16px 0;
    }

    .postExcerpt {
        font-size: 17px;
        color: var(--text-muted);
        line-height: 1.6;
        margin-bottom: 0;
    }

    .postFeaturedImage {
        width: 100%;
        max-height: 450px;
        object-fit: cover;
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
        margin-bottom: 40px;
    }

    /* Quill output content styling */
    .postBodyContent {
        font-size: 16.5px;
        line-height: 1.8;
        color: var(--text);
    }

    .postBodyContent h1,
    .postBodyContent h2,
    .postBodyContent h3 {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        color: var(--text);
        margin: 40px 0 16px 0;
        letter-spacing: -0.01em;
    }

    .postBodyContent h1 { font-size: 28px; }
    .postBodyContent h2 { font-size: 24px; }
    .postBodyContent h3 { font-size: 20px; }

    .postBodyContent p {
        margin-bottom: 24px;
    }

    .postBodyContent ul,
    .postBodyContent ol {
        margin-bottom: 24px;
        padding-left: 24px;
    }

    .postBodyContent li {
        margin-bottom: 8px;
    }

    .postBodyContent blockquote {
        border-left: 4px solid #4f46e5;
        padding: 8px 0 8px 20px;
        margin: 32px 0;
        font-style: italic;
        color: var(--text-muted);
        background: #f8fafc;
        border-radius: 0 12px 12px 0;
    }

    .postBodyContent img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        margin: 32px 0;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
    }

    .postBodyContent pre {
        background: #0f172a;
        color: #f8fafc;
        padding: 16px 20px;
        border-radius: 12px;
        overflow-x: auto;
        font-family: 'JetBrains Mono', 'Fira Code', monospace;
        font-size: 14.5px;
        margin-bottom: 24px;
    }

    .postFooter {
        margin-top: 56px;
        padding-top: 32px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .backToBlog {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 15px;
        font-weight: 700;
        color: #4f46e5;
        transition: transform 0.2s ease;
    }

    .backToBlog:hover {
        transform: translateX(-4px);
    }

    @media (max-width: 600px) {
        .postTitle {
            font-size: 28px;
        }
        .postContainer {
            padding: 32px 16px;
        }
    }
</style>

<article class="postContainer">
    <div class="postHeader">
        <span class="postMeta">Published {{ $blog->created_at->format('F d, Y') }}</span>
        <h1 class="postTitle">{{ $blog->title }}</h1>
        @if ($blog->summary)
            <p class="postExcerpt">{{ $blog->summary }}</p>
        @endif
    </div>

    @if ($blog->featured_image)
        <img src="{{ asset($blog->featured_image) }}" alt="{{ $blog->title }}" class="postFeaturedImage">
    @endif

    <div class="postBodyContent">
        {!! $blog->description !!}
    </div>

    <div class="postFooter">
        <a href="{{ route('blog.index') }}" class="backToBlog">
            <i class="fas fa-arrow-left"></i> Back to Blog Articles
        </a>
    </div>
</article>
@endsection
