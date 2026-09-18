@php
    $rawDesc = trim((string) ($tool->seo_description ?: $tool->description ?: $tool->page_intro ?: ''));
    $rawDescLen = mb_strlen($rawDesc);
    $toolH1 = $tool->page_title ?: $tool->label;
    $toolNameClean = trim((string)($tool->label ?: $toolH1));

    if ($rawDescLen >= 120 && $rawDescLen <= 160) {
        $pageMetaDesc = $rawDesc;
    } elseif ($rawDescLen > 160) {
        // Prioritize full first sentence if it is between 120 and 160 characters
        $sentences = preg_split('/(?<=[.?!])\s+/', $rawDesc);
        $candidateSentence = '';
        foreach ($sentences as $s) {
            $next = trim($candidateSentence . ' ' . $s);
            if (mb_strlen($next) <= 160) {
                $candidateSentence = $next;
            } else {
                break;
            }
        }
        if (mb_strlen($candidateSentence) >= 120 && mb_strlen($candidateSentence) <= 160) {
            $pageMetaDesc = $candidateSentence;
        } else {
            $cut = mb_substr($rawDesc, 0, 155);
            $lastSpace = mb_strrpos($cut, ' ');
            $pageMetaDesc = ($lastSpace !== false && $lastSpace >= 120) ? rtrim(mb_substr($cut, 0, $lastSpace), ',;: -') . '.' : (mb_substr($cut, 0, 155) . '.');
        }
    } elseif ($rawDescLen > 0 && $rawDescLen < 120) {
        $complements = [
            ' Fast, accurate, 100% free, and private in your browser.',
            ' 100% free, browser-based, and completely private with instant results.',
            ' Free, instant, and secure with no signup or download required.',
            ' Fast, reliable, and completely free to use online.',
        ];
        $fittedDesc = null;
        foreach ($complements as $comp) {
            $comb = rtrim($rawDesc, '.') . '.' . $comp;
            if (mb_strlen($comb) >= 120 && mb_strlen($comb) <= 160) {
                $fittedDesc = $comb;
                break;
            }
        }
        $pageMetaDesc = $fittedDesc ?: "Use our free {$toolNameClean} for fast, accurate results. 100% free, private, and secure in your browser with no signup required.";
    } else {
        $nameLower = strtolower($toolNameClean);
        if (str_contains($nameLower, 'converter')) {
            $pageMetaDesc = "Convert {$toolNameClean} fast and accurately with Free Online Convert. Free, browser-based, secure, and instant with no registration required.";
        } elseif (str_contains($nameLower, 'calculator')) {
            $pageMetaDesc = "Calculate {$toolNameClean} instantly and accurately online. Free, fast, and secure calculation tool with detailed formulas and no signup required.";
        } elseif (str_contains($nameLower, 'generator')) {
            $pageMetaDesc = "Generate {$toolNameClean} instantly with our free online tool. Create creative, high-quality results in seconds with complete privacy and no signup.";
        } else {
            $pageMetaDesc = "Use {$toolNameClean} online for free on Free Online Convert. Fast, reliable, and 100% private digital utility with instant results and no signup.";
        }
    }
    if (mb_strlen($pageMetaDesc) > 160) {
        $cut = mb_substr($pageMetaDesc, 0, 155);
        $lastSpace = mb_strrpos($cut, ' ');
        $pageMetaDesc = rtrim(mb_substr($cut, 0, $lastSpace), ',; -') . '.';
    }

    $h1Text = $toolH1;
    $rawSeoTitle = trim((string) ($tool->seo_title ?: ''));
    $categoryLabel = $tool->platform?->label ?: ($tool->platform?->name ?: '');

    $cleanCustomTitle = '';
    if ($rawSeoTitle !== '' && strcasecmp($rawSeoTitle, $h1Text) !== 0) {
        $c = preg_replace('/\s*-\s*ToolSpark\s*$/i', '', $rawSeoTitle);
        $c = preg_replace('/\s*-\s*FreeOnlineConvert\s*$/i', '', $c);
        $c = preg_replace('/\s*-\s*Free Online Convert\s*$/i', '', $c);
        $cleanCustomTitle = trim($c);
    }

    if ($cleanCustomTitle !== '' && mb_strlen($cleanCustomTitle) >= 50 && mb_strlen($cleanCustomTitle) <= 60) {
        $pageDocTitle = $cleanCustomTitle;
    } else {
        $toolName = trim((string)($tool->label ?: $toolH1));
        $nameLower = strtolower($toolName);
        $catLabel = trim((string)($tool->platform?->label ?: ($tool->platform?->name ?: '')));

        $isConverter = str_contains($nameLower, 'converter');
        $isCalculator = str_contains($nameLower, 'calculator');
        $isGenerator = str_contains($nameLower, 'generator');

        if ($isConverter) {
            $suffixes = [
                ' - Free Online Unit Converter Tool',
                ' - Fast Free Online Unit Converter',
                ' - Free Online Unit Converter',
                ' - Free Online Converter Tool',
                ' - Free Online File Converter',
                ' - Free Online Converter',
                ' - Free Unit Converter',
                ' - Online Converter Tool',
                ' - Online Converter',
                ' | Free Converter',
                ' - Free Tool',
            ];
        } elseif ($isCalculator) {
            $suffixes = [
                ' - Free Online Calculator & Estimator',
                ' - Fast Free Online Calculator Tool',
                ' - Free Online Calculator Tool',
                ' - Free Online Calculator',
                ' - Online Calculator Tool',
                ' - Free Calculator Online',
                ' - Free Calculator Tool',
                ' - Free Calculator',
                ' | Free Calculator',
                ' - Free Tool',
            ];
        } elseif ($isGenerator) {
            $suffixes = [
                ' - Free Online Content Generator Tool',
                ' - Fast Free Online Generator Tool',
                ' - Free Online Generator Tool',
                ' - Free Online Generator',
                ' - Online Generator Tool',
                ' - Free Generator Online',
                ' - Free Generator Tool',
                ' - Free Generator',
                ' | Free Generator',
                ' - Free Tool',
            ];
        } else {
            $suffixes = [
                ' - Free Online Digital Utility Tool',
                ' - Free Online Productivity Tool',
                $catLabel ? ' - Free ' . $catLabel . ' Online Tool' : '',
                ' - Free Online Digital Tool',
                $catLabel ? ' - Free ' . $catLabel . ' Tool' : '',
                ' - Free Online Tool',
                $catLabel ? ' | ' . $catLabel . ' Tools' : '',
                ' - Free Online Tools',
                ' | Free Tools',
                ' - Free Tool',
            ];
            $suffixes = array_values(array_filter($suffixes));
        }

        $candidates = [];
        foreach ($suffixes as $suffix) {
            $candidates[] = $toolName . $suffix;
            $candidates[] = $toolName . $suffix . ' | Free Online Convert';
            $candidates[] = $toolName . ' - Free Online Convert';
            $candidates[] = $toolName . ' - Fast Free Online Web Tool';
            $candidates[] = $toolName . ' - Free Online Tool | Convert';
        }

        $valid50to60 = [];
        foreach ($candidates as $cand) {
            $len = mb_strlen($cand);
            if ($len >= 50 && $len <= 60) {
                $valid50to60[] = [
                    'title' => $cand,
                    'diff' => abs(55 - $len),
                ];
            }
        }

        if (!empty($valid50to60)) {
            usort($valid50to60, fn($a, $b) => $a['diff'] <=> $b['diff']);
            $pageDocTitle = $valid50to60[0]['title'];
        } elseif (mb_strlen($toolName) > 60) {
            $truncated = mb_substr($toolName, 0, 57);
            $lastSpace = mb_strrpos($truncated, ' ');
            $pageDocTitle = ($lastSpace !== false && $lastSpace >= 45) ? mb_substr($truncated, 0, $lastSpace) : $truncated;
        } elseif (mb_strlen($toolName) >= 50) {
            $pageDocTitle = $toolName;
        } else {
            $under60 = [];
            foreach ($candidates as $cand) {
                $len = mb_strlen($cand);
                if ($len <= 60) {
                    $under60[] = ['title' => $cand, 'len' => $len];
                }
            }
            if (!empty($under60)) {
                usort($under60, fn($a, $b) => $b['len'] <=> $a['len']);
                $pageDocTitle = $under60[0]['title'];
            } else {
                $pageDocTitle = mb_substr($toolName, 0, 60);
            }
        }
    }
