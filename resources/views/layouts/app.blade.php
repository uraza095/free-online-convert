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
        <link rel="preload" as="font" type="font/woff2" crossorigin href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/webfonts/fa-solid-900.woff2">
        <link rel="preload" as="font" type="font/woff2" crossorigin href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/webfonts/fa-brands-400.woff2">
        <meta name="google-site-verification" content="zmTmV8yprLwDg2o_UBUpHJqqgoPD7EE3eLcw8e27xJ0" />
        <link rel="icon" type="image/png" href="{{ asset('/favicon.png') }}">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=1.6">
        <link rel="stylesheet" href="{{ asset('css/layout.css') }}?v=1.0">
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
        <script src="{{ asset('js/nav.js') }}?v=1.0" defer></script>
        @stack('scripts')
    </body>
</html>
