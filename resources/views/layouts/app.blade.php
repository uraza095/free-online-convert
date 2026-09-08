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
            {
              "@@type": "WebApplication",
              "@@id": "https://free-online-convert.com/#webapp",
              "name": "Free Online Convert Web Suite",
              "url": "https://free-online-convert.com",
              "applicationCategory": "UtilitiesApplication",
              "operatingSystem": "All",
              "offers": {
                "@@type": "Offer",
                "price": "0",
                "priceCurrency": "USD"
              },
              "aggregateRating": {
                "@@type": "AggregateRating",
                "ratingValue": "4.9",
                "bestRating": "5",
                "worstRating": "1",
                "ratingCount": "1280"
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
            .topbar {
                width: 100% !important;
                background: #fff;
            }
            .topbarInner {
                width: 100% !important;
                max-width: 100% !important;
                padding: 10px 24px !important;
                box-sizing: border-box !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                gap: 20px !important;
            }
            .headerNavBar {
                width: 100% !important;
                background: #f8fafc !important;
                border-top: 1px solid #f1f5f9 !important;
                border-bottom: 1px solid #e2e8f0 !important;
                position: relative !important;
                z-index: 40 !important;
            }
            .headerNavInner {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 6px 20px !important;
                box-sizing: border-box !important;
                display: flex !important;
                flex-wrap: wrap !important;
                align-items: center !important;
                justify-content: flex-start !important;
                gap: 4px 6px !important;
                overflow: visible !important;
            }
            .headerNavItem {
                display: inline-flex !important;
                align-items: center !important;
                gap: 6px !important;
                padding: 6px 11px !important;
                border-radius: 7px !important;
                color: #334155 !important;
                font-weight: 600 !important;
                font-size: 12.5px !important;
                white-space: nowrap !important;
                cursor: pointer !important;
                transition: all 0.15s ease !important;
                text-decoration: none !important;
                background: transparent;
            }
            .headerNavItem:hover {
                background: #ffffff !important;
                color: #2563eb !important;
                box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06) !important;
            }
            .headerNavItem i {
                font-size: 13px !important;
                color: #64748b !important;
                transition: color 0.15s ease !important;
            }
            .headerNavItem:hover i {
                color: #2563eb !important;
            }
            @media (max-width: 820px) {
                .topbarInner {
                    padding: 10px 16px !important;
                    gap: 12px !important;
                    flex-wrap: wrap !important;
                }
                .headerNavInner {
                    padding: 6px 12px !important;
                    gap: 4px 5px !important;
                }
                .headerNavItem {
                    padding: 5px 9px !important;
                    font-size: 12px !important;
                }
            }
        </style>
        @stack('head')
    </head>
    <body>
        <header class="topbar">
            <div class="topbarInner">
                <a class="brand" href="/">
                    <div class="brandIcon"><i class="fas fa-arrow-right-arrow-left"></i></div>
                    <span>Free<span class="brand-highlight">Online</span>Convert</span>
                </a>
                <form class="headerSearch" action="/search" method="GET" role="search" id="headerSearchForm" autocomplete="off">
                    <i class="fas fa-search search-icon" aria-hidden="true"></i>
                    <input type="search" name="q" id="headerSearchInput" placeholder="Search tools - type anything you need ..." aria-label="Search tools" value="{{ request('q') ?? '' }}">
                    <span class="headerSearchKbd" title="Press / to search">/</span>
                    <div class="headerSearchDropdown" id="headerSearchDropdown">
                        <div id="headerSearchResultsList"></div>
                    </div>
                </form>
                <nav class="headerTopLinks" aria-label="Top links">
                    <a href="/about">About Us</a>
                    <a href="/contact">Contact Us</a>
                    <a href="/privacy-policy">Privacy Policy</a>
                    @php
                        $siteSocialLinks = \App\Services\SettingService::getSocialLinks();
                    @endphp
                    <div class="headerTopSocials" style="display:inline-flex;align-items:center;gap:10px;margin-left:6px;padding-left:10px;border-left:1px solid #e2e8f0;">
                        <span style="font-size:12px;color:#64748b;font-weight:600;">Follow:</span>
                        @if(!empty($siteSocialLinks['instagram']))
                            <a href="{{ $siteSocialLinks['instagram'] }}" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Instagram" style="padding:4px;color:#e1306c;font-size:14px;display:inline-flex;align-items:center;"><i class="fab fa-instagram"></i></a>
                        @endif
                        @if(!empty($siteSocialLinks['facebook']))
                            <a href="{{ $siteSocialLinks['facebook'] }}" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Facebook" style="padding:4px;color:#1877f2;font-size:14px;display:inline-flex;align-items:center;"><i class="fab fa-facebook"></i></a>
                        @endif
                        @if(!empty($siteSocialLinks['youtube']))
                            <a href="{{ $siteSocialLinks['youtube'] }}" target="_blank" rel="noopener noreferrer" aria-label="Follow us on YouTube" style="padding:4px;color:#ff0000;font-size:14px;display:inline-flex;align-items:center;"><i class="fab fa-youtube"></i></a>
                        @endif
                        @if(!empty($siteSocialLinks['tiktok']))
                            <a href="{{ $siteSocialLinks['tiktok'] }}" target="_blank" rel="noopener noreferrer" aria-label="Follow us on TikTok" style="padding:4px;color:#0f172a;font-size:14px;display:inline-flex;align-items:center;"><i class="fab fa-tiktok"></i></a>
                        @endif
                    </div>
                </nav>
            </div>
            <div class="headerNavBar">
                <nav class="headerNavInner" aria-label="Categories">
                    <a class="headerNavItem" href="/">
                        <i class="fas fa-border-all" aria-hidden="true"></i>
                        <span>All Tools</span>
                    </a>

                    @php
                        $categoryIcons = [
                            'pdf' => 'fa-file-pdf',
                            'png' => 'fa-file-image',
                            'calculator' => 'fa-calculator',
                            'construction' => 'fa-helmet-safety',
                            'construction-engineering' => 'fa-helmet-safety',
                            'converter' => 'fa-exchange-alt',
                            'generator' => 'fa-wand-magic-sparkles',
                            'colors' => 'fa-palette',
                            'tiktok' => 'fa-tiktok fab',
                            'instagram' => 'fa-instagram fab',
                            'youtube' => 'fa-youtube fab',
                            'twitter' => 'fa-x-twitter fab',
                            'images' => 'fa-image',
                            'image-style-prompt' => 'fa-image',
                            'text' => 'fa-font',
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
                            @endphp
                            <a class="headerNavItem" href="{{ $pUrl }}">
                                <i class="{{ $isFab ? $pIcon : 'fas ' . $pIcon }}" aria-hidden="true"></i>
                                <span>{{ $pLabel }}</span>
                            </a>
                        @endforeach
                    @endif
                </nav>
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
        @stack('scripts')
    </body>
</html>
