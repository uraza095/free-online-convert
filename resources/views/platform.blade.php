@php
    $pLabel = $platform['label'] ?? 'Tools';
    $catH1 = !empty($platform['page_title']) ? $platform['page_title'] : $pLabel;
    $rawCatSeoTitle = !empty($platform['seo_title']) ? trim($platform['seo_title']) : '';
    $platformKey = $platform['key'] ?? '';
    $customCategoryTitles = [
        'converter' => 'Free Unit Converters - Length, Weight, Volume & More',
        'calculator' => 'Free Online Calculators - Math, Health, Finance & More',
        'construction' => 'Construction & Engineering Calculators - Online Tools',
        'pdf' => 'Free Online PDF Tools & Document Converters - Online',
        'png' => 'Free PNG Tools - Convert, Compress, Rotate',
        'colors' => 'Color Palette Generator & Free Color Tools - HEX, RGB',
        'generator' => 'Free Online AI & Content Generator Tools - Online',
        'tiktok' => 'Free TikTok Tools - Coin, Gift & Ads Cost Calculators',
        'instagram' => 'Free Instagram Tools - Caption, Hashtag & Reel Scripts',
        'youtube' => 'Free YouTube Tools - SEO Titles, Tags & RPM Calculator',
        'twitter' => 'Free Twitter (X) Tools - Bio, Money & Tweet Generator',
        'security-privacy' => 'Security & Privacy Tools - Fast Free Online Utilities',
        'health-and-fitness-calculators' => 'Health & Fitness Calculators - Free Online Tools Suite',
        'seo' => 'SEO Tools & Search Engine Optimization Utilities - Free Online Convert',
    ];

    if ($rawCatSeoTitle !== '' && strcasecmp($rawCatSeoTitle, $catH1) !== 0 && mb_strlen($rawCatSeoTitle) >= 50 && mb_strlen($rawCatSeoTitle) <= 60) {
        $catMetaTitle = $rawCatSeoTitle;
    } elseif (isset($customCategoryTitles[$platformKey])) {
        $catMetaTitle = $customCategoryTitles[$platformKey];
    } elseif (!empty($platform['page_title']) && mb_strlen($platform['page_title'] . ' - Free Online Tools Suite') <= 60 && mb_strlen($platform['page_title'] . ' - Free Online Tools Suite') >= 50) {
        $catMetaTitle = $platform['page_title'] . ' - Free Online Tools Suite';
    } else {
        $catMetaTitle = $pLabel . ' - Free Online Productivity Tools Suite';
    }
    $customCategoryDescriptions = [
        'converter' => 'Convert length, weight, volume, temperature and more with free online unit converters. Quick answers and charts.',
        'calculator' => 'Browse free online calculators for math, health, finance, construction and social media. Fast, simple and free.',
        'construction' => 'Specialized construction, structural, materials, electrical, and civil engineering calculators. Instant material estimation and volume calculations online.',
        'pdf' => 'Fast and secure tools to merge, split, compress, and convert PDF documents in your browser. 100% free with complete privacy and no file storage.',
        'png' => 'Explore free online PNG tools: convert PNG to Base64, rotate and flip images, compress file sizes, and optimize quality directly in your browser with zero uploads.',
        'colors' => 'Generate aesthetic color palettes, find HEX/RGB codes, create gradients, and convert color models online for free.',
        'generator' => 'Fast, private, and free online generator tools for text, titles, usernames, and creative content. Instant generation without registration or downloads.',
        'tiktok' => 'Explore 35+ free TikTok tools: TikTok coin calculator, live gift converter, ads cost estimator, viral score checker, scripts, and username generators.',
        'instagram' => 'Free Instagram tools: generate captions, extract hashtags, create Reel scripts, and check profile analytics.',
        'youtube' => 'Free YouTube creator tools: generate SEO titles and descriptions, find tags, analyze hashtags, and estimate channel RPM.',
        'twitter' => 'Free Twitter (X) creator tools: generate viral tweets, aesthetic bios, format text, and estimate potential monetization earnings.',
        'security-privacy' => 'Fast, secure, and private browser-based security and privacy utilities. Generate strong passwords, hashes, and protect your digital privacy for free.',
        'health-and-fitness-calculators' => 'Calculate BMI, body fat, calories, macros, TDEE, and fitness targets with fast, accurate, and free online health and fitness calculators in your browser.',
        'seo' => 'Comprehensive free online SEO tools: SERP simulators, Schema generators, robots.txt creators, XML sitemaps, heading analyzers, and meta tag inspectors.',
    ];

    $customCategoryIntros = [
        'tiktok' => '<div class="cat-intro-inner">
            <h2 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 0.75rem;">All-in-One Free TikTok Tools for Creators, Marketers &amp; Brands</h2>
            <p style="margin-bottom: 0.75rem; color: #334155; line-height: 1.75;">
                Unlock full creator performance and streamline your workflow with our comprehensive suite of 100% free TikTok tools. Whether you are analyzing live stream revenue, estimating ad campaign spend, or crafting high-converting viral content, our browser-based utilities deliver accurate, real-time calculations with zero signups or software downloads required.
            </p>
            <p style="margin-bottom: 0; color: #334155; line-height: 1.75;">
                Estimate recharge rates and web savings with our primary <a href="/tiktok-coin-calculator" style="color: #4f46e5; font-weight: 600; text-decoration: underline;">TikTok Coin Calculator</a>, convert diamonds and stream tips via the <a href="/tiktok-gift-calculator" style="color: #4f46e5; font-weight: 600; text-decoration: underline;">TikTok Gift Calculator</a>, calculate campaign budgets with the <a href="/tiktok-ads-cost-calculator" style="color: #4f46e5; font-weight: 600; text-decoration: underline;">TikTok Ads Cost Calculator</a>, and test reach potential with our <a href="/tiktok-viral-score-calculator" style="color: #4f46e5; font-weight: 600; text-decoration: underline;">TikTok Viral Score Calculator</a>. From AI-driven hooks and video scripts to aesthetic fonts and hashtag generators, explore all 35+ free TikTok tools below.
            </p>
        </div>',
        'png' => '<div class="cat-intro-inner">
            <h2 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 0.75rem;">Fast, Private &amp; Free Online PNG Tools for High-Performance Graphics</h2>
            <p style="margin-bottom: 0.75rem; color: #334155; line-height: 1.75;">
                Process, optimize, and transform raster graphics with our comprehensive suite of 100% free online PNG tools. Built for web developers, digital designers, and content creators, every tool operates entirely inside your web browser using client-side HTML5 Canvas and WebAssembly engines—meaning your photos and confidential design assets are never uploaded to remote servers.
            </p>
            <p style="margin-bottom: 0; color: #334155; line-height: 1.75;">
                Encode graphics into clean data strings with our <a href="/png-to-base64" style="color: #059669; font-weight: 600; text-decoration: underline;">PNG to Base64</a> generator, rotate images at any custom angle with the <a href="/png-rotator" style="color: #059669; font-weight: 600; text-decoration: underline;">PNG Rotator</a>, enhance sharpness and color fidelity via the <a href="/png-quality-optimizer" style="color: #059669; font-weight: 600; text-decoration: underline;">PNG Quality Optimizer</a>, or reduce payload sizes with our <a href="/compress-png" style="color: #059669; font-weight: 600; text-decoration: underline;">PNG Compressor</a>. Convert seamlessly between formats using high-speed <a href="/png-to-jpg" style="color: #059669; font-weight: 600; text-decoration: underline;">PNG to JPG</a> and next-gen <a href="/png-to-webp" style="color: #059669; font-weight: 600; text-decoration: underline;">PNG to WebP</a> converters below.
            </p>
        </div>',
        'instagram' => '<div class="cat-intro-inner">
            <h2 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 0.75rem;">Free Instagram Creator Tools to Boost Reach, Hooks &amp; Engagement</h2>
            <p style="margin-bottom: 0.75rem; color: #334155; line-height: 1.75;">
                Supercharge your Instagram growth strategy and create content that stops the scroll with our suite of 100% free creator tools. Designed for influencers, social media managers, and digital marketers, our browser-based utilities help you optimize search algorithm keywords, craft viral hooks, and clean tag sets with zero signups or API connections required.
            </p>
            <p style="margin-bottom: 0; color: #334155; line-height: 1.75;">
                Audit hook power and preview feed fold truncation with our primary <a href="/instagram-caption-analyzer" style="color: #e1306c; font-weight: 600; text-decoration: underline;">Instagram Caption Analyzer</a>, extract and deduplicate tags using the <a href="/instagram-hashtag-extractor" style="color: #e1306c; font-weight: 600; text-decoration: underline;">Instagram Hashtag Extractor</a>, construct high-retention video screenplays with the <a href="/instagram-reel-script-generator" style="color: #e1306c; font-weight: 600; text-decoration: underline;">Instagram Reel Script Generator</a>, and generate engaging post copy with the <a href="/instagram-caption-generator" style="color: #e1306c; font-weight: 600; text-decoration: underline;">Instagram Caption Generator</a>. Explore all 35+ free Instagram tools below.
            </p>
        </div>',
        'colors' => '<div class="cat-intro-inner">
            <h2 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 0.75rem;">Free Online Color Palette Generators &amp; Universal Conversion Tools</h2>
            <p style="margin-bottom: 0.75rem; color: #334155; line-height: 1.75;">
                Create harmonious color schemes, extract brand swatches, and convert color models seamlessly with our suite of 100% free online color tools. Built for digital artists, UI/UX designers, and front-end developers, all calculations happen instantaneously in your browser with real-time contrast checking and one-click CSS and Tailwind code exports.
            </p>
            <p style="margin-bottom: 0; color: #334155; line-height: 1.75;">
                Generate retro, pastel, neon, and earthy aesthetic schemes with our primary <a href="/color/palette" style="color: #7c3aed; font-weight: 600; text-decoration: underline;">Color Palette Generator</a> (including vintage and era presets), inspect and convert hex codes with the <a href="/color-code-finder" style="color: #7c3aed; font-weight: 600; text-decoration: underline;">Color Code Finder</a>, create soft aesthetics via the <a href="/pastel-color-generator" style="color: #7c3aed; font-weight: 600; text-decoration: underline;">Pastel Color Generator</a>, and build high-vibrancy themes with the <a href="/neon-color-generator" style="color: #7c3aed; font-weight: 600; text-decoration: underline;">Neon Color Generator</a>. Explore all 40+ color utilities below.
            </p>
        </div>',
        'generator' => '<div class="cat-intro-inner">
            <h2 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 0.75rem;">Free Online AI Content, Audio &amp; Data Generators (No Signups)</h2>
            <p style="margin-bottom: 0.75rem; color: #334155; line-height: 1.75;">
                Supercharge your creative workflow and generate high-quality assets with our suite of 100% free online generator tools. Designed for video creators, students, marketers, and developers, every utility runs directly in your web browser with zero registration, no software downloads, and total privacy.
            </p>
            <p style="margin-bottom: 0; color: #334155; line-height: 1.75;">
                Generate realistic neural voiceovers with our <a href="/ai-text-to-speech-generator" style="color: #4f46e5; font-weight: 600; text-decoration: underline;">AI Text to Speech Generator</a>, craft engaging video screenplays via the <a href="/ai-video-script-generator-for-creators" style="color: #4f46e5; font-weight: 600; text-decoration: underline;">AI Video Script Generator</a>, get instant homework tutoring with the <a href="/ai-study-buddy-homework-helper" style="color: #4f46e5; font-weight: 600; text-decoration: underline;">AI Study Buddy</a>, or secure your accounts with our <a href="/password-generator" style="color: #4f46e5; font-weight: 600; text-decoration: underline;">Password Generator</a>. Explore all free generator utilities below.
            </p>
        </div>',
        'calculator' => '<div class="cat-intro-inner">
            <h2 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 0.75rem;">High-Precision Calculators for Math, Science, Health &amp; Engineering</h2>
            <p style="margin-bottom: 0.75rem; color: #334155; line-height: 1.75;">
                Solve complex mathematical equations, estimate engineering materials, analyze physical exponential decay, and plan personal financial goals with our suite of 100% free online calculators. Every calculator features step-by-step mathematical breakdowns, real-time formula visualization, and instant unit switching.
            </p>
            <p style="margin-bottom: 0; color: #334155; line-height: 1.75;">
                Calculate radioactive decay and isotope timelines using our <a href="/half-life-calculator" style="color: #059669; font-weight: 600; text-decoration: underline;">Half-Life Calculator</a>, estimate masonry materials with the <a href="/brick-wall-calculator" style="color: #059669; font-weight: 600; text-decoration: underline;">Brick Wall Calculator</a>, perform advanced algebraic calculations via our <a href="/scientific-calculator" style="color: #059669; font-weight: 600; text-decoration: underline;">Scientific Calculator</a>, or convert fractions with the <a href="/percentage-to-decimal-converter" style="color: #059669; font-weight: 600; text-decoration: underline;">Percentage to Decimal Converter</a>. Explore all 80+ online calculators below.
            </p>
        </div>',
        'twitter' => '<div class="cat-intro-inner">
            <h2 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 0.75rem;">Free X (Twitter) Creator Tools: Growth, Monetization &amp; Analytics</h2>
            <p style="margin-bottom: 0.75rem; color: #334155; line-height: 1.75;">
                Supercharge your audience growth and monetize your reach on X (Twitter) with our suite of 100% free creator utilities. Forecast your Ads Revenue Sharing payouts, analyze engagement metrics, format thread text, and generate viral hooks directly in your web browser.
            </p>
            <p style="margin-bottom: 0; color: #334155; line-height: 1.75;">
                Estimate potential creator payouts with our primary <a href="/twitter-money-calculator" style="color: #0284c7; font-weight: 600; text-decoration: underline;">X (Twitter) Money Calculator</a>, model full-funnel sponsorship income via the <a href="/twitter-creator-earnings-calculator" style="color: #0284c7; font-weight: 600; text-decoration: underline;">Twitter Creator Earnings Calculator</a>, audit post performance with the <a href="/twitter-engagement-rate-calculator" style="color: #0284c7; font-weight: 600; text-decoration: underline;">Twitter Engagement Rate Calculator</a>, and forecast impressions via the <a href="/twitter-impressions-calculator" style="color: #0284c7; font-weight: 600; text-decoration: underline;">Twitter Impressions Calculator</a>. Explore all 35+ free X tools below.
            </p>
        </div>',
    ];

    if (empty($platform['intro_content']) && isset($customCategoryIntros[$platformKey])) {
        $platform['intro_content'] = $customCategoryIntros[$platformKey];
    }

    $rawDesc = !empty($platform['seo_description']) ? trim($platform['seo_description']) : (!empty($platform['description']) ? trim($platform['description']) : '');
    if ($rawDesc !== '' && mb_strlen($rawDesc) >= 120 && mb_strlen($rawDesc) <= 160) {
        $catMetaDesc = $rawDesc;
    } elseif (isset($customCategoryDescriptions[$platformKey])) {
        $catMetaDesc = $customCategoryDescriptions[$platformKey];
    } else {
        $catMetaDesc = "Explore fast, accurate, and 100% free online {$pLabel} on Free Online Convert. Browser-based, completely private, and secure with no signup required.";
    }
    $catKeywords = !empty($platform['seo_keywords']) ? $platform['seo_keywords'] : null;
    $catRobots = !empty($platform['seo_robots']) ? $platform['seo_robots'] : null;
    $catOgTitle = !empty($platform['og_title']) ? $platform['og_title'] : $catMetaTitle;
    $catOgDesc = !empty($platform['og_description']) ? $platform['og_description'] : $catMetaDesc;
    $catOgImage = !empty($platform['og_image_url']) ? $platform['og_image_url'] : null;
    $catTwitterTitle = !empty($platform['twitter_title']) ? $platform['twitter_title'] : $catMetaTitle;
    $catTwitterDesc = !empty($platform['twitter_description']) ? $platform['twitter_description'] : $catMetaDesc;
    $catTwitterImage = !empty($platform['twitter_image_url']) ? $platform['twitter_image_url'] : $catOgImage;