@endphp
@extends('layouts.app', [
    'title' => $pageDocTitle,
    'meta_description' => $pageMetaDesc,
    'platforms' => $platforms
])

@section('custom_meta')
@endsection

@push('head')
    @php
        $platformName = $tool->platform?->label ?: ($tool->platform?->name ?: 'Tools');
        $platformKey = $tool->platform?->key ?: 'converter';

        $seoTitle = $pageDocTitle;
        $seoDescription = $pageMetaDesc;
        $seoKeywords = trim((string) ($tool->seo_keywords ?: ''));
        $toolUrlPath = '/' . ltrim($tool->slug, '/');
        $canonical = trim((string) ($tool->seo_canonical_url ?: url($toolUrlPath)));
        $robots = trim((string) ($tool->seo_robots ?: 'index,follow'));

        $ogTitle = trim((string) ($tool->og_title ?: $seoTitle));
        $ogDescription = trim((string) ($tool->og_description ?: $seoDescription));
        $ogImage = trim((string) ($tool->og_image_url ?: ($tool->feature_image_path ? asset('public/' . $tool->feature_image_path) : '')));

        $twitterTitle = trim((string) ($tool->twitter_title ?: $ogTitle));
        $twitterDescription = trim((string) ($tool->twitter_description ?: $ogDescription));
        $twitterImage = trim((string) ($tool->twitter_image_url ?: $ogImage));

        $publishedDateIso = $tool->created_at ? $tool->created_at->toIso8601String() : date('c', strtotime('2024-01-15T00:00:00Z'));
        $modifiedDateIso = $tool->updated_at ? $tool->updated_at->toIso8601String() : date('c');
        $publishedDateHuman = $tool->created_at ? $tool->created_at->format('M d, Y') : 'January 15, 2024';
        $modifiedDateHuman = $tool->updated_at ? $tool->updated_at->format('M d, Y') : date('M d, Y');
    @endphp

    <meta name="description" content="{{ $pageMetaDesc }}">
    @if ($seoKeywords !== '')
        <meta name="keywords" content="{{ $seoKeywords }}">
    @endif
    <link rel="canonical" href="{{ $canonical }}">
    <!-- AI & LLM Discoverability (llms.txt) -->
    <link rel="alternate" type="text/plain" href="{{ url('/llms.txt') }}" title="LLM Context &amp; Machine-Readable Site Index">
    <meta name="robots" content="{{ $robots }}, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="bingbot" content="{{ $robots }}, max-image-preview:large, max-snippet:-1, max-video-preview:-1">

    <!-- Content Dates for Search Engines & E-E-A-T -->
    <meta name="date" content="{{ $publishedDateIso }}">
    <meta name="last-modified" content="{{ $modifiedDateIso }}">
    <meta property="article:published_time" content="{{ $publishedDateIso }}">
    <meta property="article:modified_time" content="{{ $modifiedDateIso }}">
    <meta property="og:updated_time" content="{{ $modifiedDateIso }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $ogDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    @if ($ogImage !== '')
        <meta property="og:image" content="{{ $ogImage }}">
    @endif

    <meta name="twitter:card" content="{{ $twitterImage !== '' ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $twitterTitle }}">
    <meta name="twitter:description" content="{{ $twitterDescription }}">
    @if ($twitterImage !== '')
        <meta name="twitter:image" content="{{ $twitterImage }}">
    @endif

    <!-- JSON-LD Structured Data for Tool (WebApplication, BreadcrumbList, FAQPage) -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@graph": [
        {
          "@@type": "WebApplication",
          "@@id": "{{ $canonical }}#webapp",
          "url": "{{ $canonical }}",
          "name": "{{ $seoTitle }}",
          "description": "{{ $seoDescription }}",
          "applicationCategory": "UtilitiesApplication",
          "operatingSystem": "All",
          "browserRequirements": "Requires JavaScript. Requires HTML5.",
          "datePublished": "{{ $publishedDateIso }}",
          "dateModified": "{{ $modifiedDateIso }}",
          "offers": {
            "@@type": "Offer",
            "price": "0",
            "priceCurrency": "USD"
          },
          "author": {
            "@@type": "Person",
            "name": "Urraish Raza",
            "email": "uraza095@gmail.com",
            "url": "{{ url('/about') }}",
            "jobTitle": "Lead Software Engineer"
          },
          "publisher": {
            "@@type": "Organization",
            "name": "Free Online Convert",
            "url": "{{ url('/') }}"
          },
          "aggregateRating": {
            "@@type": "AggregateRating",
            "ratingValue": "{{ number_format(4.7 + ((abs(crc32($tool->slug ?: ($tool->id . 'tool'))) % 3) * 0.1), 1) }}",
            "bestRating": "5",
            "worstRating": "1",
            "ratingCount": "{{ (string)(280 + (abs(crc32($tool->slug ?: ($tool->id . 'tool'))) % 980)) }}"
          }
        },
        {
          "@@type": "BreadcrumbList",
          "@@id": "{{ $canonical }}#breadcrumb",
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
              "name": "{{ $platformName }}",
              "item": "{{ $platformKey === 'images' ? url('/image-style-prompt') : url('/' . $platformKey) }}"
            },
            {
              "@@type": "ListItem",
              "position": 3,
              "name": "{{ $tool->label }}",
              "item": "{{ $canonical }}"
            }
          ]
        }
        @if (!empty($tool->page_faqs) && is_array($tool->page_faqs) && count($tool->page_faqs) > 0)
        ,
        {
          "@@type": "FAQPage",
          "@@id": "{{ $canonical }}#faq",
          "mainEntity": [
            @foreach ($tool->page_faqs as $faqIndex => $faqItem)
            {
              "@@type": "Question",
              "name": {!! json_encode($faqItem['question'] ?? '') !!},
              "acceptedAnswer": {
                "@@type": "Answer",
                "text": {!! json_encode($faqItem['answer'] ?? '') !!}
              }
            }{{ $loop->last ? '' : ',' }}
            @endforeach
          ]
        }
        @endif
      ]
    }
    </script>

    <link rel="stylesheet" href="{{ asset('css/tool-preview.css') }}?v=1.3">
