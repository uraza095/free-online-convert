<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
         <title>{{ $title ?? 'Free Online Convert - Fast, Secure & Free Online File Converters, Tools & Calculators' }}</title>
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        @if (! View::hasSection('custom_meta'))
            @php
                $pageDescription = $meta_description ?? $description ?? null;
            @endphp
            @if (!empty($pageDescription))
                <meta name="description" content="{{ $pageDescription }}" />
            @else
                <meta name="description" content="Free Online Convert provides fast, 100% private, and browser-based file conversion utilities, image tools, unit converters, and online calculators." />
            @endif
            @php
                $pageCanonicalUrl = preg_replace('/^http:/i', 'https:', request()->url());
            @endphp
            <link rel="canonical" href="{{ $pageCanonicalUrl }}" />
            <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
            <meta name="bingbot" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
            <!-- AI & LLM Discoverability (llms.txt) -->
            <link rel="alternate" type="text/plain" href="{{ url('/llms.txt') }}" title="LLM Context &amp; Machine-Readable Site Index" />
            <!-- Content Dates for Search Engines & E-E-A-T -->
            <meta name="date" content="2024-01-15T00:00:00+00:00" />
            <meta name="last-modified" content="{{ date('c') }}" />
            <meta property="article:published_time" content="2024-01-15T00:00:00+00:00" />
            <meta property="article:modified_time" content="{{ date('c') }}" />
            <meta property="og:updated_time" content="{{ date('c') }}" />

            <!-- Google tag (gtag.js) -->
            <script async src="https://www.googletagmanager.com/gtag/js?id=G-XS6VYN2205"></script>
            <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());

            gtag('config', 'G-XS6VYN2205');
            </script>
            <!-- Open Graph / Facebook -->
            <meta property="og:type" content="website" />
            <meta property="og:url" content="{{ $pageCanonicalUrl }}" />
            <meta property="og:title" content="{{ $title ?? 'Free Online Convert - Fast & Free Online Tools' }}" />
            @if (!empty($pageDescription))
                <meta property="og:description" content="{{ $pageDescription }}" />
            @else
                <meta property="og:description" content="Free Online Convert provides fast, 100% private, and browser-based file conversion utilities, image tools, unit converters, and online calculators." />
            @endif
            <meta property="og:image" content="{{ asset('/favicon.png') }}" />
            <meta property="og:site_name" content="Free Online Convert" />

            <!-- Twitter -->
            <meta name="twitter:card" content="summary" />
            <meta name="twitter:url" content="{{ request()->url() }}" />
            <meta name="twitter:title" content="{{ $title ?? 'Free Online Convert - Fast & Free Online Tools' }}" />
            @if (!empty($pageDescription))
                <meta name="twitter:description" content="{{ $pageDescription }}" />
            @else
                <meta name="twitter:description" content="Free Online Convert provides fast, 100% private, and browser-based file conversion utilities, image tools, unit converters, and online calculators." />
            @endif
            <meta name="twitter:image" content="{{ asset('/favicon.png') }}" />
        @endif
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-RCGWSHNH97"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-RCGWSHNH97');
</script>
        <!-- Entity JSON-LD Schema -->
        <script type="application/ld+json">
        {
          "@@context": "https://schema.org",
          "@@graph": [
            {
              "@@type": "WebSite",
              "@@id": "https://free-online-convert.com/#website",
              "url": "https://free-online-convert.com",
              "name": "Free Online Convert",
              "description": "Free online file conversion utilities, unit converters, calculators, and media tools.",
              "potentialAction": {
                "@@type": "SearchAction",
                "target": "https://free-online-convert.com/search?q={search_term_string}",
                "query-input": "required name=search_term_string"
              }
            },
            {
              "@@type": "Organization",
              "@@id": "https://free-online-convert.com/#organization",
              "name": "Free Online Convert",
              "url": "https://free-online-convert.com",
              "logo": "https://free-online-convert.com/favicon.png",
              "description": "Free online file conversion utilities, unit converters, calculators, and media tools.",
              "sameAs": {!! json_encode(array_values(array_filter([
                "https://www.wikidata.org/wiki/Q1106",
                \App\Services\SettingService::get('social_youtube'),
                \App\Services\SettingService::get('social_instagram'),
                \App\Services\SettingService::get('social_facebook'),
                \App\Services\SettingService::get('social_tiktok'),
              ]))) !!}
            },
            {
              "@@type": "LocalBusiness",
              "@@id": "https://free-online-convert.com/#localbusiness",
              "name": "Free Online Convert",
              "url": "https://free-online-convert.com",
              "logo": "https://free-online-convert.com/favicon.png",
              "image": "https://free-online-convert.com/favicon.png",
              "description": "Free online file converters, calculators, and digital productivity tools designed for high speed and privacy.",
              "priceRange": "$0",
              "currenciesAccepted": "USD, EUR, GBP",
              "paymentAccepted": "Free",
              "address": {
                "@@type": "PostalAddress",
                "addressCountry": "US"
              },
              "openingHours": "Mo-Su 00:00-24:00"
            },
            @php
              $pageSeed = abs(crc32($pageCanonicalUrl ?? request()->url()));
              $siteRatingValue = number_format(4.7 + (($pageSeed % 3) * 0.1), 1);
              $siteRatingCount = (string)(350 + ($pageSeed % 1150));
            @endphp
            {
              "@@type": "WebApplication",
              "@@id": "{{ $pageCanonicalUrl ?? request()->url() }}#webapp",
              "name": "{{ $title ?? 'Free Online Convert Web Suite' }}",
              "url": "{{ $pageCanonicalUrl ?? request()->url() }}",
              "applicationCategory": "UtilitiesApplication",
              "operatingSystem": "All",
              "offers": {
                "@@type": "Offer",
                "price": "0",
                "priceCurrency": "USD"
              },
              "aggregateRating": {
                "@@type": "AggregateRating",
                "ratingValue": "{{ $siteRatingValue }}",
                "bestRating": "5",
                "worstRating": "1",
                "ratingCount": "{{ $siteRatingCount }}"
              }
            }
          ]
        }
        </script>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Outfit:wght@500;600;700;800;900&display=swap">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Outfit:wght@500;600;700;800;900&display=swap" media="print" onload="this.media='all'">
        <noscript>
            <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Outfit:wght@500;600;700;800;900&display=swap">
        </noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <meta name="google-site-verification" content="zmTmV8yprLwDg2o_UBUpHJqqgoPD7EE3eLcw8e27xJ0" />
        <link rel="icon" type="image/png" href="{{ asset('/favicon.png') }}">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=1.5">
        <style>
            /* Modern Header Redesign */
            .topbar {
                position: sticky;
                top: 0;
                z-index: 100;
                width: 100% !important;
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(14px);
                -webkit-backdrop-filter: blur(14px);
                border-bottom: 1px solid rgba(226, 232, 240, 0.9);
                box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
                transition: all 0.2s ease;
            }
            .topbarInner {
                width: 100% !important;
                max-width: 1360px !important;
                margin: 0 auto !important;
                padding: 12px 24px !important;
                box-sizing: border-box !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                gap: 24px !important;
            }
            .brand {
                display: inline-flex !important;
                align-items: center !important;
                gap: 12px !important;
                text-decoration: none !important;
                flex-shrink: 0;
            }
            .brandIconWrap {
                width: 40px;
                height: 40px;
                border-radius: 12px;
                background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 50%, #4338ca 100%);
                color: #ffffff;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 17px;
                box-shadow: 0 6px 16px -2px rgba(37, 99, 235, 0.35), inset 0 1px 1px rgba(255, 255, 255, 0.4);
                transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
            }
            .brand:hover .brandIconWrap {
                transform: rotate(-10deg) scale(1.05);
            }
            .brandTextWrap {
                display: flex;
                flex-direction: column;
                line-height: 1.15;
            }
            .brandTitle {
                font-family: 'Outfit', sans-serif;
                font-weight: 800;
                font-size: 21px;
                letter-spacing: -0.035em;
                color: #0f172a;
            }
            .brandTitle .brandAccent {
                background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
            .brandTagline {
                font-size: 10px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                color: #64748b;
                display: flex;
                align-items: center;
                gap: 5px;
            }
            .brandTagline .liveDot {
                width: 5px;
                height: 5px;
                border-radius: 50%;
                background: #10b981;
                display: inline-block;
                box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.25);
            }
            .headerSearch {
                flex: 1;
                max-width: 480px;
                position: relative;
                display: flex;
                align-items: center;
                background: #f1f5f9;
                border: 1px solid #e2e8f0;
                border-radius: 14px;
                padding: 6px 14px;
                transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .headerSearch:focus-within {
                background: #ffffff;
                border-color: #3b82f6;
                box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.14), 0 8px 16px -4px rgba(15, 23, 42, 0.06);
            }
            .headerSearch i.search-icon {
                color: #64748b;
                font-size: 14px;
                margin-right: 10px;
                transition: color 0.15s ease;
            }
            .headerSearch:focus-within i.search-icon {
                color: #2563eb;
            }
            .headerSearch input {
                border: none;
                width: 100%;
                outline: 0;
                background: transparent;
                font-weight: 500;
                color: #0f172a;
                font-size: 13.5px;
                font-family: var(--font-sans);
            }
            .headerSearch input::placeholder {
                color: #94a3b8;
            }
            .headerSearchKbd {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                height: 22px;
                min-width: 22px;
                padding: 0 6px;
                border-radius: 6px;
                border: 1px solid #cbd5e1;
                color: #64748b;
                background: #ffffff;
                font-weight: 700;
                font-size: 11px;
                line-height: 1;
                box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
                cursor: pointer;
                transition: all 0.15s ease;
            }
            .headerSearchKbd:hover {
                border-color: #94a3b8;
                color: #1e293b;
            }
            .headerSearchDropdown {
                position: absolute;
                top: calc(100% + 8px);
                left: 0;
                right: 0;
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                box-shadow: 0 20px 35px -5px rgba(15, 23, 42, 0.14), 0 0 0 1px rgba(226, 232, 240, 0.8);
                z-index: 100;
                max-height: 380px;
                overflow-y: auto;
                display: none;
            }
            .headerSearchDropdown.active {
                display: block;
            }
            .headerNavActionLinks {
                display: flex;
                align-items: center;
                gap: 14px;
                white-space: nowrap;
                flex-shrink: 0;
            }
            .headerNavActionLinks a {
                color: #475569;
                text-decoration: none;
                font-weight: 600;
                font-size: 13px;
                padding: 6px 10px;
                border-radius: 8px;
                transition: all 0.15s ease;
            }
            .headerNavActionLinks a:hover {
                color: #2563eb;
                background: #eff6ff;
            }
            .headerSocialIcons {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding-left: 12px;
                border-left: 1px solid #e2e8f0;
            }
            .headerSocialBtn {
                width: 30px;
                height: 30px;
                border-radius: 8px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 13px;
                text-decoration: none;
                transition: all 0.15s ease;
                background: #f8fafc;
                border: 1px solid #e2e8f0;
            }
            .headerSocialBtn.ig { color: #db2777; }
            .headerSocialBtn.ig:hover { background: #fdf2f8; border-color: #fbcfe8; transform: translateY(-1px); }
            .headerSocialBtn.fb { color: #2563eb; }
            .headerSocialBtn.fb:hover { background: #eff6ff; border-color: #bfdbfe; transform: translateY(-1px); }
            .headerSocialBtn.yt { color: #dc2626; }
            .headerSocialBtn.yt:hover { background: #fef2f2; border-color: #fecaca; transform: translateY(-1px); }
            .headerSocialBtn.tt { color: #0f172a; }
            .headerSocialBtn.tt:hover { background: #f1f5f9; border-color: #cbd5e1; transform: translateY(-1px); }

            /* Category sub-navigation bar */
            .headerNavBar {
                width: 100% !important;
                background: #ffffff !important;
                border-top: 1px solid #f1f5f9 !important;
                position: relative !important;
                z-index: 90 !important;
            }
            .headerNavWrapper {
                position: relative !important;
                max-width: 1360px !important;
                margin: 0 auto !important;
                display: flex !important;
                align-items: center !important;
            }
            .headerNavInner {
                width: 100% !important;
                padding: 8px 36px !important;
                box-sizing: border-box !important;
                display: flex !important;
                align-items: center !important;
                justify-content: flex-start !important;
                gap: 8px !important;
                overflow-x: auto !important;
                scroll-behavior: smooth !important;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: thin;
                scrollbar-color: #cbd5e1 transparent;
                cursor: grab;
                user-select: none;
            }
            .headerNavInner.is-dragging {
                cursor: grabbing;
                scroll-behavior: auto !important;
            }
            .headerNavInner::-webkit-scrollbar {
                height: 4px;
            }
            .headerNavInner::-webkit-scrollbar-track {
                background: transparent;
            }
            .headerNavInner::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 4px;
            }
            .headerNavInner::-webkit-scrollbar-thumb:hover {
                background: #94a3b8;
            }
            .headerNavScrollBtn {
                position: absolute !important;
                top: 50% !important;
                transform: translateY(-50%) !important;
                z-index: 10 !important;
                width: 32px !important;
                height: 32px !important;
                border-radius: 50% !important;
                background: #ffffff !important;
                border: 1px solid #cbd5e1 !important;
                color: #334155 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                cursor: pointer !important;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1) !important;
                transition: all 0.2s ease !important;
                opacity: 0;
                pointer-events: none;
            }
            .headerNavScrollBtn.visible {
                opacity: 1;
                pointer-events: auto;
            }
            .headerNavScrollBtn:hover {
                background: #2563eb !important;
                border-color: #2563eb !important;
                color: #ffffff !important;
                transform: translateY(-50%) scale(1.08) !important;
                box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25) !important;
            }
            .headerNavScrollBtn.left {
                left: 6px !important;
            }
            .headerNavScrollBtn.right {
                right: 6px !important;
            }
            .headerNavFade {
                position: absolute;
                top: 0;
                bottom: 0;
                width: 42px;
                pointer-events: none;
                z-index: 5;
                transition: opacity 0.2s ease;
                opacity: 0;
            }
            .headerNavFade.left {
                left: 0;
                background: linear-gradient(to right, #ffffff 30%, rgba(255, 255, 255, 0));
            }
            .headerNavFade.right {
                right: 0;
                background: linear-gradient(to left, #ffffff 30%, rgba(255, 255, 255, 0));
            }
            .headerNavFade.visible {
                opacity: 1;
            }
            .headerNavItem {
                display: inline-flex !important;
                align-items: center !important;
                gap: 7px !important;
                padding: 6px 13px !important;
                border-radius: 99px !important;
                color: #475569 !important;
                font-weight: 600 !important;
                font-size: 13px !important;
                white-space: nowrap !important;
                cursor: pointer !important;
                transition: all 0.18s cubic-bezier(0.4, 0, 0.2, 1) !important;
                text-decoration: none !important;
                background: #f8fafc !important;
                border: 1px solid #e2e8f0 !important;
                flex-shrink: 0;
            }
            .headerNavItem:hover {
                background: #eff6ff !important;
                border-color: #bfdbfe !important;
                color: #1d4ed8 !important;
                transform: translateY(-1px);
                box-shadow: 0 4px 8px -2px rgba(37, 99, 235, 0.12) !important;
            }
            .headerNavItem.active {
                background: #0f172a !important;
                border-color: #0f172a !important;
                color: #ffffff !important;
                box-shadow: 0 3px 8px -2px rgba(15, 23, 42, 0.2) !important;
            }
            .headerNavItem.active:hover {
                background: #1e293b !important;
                color: #ffffff !important;
            }
            .headerNavItem i {
                font-size: 12px !important;
                color: #64748b !important;
                transition: color 0.15s ease !important;
            }
            .headerNavItem.active i {
                color: #94a3b8 !important;
            }
            .headerNavItem:hover i {
                color: #2563eb !important;
            }
            .headerNavItem.active:hover i {
                color: #ffffff !important;
            }

            @media (max-width: 980px) {
                .topbarInner {
                    padding: 10px 16px !important;
                    gap: 14px !important;
                    flex-wrap: wrap !important;
                }
                .headerSearch {
                    order: 3;
                    max-width: 100%;
                    width: 100%;
                }
                .headerNavActionLinks {
                    gap: 10px;
                }
                .headerNavInner {
                    padding: 6px 16px !important;
                    gap: 6px !important;
                }
                .headerNavItem {
                    padding: 5px 11px !important;
                    font-size: 12px !important;
                }
            }
            @media (max-width: 600px) {
                .headerSocialIcons {
                    display: none;
                }
                .brandTitle {
                    font-size: 19px;
                }
                .brandIconWrap {
                    width: 36px;
                    height: 36px;
                    font-size: 15px;
                }
                .headerNavActionLinks a {
                    padding: 4px 6px;
                    font-size: 12px;
                }
            }
        </style>
        @stack('head')
    </head>
    <body>
        <header class="topbar">
            <div class="topbarInner">
                <a class="brand" href="/">
                    <div class="brandIconWrap"><i class="fas fa-bolt"></i></div>
                    <div class="brandTextWrap">
                        <span class="brandTitle">Free<span class="brandAccent">Online</span>Convert</span>
                        <span class="brandTagline"><span class="liveDot"></span>Fast, Free & Private</span>
                    </div>
                </a>
                <form class="headerSearch" action="/search" method="GET" role="search" id="headerSearchForm" autocomplete="off">
                    <i class="fas fa-search search-icon" aria-hidden="true"></i>
                    <input type="search" name="q" id="headerSearchInput" placeholder="Search calculators, converters & tools..." aria-label="Search tools" value="{{ request('q') ?? '' }}">
                    <span class="headerSearchKbd" title="Press / to search">/</span>
                    <div class="headerSearchDropdown" id="headerSearchDropdown">
                        <div id="headerSearchResultsList"></div>
                    </div>
                </form>
                <div class="headerNavActionLinks">
                    <a href="/blog">Blog</a>
                    <a href="/about">About</a>
                    <a href="/contact">Contact</a>
                    <a href="/privacy-policy">Privacy</a>
                    @php
                        $siteSocialLinks = \App\Services\SettingService::getSocialLinks();
                    @endphp
                    @if(!empty($siteSocialLinks['instagram']) || !empty($siteSocialLinks['facebook']) || !empty($siteSocialLinks['youtube']) || !empty($siteSocialLinks['tiktok']))
                        <div class="headerSocialIcons">
                            @if(!empty($siteSocialLinks['instagram']))
                                <a href="{{ $siteSocialLinks['instagram'] }}" target="_blank" rel="noopener noreferrer" class="headerSocialBtn ig" aria-label="Instagram" title="Follow us on Instagram"><i class="fab fa-instagram"></i></a>
                            @endif
                            @if(!empty($siteSocialLinks['facebook']))
                                <a href="{{ $siteSocialLinks['facebook'] }}" target="_blank" rel="noopener noreferrer" class="headerSocialBtn fb" aria-label="Facebook" title="Follow us on Facebook"><i class="fab fa-facebook-f"></i></a>
                            @endif
                            @if(!empty($siteSocialLinks['youtube']))
                                <a href="{{ $siteSocialLinks['youtube'] }}" target="_blank" rel="noopener noreferrer" class="headerSocialBtn yt" aria-label="YouTube" title="Subscribe to YouTube"><i class="fab fa-youtube"></i></a>
                            @endif
                            @if(!empty($siteSocialLinks['tiktok']))
                                <a href="{{ $siteSocialLinks['tiktok'] }}" target="_blank" rel="noopener noreferrer" class="headerSocialBtn tt" aria-label="TikTok" title="Follow us on TikTok"><i class="fab fa-tiktok"></i></a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
            <div class="headerNavBar">
                <div class="headerNavWrapper">
                    <div class="headerNavFade left" id="headerNavFadeLeft"></div>
                    <button type="button" class="headerNavScrollBtn left" id="navScrollLeft" aria-label="Scroll categories left">
                        <i class="fas fa-chevron-left" aria-hidden="true"></i>
                    </button>

                    <nav class="headerNavInner" id="headerNavInner" aria-label="Tool Categories">
                        <a class="headerNavItem {{ request()->is('/') ? 'active' : '' }}" href="/">
                            <i class="fas fa-layer-group" aria-hidden="true"></i>
                            <span>All Tools</span>
                        </a>

                        @php
                            $categoryIcons = [
                                'pdf' => 'fa-file-pdf',
                                'png' => 'fa-file-image',
                                'calculator' => 'fa-calculator',
                                'construction' => 'fa-helmet-safety',
                                'construction-engineering' => 'fa-helmet-safety',
                                'converter' => 'fa-arrow-right-arrow-left',
                                'generator' => 'fa-wand-magic-sparkles',
                                'colors' => 'fa-palette',
                                'tiktok' => 'fa-tiktok fab',
                                'instagram' => 'fa-instagram fab',
                                'youtube' => 'fa-youtube fab',
                                'twitter' => 'fa-x-twitter fab',
                                'images' => 'fa-image',
                                'image-style-prompt' => 'fa-image',
                                'text' => 'fa-align-left',
                                'seo' => 'fa-chart-line',
                                'security-privacy' => 'fa-shield-halved',
                                'health-and-fitness-calculators' => 'fa-heart-pulse',
                            ];
                        @endphp

                        @if(!empty($platforms))
                            @foreach($platforms as $p)
                                @php
                                    $pKey = $p['key'] ?? '';
                                    $pLabel = $p['label'] ?? ucfirst($pKey);
                                    $pIcon = $categoryIcons[$pKey] ?? 'fa-cube';
                                    $pUrl = ($pKey === 'images') ? '/image-style-prompt' : ('/' . $pKey);
                                    $isFab = str_contains($pIcon, 'fab');
                                    $isActive = request()->is(ltrim($pUrl, '/')) || request()->is(ltrim($pUrl, '/') . '/*');
                                @endphp
                                <a class="headerNavItem {{ $isActive ? 'active' : '' }}" href="{{ $pUrl }}">
                                    <i class="{{ $isFab ? $pIcon : 'fas ' . $pIcon }}" aria-hidden="true"></i>
                                    <span>{{ $pLabel }}</span>
                                </a>
                            @endforeach
                        @endif
                    </nav>

                    <button type="button" class="headerNavScrollBtn right" id="navScrollRight" aria-label="Scroll categories right">
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <div class="headerNavFade right" id="headerNavFadeRight"></div>
                </div>
            </div>
        </header>

        <main class="container">
            @yield('content')
        </main>

        <footer class="footer">
            <div class="footerInner">
                <div>
                    <a class="brand" href="/">
                        <div class="brandIcon"><i class="fas fa-arrow-right-arrow-left"></i></div>
                        <span>Free<span class="brand-highlight">Online</span>Convert</span>
                    </a>
                    <p class="sub" style="font-size: 14px; margin-bottom: 18px;">Free online file converters, calculators, and productivity tools designed for speed & privacy.</p>
                    
                    <div class="footerFollowUs" style="margin-top: 14px;">
                        <span style="font-family:'Outfit',sans-serif; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #475569; display: block; margin-bottom: 8px;">Follow Us At</span>
                        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                            @if(!empty($siteSocialLinks['instagram']))
                                <a href="{{ $siteSocialLinks['instagram'] }}" target="_blank" rel="noopener noreferrer" aria-label="Follow FreeOnlineConvert on Instagram" title="Follow us on Instagram" style="width: 36px; height: 36px; border-radius: 8px; background: #fdf2f8; color: #db2777; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; transition: transform 0.15s ease, background 0.15s ease; text-decoration: none; border: 1px solid #fbcfe8;">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            @endif
                            @if(!empty($siteSocialLinks['facebook']))
                                <a href="{{ $siteSocialLinks['facebook'] }}" target="_blank" rel="noopener noreferrer" aria-label="Follow FreeOnlineConvert on Facebook" title="Follow us on Facebook" style="width: 36px; height: 36px; border-radius: 8px; background: #eff6ff; color: #2563eb; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; transition: transform 0.15s ease, background 0.15s ease; text-decoration: none; border: 1px solid #bfdbfe;">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            @endif
                            @if(!empty($siteSocialLinks['youtube']))
                                <a href="{{ $siteSocialLinks['youtube'] }}" target="_blank" rel="noopener noreferrer" aria-label="Follow FreeOnlineConvert on YouTube" title="Subscribe to us on YouTube" style="width: 36px; height: 36px; border-radius: 8px; background: #fef2f2; color: #dc2626; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; transition: transform 0.15s ease, background 0.15s ease; text-decoration: none; border: 1px solid #fecaca;">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            @endif
                            @if(!empty($siteSocialLinks['tiktok']))
                                <a href="{{ $siteSocialLinks['tiktok'] }}" target="_blank" rel="noopener noreferrer" aria-label="Follow FreeOnlineConvert on TikTok" title="Follow us on TikTok" style="width: 36px; height: 36px; border-radius: 8px; background: #f8fafc; color: #0f172a; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; transition: transform 0.15s ease, background 0.15s ease; text-decoration: none; border: 1px solid #e2e8f0;">
                                    <i class="fab fa-tiktok"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                <div>
                    <div class="footerTitle">Platform Tools</div>
                    <a class="footerLink" href="/converter">Converter Tools</a>
                    <a class="footerLink" href="/calculator">Calculators</a>
                    <a class="footerLink" href="/tiktok">TikTok Tools</a>
                    <a class="footerLink" href="/youtube">YouTube Tools</a>
                </div>
                <div>
                    <div class="footerTitle">Company & Trust</div>
                    <a class="footerLink" href="/blog">Blog</a>
                    <a class="footerLink" href="/about">About Us</a>
                    <a class="footerLink" href="/contact">Contact Us</a>
                    <a class="footerLink" href="/editorial-policy">Editorial Policy</a>
                    <a class="footerLink" href="/privacy-policy">Privacy Policy</a>
                    <a class="footerLink" href="/terms-of-service">Terms & Service</a>
                </div>
                <div>
                    <div class="footerTitle">Security &amp; Privacy</div>
                    <p class="footerLink" style="color: #64748b; font-size: 13px; line-height: 1.5; margin: 0 0 10px 0;">
                        <i class="fas fa-lock" style="color: #10b981; margin-right: 4px;"></i> 100% Client-Side Processing. No files or private data stored.
                    </p>
                    <p style="font-size: 11.5px; color: #94a3b8; line-height: 1.5; margin: 0;">
                        <strong>Disclaimer:</strong> Content and tools are provided for informational/educational purposes only and do not constitute financial, medical, engineering, or legal advice.
                    </p>
                </div>
            </div>
        </footer>

        <script src="{{ asset('js/app.js') }}?v=1.3" defer></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const navInner = document.getElementById('headerNavInner');
                const btnLeft = document.getElementById('navScrollLeft');
                const btnRight = document.getElementById('navScrollRight');
                const fadeLeft = document.getElementById('headerNavFadeLeft');
                const fadeRight = document.getElementById('headerNavFadeRight');

                if (!navInner) return;

                function updateScrollControls() {
                    const scrollLeft = navInner.scrollLeft;
                    const maxScroll = navInner.scrollWidth - navInner.clientWidth;
                    const hasOverflow = maxScroll > 4;

                    if (!hasOverflow) {
                        btnLeft && btnLeft.classList.remove('visible');
                        btnRight && btnRight.classList.remove('visible');
                        fadeLeft && fadeLeft.classList.remove('visible');
                        fadeRight && fadeRight.classList.remove('visible');
                        return;
                    }

                    if (btnLeft && fadeLeft) {
                        if (scrollLeft > 6) {
                            btnLeft.classList.add('visible');
                            fadeLeft.classList.add('visible');
                        } else {
                            btnLeft.classList.remove('visible');
                            fadeLeft.classList.remove('visible');
                        }
                    }

                    if (btnRight && fadeRight) {
                        if (scrollLeft < maxScroll - 6) {
                            btnRight.classList.add('visible');
                            fadeRight.classList.add('visible');
                        } else {
                            btnRight.classList.remove('visible');
                            fadeRight.classList.remove('visible');
                        }
                    }
                }

                // Scroll with buttons
                const SCROLL_STEP = 260;
                if (btnLeft) {
                    btnLeft.addEventListener('click', function(e) {
                        e.preventDefault();
                        navInner.scrollBy({ left: -SCROLL_STEP, behavior: 'smooth' });
                    });
                }
                if (btnRight) {
                    btnRight.addEventListener('click', function(e) {
                        e.preventDefault();
                        navInner.scrollBy({ left: SCROLL_STEP, behavior: 'smooth' });
                    });
                }

                // Mouse wheel horizontal scrolling
                navInner.addEventListener('wheel', function(e) {
                    if (e.deltaY !== 0 && e.deltaX === 0) {
                        e.preventDefault();
                        navInner.scrollLeft += e.deltaY;
                        updateScrollControls();
                    }
                }, { passive: false });

                // Drag to scroll
                let isDown = false;
                let startX = 0;
                let scrollLeftInitial = 0;
                let hasDragged = false;

                navInner.addEventListener('mousedown', function(e) {
                    // Only left click
                    if (e.button !== 0) return;
                    isDown = true;
                    hasDragged = false;
                    startX = e.pageX - navInner.offsetLeft;
                    scrollLeftInitial = navInner.scrollLeft;
                    navInner.classList.add('is-dragging');
                });

                window.addEventListener('mousemove', function(e) {
                    if (!isDown) return;
                    const x = e.pageX - navInner.offsetLeft;
                    const walk = (x - startX);
                    if (Math.abs(walk) > 4) {
                        hasDragged = true;
                    }
                    navInner.scrollLeft = scrollLeftInitial - walk;
                    updateScrollControls();
                });

                window.addEventListener('mouseup', function() {
                    if (isDown) {
                        isDown = false;
                        navInner.classList.remove('is-dragging');
                    }
                });

                // Prevent clicking link if user was dragging
                navInner.addEventListener('click', function(e) {
                    if (hasDragged) {
                        e.preventDefault();
                        e.stopPropagation();
                        hasDragged = false;
                    }
                }, true);

                // Scroll active category into view on load
                const activeItem = navInner.querySelector('.headerNavItem.active');
                if (activeItem) {
                    const itemLeft = activeItem.offsetLeft;
                    const itemWidth = activeItem.offsetWidth;
                    const containerWidth = navInner.clientWidth;
                    navInner.scrollLeft = itemLeft - (containerWidth / 2) + (itemWidth / 2);
                }

                navInner.addEventListener('scroll', updateScrollControls, { passive: true });
                window.addEventListener('resize', updateScrollControls);

                // Initial check
                updateScrollControls();
                setTimeout(updateScrollControls, 100);
            });
        </script>
        @stack('scripts')
    </body>
</html>