@endphp
@extends('layouts.app', [
    'title' => $catMetaTitle,
    'meta_description' => $catMetaDesc,
    'platforms' => $platforms
])

@section('custom_meta')
@endsection

@push('head')
    @php
        $catKey = $platform['key'] ?? '';
        $catLabel = $platform['label'] ?? 'Tools';
        $catCanonical = !empty($platform['seo_canonical_url']) ? $platform['seo_canonical_url'] : url('/' . $catKey);
        $catTools = $platform['tools'] ?? [];
    @endphp
    <meta name="theme-color" content="#2563eb">

    <meta name="description" content="{{ $catMetaDesc }}">
    @if ($catKeywords)
        <meta name="keywords" content="{{ $catKeywords }}">
    @endif
    @if ($catRobots)
        <meta name="robots" content="{{ $catRobots }}, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
        <meta name="bingbot" content="{{ $catRobots }}, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    @else
        <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
        <meta name="bingbot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    @endif
    <link rel="canonical" href="{{ $catCanonical }}">
    <!-- AI & LLM Discoverability (llms.txt) -->
    <link rel="alternate" type="text/plain" href="{{ url('/llms.txt') }}" title="LLM Context &amp; Machine-Readable Site Index">
    <meta name="author" content="Free Online Convert">

    <!-- Content Dates for Search Engines & E-E-A-T -->
    @php
        $catPublishedIso = !empty($platform['created_at']) ? \Carbon\Carbon::parse($platform['created_at'])->toIso8601String() : '2024-01-15T00:00:00+00:00';
        $catModifiedIso = !empty($platform['updated_at']) ? \Carbon\Carbon::parse($platform['updated_at'])->toIso8601String() : date('c');
    @endphp
    <meta name="date" content="{{ $catPublishedIso }}">
    <meta name="last-modified" content="{{ $catModifiedIso }}">
    <meta property="article:published_time" content="{{ $catPublishedIso }}">
    <meta property="article:modified_time" content="{{ $catModifiedIso }}">
    <meta property="og:updated_time" content="{{ $catModifiedIso }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $catOgTitle }}">
    <meta property="og:description" content="{{ $catOgDesc }}">
    <meta property="og:url" content="{{ $catCanonical }}">
    <meta property="og:site_name" content="Free Online Convert">
    <meta property="og:locale" content="en_US">
    @if ($catOgImage)
        <meta property="og:image" content="{{ $catOgImage }}">
    @endif

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $catTwitterTitle }}">
    <meta name="twitter:description" content="{{ $catTwitterDesc }}">
    @if ($catTwitterImage)
        <meta name="twitter:image" content="{{ $catTwitterImage }}">
    @endif

    <!-- JSON-LD Structured Data for Category Hub (CollectionPage, ItemList, BreadcrumbList, FAQPage) -->
    @if (!empty($platform['schema_markup']))
        @if (str_contains($platform['schema_markup'], '<script'))
            {!! $platform['schema_markup'] !!}
        @else
            <script type="application/ld+json">
            {!! $platform['schema_markup'] !!}
            </script>
        @endif
    @else
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@graph": [
        {
          "@@type": "CollectionPage",
          "@@id": "{{ $catCanonical }}#collection",
          "url": "{{ $catCanonical }}",
          "name": "{{ $catLabel }} - Free Online Tools Suite",
          "description": "{{ $catMetaDesc }}",
          "datePublished": "{{ $catPublishedIso }}",
          "dateModified": "{{ $catModifiedIso }}",
          "isPartOf": {
            "@@type": "WebSite",
            "name": "Free Online Convert",
            "url": "https://free-online-convert.com"
          },
          "inLanguage": "en-US",
          "author": {
            "@@type": "Person",
            "name": "Urraish Raza",
            "email": "uraza095@gmail.com",
            "url": "{{ url('/about') }}",
            "jobTitle": "Lead Software Engineer"
          }
        },
        {
          "@@type": "ItemList",
          "@@id": "{{ $catCanonical }}#itemlist",
          "name": "{{ $catLabel }} Tools Directory",
          "itemListOrder": "https://schema.org/ItemListOrderAscending",
          "numberOfItems": {{ count($catTools) }},
          "itemListElement": [
            @foreach (array_slice($catTools, 0, 30) as $tIndex => $tItem)
            {
              "@@type": "ListItem",
              "position": {{ $tIndex + 1 }},
              "name": {!! json_encode($tItem['label'] ?? '') !!},
              "url": "{{ url('/' . ($tItem['slug'] ?? '')) }}"
            }{{ $loop->last ? '' : ',' }}
            @endforeach
          ]
        },
        {
          "@@type": "BreadcrumbList",
          "@@id": "{{ $catCanonical }}#breadcrumb",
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
              "name": "{{ $catLabel }}",
              "item": "{{ $catCanonical }}"
            }
          ]
        }
      ]
    }
    </script>
    @endif
    <link rel="stylesheet" href="{{ asset('css/platform.css') }}?v=1.2">