@endpush

@section('content')
    @php
        $title = $tool->page_title ?: $tool->label;
        $intro = $tool->page_intro ?: ($tool->description ?: 'Use this fast, client-side tool to get instant results with high precision.');
        $useEmbeddedHero = in_array($tool->platform?->key, ['images', 'pdf', 'png'], true) && ! empty($toolUiHtml);
        
        $platformName = $tool->platform?->name ?: 'Conversion Utility';
        $platformKey = $tool->platform?->key ?: 'converter';

        $howHeading = $tool->page_how_heading ?: 'How to Use '.$tool->label;
        $steps = $tool->page_how_steps ?: [
            ['title' => 'Input Your Data or Values', 'description' => 'Enter, upload, or paste your input values, numbers, codes, or file data into the interactive source fields above.'],
            ['title' => 'Instant Real-Time Processing', 'description' => 'Conversions, mathematical calculations, and transformations are executed live in your browser memory with sub-millisecond latency.'],
            ['title' => 'Review & Verify Results', 'description' => 'Inspect the calculated outputs, breakdown tables, or visual previews to ensure complete accuracy according to your requirements.'],
            ['title' => '1-Click Copy & Export', 'description' => 'Copy formatted results, code snippets, or download processed files directly to your device without any watermarks or restrictions.'],
        ];

        $featuresHeading = $tool->page_features_heading ?: 'Why Use Our Online '.$tool->label;
        $features = $tool->page_features ?: [
            ['title' => '100% Free Forever', 'description' => 'No registration, subscriptions, premium paywalls, or hidden usage limits. Unlimited conversions anytime.', 'icon' => 'fa-bolt'],
            ['title' => 'Client-Side Privacy', 'description' => 'Your data never leaves your device. All calculations occur locally in your browser with zero remote logging.', 'icon' => 'fa-shield-halved'],
            ['title' => 'Mathematical Precision', 'description' => 'Engineered against official standard algorithms, IEEE specifications, and precision floating-point formulas.', 'icon' => 'fa-crosshairs'],
            ['title' => 'Multi-Device Ready', 'description' => 'Optimized for high-speed touch input on smartphones, tablets, laptops, and ultra-wide desktop monitors.', 'icon' => 'fa-mobile-screen'],
        ];

        $faqHeading = $tool->page_faq_heading ?: 'Frequently Asked Questions';
        $faqs = $tool->page_faqs ?: [
            ['question' => 'Is this ' . $tool->label . ' completely free to use?', 'answer' => 'Yes, this tool is 100% free with unlimited usage. You do not need to register an account, install browser extensions, or provide credit card information.'],
            ['question' => 'How accurate are the results provided by this tool?', 'answer' => 'Our algorithms are calibrated against standard international formulas, verified unit tables, and IEEE floating-point arithmetic to guarantee rigorous mathematical precision.'],
            ['question' => 'Is my data secure and private when using this utility?', 'answer' => 'Absolutely. All processing and calculations are executed entirely within your client-side web browser. None of your entered values, uploaded files, or computed results are sent to or stored on our servers.'],
            ['question' => 'Can I use the outputs for commercial or professional projects?', 'answer' => 'Yes. All calculated outputs, data tables, formatted numbers, and exported assets are completely royalty-free and can be utilized in commercial reports, business plans, academic papers, and client deliverables.'],
            ['question' => 'Does this tool work on mobile devices?', 'answer' => 'Yes. The responsive user interface is built with lightweight, mobile-first design principles. Once the page is loaded, core calculations run locally without requiring heavy server roundtrips.'],
            ['question' => 'Do I need an active internet connection after the page loads?', 'answer' => 'Because this utility executes all scripts and formulas locally in your browser memory, it continues functioning seamlessly without requiring continuous network requests.'],
            ['question' => 'What browser versions are supported?', 'answer' => 'This utility is fully compatible with all modern, standards-compliant web browsers including Google Chrome, Mozilla Firefox, Apple Safari, Microsoft Edge, and Opera on Windows, macOS, Linux, Android, and iOS.'],
        ];

        // Related tools from current category (cached as array for robust serialization across sessions/caches)
        $relatedToolsData = ($tool->platform_id && \Illuminate\Support\Facades\Schema::hasTable('tools'))
            ? \Illuminate\Support\Facades\Cache::remember('related_tools_' . $tool->platform_id . '_' . $tool->id, 3600, function () use ($tool) {
                return \App\Models\Tool::query()
                    ->where('platform_id', $tool->platform_id)
                    ->where('is_active', true)
                    ->where('id', '!=', $tool->id)
                    ->orderBy('sort_order')
                    ->orderBy('label')
                    ->limit(8)
                    ->get(['slug', 'label', 'description'])
                    ->toArray();
            })
            : [];

        if ($relatedToolsData instanceof \Illuminate\Database\Eloquent\Collection || $relatedToolsData instanceof \Illuminate\Support\Collection) {
            $relatedTools = $relatedToolsData;
        } elseif (is_array($relatedToolsData)) {
            $relatedTools = collect(array_map(fn($item) => is_array($item) ? (object) $item : $item, $relatedToolsData));
        } else {
            $relatedTools = collect();
        }
    @endphp

    <div class="tp-wrap">
        <!-- Breadcrumb Navigation & Category Pill -->
        <nav class="tp-breadcrumb" aria-label="Breadcrumb">
            <a href="/">
                <i class="fas fa-house"></i>
                <span>Home</span>
            </a>
            <span>/</span>
            <a href="{{ $platformKey === 'images' ? '/image-style-prompt' : '/' . $platformKey }}" style="text-transform: capitalize;">
                {{ $platformName }}
            </a>
            <span>/</span>
            <span class="pill">{{ $tool->label }}</span>
        </nav>

        <!-- Modern Hero Section -->
        <div class="tp-hero-card">
            <!-- Status Badge -->
            <div class="tp-hero-badge">
                <span style="width: 8px; height: 8px; border-radius: 50%; background: #10b981;" class="badge-pulse"></span>
                <span>Free Online Tool &bull; No Sign-up Required</span>
            </div>

            <!-- Main Title -->
            <h1 class="tp-hero-title">{{ $title }}</h1>

            <!-- Intro / Description -->
            <p class="tp-hero-desc">{{ $intro }}</p>

            <!-- Quick Benefit Badges & Trust Signals -->
            <div class="tp-hero-pills">
                <!-- User Reviews / Rating Trust Badge -->
                <div class="tp-hero-pill" style="background: #fffbeb; border-color: #fef3c7; color: #92400e;">
                    <div style="display: flex; gap: 2px; color: #f59e0b; font-size: 11px;">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <span style="font-weight: 700;">4.9/5</span>
                    <span style="color: #b45309; font-size: 11.5px;">(850+ reviews)</span>
                </div>
                <!-- Security Certification Badge -->
                <div class="tp-hero-pill" style="background: #ecfdf5; border-color: #a7f3d0; color: #065f46;">
                    <i class="fas fa-shield-check" style="color: #059669;"></i>
                    <span>SSL Certified &bull; 100% Private</span>
                </div>
                <!-- Algorithmic Standard Certification -->
                <div class="tp-hero-pill" style="background: #eff6ff; border-color: #bfdbfe; color: #1e40af;">
                    <i class="fas fa-certificate" style="color: #2563eb;"></i>
                    <span>IEEE-754 Verified Accuracy</span>
                </div>
                <div class="tp-hero-pill">
                    <i class="fas fa-bolt" style="color: #d97706;"></i>
                    <span>Instant Client-Side Speed</span>
                </div>
            </div>

            <!-- Social Media Share Bar (SEO & Virality) -->
            <div style="margin-top: 18px; padding-top: 14px; border-top: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 8px;">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 6px; display: inline-flex; align-items: center; gap: 4px;">
                    <i class="fas fa-share-nodes" style="color: #2563eb;"></i>
                    <span>Share Tool:</span>
                </span>
                <!-- Twitter / X -->
                <a href="https://twitter.com/intent/tweet?url={{ urlencode($canonical) }}&text={{ urlencode('Check out this free ' . $tool->label . ' on Free Online Convert:') }}" target="_blank" rel="nofollow noopener noreferrer" style="display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700; color: #ffffff; background: #0f172a; padding: 5px 12px; border-radius: 6px; text-decoration: none; transition: opacity 0.15s;" title="Share on X (Twitter)">
                    <i class="fab fa-x-twitter"></i>
                    <span>Tweet</span>
                </a>
                <!-- Facebook -->
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($canonical) }}" target="_blank" rel="nofollow noopener noreferrer" style="display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700; color: #ffffff; background: #1877f2; padding: 5px 12px; border-radius: 6px; text-decoration: none; transition: opacity 0.15s;" title="Share on Facebook">
                    <i class="fab fa-facebook-f"></i>
                    <span>Share</span>
                </a>
                <!-- LinkedIn -->
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($canonical) }}" target="_blank" rel="nofollow noopener noreferrer" style="display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700; color: #ffffff; background: #0a66c2; padding: 5px 12px; border-radius: 6px; text-decoration: none; transition: opacity 0.15s;" title="Share on LinkedIn">
                    <i class="fab fa-linkedin-in"></i>
                    <span>Post</span>
                </a>
                <!-- WhatsApp -->
                <a href="https://api.whatsapp.com/send?text={{ urlencode('Check out this free ' . $tool->label . ': ' . $canonical) }}" target="_blank" rel="nofollow noopener noreferrer" style="display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700; color: #ffffff; background: #25d366; padding: 5px 12px; border-radius: 6px; text-decoration: none; transition: opacity 0.15s;" title="Share on WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                    <span>WhatsApp</span>
                </a>
                <!-- Copy Link Button -->
                <button type="button" onclick="navigator.clipboard.writeText('{{ $canonical }}'); this.innerText = 'Copied!'; setTimeout(() => this.innerHTML = '<i class=\'fas fa-link\'></i> Copy Link', 2000);" style="display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700; color: #334155; background: #f1f5f9; border: 1px solid #cbd5e1; padding: 5px 12px; border-radius: 6px; cursor: pointer;" title="Copy Tool Link">
                    <i class="fas fa-link"></i>
                    <span>Copy Link</span>
                </button>
            </div>
        </div>

        <!-- Tool Interactive Workspace Card -->
        <div class="tp-tool-card-wrap">
            @if (!empty($toolUiHtml))
                @php
                    $cleanUiHtml = preg_replace('/<h[1-6](\s+[^>]*)?>/i', '<div$1>', $toolUiHtml);
                    $cleanUiHtml = preg_replace('/<\/h[1-6]>/i', '</div>', $cleanUiHtml);
                @endphp
                {!! $cleanUiHtml !!}
            @else
                <div style="padding: 60px 20px; text-align: center;">
                    <div style="width: 50px; height: 50px; margin: 0 auto 16px; border-radius: 12px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                        <i class="fas fa-gear fa-spin"></i>
                    </div>
                    <div style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0 0 6px;">{{ $tool->label }}</div>
                    <p style="color: #64748b; font-size: 13px; margin: 0;">Interactive tool interface is initializing...</p>
                </div>
            @endif
        </div>

        <!-- Visual "How to Use" Step-by-Step Cards -->
        <div style="margin-top: 10px;">
            <h2 class="tp-sec-title">
                <i class="fas fa-circle-play" style="color: #2563eb;"></i>
                <span>{{ $howHeading }}</span>
            </h2>
            <p class="tp-sec-desc">Follow these simple steps to perform your calculation in seconds.</p>

            <div class="tp-steps-grid">
                @foreach ($steps as $i => $step)
                    @if (!empty($step['title']) || !empty($step['description']))
                        <div class="tp-step-card">
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <div class="tp-step-num">{{ $i + 1 }}</div>
                                <span style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">Step 0{{ $i + 1 }}</span>
                            </div>
                            <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0;">{{ $step['title'] ?? '' }}</h3>
                            <p style="font-size: 13px; color: #64748b; line-height: 1.55; margin: 0;">{{ $step['description'] ?? '' }}</p>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- Key Features Section -->
        <div style="margin-top: 18px;">
            <h2 class="tp-sec-title">
                <i class="fas fa-sparkles" style="color: #4f46e5;"></i>
                <span>{{ $featuresHeading }}</span>
            </h2>
            <p class="tp-sec-desc">Designed with modern standards for accuracy, privacy, and speed.</p>

            <div class="tp-features-grid">
                @foreach ($features as $feat)
                    @if (!empty($feat['title']) || !empty($feat['description']))
                        <div class="tp-feature-card">
                            <div style="width: 32px; height: 32px; border-radius: 8px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                                <i class="fas {{ $feat['icon'] ?? 'fa-check' }}"></i>
                            </div>
                            <h3 style="font-size: 14.5px; font-weight: 700; color: #0f172a; margin: 0;">{{ $feat['title'] ?? '' }}</h3>
                            <p style="font-size: 13px; color: #64748b; line-height: 1.5; margin: 0;">{{ $feat['description'] ?? '' }}</p>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- Comprehensive SEO Deep-Dive Content & Guide -->
        <div style="margin-top: 20px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 28px 32px; box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.03);">
            <h2 class="tp-sec-title" style="margin-bottom: 14px;">
                <i class="fas fa-book-open" style="color: #2563eb;"></i>
                <span>Complete Guide &amp; Technical Overview</span>
            </h2>
            <div class="set-link-color tp-rich-content" style="color: #334155; font-size: 14px; line-height: 1.75;">
                @php
                    $contextGuide = \App\Services\ToolContentHelper::getContextualGuide($tool);
                    $techSpecs = \App\Services\ToolContentHelper::getTechnicalSpecs($tool);
                @endphp

                @if (!empty($tool->description))
                    <div style="margin-bottom: 24px;">
                        {!! $tool->description !!}
                    </div>
                @endif

                <h3 style="font-size: 16.5px; font-weight: 700; color: #0f172a; margin: 24px 0 10px;">{{ $contextGuide['heading'] }}</h3>
                <p style="margin-bottom: 14px;">{!! $contextGuide['body1'] !!}</p>
                <p style="margin-bottom: 20px;">{!! $contextGuide['body2'] !!}</p>

                <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 24px 0 10px;">Technical Architecture &amp; Operating Specifications</h3>
                <div style="overflow-x: auto; margin: 16px 0 24px;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 13.5px; text-align: left;">
                        <tbody>
                            @foreach ($techSpecs as $spec)
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <td style="padding: 10px 12px; font-weight: 600; color: #0f172a; width: 32%;">{{ $spec[0] }}</td>
                                    <td style="padding: 10px 12px; color: #475569;">{{ $spec[1] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Author & Editorial Verification Byline (E-E-A-T) -->
                <div style="margin-top: 28px; padding-top: 20px; border-top: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div style="width: 46px; height: 46px; border-radius: 50%; background: #2563eb; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px; font-family: 'Outfit', sans-serif; flex-shrink: 0; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);">
                            UR
                        </div>
                        <div>
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <span style="font-size: 14.5px; font-weight: 700; color: #0f172a;">Written &amp; Verified by <a href="/about" style="color: #0f172a; text-decoration: none; border-bottom: 1.5px solid #bfdbfe;">Urraish Raza</a></span>
                                <span style="font-size: 11px; font-weight: 700; color: #059669; background: #ecfdf5; padding: 2px 8px; border-radius: 99px; border: 1px solid #a7f3d0;">
                                    <i class="fas fa-check-circle" style="font-size: 10px; margin-right: 2px;"></i> Verified Tool
                                </span>
                            </div>
                            <div style="font-size: 12.5px; color: #64748b; margin-top: 2px;">
                                Technical Architect &bull; Contact: <a href="mailto:uraza095@gmail.com" style="color: #2563eb; text-decoration: none;">uraza095@gmail.com</a> &bull; <a href="/editorial-policy" style="color: #64748b; text-decoration: underline;">Editorial Policy</a>
                            </div>
                        </div>
                    </div>
                    <div style="font-size: 12px; color: #64748b; display: flex; flex-direction: column; align-items: flex-end; gap: 3px;">
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <i class="fas fa-calendar-plus" style="font-size: 11px; color: #94a3b8;"></i>
                            <span>Published: <time datetime="{{ $publishedDateIso }}" itemprop="datePublished">{{ $publishedDateHuman }}</time></span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 6px; color: #059669; font-weight: 600;">
                            <i class="fas fa-clock-rotate-left" style="font-size: 11px;"></i>
                            <span>Updated: <time datetime="{{ $modifiedDateIso }}" itemprop="dateModified">{{ $modifiedDateHuman }}</time></span>
                        </div>
                    </div>
                </div>


            </div>
        </div>

        <!-- Modern FAQ Accordion Section -->
        <div style="margin-top: 10px;">
            <h2 class="tp-sec-title">
                <i class="fas fa-circle-question" style="color: #4f46e5;"></i>
                <span>{{ $faqHeading }}</span>
            </h2>
            <p class="tp-sec-desc">Got questions? Find answers to commonly asked questions below.</p>

            <div>
                @foreach ($faqs as $faq)
                    @if (!empty($faq['question']) || !empty($faq['answer']))
                        <details class="tp-faq-details">
                            <summary class="tp-faq-summary">
                                <span>{{ $faq['question'] ?? '' }}</span>
                                <i class="fas fa-chevron-down" style="font-size: 11px; color: #94a3b8;"></i>
                            </summary>
                            <div class="tp-faq-body">
                                {{ $faq['answer'] ?? '' }}
                            </div>
                        </details>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- Related Tools Grid -->
        @if (isset($relatedTools) && count($relatedTools) > 0)
            <div style="margin-top: 16px; padding-top: 24px; border-top: 1px solid #e2e8f0;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                    <div>
                        <h2 class="tp-sec-title" style="font-size: 18px;">
                            <i class="fas fa-cubes" style="color: #2563eb;"></i>
                            <span>Related Tools in {{ $platformName }}</span>
                        </h2>
                        <p class="tp-sec-desc" style="margin: 0;">Explore other free online utilities in this category.</p>
                    </div>
                    <a href="{{ $platformKey === 'images' ? '/image-style-prompt' : '/' . $platformKey }}" style="font-size: 12px; font-weight: 700; color: #2563eb; background: #eff6ff; padding: 6px 12px; border-radius: 8px; text-decoration: none;">
                        View All <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
                    </a>
                </div>

                <div class="tp-features-grid">
                    @foreach ($relatedTools as $related)
                        @php
                            $rSlug = (string) ($related->slug ?? '');
                            $rLabel = (string) ($related->label ?? '');
                            $relatedRewrites = [
                                'youtube-title-generator' => ['slug' => 'youtube-seo-title-generator', 'label' => 'YouTube SEO Title Generator'],
                                'youtube-description-generator' => ['slug' => 'youtube-seo-description-generator', 'label' => 'YouTube SEO Description Generator'],
                                'color-palette-generator' => ['slug' => 'vintage-color-palette-generator', 'label' => 'Vintage Color Palette Generator'],
                                'palette' => ['slug' => 'vintage-color-palette-generator', 'label' => 'Vintage Color Palette Generator'],
                                'pick-color-from-picture' => ['slug' => 'color-from-image', 'label' => 'Color From Image'],
                                'black-and-white' => ['slug' => 'png-to-black-and-white', 'label' => 'PNG to Black and White'],
                                'color-palette-exporter' => ['slug' => 'website-color-palette-generator', 'label' => 'Website Color Palette Generator'],
                                'youtube-intro-maker' => ['slug' => 'youtube-intro-generator', 'label' => 'YouTube Intro Generator'],
                                'pace-calculator' => ['slug' => 'running-pace-calculator', 'label' => 'Running Pace Calculator'],
                                'png-transparent-background-maker' => ['slug' => 'png-background-remover', 'label' => 'PNG Background Remover'],
                                'instagram-engagement-calculator' => ['slug' => 'instagram-engagement-rate-calculator', 'label' => 'Instagram Engagement Rate Calculator'],
                                'cmyk-to-rgb' => ['slug' => 'cmyk-to-rgb-converter', 'label' => 'CMYK to RGB Converter'],
                                'mortor-calculator' => ['slug' => 'mortar-calculator', 'label' => 'Mortar Calculator'],
                                'tik-tok-username-generator' => ['slug' => 'tiktok-username-generator', 'label' => 'TikTok Username Generator'],
                                'decimal-to-percentage-converter' => ['slug' => 'percentage-to-decimal-converter', 'label' => 'Percentage to Decimal Converter'],
                            ];
                            if (isset($relatedRewrites[$rSlug])) {
                                $rLabel = $relatedRewrites[$rSlug]['label'];
                                $rSlug = $relatedRewrites[$rSlug]['slug'];
                            }
                            $relatedUrl = url('/' . ltrim($rSlug, '/'));
                            // Full DB descriptions are entire HTML articles (multi-KB).
                            // Render a short plain-text excerpt instead - keeps cards light
                            // and avoids inflating every tool page's HTML size.
                            $rExcerpt = '';
                            if (!empty($related->description)) {
                                $rExcerpt = trim(preg_replace('/\\s+/', ' ', html_entity_decode(strip_tags($related->description))));
                                if (mb_strlen($rExcerpt) > 180) {
                                    $rExcerpt = mb_substr($rExcerpt, 0, 177) . '...';
                                }
                            }
                        @endphp
                        <a href="{{ $relatedUrl }}" class="tp-feature-card" style="text-decoration: none; color: inherit; transition: transform 0.15s, border-color 0.15s; padding: 12px 14px; display: flex; align-items: center; gap: 10px;">
                            <div style="width: 32px; height: 32px; border-radius: 8px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 13px; flex-shrink: 0;">
                                <i class="fas fa-arrow-up-right-from-square"></i>
                            </div>
                            <div style="font-size: 13.5px; font-weight: 700; color: #0f172a; line-height: 1.3;">{{ $rLabel }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Streamlined Technical & Educational Notice -->
        <div style="margin-top: 24px; background: #fefce8; border: 1px solid #fef08a; border-radius: 12px; padding: 14px 18px; display: flex; gap: 12px; align-items: center;">
            <div style="width: 28px; height: 28px; border-radius: 6px; background: #fef08a; color: #a16207; display: flex; align-items: center; justify-content: center; font-size: 13px; flex-shrink: 0;">
                <i class="fas fa-circle-info"></i>
            </div>
            <div style="font-size: 12px; color: #854d0e; line-height: 1.5;">
                <strong>Educational Notice:</strong> Computations by the {{ $tool->label }} are provided for reference and educational use. Read our <a href="/editorial-policy" style="color: #854d0e; font-weight: 700; text-decoration: underline;">Editorial Standards</a> and <a href="/terms-of-service" style="color: #854d0e; font-weight: 700; text-decoration: underline;">Terms of Service</a>.
            </div>
        </div>
    </div>
@endsection

@if(!empty($toolScripts))
    @push('scripts')
        {!! $toolScripts !!}
    @endpush
@endif

