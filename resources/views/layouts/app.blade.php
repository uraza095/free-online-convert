<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        @php
            $pageTitle = $page->seo_title ?? $title ?? 'Free Online Convert - Fast, Secure & Free Online File Converters, Tools & Calculators';
            $pageDescription = $page->seo_description ?? $meta_description ?? $description ?? 'Free Online Convert provides fast, 100% private, and browser-based file conversion utilities, image tools, unit converters, and online calculators.';
            $pageKeywords = $page->seo_keywords ?? null;
            $pageCanonicalUrl = !empty($page->seo_canonical_url) ? $page->seo_canonical_url : (!empty($canonical) ? $canonical : preg_replace('/^http:/i', 'https:', request()->url()));
            $pageRobots = $page->seo_robots ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
            $ogTitle = $page->og_title ?? $pageTitle;
            $ogDescription = $page->og_description ?? $pageDescription;
            $ogImage = !empty($page->og_image_url) ? $page->og_image_url : asset('/favicon.png');
            $twitterTitle = $page->twitter_title ?? $pageTitle;
            $twitterDescription = $page->twitter_description ?? $pageDescription;
            $twitterImage = !empty($page->twitter_image_url) ? $page->twitter_image_url : $ogImage;
            $pagePublishedIso = !empty($page->created_at) ? $page->created_at->toIso8601String() : '2024-01-15T00:00:00+00:00';
            $pageModifiedIso = !empty($page->updated_at) ? $page->updated_at->toIso8601String() : date('c');
        @endphp

        <title>{{ $pageTitle }}</title>
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta name="theme-color" content="#2563eb" />
        <meta name="author" content="Free Online Convert" />

        @if (! View::hasSection('custom_meta'))
            <meta name="description" content="{{ $pageDescription }}" />
            @if (!empty($pageKeywords))
                <meta name="keywords" content="{{ $pageKeywords }}" />
            @endif
            <link rel="canonical" href="{{ $pageCanonicalUrl }}" />
            <meta name="robots" content="{{ $pageRobots }}" />
            <meta name="bingbot" content="{{ $pageRobots }}" />
            <!-- AI & LLM Discoverability (llms.txt) -->
            <link rel="alternate" type="text/plain" href="{{ url('/llms.txt') }}" title="LLM Context &amp; Machine-Readable Site Index" />
            <!-- Content Dates for Search Engines & E-E-A-T -->
            <meta name="date" content="{{ $pagePublishedIso }}" />
            <meta name="last-modified" content="{{ $pageModifiedIso }}" />
            <meta property="article:published_time" content="{{ $pagePublishedIso }}" />
            <meta property="article:modified_time" content="{{ $pageModifiedIso }}" />
            <meta property="og:updated_time" content="{{ $pageModifiedIso }}" />

            <!-- Open Graph / Facebook -->
            <meta property="og:type" content="website" />
            <meta property="og:url" content="{{ $pageCanonicalUrl }}" />
            <meta property="og:title" content="{{ $ogTitle }}" />
            <meta property="og:description" content="{{ $ogDescription }}" />
            <meta property="og:image" content="{{ $ogImage }}" />
            <meta property="og:image:alt" content="{{ $ogTitle }}" />
            <meta property="og:site_name" content="Free Online Convert" />
            <meta property="og:locale" content="en_US" />

            <!-- Twitter -->
            <meta name="twitter:card" content="summary_large_image" />
            <meta name="twitter:url" content="{{ $pageCanonicalUrl }}" />
            <meta name="twitter:title" content="{{ $twitterTitle }}" />
            <meta name="twitter:description" content="{{ $twitterDescription }}" />
            <meta name="twitter:image" content="{{ $twitterImage }}" />
            <meta name="twitter:image:alt" content="{{ $twitterTitle }}" />
        @endif
        <!-- Google Analytics dataLayer stub -->
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', 'G-RCGWSHNH97');
        </script>
        <!-- Schema.org JSON-LD Structured Data -->
        @if (!empty($page->schema_markup))
            @if (str_contains($page->schema_markup, '<script'))
                {!! $page->schema_markup !!}
            @else
                <script type="application/ld+json">
                {!! $page->schema_markup !!}
                </script>
            @endif
        @else
        <!-- Entity JSON-LD Schema Fallback -->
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
              "publisher": {
                "@@id": "https://free-online-convert.com/#organization"
              },
              "potentialAction": {
                "@@type": "SearchAction",
                "target": {
                  "@@type": "EntryPoint",
                  "urlTemplate": "https://free-online-convert.com/search?q={search_term_string}"
                },
                "query-input": "required name=search_term_string"
              }
            },
            {
              "@@type": "Organization",
              "@@id": "https://free-online-convert.com/#organization",
              "name": "Free Online Convert",
              "url": "https://free-online-convert.com",
              "logo": {
                "@@type": "ImageObject",
                "url": "https://free-online-convert.com/favicon.png",
                "width": 512,
                "height": 512
              },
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
              "@@type": "WebPage",
              "@@id": "{{ $pageCanonicalUrl ?? request()->url() }}#webpage",
              "url": "{{ $pageCanonicalUrl ?? request()->url() }}",
              "name": "{{ $pageTitle ?? 'Free Online Convert' }}",
              "description": "{{ $pageDescription ?? '' }}",
              "isPartOf": {
                "@@id": "https://free-online-convert.com/#website"
              },
              "about": {
                "@@id": "https://free-online-convert.com/#organization"
              },
              "inLanguage": "en-US",
              "datePublished": "{{ $pagePublishedIso }}",
              "dateModified": "{{ $pageModifiedIso }}"
            }
          ]
        }
        </script>
        @endif

        <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Outfit:wght@500;600;700;800;900&display=swap">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Outfit:wght@500;600;700;800;900&display=swap" media="print" onload="this.media='all'">
        <noscript>
            <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Outfit:wght@500;600;700;800;900&display=swap">
        </noscript>
        <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" media="print" onload="this.media='all'">
        <noscript>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        </noscript>
        <meta name="google-site-verification" content="zmTmV8yprLwDg2o_UBUpHJqqgoPD7EE3eLcw8e27xJ0" />
        <link rel="icon" type="image/png" href="{{ asset('/favicon.png') }}">
        <link rel="preload" as="style" href="{{ asset('css/app.css') }}?v=1.7">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=1.7" media="print" onload="this.media='all'">
        <noscript>
            <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=1.7">
        </noscript>
        <style>{!! file_get_contents(public_path('css/app.css')) !!}</style>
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
                                    $pUrl = '/' . $pKey;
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
                                <a href="{{ $siteSocialLinks['instagram'] }}" target="_blank" rel="nofollow noopener noreferrer" aria-label="Follow FreeOnlineConvert on Instagram" title="Follow us on Instagram" style="width: 36px; height: 36px; border-radius: 8px; background: #fdf2f8; color: #db2777; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; transition: transform 0.15s ease, background 0.15s ease; text-decoration: none; border: 1px solid #fbcfe8;">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            @endif
                            @if(!empty($siteSocialLinks['facebook']))
                                <a href="{{ $siteSocialLinks['facebook'] }}" target="_blank" rel="nofollow noopener noreferrer" aria-label="Follow FreeOnlineConvert on Facebook" title="Follow us on Facebook" style="width: 36px; height: 36px; border-radius: 8px; background: #eff6ff; color: #2563eb; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; transition: transform 0.15s ease, background 0.15s ease; text-decoration: none; border: 1px solid #bfdbfe;">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            @endif
                            @if(!empty($siteSocialLinks['youtube']))
                                <a href="{{ $siteSocialLinks['youtube'] }}" target="_blank" rel="nofollow noopener noreferrer" aria-label="Follow FreeOnlineConvert on YouTube" title="Subscribe to us on YouTube" style="width: 36px; height: 36px; border-radius: 8px; background: #fef2f2; color: #dc2626; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; transition: transform 0.15s ease, background 0.15s ease; text-decoration: none; border: 1px solid #fecaca;">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            @endif
                            @if(!empty($siteSocialLinks['tiktok']))
                                <a href="{{ $siteSocialLinks['tiktok'] }}" target="_blank" rel="nofollow noopener noreferrer" aria-label="Follow FreeOnlineConvert on TikTok" title="Follow us on TikTok" style="width: 36px; height: 36px; border-radius: 8px; background: #f8fafc; color: #0f172a; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; transition: transform 0.15s ease, background 0.15s ease; text-decoration: none; border: 1px solid #e2e8f0;">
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
                    <a class="footerLink" href="/png">PNG &amp; Image Tools</a>
                    <a class="footerLink" href="/colors">Color Tools</a>
                    <a class="footerLink" href="/construction">Construction Calculators</a>
                    <a class="footerLink" href="/health-and-fitness-calculators">Health &amp; Fitness</a>
                    <a class="footerLink" href="/generator">Generator Tools</a>
                    <a class="footerLink" href="/seo">SEO Tools</a>
                </div>
                <div>
                    <div class="footerTitle">Social Media Tools</div>
                    <a class="footerLink" href="/tiktok">TikTok Tools</a>
                    <a class="footerLink" href="/youtube">YouTube Tools</a>
                    <a class="footerLink" href="/instagram">Instagram Tools</a>
                    <a class="footerLink" href="/twitter">Twitter (X) Tools</a>
                </div>
                <div>
                    <div class="footerTitle">Company &amp; Trust</div>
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
        <script src="{{ asset('js/nav.js') }}?v=1.2" defer></script>
        <script>
            // Defer Google Tag Manager until first user interaction or idle to save ~260 KiB of unused JS on initial load
            (function() {
                let gtagLoaded = false;
                function loadGtag() {
                    if (gtagLoaded) return;
                    gtagLoaded = true;
                    ['mousemove', 'touchstart', 'scroll', 'keydown', 'click'].forEach(function(e) {
                        window.removeEventListener(e, loadGtag, { passive: true });
                    });
                    const s = document.createElement('script');
                    s.async = true;
                    s.src = 'https://www.googletagmanager.com/gtag/js?id=G-RCGWSHNH97';
                    document.head.appendChild(s);
                }
                ['mousemove', 'touchstart', 'scroll', 'keydown', 'click'].forEach(function(e) {
                    window.addEventListener(e, loadGtag, { passive: true, once: true });
                });
                // Fallback: load after 4 seconds of idle time if no interaction occurred
                if ('requestIdleCallback' in window) {
                    requestIdleCallback(function() { setTimeout(loadGtag, 3500); });
                } else {
                    setTimeout(loadGtag, 4000);
                }
            })();
        </script>
        @stack('scripts')
    </body>
</html>