@endpush

@section('content')
@php
    $pKey = $platform['key'] ?? '';
    $pLabel = $platform['label'] ?? 'Tools';
    $pDesc = $platform['description'] ?? 'Explore our fast, free, and privacy-first online tools.';
    $toolsList = $platform['tools'] ?? [];

    $categoryIcons = [
        'pdf' => ['icon' => 'fa-file-pdf', 'theme' => '#ef4444', 'theme_light' => '#fef2f2'],
        'png' => ['icon' => 'fa-file-image', 'theme' => '#10b981', 'theme_light' => '#ecfdf5'],
        'calculator' => ['icon' => 'fa-calculator', 'theme' => '#2563eb', 'theme_light' => '#eff6ff'],
        'construction' => ['icon' => 'fa-helmet-safety', 'theme' => '#f59e0b', 'theme_light' => '#fffbeb'],
        'converter' => ['icon' => 'fa-exchange-alt', 'theme' => '#6366f1', 'theme_light' => '#eef2ff'],
        'generator' => ['icon' => 'fa-wand-magic-sparkles', 'theme' => '#8b5cf6', 'theme_light' => '#f5f3ff'],
        'colors' => ['icon' => 'fa-palette', 'theme' => '#ec4899', 'theme_light' => '#fdf2f8'],
        'tiktok' => ['icon' => 'fa-brands fa-tiktok', 'theme' => '#0f172a', 'theme_light' => '#f1f5f9'],
        'instagram' => ['icon' => 'fa-brands fa-instagram', 'theme' => '#e1306c', 'theme_light' => '#fdf2f8'],
        'youtube' => ['icon' => 'fa-brands fa-youtube', 'theme' => '#dc2626', 'theme_light' => '#fef2f2'],
        'twitter' => ['icon' => 'fa-brands fa-x-twitter', 'theme' => '#1e293b', 'theme_light' => '#f8fafc'],
        'images' => ['icon' => 'fa-image', 'theme' => '#7c3aed', 'theme_light' => '#f5f3ff'],
    ];

    $catStyle = $categoryIcons[$pKey] ?? ['icon' => 'fa-layer-group', 'theme' => '#2563eb', 'theme_light' => '#eff6ff'];

    $toolIconMap = [
        'pdf' => 'fa-file-pdf',
        'png' => 'fa-file-image',
        'jpg' => 'fa-file-image',
        'webp' => 'fa-file-image',
        'compress' => 'fa-compress-alt',
        'convert' => 'fa-exchange-alt',
        'calc' => 'fa-calculator',
        'loan' => 'fa-hand-holding-dollar',
        'mortgage' => 'fa-house-chimney',
        'tax' => 'fa-receipt',
        'fire' => 'fa-fire-flame-curved',
        'stock' => 'fa-chart-line',
        'salary' => 'fa-money-bill-wave',
        'bmi' => 'fa-weight-scale',
        'calorie' => 'fa-fire',
        'age' => 'fa-cake-candles',
        'date' => 'fa-calendar-days',
        'time' => 'fa-clock',
        'concrete' => 'fa-cubes-stacked',
        'brick' => 'fa-trowel-bricks',
        'cement' => 'fa-box-archive',
        'tile' => 'fa-border-all',
        'paint' => 'fa-paintbrush',
        'roof' => 'fa-house-circle-check',
        'lumber' => 'fa-tree',
        'board-foot' => 'fa-ruler-combined',
        'ohm' => 'fa-bolt-lightning',
        'voltage' => 'fa-bolt',
        'watt' => 'fa-plug-circle-bolt',
        'current' => 'fa-arrow-trend-up',
        'resistance' => 'fa-microchip',
        'power' => 'fa-battery-full',
        'color' => 'fa-palette',
        'picker' => 'fa-eye-dropper',
        'palette' => 'fa-swatchbook',
        'contrast' => 'fa-circle-half-stroke',
        'generator' => 'fa-wand-magic-sparkles',
        'qr' => 'fa-qrcode',
        'uuid' => 'fa-fingerprint',
        'password' => 'fa-key',
        'number' => 'fa-dice',
        'lorem' => 'fa-paragraph',
        'video' => 'fa-video',
        'caption' => 'fa-closed-captioning',
        'hashtag' => 'fa-hashtag',
        'script' => 'fa-file-pen',
        'title' => 'fa-heading',
        'idea' => 'fa-lightbulb',
        'username' => 'fa-user-tag',
        'tag' => 'fa-tags',
    ];
    $toolDescriptions = [
        'tiktok-coin-calculator' => 'Calculate TikTok coin prices in USD, evaluate coin bundles, and discover desktop recharge discounts.',
        'tiktok-gift-calculator' => 'Convert TikTok live gifts and diamonds into creator payouts and USD revenue estimations.',
        'tiktok-ads-cost-calculator' => 'Estimate TikTok ad campaign costs, budgets, CPM, and target impressions for paid campaigns.',
        'tiktok-viral-score-calculator' => 'Evaluate your video metrics to forecast viral reach potential and algorithmic distribution probability.',
        'tiktok-money-calculator' => 'Calculate total creator earnings from views, creator rewards program, and brand collaborations.',
        'tiktok-live-earnings-calculator' => 'Estimate potential revenue from TikTok live streaming sessions based on viewers and gift volume.',
        'tiktok-creator-earnings-calculator' => 'Project monthly and annual TikTok Creator Rewards earnings based on qualified views and RPM.',
        'tiktok-affiliate-earnings-calculator' => 'Estimate affiliate commissions, TikTok Shop earnings, and conversion revenues from product links.',
        'tiktok-rpm-calculator' => 'Calculate Revenue Per Mille (RPM) per 1,000 qualified video views on your TikTok account.',
        'tiktok-cpm-calculator' => 'Calculate Cost Per Mille (CPM) advertising expense for every 1,000 video impressions.',
        'tiktok-engagement-rate-calculator' => 'Measure your authentic TikTok engagement rate across likes, comments, shares, and saves.',
        'tiktok-view-rate-calculator' => 'Calculate video completion rates and viewer retention percentages across your uploaded clips.',
        'tiktok-like-ratio-calculator' => 'Analyze the ratio of likes to views to assess audience resonance and content engagement.',
        'tiktok-followers-growth-calculator' => 'Project account follower milestones and growth trajectories over daily, weekly, and monthly periods.',
        'tiktok-post-time-calculator' => 'Find the optimal posting times for your target audience timezone to maximize day-one views.',
        'tiktok-video-length-calculator' => 'Determine the ideal video duration for your niche to maximize completion rate and watch time.',
        'tiktok-script-writer' => 'Generate high-retention TikTok video scripts with structured hooks, body talking points, and call-to-actions.',
        'tiktok-hook-generator' => 'Create viral first-3-second video hooks designed to stop the scroll and boost audience retention.',
        'tiktok-video-ideas-generator' => 'Brainstorm trending content ideas and creative video concepts tailored to your TikTok niche.',
        'tiktok-affiliate-script-generator' => 'Generate persuasive promotional scripts optimized for TikTok Shop and affiliate marketing videos.',
        'tiktok-product-description-generator' => 'Write compelling TikTok Shop product listings and caption copy that drive clicks and sales.',
        'tiktok-transcript-generator' => 'Create clean, formatted transcripts from video scripts and speech notes for easy captioning.',
        'tiktok-comment-generator' => 'Generate engaging, witty, and contextual comments to spark conversations and build community.',
        'tiktok-random-comment-picker' => 'Pick fair and verified random winners from TikTok video comments for giveaways and contests.',
        'tiktok-username-generator' => 'Generate creative, memorable, and aesthetic TikTok handles and usernames instantly.',
        'tiktok-username-checker' => 'Check TikTok handle availability and character formatting guidelines before registering.',
        'tiktok-stylish-name-generator' => 'Create stylish display names with unique unicode characters and custom creator aesthetics.',
        'tiktok-shop-name-generator' => 'Generate catchy and professional brand names for your TikTok Shop storefront.',
        'tiktok-bio-generator' => 'Craft punchy, high-converting TikTok profile bios complete with emojis and call-to-actions.',
        'tiktok-font-generator' => 'Generate fancy and aesthetic copy-paste fonts for your TikTok bio, captions, and comments.',
        'tiktok-fancy-text-generator' => 'Transform plain text into eye-catching unicode styles, bold lettering, and cursive fonts.',
        'tiktok-emoji-generator' => 'Find and combine aesthetic emoji combos tailored for TikTok captions, bios, and comments.',
        'tiktok-hashtag-generator' => 'Discover trending, high-traffic TikTok hashtags to expand organic reach on the For You page (FYP).',
        'tiktok-hashtag-analyzer' => 'Analyze hashtag competition, view counts, and relevance to build optimized hashtag sets.',
        'tiktok-hashtag-counter' => 'Count and validate TikTok hashtags to ensure you stay within caption limits and best practices.',
        'png-to-base64' => 'Convert PNG images into Base64 encoded strings and Data URIs for inline HTML and CSS embedding.',
        'png-rotator' => 'Rotate PNG images by 90, 180, 270 degrees or arbitrary angles with transparent background preservation.',
        'png-quality-optimizer' => 'Optimize PNG clarity, contrast, saturation, and bit depth without losing visual fidelity.',
        'png-to-jpg' => 'Convert PNG images to lightweight JPG format with custom compression quality and solid backgrounds.',
        'png-to-webp' => 'Convert PNG files to modern next-gen WebP format to drastically reduce website loading times.',
        'compress-png' => 'Compress PNG image file sizes up to 80% with lossless client-side quantization and optimization.',
        'png-compressor' => 'Compress PNG images directly in your browser with adjustable compression levels and zero quality loss.',
        'png-resizer' => 'Resize PNG image dimensions by exact pixels, percentage scaling, or fixed aspect ratios.',
        'png-cropper' => 'Crop PNG images to custom dimensions, rectangular regions, or standard social media aspect ratios.',
        'png-flipper' => 'Flip PNG images horizontally or vertically while preserving full transparent alpha channels.',
        'png-background-remover' => 'Remove unwanted backgrounds and make PNG images transparent with high-precision edge detection.',
        'png-to-pdf' => 'Convert single or multiple PNG images into a clean, high-resolution PDF document.',
        'webp-to-png' => 'Convert modern WebP images back into universal transparent PNG format with lossless clarity.',
        'jpg-to-png' => 'Convert JPG and JPEG photos into transparent-ready PNG files in your browser.',
        'svg-to-png' => 'Rasterize vector SVG files into crisp, high-resolution PNG images at custom dimensions.',
        'png-to-svg' => 'Convert raster PNG graphics into scalable SVG vector paths and shapes.',
        'base64-to-png' => 'Decode Base64 strings and Data URIs back into downloadable PNG image files.',
        'png-viewer' => 'View, inspect, and analyze transparent PNG images over customizable colorful grid backgrounds.',
        'instagram-caption-analyzer' => 'Audit your caption for search keywords, inspect the 125-character fold cutoff preview, and score hook strength.',
        'instagram-hashtag-extractor' => 'Extract, deduplicate, and clean hashtag sets from Instagram post captions and comments.',
        'instagram-reel-script-generator' => 'Build high-retention short video scripts formatted into Hook, Bridge, Value, and CTA sections.',
        'instagram-caption-generator' => 'Generate engaging, viral Instagram post captions with hooks, storytelling, and call-to-actions.',
        'instagram-post-generator' => 'Generate complete Instagram post copy, visual concepts, and hashtags tailored to your niche.',
        'instagram-bio-analyzer' => 'Analyze your Instagram bio for hook clarity, keyword discoverability, and click-through optimization.',
        'instagram-engagement-rate-calculator' => 'Calculate your true Instagram profile and post engagement rate across likes and comments.',
    ];
@endphp

<div class="cat-hub-wrap">
    <!-- Category Hero Header -->
    <div class="cat-hero-card">
        <i class="fas {{ $catStyle['icon'] }} cat-hero-watermark"></i>

        <div style="position: relative; z-index: 2;">
            <div class="cat-hero-badge">
                <i class="fas {{ $catStyle['icon'] }}"></i>
                <span>{{ $pLabel }} Category</span>
            </div>

            <h1 class="cat-hero-title">{{ !empty($platform['page_title']) ? $platform['page_title'] : $pLabel }}</h1>
            <p class="cat-hero-desc">{{ !empty($platform['page_intro']) ? $platform['page_intro'] : $pDesc }}</p>

            <div class="cat-search-box">
                <i class="fas fa-search"></i>
                <input 
                    type="text" 
                    id="toolSearchInput" 
                    placeholder="Search in {{ $pLabel }} (e.g., {{ count($toolsList) > 0 ? strtolower($toolsList[0]['label'] ?? 'tool') : 'converter' }})..." 
                    class="cat-search-input"
                />
                <button id="clearSearchBtn" class="cat-search-clear" style="display: none;">
                    <i class="fas fa-times-circle"></i>
                </button>
            </div>

            <div class="cat-stats-row">
                <div class="cat-stats-item">
                    <i class="fas fa-cubes" style="color: #818cf8;"></i>
                    <span><strong style="color: #fff;" id="toolCountLabel">{{ count($toolsList) }}</strong> Tools Available</span>
                </div>
                <div class="cat-stats-item">
                    <i class="fas fa-bolt" style="color: #fbbf24;"></i>
                    <span>100% Client-Side & Instant</span>
                </div>
                <div class="cat-stats-item">
                    <i class="fas fa-shield-halved" style="color: #34d399;"></i>
                    <span>Privacy First (No Uploads)</span>
                </div>
            </div>
        </div>
    </div>


    @if(!empty($platform['intro_content']))
        <!-- Category Top SEO Intro Section (Above Tools Grid) -->
        <div class="cat-intro-content-wrap" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 32px 28px; margin-bottom: 36px; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);">
            <div class="set-link-color cat-intro-text" style="color: #334155; font-size: 15px; line-height: 1.85;">
                {!! $platform['intro_content'] !!}
            </div>
        </div>
    @endif

    @php
        $subcategories = $platform['subcategories'] ?? [];
    @endphp

    @if(!empty($subcategories))
        <!-- Subcategory Filter Pills -->
        <div class="cat-subnav-bar">
            <span class="cat-nav-label">Subcategories:</span>
            <button type="button" class="cat-subnav-pill active" onclick="filterSubcategory('all', this)">
                <i class="fas fa-border-all" style="margin-right: 4px;"></i> All {{ $pLabel }}
            </button>
            @foreach($subcategories as $sc)
                <button type="button" class="cat-subnav-pill" onclick="filterSubcategory('{{ $sc['slug'] }}', this)">
                    {{ $sc['name'] }}
                </button>
            @endforeach
        </div>

        <!-- Grouped Subcategory Sections -->
        <div id="subcategoriesContainer">
            @foreach($subcategories as $sc)
                @php
                    $scTools = $sc['tools'] ?? [];
                    if (empty($scTools)) continue;
                @endphp
                <div class="subcat-section-block" data-subcat-slug="{{ $sc['slug'] }}">
                    <div class="cat-subgroup-header">
                        <h2 class="cat-subgroup-title">
                            <i class="fas fa-layer-group"></i>
                            <span>{{ $sc['name'] }}</span>
                        </h2>
                        <span class="cat-subgroup-count">{{ count($scTools) }} Tools</span>
                    </div>

                    <div class="cat-tools-grid">
                        @foreach($scTools as $tool)
                            @php
                                $slug = $tool['slug'] ?? '';
                                $label = $tool['label'] ?? 'Tool';
                                
                                $tIcon = 'fa-wand-magic-sparkles';
                                foreach($toolIconMap as $keyword => $icon) {
                                    if (str_contains(strtolower($slug), $keyword) || str_contains(strtolower($label), $keyword)) {
                                        $tIcon = $icon;
                                        break;
                                    }
                                }
                            @endphp
                            <a 
                                href="/{{ ltrim($slug, '/') }}" 
                                class="cat-tool-card tool-card-item"
                                title="Use {{ $label }}"
                                aria-label="Use {{ $label }} - Free online tool"
                                data-title="{{ strtolower($label) }}"
                                data-slug="{{ strtolower($slug) }}"
                                data-subcat="{{ $sc['slug'] }}"
                            >
                                <div class="cat-tool-top">
                                    <div class="cat-tool-icon">
                                        <i class="fas {{ $tIcon }}"></i>
                                    </div>
                                    <span class="cat-tool-badge">Free</span>
                                </div>

                                <h3 class="cat-tool-title">{{ $label }}</h3>
                                <p class="cat-tool-desc">
                                    {{ $toolDescriptions[$slug] ?? ("Calculate, process, and convert " . strtolower($label) . " securely in your browser.") }}
                                </p>

                                <div class="cat-tool-footer">
                                    <span>Use {{ $label }}</span>
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Flat Tools Grid -->
        <div class="cat-tools-grid" id="toolsGridContainer">
            @forelse($toolsList as $tool)
                @php
                    $slug = $tool['slug'] ?? '';
                    $label = $tool['label'] ?? 'Tool';
                    
                    $tIcon = 'fa-wand-magic-sparkles';
                    foreach($toolIconMap as $keyword => $icon) {
                        if (str_contains(strtolower($slug), $keyword) || str_contains(strtolower($label), $keyword)) {
                            $tIcon = $icon;
                            break;
                        }
                    }
                @endphp
                <a 
                    href="/{{ ltrim($slug, '/') }}" 
                    class="cat-tool-card tool-card-item"
                    title="Use {{ $label }}"
                    aria-label="Use {{ $label }} - Free online tool"
                    data-title="{{ strtolower($label) }}"
                    data-slug="{{ strtolower($slug) }}"
                >
                    <div class="cat-tool-top">
                        <div class="cat-tool-icon">
                            <i class="fas {{ $tIcon }}"></i>
                        </div>
                        <span class="cat-tool-badge">Free</span>
                    </div>

                    <h3 class="cat-tool-title">{{ $label }}</h3>
                    <p class="cat-tool-desc">
                        {{ $toolDescriptions[$slug] ?? ("Calculate, process, and convert " . strtolower($label) . " securely in your browser.") }}
                    </p>

                    <div class="cat-tool-footer">
                        <span>Use {{ $label }}</span>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            @empty
                <div style="grid-column: 1 / -1; padding: 48px; text-align: center; color: #64748b;">
                    <i class="fas fa-folder-open" style="font-size: 36px; margin-bottom: 12px; display: block; color: #cbd5e1;"></i>
                    <h3 style="font-size: 16px; font-weight: 700; color: #334155; margin: 0 0 4px 0;">No tools found in this category</h3>
                    <p style="font-size: 13px; margin: 0;">Please check back soon or browse other categories.</p>
                </div>
            @endforelse
        </div>
    @endif

    <!-- Empty Search State -->
    <div id="noResultsBox" style="display: none; padding: 64px 20px; text-align: center;">
        <i class="fas fa-search" style="font-size: 36px; color: #cbd5e1; margin-bottom: 14px; display: block;"></i>
        <h3 style="font-size: 18px; font-weight: 700; color: #1e293b; margin: 0 0 6px 0;">No matching tools found</h3>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px 0;">We couldn't find any tool matching your query in this category.</p>
        <button id="resetSearchBtn" style="background: #4f46e5; color: #fff; border: 0; padding: 8px 18px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
            Clear Search
        </button>
    </div>

    @if (!empty($platform['rich_content']) && strlen(strip_tags($platform['rich_content'])) > 100)
        <!-- Comprehensive Category SEO Guide & Technical Overview -->
        <div style="margin-top: 36px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 32px 36px; box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.03);">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid #f1f5f9;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 17px;">
                    <i class="fas fa-book-open"></i>
                </div>
                <div>
                    <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0;">Complete {{ $pLabel }} Guide &amp; Technical Overview</h2>
                    <p style="font-size: 13px; color: #64748b; margin: 2px 0 0 0;">Everything you need to know about our {{ strtolower($pLabel) }} utilities and workflows.</p>
                </div>
            </div>
            <div class="set-link-color" style="color: #334155; font-size: 14.5px; line-height: 1.8;">
                {!! $platform['rich_content'] !!}
            </div>

            <!-- Social Share Bar for Category Guide -->
            <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div style="font-size: 13px; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 6px;">
                    <i class="fas fa-share-nodes" style="color: #2563eb;"></i>
                    <span>Share {{ $pLabel }} Directory:</span>
                </div>
                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode($catCanonical) }}&text={{ urlencode('Free online ' . $pLabel . ' on Free Online Convert:') }}" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700; color: #ffffff; background: #0f172a; padding: 5px 12px; border-radius: 6px; text-decoration: none;" title="Share on X">
                        <i class="fab fa-x-twitter"></i> <span>Tweet</span>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($catCanonical) }}" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700; color: #ffffff; background: #1877f2; padding: 5px 12px; border-radius: 6px; text-decoration: none;" title="Share on Facebook">
                        <i class="fab fa-facebook-f"></i> <span>Share</span>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($catCanonical) }}" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700; color: #ffffff; background: #0a66c2; padding: 5px 12px; border-radius: 6px; text-decoration: none;" title="Share on LinkedIn">
                        <i class="fab fa-linkedin-in"></i> <span>LinkedIn</span>
                    </a>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode('Free ' . $pLabel . ': ' . $catCanonical) }}" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700; color: #ffffff; background: #25d366; padding: 5px 12px; border-radius: 6px; text-decoration: none;" title="Share on WhatsApp">
                        <i class="fab fa-whatsapp"></i> <span>WhatsApp</span>
                    </a>
                    <button type="button" onclick="navigator.clipboard.writeText('{{ $catCanonical }}'); this.innerText = 'Copied!'; setTimeout(() => this.innerHTML = '<i class=\'fas fa-link\'></i> Copy', 2000);" style="display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700; color: #334155; background: #f1f5f9; border: 1px solid #cbd5e1; padding: 5px 12px; border-radius: 6px; cursor: pointer;" title="Copy Directory Link">
                        <i class="fas fa-link"></i> <span>Copy</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    @if (!empty($platform['faq_content']) && strlen(strip_tags($platform['faq_content'])) > 50)
        <!-- Category Frequently Asked Questions (FAQ) Section -->
        <div class="cat-faq-section-wrap">
            <div class="cat-faq-header">
                <div class="cat-faq-icon">
                    <i class="fas fa-circle-question"></i>
                </div>
                <div>
                    <h2 class="cat-faq-title">Frequently Asked Questions</h2>
                    <p class="cat-faq-subtitle">Common questions and answers about our {{ strtolower($pLabel) }} tools, security, and usage.</p>
                </div>
            </div>
            <div class="set-link-color cat-faq-body">
                {!! $platform['faq_content'] !!}
            </div>
        </div>
    @endif

    @php
        $categoryArticles = [
            'converter' => [
                ['title' => 'How to Convert Units and File Formats Accurately', 'url' => '/blog/unit-conversion-guide', 'desc' => 'Understand conversion factor precision, decimal rounding, and international standard conventions.', 'badge' => 'Guide'],
                ['title' => 'Bits vs Bytes & Data Transfer Speeds Explained', 'url' => '/blog/bits-vs-bytes-guide', 'desc' => 'Demystifying bandwidth calculations, storage sizing, and networking throughput for developers.', 'badge' => 'Tutorial'],
                ['title' => 'Time Zone Planning for Global Remote Teams', 'url' => '/blog/time-zone-conversion-tips', 'desc' => 'Best practices for coordinating asynchronous product releases and virtual meetings worldwide.', 'badge' => 'Productivity'],
            ],
            'calculator' => [
                ['title' => 'How Compound Interest Works: Formula & Wealth Growth', 'url' => '/blog/compound-interest-formula-guide', 'desc' => 'Learn how continuous compounding accelerates savings, retirement portfolios, and loan amortization.', 'badge' => 'Finance'],
                ['title' => 'Understanding BMI, Body Fat & Caloric Calculations', 'url' => '/blog/understanding-bmi-and-body-fat', 'desc' => 'Clinical insights into body surface area, metabolic rate, and healthy weight management metrics.', 'badge' => 'Health'],
                ['title' => 'Construction Estimating: Concrete & Material Wastage Buffers', 'url' => '/blog/construction-material-estimating-guide', 'desc' => 'Practical rules of thumb to prevent project delays, material shortages, and budget overruns.', 'badge' => 'Engineering'],
            ],
            'pdf' => [
                ['title' => 'PDF vs DOCX: Which Format Should You Choose?', 'url' => '/blog/pdf-vs-docx', 'desc' => 'Comparison of layout preservation, editable workflows, and digital document security.', 'badge' => 'Comparison'],
                ['title' => 'How to Reduce PDF File Size Without Losing Quality', 'url' => '/blog/how-to-reduce-pdf-file-size', 'desc' => 'Techniques to optimize raster resolution, strip unnecessary metadata, and compress vectors.', 'badge' => 'How-To'],
                ['title' => 'The Complete Guide to Browser-Based PDF Merging & Splitting', 'url' => '/blog/how-to-compress-pdf', 'desc' => 'Fast, privacy-safe workflows for preparing client deliverables and legal documents.', 'badge' => 'Workflow'],
            ],
            'youtube' => [
                ['title' => 'YouTube SEO: How to Rank in Search and Suggested Feeds', 'url' => '/blog/youtube-seo-ranking-guide', 'desc' => 'Target high-volume long-tail keywords, structure metadata, and design high-CTR thumbnails.', 'badge' => 'SEO'],
                ['title' => 'Optimizing Video Descriptions and Timestamps for Google Sitelinks', 'url' => '/blog/youtube-description-timestamps-guide', 'desc' => 'How chapters help search engines index key moments for rich video snippets.', 'badge' => 'Strategy'],
            ],
            'instagram' => [
                ['title' => 'How to Calculate and Improve Your Instagram Engagement Rate', 'url' => '/blog/instagram-engagement-rate-guide', 'desc' => 'Formulas to benchmark saves, shares, and comments for influencer partnerships.', 'badge' => 'Analytics'],
                ['title' => 'Instagram Reel & Carousel Aspect Ratios for Crisp Uploads', 'url' => '/blog/instagram-dimensions-guide', 'desc' => 'Prevent awkward compression and blurriness across 9:16 and 1:1 image formats.', 'badge' => 'Visuals'],
            ],
            'tiktok' => [
                ['title' => 'TikTok Algorithm Breakdown: How Videos Go Viral on the FYP', 'url' => '/blog/tiktok-algorithm-breakdown', 'desc' => 'The crucial role of 2.5-second hooks, sound trending velocity, and completion rates.', 'badge' => 'Growth'],
                ['title' => 'Extracting and Remixing Audio for Short-Form Video', 'url' => '/blog/tiktok-audio-editing-tips', 'desc' => 'Best practices for leveling soundboards, speech clarity, and background music.', 'badge' => 'Audio'],
            ],
            'twitter' => [
                ['title' => 'Writing High-Engagement X (Twitter) Threads That Get Shared', 'url' => '/blog/twitter-thread-writing-guide', 'desc' => 'Hook formatting, whitespace cadence, and link placement rules for maximum reach.', 'badge' => 'Copywriting'],
            ],
            'colors' => [
                ['title' => 'CMYK vs RGB vs HSL: The Designer’s Guide to Color Spaces', 'url' => '/blog/cmyk-vs-rgb-color-spaces', 'desc' => 'How to maintain color fidelity across digital UI screens and physical print presses.', 'badge' => 'Design'],
                ['title' => 'WCAG Color Contrast & Accessibility Standards Explained', 'url' => '/blog/wcag-color-contrast-standards', 'desc' => 'Ensuring AA and AAA compliance for readable web typography and UI components.', 'badge' => 'Accessibility'],
            ],
            'construction' => [
                ['title' => 'Concrete Slab & Footing Estimating: Formulas & Bag Counts', 'url' => '/blog/concrete-calculation-formulas', 'desc' => 'Step-by-step math for rectangular, circular, and irregular structural pours.', 'badge' => 'Estimating'],
                ['title' => 'Tile, Brick & Lumber Takeoffs with Wastage Allowances', 'url' => '/blog/construction-takeoff-wastage-guide', 'desc' => 'Calculating corner breakage, cuts, and ground settling buffers on job sites.', 'badge' => 'Field Work'],
            ],
        ];

        $currentArticles = $categoryArticles[$pKey] ?? [
            ['title' => 'Universal Guide to Free Online Productivity Tools', 'url' => '/blog/online-productivity-tools-guide', 'desc' => 'Streamline daily calculations and media formatting securely in your browser.', 'badge' => 'Overview'],
            ['title' => 'Why Client-Side Browser Tools Protect Your Privacy', 'url' => '/blog/client-side-privacy-benefits', 'desc' => 'Understanding sandbox execution, zero file uploads, and data security.', 'badge' => 'Privacy'],
        ];
    @endphp

    <!-- Related Educational Guides & Articles (Topic Cluster Internal Linking) -->
    <div class="cat-related-articles-wrap">
        <div class="cat-related-header">
            <div class="cat-related-icon">
                <i class="fas fa-newspaper"></i>
            </div>
            <div>
                <h2 class="cat-related-title">Related Guides &amp; Educational Resources</h2>
                <p class="cat-related-subtitle">Expand your knowledge with in-depth tutorials, technical comparisons, and workflow tips.</p>
            </div>
        </div>
        <div class="cat-related-grid">
            @foreach($currentArticles as $art)
                <a href="{{ $art['url'] }}" class="cat-article-card">
                    <span class="cat-article-badge">{{ $art['badge'] }}</span>
                    <h3 class="cat-article-title">{{ $art['title'] }}</h3>
                    <p class="cat-article-desc">{{ $art['desc'] }}</p>
                    <div class="cat-article-footer">
                        <span>Read Article</span>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Value Proposition & Trust Signals -->
    <div class="cat-trust-grid">
        <div class="cat-trust-item">
            <div class="cat-trust-icon" style="background: #eff6ff; color: #2563eb;">
                <i class="fas fa-lock"></i>
            </div>
            <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;">100% Private &amp; Safe</h3>
            <p style="font-size: 12.5px; color: #64748b; margin: 0; line-height: 1.5;">Browser sandbox architecture with zero cloud storage or file tracking.</p>
        </div>

        <div class="cat-trust-item">
            <div class="cat-trust-icon" style="background: #fffbeb; color: #f59e0b;">
                <i class="fas fa-star"></i>
            </div>
            <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;">4.9 / 5 User Reviews</h3>
            <p style="font-size: 12.5px; color: #64748b; margin: 0; line-height: 1.5;">Trusted by thousands of professionals, students, and engineers worldwide.</p>
        </div>

        <div class="cat-trust-item">
            <div class="cat-trust-icon" style="background: #ecfdf5; color: #10b981;">
                <i class="fas fa-shield-check"></i>
            </div>
            <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;">Certified Accuracy</h3>
            <p style="font-size: 12.5px; color: #64748b; margin: 0; line-height: 1.5;">Algorithms verified against SI unit conventions and IEEE 754 standards.</p>
        </div>

        <div class="cat-trust-item">
            <div class="cat-trust-icon" style="background: #f1f5f9; color: #0f172a;">
                <i class="fas fa-certificate"></i>
            </div>
            <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;">100% Free Forever</h3>
            <p style="font-size: 12.5px; color: #64748b; margin: 0; line-height: 1.5;">Unlimited usage without paywalls, sign-ups, or watermarks.</p>
        </div>
    </div>

    <!-- Editorial & Author Attribution Bar (E-E-A-T) -->
    <div style="margin-top: 24px; padding: 16px 20px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 38px; height: 38px; border-radius: 50%; background: #2563eb; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px; font-family: 'Outfit', sans-serif;">
                UR
            </div>
            <div>
                <span style="font-size: 13.5px; font-weight: 700; color: #0f172a;">Curated &amp; Maintained by <a href="/about" style="color: #2563eb; text-decoration: none;">Urraish Raza</a></span>
                <span style="font-size: 12px; color: #64748b; margin-left: 6px;">&bull; <a href="mailto:uraza095@gmail.com" style="color: #64748b; text-decoration: none;">uraza095@gmail.com</a></span>
            </div>
        </div>
        <div style="font-size: 12px; color: #64748b; display: flex; align-items: center; gap: 6px;">
            <i class="fas fa-shield-halved" style="color: #059669;"></i>
            <span><a href="/editorial-policy" style="color: #64748b; text-decoration: underline;">Editorial Policy &amp; Standards</a></span>
        </div>
    </div>

    <!-- Category YMYL Disclaimer Notice -->
    <div style="margin-top: 24px; background: #fefce8; border: 1px solid #fef08a; border-radius: 12px; padding: 16px 20px; display: flex; gap: 14px; align-items: flex-start;">
        <i class="fas fa-circle-info" style="color: #a16207; margin-top: 3px; font-size: 15px;"></i>
        <div style="font-size: 12px; color: #713f12; line-height: 1.6;">
            <strong>General Information &amp; Calculation Disclaimer:</strong> Tools within the <em>{{ $pLabel }}</em> category are created for informational, educational, and computational reference only. They do not constitute formal professional, financial, structural engineering, or legal advice. Review our <a href="/editorial-policy" style="color: #854d0e; text-decoration: underline; font-weight: 700;">Editorial Policy</a> and <a href="/terms-of-service" style="color: #854d0e; text-decoration: underline; font-weight: 700;">Terms of Service</a>.
        </div>
    </div>
</div>

@push('scripts')
<script>
let currentSubcat = 'all';

function filterSubcategory(slug, btn) {
    currentSubcat = slug;
    
    // Update active pill button
    const pills = document.querySelectorAll('.cat-subnav-pill');
    pills.forEach(p => p.classList.remove('active'));
    if (btn) btn.classList.add('active');

    const blocks = document.querySelectorAll('.subcat-section-block');
    blocks.forEach(block => {
        const bSlug = block.getAttribute('data-subcat-slug');
        if (slug === 'all' || bSlug === slug) {
            block.style.display = 'block';
        } else {
            block.style.display = 'none';
        }
    });

    // Run keyword search check on top of subcategory filter
    if (typeof filterTools === 'function') {
        filterTools();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('toolSearchInput');
    const clearBtn = document.getElementById('clearSearchBtn');
    const resetBtn = document.getElementById('resetSearchBtn');
    const toolCards = document.querySelectorAll('.tool-card-item');
    const subcatBlocks = document.querySelectorAll('.subcat-section-block');
    const noResultsBox = document.getElementById('noResultsBox');
    const toolCountLabel = document.getElementById('toolCountLabel');
    const totalCount = toolCards.length;

    window.filterTools = function() {
        const query = (searchInput.value || '').trim().toLowerCase();
        let visibleCount = 0;

        if (query.length > 0) {
            if (clearBtn) clearBtn.style.display = 'block';
        } else {
            if (clearBtn) clearBtn.style.display = 'none';
        }

        toolCards.forEach(card => {
            const title = card.getAttribute('data-title') || '';
            const slug = card.getAttribute('data-slug') || '';
            const cardSubcat = card.getAttribute('data-subcat') || '';
            const matchesQuery = title.includes(query) || slug.includes(query);
            const matchesSubcat = (currentSubcat === 'all' || cardSubcat === currentSubcat);

            if (matchesQuery && matchesSubcat) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Hide empty subcategory section blocks if no cards inside are visible
        subcatBlocks.forEach(block => {
            const bSlug = block.getAttribute('data-subcat-slug');
            const isSubcatActive = (currentSubcat === 'all' || bSlug === currentSubcat);
            if (!isSubcatActive) {
                block.style.display = 'none';
                return;
            }

            const visibleInBlock = block.querySelectorAll('.tool-card-item:not([style*="display: none"])').length;
            if (visibleInBlock > 0) {
                block.style.display = 'block';
            } else {
                block.style.display = 'none';
            }
        });

        if (toolCountLabel) {
            toolCountLabel.textContent = visibleCount;
        }

        if (visibleCount === 0 && totalCount > 0) {
            if (noResultsBox) noResultsBox.style.display = 'block';
        } else {
            if (noResultsBox) noResultsBox.style.display = 'none';
        }
    };

    if (searchInput) {
        searchInput.addEventListener('input', window.filterTools);
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            window.filterTools();
            searchInput.focus();
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            searchInput.value = '';
            filterSubcategory('all', document.querySelector('.cat-subnav-pill'));
            searchInput.focus();
        });
    }
});
</script>
@endpush
@endsection

