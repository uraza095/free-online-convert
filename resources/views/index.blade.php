@extends('layouts.app', [
    'title' => 'Free Online Converters, Calculators & Digital Tools - 200+ Free Tools',
    'meta_description' => 'Use 200+ free online converters, calculators, and digital tools. Convert units, images, PDFs, colors, and social media metrics. Fast, private, no signup. Works on any device.',
    'platforms' => $platforms
])

@push('head')
  <style>{!! file_get_contents(public_path('css/home.css')) !!}</style>
@endpush

@section('content')
@php
    $getToolIcon = function($slug, $label, $platformKey) {
        $s = strtolower($slug);
        
        if (str_contains($s, 'plagiarism')) return 'fa-solid fa-file-shield text-red-500';
        if (str_contains($s, 'rewriter') || str_contains($s, 'rewrite')) return 'fa-solid fa-pen-fancy text-blue-600';
        if (str_contains($s, 'grammar')) return 'fa-solid fa-spell-check text-emerald-600';
        if (str_contains($s, 'speech-to-text') || str_contains($s, 'voice') || str_contains($s, 'audio')) return 'fa-solid fa-microphone text-amber-500';
        if (str_contains($s, 'text-to-speech')) return 'fa-solid fa-volume-high text-blue-600';
        if (str_contains($s, 'ai-detector') || str_contains($s, 'ai-content')) return 'fa-solid fa-robot text-purple-600';
        if (str_contains($s, 'ocr') || str_contains($s, 'image-to-text')) return 'fa-solid fa-file-lines text-sky-600';
        if (str_contains($s, 'summariz')) return 'fa-solid fa-list-check text-emerald-600';
        if (str_contains($s, 'compress') || str_contains($s, 'reduce')) return 'fa-solid fa-file-zipper text-amber-500';
        if (str_contains($s, 'crop')) return 'fa-solid fa-crop text-red-500';
        if (str_contains($s, 'resize') || str_contains($s, 'resizer') || str_contains($s, 'size')) return 'fa-solid fa-ruler-combined text-blue-600';
        if (str_contains($s, 'convert') || str_contains($s, 'to-')) return 'fa-solid fa-arrow-right-arrow-left text-blue-600';
        if (str_contains($s, 'keyword') || str_contains($s, 'density')) return 'fa-solid fa-magnifying-glass-chart text-emerald-600';
        if (str_contains($s, 'backlink') || str_contains($s, 'link')) return 'fa-solid fa-link text-blue-600';
        if (str_contains($s, 'seo') || str_contains($s, 'score') || str_contains($s, 'speed')) return 'fa-solid fa-chart-line text-emerald-600';
        if (str_contains($s, 'sitemap')) return 'fa-solid fa-sitemap text-amber-500';
        if (str_contains($s, 'meta')) return 'fa-solid fa-tags text-blue-600';
        if (str_contains($s, 'random-comment-picker') || str_contains($s, 'picker')) return 'fa-solid fa-dice text-red-500';
        if (str_contains($s, 'comment-generator') || str_contains($s, 'comment')) return 'fa-solid fa-comments text-blue-600';
        if (str_contains($s, 'emoji-generator') || str_contains($s, 'emoji')) return 'fa-solid fa-face-smile text-amber-500';
        if (str_contains($s, 'fancy-text') || str_contains($s, 'fancy')) return 'fa-solid fa-wand-magic-sparkles text-red-500';
        if (str_contains($s, 'font-generator') || str_contains($s, 'font')) return 'fa-solid fa-font text-purple-600';
        if (str_contains($s, 'bio-generator') || str_contains($s, 'bio')) return 'fa-solid fa-signature text-pink-600';
        if (str_contains($s, 'video-length') || str_contains($s, 'length')) return 'fa-solid fa-stopwatch text-emerald-600';
        if (str_contains($s, 'engagement-rate') || str_contains($s, 'engagement')) return 'fa-solid fa-chart-pie text-pink-600';
        if (str_contains($s, 'view-rate') || str_contains($s, 'views')) return 'fa-solid fa-eye text-cyan-600';
        if (str_contains($s, 'like-ratio') || str_contains($s, 'likes')) return 'fa-solid fa-heart-pulse text-red-500';
        if (str_contains($s, 'followers-growth') || str_contains($s, 'growth')) return 'fa-solid fa-arrow-trend-up text-blue-600';
        if (str_contains($s, 'creator-earnings') || str_contains($s, 'creator')) return 'fa-solid fa-crown text-purple-600';
        if (str_contains($s, 'coin-calculator') || str_contains($s, 'coins')) return 'fa-solid fa-coins text-amber-500';
        if (str_contains($s, 'scientific-calculator')) return 'fa-solid fa-square-root-variable text-blue-600';
        if (str_contains($s, 'bmi') || str_contains($s, 'body-fat') || str_contains($s, 'calorie') || str_contains($s, 'fitness')) return 'fa-solid fa-heart-pulse text-red-500';
        if (str_contains($s, 'percentage')) return 'fa-solid fa-percent text-sky-600';
        if (str_contains($s, 'age-calculator') || str_contains($s, 'date-difference')) return 'fa-solid fa-calendar-days text-blue-600';
        if (str_contains($s, 'construction') || str_contains($s, 'concrete') || str_contains($s, 'beam') || str_contains($s, 'rebar') || str_contains($s, 'brick') || $platformKey === 'construction-engineering') return 'fa-solid fa-helmet-safety text-amber-500';
        if (str_contains($s, 'calculator') || $platformKey === 'calculator') return 'fa-solid fa-calculator text-purple-600';
        if (str_contains($s, 'viral-score') || str_contains($s, 'viral')) return 'fa-solid fa-fire-flame-curved text-red-500';
        if (str_contains($s, 'post-time') || str_contains($s, 'time-calculator') || str_contains($s, 'schedule')) return 'fa-solid fa-clock text-red-500';
        if (str_contains($s, 'palette') || str_contains($s, 'color') || str_contains($s, 'hex') || str_contains($s, 'rgb') || str_contains($s, 'gradient')) return 'fa-solid fa-palette text-red-500';
        if (str_contains($s, 'pdf')) return 'fa-solid fa-file-pdf text-red-500';
        if (str_contains($s, 'png') || str_contains($s, 'image') || str_contains($s, 'jpg') || str_contains($s, 'jpeg') || str_contains($s, 'webp') || str_contains($s, 'svg') || str_contains($s, 'avif')) return 'fa-solid fa-file-image text-sky-600';
        if (str_contains($s, 'instagram') || $platformKey === 'instagram') return 'fa-brands fa-instagram text-red-500';
        if (str_contains($s, 'tiktok') || $platformKey === 'tiktok') return 'fa-brands fa-tiktok text-slate-800';
        if (str_contains($s, 'youtube') || $platformKey === 'youtube') return 'fa-brands fa-youtube text-red-600';
        if (str_contains($s, 'twitter') || str_contains($s, 'tweet') || $platformKey === 'twitter') return 'fa-brands fa-x-twitter text-slate-800';

        return 'fa-solid fa-screwdriver-wrench text-blue-600';
    };

    $popularTools = [];
    $relatedTools = [];
    $usedSlugs = [];
    $totalTools = 0;

    // Collect all available tools
    $allAvailableTools = [];
    foreach ($platforms as $p) {
        $tools = $p['tools'] ?? [];
        $totalTools += count($tools);
        foreach ($tools as $t) {
            $slug = (string)($t['slug'] ?? '');
            if ($slug !== '') {
                $allAvailableTools[] = [
                    'slug' => $slug,
                    'label' => (string)($t['label'] ?? ''),
                    'url' => '/' . ltrim($slug, '/'),
                    'platform_key' => (string)($p['key'] ?? ''),
                ];
            }
        }
    }

    // 1. Populate Popular Tools (up to 10 tools)
    foreach ($allAvailableTools as $toolItem) {
        if (count($popularTools) >= 10) {
            break;
        }
        $slug = $toolItem['slug'];
        if (!isset($usedSlugs[$slug])) {
            $popularTools[] = $toolItem;
            $usedSlugs[$slug] = true;
        }
    }

    // 2. Populate Related Tools (10 distinct tools across categories, completely excluding any in popular tools)
    foreach ($platforms as $p) {
        if (count($relatedTools) >= 10) {
            break;
        }
        $tools = $p['tools'] ?? [];
        foreach ($tools as $t) {
            $slug = (string)($t['slug'] ?? '');
            if ($slug !== '' && !isset($usedSlugs[$slug])) {
                $relatedTools[] = [
                    'slug' => $slug,
                    'label' => (string)($t['label'] ?? ''),
                    'url' => '/' . ltrim($slug, '/'),
                    'platform_key' => (string)($p['key'] ?? ''),
                ];
                $usedSlugs[$slug] = true;
                break; // Rotate category for diversity
            }
        }
    }

    // If less than 10, fill from remaining unused tools
    if (count($relatedTools) < 10) {
        foreach ($allAvailableTools as $toolItem) {
            if (count($relatedTools) >= 10) {
                break;
            }
            $slug = $toolItem['slug'];
            if (!isset($usedSlugs[$slug])) {
                $relatedTools[] = $toolItem;
                $usedSlugs[$slug] = true;
            }
        }
    }
@endphp

<div class="home-page-title">
    <h1 style="font-size: 28px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0; font-family: 'Outfit', sans-serif;">Free Online Converters, Calculators &amp; Digital Tools</h1>
    <p style="font-size: 15px; color: #64748b; margin: 0; max-width: 760px; margin-left: auto; margin-right: auto; line-height: 1.6;">Access {{ $totalTools }}+ free online tools including unit converters for length, weight, and volume, health and fitness calculators, PNG and image converters, color palette generators, and social media tools for TikTok, Instagram, YouTube, and X (Twitter). All tools are browser-based, private, and require no signup.</p>
</div>

<!-- Featured & High-Priority Quick-Launch Directory -->
<div class="home-quick-directory" style="max-width: 1200px; margin: 0 auto 28px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px 22px; box-shadow: 0 2px 4px -1px rgba(0,0,0,0.04);">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
        <div style="font-size: 13.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: #1e293b; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-bolt text-amber-500"></i> Featured &amp; Most Popular Tools
        </div>
        <div style="font-size: 12.5px; color: #64748b;">Instant, free, browser-based utilities</div>
    </div>
    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
        <a href="{{ url('/tiktok-coin-calculator') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; font-weight: 600; color: #0f172a; text-decoration: none; transition: all 0.15s ease;">
            <i class="fa-brands fa-tiktok text-slate-800"></i> TikTok Coin Calculator
        </a>
        <a href="{{ url('/tiktok-gift-calculator') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; font-weight: 600; color: #0f172a; text-decoration: none; transition: all 0.15s ease;">
            <i class="fa-solid fa-gift text-pink-500"></i> TikTok Gift Calculator
        </a>
        <a href="{{ url('/cm-to-feet-converter') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; font-weight: 600; color: #0f172a; text-decoration: none; transition: all 0.15s ease;">
            <i class="fa-solid fa-ruler-combined text-blue-600"></i> CM to Feet &amp; Inches
        </a>
        <a href="{{ url('/pounds-to-kg-converter') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; font-weight: 600; color: #0f172a; text-decoration: none; transition: all 0.15s ease;">
            <i class="fa-solid fa-weight-scale text-emerald-600"></i> Pounds to KG Converter
        </a>
        <a href="{{ url('/kg-to-pounds-converter') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; font-weight: 600; color: #0f172a; text-decoration: none; transition: all 0.15s ease;">
            <i class="fa-solid fa-weight-scale text-emerald-600"></i> KG to Pounds (lbs)
        </a>
        <a href="{{ url('/target-weight-calculator') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; font-weight: 600; color: #0f172a; text-decoration: none; transition: all 0.15s ease;">
            <i class="fa-solid fa-bullseye text-red-500"></i> Target Weight Calculator
        </a>
        <a href="{{ url('/weight-loss-percentage-calculator') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; font-weight: 600; color: #0f172a; text-decoration: none; transition: all 0.15s ease;">
            <i class="fa-solid fa-percent text-sky-600"></i> Weight Loss Percentage
        </a>
        <a href="{{ url('/tiktok-viral-score-calculator') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; font-weight: 600; color: #0f172a; text-decoration: none; transition: all 0.15s ease;">
            <i class="fa-solid fa-fire text-red-500"></i> TikTok Viral Score
        </a>
        <a href="{{ url('/instagram-hashtag-extractor') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; font-weight: 600; color: #0f172a; text-decoration: none; transition: all 0.15s ease;">
            <i class="fa-brands fa-instagram text-pink-600"></i> Instagram Hashtag Extractor
        </a>
        <a href="{{ url('/instagram-caption-analyzer') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; font-weight: 600; color: #0f172a; text-decoration: none; transition: all 0.15s ease;">
            <i class="fa-solid fa-magnifying-glass-chart text-emerald-600"></i> Instagram Caption Analyzer
        </a>
        <a href="{{ url('/color/palette') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; font-weight: 600; color: #0f172a; text-decoration: none; transition: all 0.15s ease;">
            <i class="fa-solid fa-palette text-purple-600"></i> Color Palette Generator
        </a>
        <a href="{{ url('/half-life-calculator') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; font-weight: 600; color: #0f172a; text-decoration: none; transition: all 0.15s ease;">
            <i class="fa-solid fa-atom text-blue-600"></i> Half-Life Calculator
        </a>
        <a href="{{ url('/brick-wall-calculator') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; font-weight: 600; color: #0f172a; text-decoration: none; transition: all 0.15s ease;">
            <i class="fa-solid fa-cubes-stacked text-amber-600"></i> Brick Wall Calculator
        </a>
        <a href="{{ url('/png-to-base64') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; font-weight: 600; color: #0f172a; text-decoration: none; transition: all 0.15s ease;">
            <i class="fa-solid fa-code text-cyan-600"></i> PNG to Base64
        </a>
        <a href="{{ url('/converter') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; font-size: 13px; font-weight: 700; color: #1d4ed8; text-decoration: none; transition: all 0.15s ease;">
            <i class="fa-solid fa-arrow-right-arrow-left"></i> All Unit Converters &rarr;
        </a>
        <a href="{{ url('/calculator') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #faf5ff; border: 1px solid #e9d5ff; border-radius: 8px; font-size: 13px; font-weight: 700; color: #7e22ce; text-decoration: none; transition: all 0.15s ease;">
            <i class="fa-solid fa-calculator"></i> All Calculators &rarr;
        </a>
    </div>
</div>

<div class="home-layout">
  <div class="home-main-col">

    <div id="noResults" class="home-no-results">
        <div class="font-bold text-slate-800 mb-2" style="font-size: 16px; font-weight: 700;">No tools found matching your search.</div>
        <p class="text-sm">Try searching for a different keyword or browse through our categories below.</p>
    </div>

    @foreach ($platforms as $platform)
      @php
          $tools = $platform['tools'] ?? [];
          if (empty($tools)) continue;
          $platformKey = $platform['key'] ?? '';
          $platformLabel = $platform['label'] ?? 'Tools';
          $platformDesc = $platform['description'] ?? 'Discover our collection of high-performance online tools.';

          $categoryH2Map = [
              'converter' => 'Free Online File, Document & Unit Converter Tools',
              'calculator' => 'Online Math, Financial, Scientific & Everyday Calculators',
              'construction' => 'Construction, Materials & Structural Engineering Calculators',
              'construction-engineering' => 'Construction, Materials & Structural Engineering Calculators',
              'health-and-fitness-calculators' => 'Health, Body Fitness, BMI & Calorie Calculator Tools',
              'seo' => 'Search Engine Optimization (SEO) & Webmaster Utilities',
              'colors' => 'Color Palette, Hex Code & CSS Gradient Generator Tools',
              'generator' => 'Creative AI Text, Prompt & Content Generator Tools',
              'tiktok' => 'TikTok Creator Growth, Bio, Script & Hashtag Tools',
              'instagram' => 'Instagram Engagement, Caption & Hashtag Generator Tools',
              'youtube' => 'YouTube Video SEO, Channel Tags & Script Generator Tools',
              'twitter' => 'Twitter (X) Thread, Bio & Tweet Generator Tools',
              'pdf' => 'Online PDF Converter, Merger & Document Editor Tools',
              'png' => 'Online Image Converter, Resizer & Compressor Tools',
              'security-privacy' => 'Online Security, Password & Digital Privacy Utilities',
          ];

          $categoryH2 = $categoryH2Map[$platformKey] ?? (
              str_contains(strtolower($platformLabel), 'tools')
                  ? "Free Online {$platformLabel} & Digital Utilities"
                  : "Free Online {$platformLabel} Tools & Utilities"
          );
      @endphp
      
      <div class="home-tool-section" data-section-key="{{ $platformKey }}">
        <h2>{{ $categoryH2 }}</h2>
        <p class="desc">{{ $platformDesc }}</p>
        
        <div class="home-tool-grid">
          @php
              $displayLimit = 15;
              $displayedTools = array_slice($tools, 0, $displayLimit);
              $remainingCount = count($tools) - $displayLimit;
              $categoryUrl = '/' . $platformKey;
          @endphp
          @foreach ($displayedTools as $tool)
            @php
                $slug = $tool['slug'] ?? '';
                $label = $tool['label'] ?? 'Tool';
                $url = '/' . ltrim($slug, '/');
                $iconClass = $getToolIcon($slug, $label, $platformKey);
            @endphp
            <a href="{{ $url }}" class="home-tool-item" data-tool-name="{{ strtolower($label) }}" title="{{ $label }}">
              <div class="home-tool-icon">
                <i class="{{ $iconClass }}"></i>
              </div>
              <span>{{ $label }}</span>
            </a>
          @endforeach
        </div>
        @if (count($tools) > $displayLimit)
        <div class="home-category-view-all">
          <a href="{{ $categoryUrl }}" class="btn-category-view-all">
            <span>View All {{ count($tools) }} {{ $platformLabel }} Tools</span>
            <i class="fas fa-arrow-right"></i>
          </a>
        </div>
        @endif
      </div>
    @endforeach

    <!-- Comprehensive On-Page SEO Content Section (Resolves Audit Gap) -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 28px; margin-bottom: 24px;">
      <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 12px; font-family: 'Outfit', sans-serif;">
        Free Online Converter, Calculator, Generator &amp; Color Palette Suite
      </h2>
      <p style="font-size: 14px; color: #334155; line-height: 1.7; margin-bottom: 16px;">
        <strong>Free Online Convert</strong> provides high-speed, 100% private web utilities across every digital category: convert <strong>PNG images, PDF documents, audio &amp; video</strong>, run instant <strong>construction &amp; engineering calculators</strong>, create stylish themes with our <strong>color palette &amp; color generator</strong>, and create social media assets with our <strong>YouTube generator, TikTok calculator, Instagram generator, and Twitter (X) generator</strong>. All tools run client-side in your browser with no signup, no downloads, and no data collection.
      </p>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin: 20px 0;">
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px;">
          <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">
            <i class="fa-solid fa-file-image text-sky-600" style="margin-right: 6px;"></i> PNG & File Converter
          </h3>
          <p style="font-size: 13px; color: #64748b; line-height: 1.5; margin: 0;">
            Convert PNG to JPG, WebP, SVG, PDF, and transcode audio, video, and documents with lossless precision and high speed.
          </p>
        </div>

        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px;">
          <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">
            <i class="fa-solid fa-calculator text-purple-600" style="margin-right: 6px;"></i> Online Calculator & Measurement Tools
          </h3>
          <p style="font-size: 13px; color: #64748b; line-height: 1.5; margin: 0;">
            Calculate concrete, gravel, mulch, cubic yards, finance rates, fitness metrics, and unit conversions directly in your browser.
          </p>
        </div>

        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px;">
          <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">
            <i class="fa-solid fa-wand-magic-sparkles text-amber-500" style="margin-right: 6px;"></i> Social Media AI Generator & Growth Tools
          </h3>
          <p style="font-size: 13px; color: #64748b; line-height: 1.5; margin: 0;">
            Boost your presence with our YouTube generator, TikTok calculator & generator, Instagram generator, and Twitter generator suites.
          </p>
        </div>

        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px;">
          <h3 style="font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">
            <i class="fa-solid fa-palette text-red-500" style="margin-right: 6px;"></i> Color Palette & Color Generator
          </h3>
          <p style="font-size: 13px; color: #64748b; line-height: 1.5; margin: 0;">
            Explore harmony palettes, mix color tones, convert HEX to RGB / CMYK, and design stunning color schemes effortlessly.
          </p>
        </div>
      </div>

      <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 24px 0 12px; font-family: 'Outfit', sans-serif;">
        Frequently Asked Questions (FAQ) &amp; Architecture Overview
      </h2>
      <div style="display: flex; flex-direction: column; gap: 14px;">
        <div style="border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
          <h3 style="font-size: 14.5px; font-weight: 700; color: #0f172a; margin-bottom: 4px;">Is my data safe when converting files and calculating metrics online?</h3>
          <p style="font-size: 13px; color: #475569; margin: 0; line-height: 1.6;">Yes, absolutely. Our utilities operate under a strict privacy-first architecture. The vast majority of calculations, unit transformations, text formatting, and client-side image manipulations run 100% inside your local web browser sandbox using modern HTML5 APIs, JavaScript, and WebAssembly. For complex document conversions that require temporary server processing, files are transferred over TLS 1.3 / 256-bit SSL encrypted channels and automatically deleted immediately after download.</p>
        </div>
        <div style="border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
          <h3 style="font-size: 14.5px; font-weight: 700; color: #0f172a; margin-bottom: 4px;">Do I need to install any software, browser extensions, or plugins?</h3>
          <p style="font-size: 13px; color: #475569; margin: 0; line-height: 1.6;">No installation or registration is required. Free Online Convert works out of the box across any desktop or mobile device running Google Chrome, Apple Safari, Mozilla Firefox, or Microsoft Edge on Windows, macOS, Linux, iOS, and Android. You never need to install third-party plugins or executable software.</p>
        </div>
        <div style="border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
          <h3 style="font-size: 14.5px; font-weight: 700; color: #0f172a; margin-bottom: 4px;">Which file formats and mathematical standards are supported?</h3>
          <p style="font-size: 13px; color: #475569; margin: 0; line-height: 1.6;">We support more than 200+ file formats including PDF, DOCX, XLSX, PPTX, MP4, MP3, WAV, JPG, PNG, WebP, SVG, EPS, ZIP, and EPUB. Furthermore, all engineering calculators adhere strictly to the International System of Units (SI), NIST metric guidelines, and IEEE 754 floating-point computational standards to ensure reliable results for professionals and students alike.</p>
        </div>
        <div style="border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
          <h3 style="font-size: 14.5px; font-weight: 700; color: #0f172a; margin-bottom: 4px;">How do the Social Media AI generators and calculators work?</h3>
          <p style="font-size: 13px; color: #475569; margin: 0; line-height: 1.6;">Our creator utilities—including the YouTube earnings estimator, TikTok calculator, Instagram aspect ratio guide, and Twitter money calculator—use algorithmic models calibrated against public creator revenue benchmarks, CPM ranges, engagement rates, and platform video aspect standards to help influencers and marketers plan their content strategy effectively.</p>
        </div>
        <div>
          <h3 style="font-size: 14.5px; font-weight: 700; color: #0f172a; margin-bottom: 4px;">Are there usage limits, quotas, or subscription fees?</h3>
          <p style="font-size: 13px; color: #475569; margin: 0; line-height: 1.6;">There are zero hidden costs, paywalls, or limits. All web utilities and calculators across all categories are free and unlimited forever. You can convert files, run calculations, and generate creative prompts as many times as you need without interruption.</p>
        </div>
      </div>

      <!-- In-Depth Engineering & Architectural Overview -->
      <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 32px 0 12px; font-family: 'Outfit', sans-serif;">
        Built for Speed, Mathematical Precision, and Client-Side Security
      </h2>
      <p style="font-size: 13.5px; color: #475569; line-height: 1.7; margin-bottom: 16px;">
        Unlike traditional online conversion portals that force all file uploads through centralized remote cloud servers, Free Online Convert utilizes a modern, decentralized client-side computing architecture. By taking advantage of contemporary web technologies—including WebAssembly (Wasm), the HTML5 File API, Web Workers, and WebGL hardware acceleration—many data-intensive operations execute directly on your local hardware. This architecture eliminates bandwidth bottlenecks, ensures zero server-side storage of confidential documents, and provides near-instantaneous processing speeds.
      </p>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 14px; margin-bottom: 20px;">
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 16px;">
          <h3 style="font-size: 14px; font-weight: 700; color: #0f172a; margin: 0 0 4px 0;"><i class="fas fa-microchip text-blue-600" style="margin-right: 6px;"></i> Hardware-Accelerated Local Computing</h3>
          <p style="font-size: 12.5px; color: #64748b; margin: 0; line-height: 1.5;">Calculations and image rendering utilize local GPU and multi-core CPU threads for lightning-fast performance.</p>
        </div>
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 16px;">
          <h3 style="font-size: 14px; font-weight: 700; color: #0f172a; margin: 0 0 4px 0;"><i class="fas fa-balance-scale text-emerald-600" style="margin-right: 6px;"></i> Verified Scientific &amp; Mathematical Standards</h3>
          <p style="font-size: 12.5px; color: #64748b; margin: 0; line-height: 1.5;">Scientific calculations and financial formulas rigorously validated against NIST and IEEE guidelines.</p>
        </div>
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 16px;">
          <h3 style="font-size: 14px; font-weight: 700; color: #0f172a; margin: 0 0 4px 0;"><i class="fas fa-lock text-purple-600" style="margin-right: 6px;"></i> Zero File Logging &amp; Client Data Privacy</h3>
          <p style="font-size: 12.5px; color: #64748b; margin: 0; line-height: 1.5;">Files remain inside your browser sandbox. We never harvest, log, or commercialize your personal data.</p>
        </div>
      </div>

      <!-- Trust, Editorial Mission & About Link -->
      <div style="margin-top: 24px; padding-top: 18px; border-top: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
        <div style="font-size: 13.5px; color: #64748b;">
          <strong>Free Online Convert</strong> is committed to privacy-first, free digital utilities without subscription barriers.
        </div>
        <a href="/about" style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 700; color: #2563eb; background: #eff6ff; padding: 6px 14px; border-radius: 99px; text-decoration: none; border: 1px solid #dbeafe; transition: background 0.15s ease;">
          <span>Learn more about our mission</span>
          <i class="fas fa-arrow-right" style="font-size: 11px;"></i>
        </a>
      </div>
    </div>

  </div>

  <div class="home-sidebar">
    <div class="home-sidebar-card">
      <div class="home-search-box">
        <input type="text" id="toolSearchInput" placeholder="Search tools..." autocomplete="off">
      </div>
    </div>

    <div class="home-sidebar-card home-list-card">
      <h3>Popular Online Tools &amp; Utilities</h3>
      <ul>
        @foreach ($popularTools as $pt)
          <li><a href="{{ $pt['url'] }}">{{ $pt['label'] }}</a></li>
        @endforeach
      </ul>
    </div>

    <div class="home-sidebar-card home-list-card">
      <h3>Related Free Calculators &amp; Converters</h3>
      <ul>
        @foreach ($relatedTools as $rt)
          <li><a href="{{ $rt['url'] }}">{{ $rt['label'] }}</a></li>
        @endforeach
      </ul>
    </div>
  </div>
</div>

<div class="home-guide-section" style="max-width: 1200px; margin: 30px auto 10px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 32px 28px; box-shadow: 0 2px 4px -1px rgba(0,0,0,0.04);">
    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 12px; font-family: 'Outfit', sans-serif;">
        All-in-One Free Online Converters, Calculators &amp; Digital Utilities
    </h2>
    <p style="font-size: 15px; line-height: 1.7; color: #475569; margin-bottom: 16px;">
        <strong>Free Online Convert</strong> is a modern, high-speed suite of free web tools designed for students, engineers, creators, digital marketers, and everyday users. Whether you need to convert metric and imperial measurements (such as centimeters to feet, pounds to kilograms, or liters to gallons), perform complex financial and health calculations (such as BMI, target weight, or half-life decay), optimize social media content for TikTok, Instagram, YouTube, and X (Twitter), or generate color palettes and convert image formats, our tools provide instant results directly in your browser with no signup required.
    </p>
    <p style="font-size: 15px; line-height: 1.7; color: #475569; margin-bottom: 28px;">
        Unlike traditional online conversion websites, all tools run on high-efficiency client-side JavaScript algorithms with IEEE 754 precision standards. No software installation, registration, or credit card is ever required. All tools are mobile-friendly and work seamlessly across desktop, tablet, and smartphone browsers including Chrome, Safari, Firefox, and Edge.
    </p>

    <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin-bottom: 18px; font-family: 'Outfit', sans-serif; display: flex; align-items: center; gap: 8px;">
        <i class="fa-solid fa-circle-question text-blue-600"></i> Frequently Asked Questions
    </h3>

    <div class="home-faq-list" style="display: flex; flex-direction: column; gap: 12px;">
        <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; background: #f8fafc;">
            <h4 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;">1. Are all converters and calculators completely free to use?</h4>
            <p style="font-size: 14px; line-height: 1.6; color: #475569; margin: 0;">Yes. Every tool, calculator, and unit converter on Free Online Convert is 100% free with no hidden fees, daily limits, or subscription paywalls.</p>
        </div>

        <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; background: #f8fafc;">
            <h4 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;">2. Do I need to create an account or sign in?</h4>
            <p style="font-size: 14px; line-height: 1.6; color: #475569; margin: 0;">No account or sign-up is required. You can access any tool instantly from your phone, tablet, or desktop browser.</p>
        </div>

        <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; background: #f8fafc;">
            <h4 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;">3. Are my calculations and files safe and private?</h4>
            <p style="font-size: 14px; line-height: 1.6; color: #475569; margin: 0;">Yes. Mathematical calculations, conversions, and image processing happen client-side inside your browser sandbox. We never store, log, or sell your personal inputs or file contents.</p>
        </div>

        <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; background: #f8fafc;">
            <h4 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;">4. What types of unit converters and calculators are available?</h4>
            <p style="font-size: 14px; line-height: 1.6; color: #475569; margin: 0;">We offer unit converters (length, weight, volume, speed, pressure, temperature, data storage), health calculators (target weight, BMI, body fat, weight loss percentage), math &amp; science tools (half-life, percentages, algebra, hex), construction estimators (brick wall, tile, concrete), and social media tools (TikTok coin/gift calculators, Instagram hashtag extractors, caption analyzers).</p>
        </div>

        <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 20px; background: #f8fafc;">
            <h4 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;">5. How accurate are the conversion formulas and tables?</h4>
            <p style="font-size: 14px; line-height: 1.6; color: #475569; margin: 0;">All conversion ratios adhere strictly to International System of Units (SI) and NIST standards (for example: 1 inch = 2.54 cm, 1 pound = 0.45359237 kg, 1 gallon = 3.78541 liters), ensuring maximum scientific precision.</p>
        </div>
    </div>
</div>

<!-- Homepage Structured Data: FAQPage + ItemList of Categories -->
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "FAQPage",
      "@@id": "https://free-online-convert.com/#faq",
      "mainEntity": [
        {
          "@@type": "Question",
          "name": "Are all converters and calculators completely free to use?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes. Every tool, calculator, and unit converter on Free Online Convert is 100% free with no hidden fees, daily limits, or subscription paywalls."
          }
        },
        {
          "@@type": "Question",
          "name": "Do I need to create an account or sign in?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "No account or sign-up is required. You can access any tool instantly from your phone, tablet, or desktop browser."
          }
        },
        {
          "@@type": "Question",
          "name": "Are my calculations and files safe and private?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes. Mathematical calculations, conversions, and image processing happen client-side inside your browser sandbox. We never store, log, or sell your personal inputs or file contents."
          }
        },
        {
          "@@type": "Question",
          "name": "What types of unit converters and calculators are available?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "We offer unit converters (length, weight, volume, speed, pressure, temperature, data storage), health calculators (target weight, BMI, body fat, weight loss percentage), math and science tools, construction estimators, and social creator utilities."
          }
        },
        {
          "@@type": "Question",
          "name": "How accurate are the conversion formulas and tables?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "All conversion ratios adhere strictly to International System of Units (SI) and NIST standards, ensuring maximum precision."
          }
        }
      ]
    },
    {
      "@@type": "ItemList",
      "@@id": "https://free-online-convert.com/#categories",
      "name": "Free Online Tool Categories",
      "numberOfItems": {{ count($platforms) }},
      "itemListElement": [
        @foreach ($platforms as $catIndex => $catItem)
        {
          "@@type": "ListItem",
          "position": {{ $catIndex + 1 }},
          "name": {!! json_encode($catItem['label'] ?? '') !!},
          "url": "{{ url('/' . ($catItem['key'] ?? '')) }}"
        }{{ $loop->last ? '' : ',' }}
        @endforeach
      ]
    }
  ]
}
</script>

<div class="home-as-seen" style="padding: 36px 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; border-radius: 16px; margin: 30px 0 10px;">
  <h3 style="font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; color: #64748b; margin-bottom: 24px;">
    TRUSTED DIGITAL UTILITIES &amp; VERIFIED STANDARDS
  </h3>
  <div style="display: flex; justify-content: center; align-items: center; gap: 32px; flex-wrap: wrap; color: #334155;">
    <div style="display: flex; align-items: center; gap: 10px; font-size: 13.5px; font-weight: 700;">
      <div style="display: flex; gap: 2px; color: #f59e0b; font-size: 13px;">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
      </div>
      <span>4.9 / 5 Rating <span style="font-weight: 500; color: #64748b; font-size: 12px;">(850+ reviews)</span></span>
    </div>
    <div style="display: flex; align-items: center; gap: 8px; font-size: 13.5px; font-weight: 700; color: #059669;">
      <i class="fas fa-shield-check" style="font-size: 16px;"></i>
      <span>SSL 256-Bit Encrypted</span>
    </div>
    <div style="display: flex; align-items: center; gap: 8px; font-size: 13.5px; font-weight: 700; color: #2563eb;">
      <i class="fas fa-certificate" style="font-size: 16px;"></i>
      <span>IEEE 754 &amp; SI Units Calibrated</span>
    </div>
    <div style="display: flex; align-items: center; gap: 8px; font-size: 13.5px; font-weight: 700; color: #0f172a;">
      <i class="fas fa-user-lock" style="font-size: 16px;"></i>
      <span>100% Client-Side Sandbox</span>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const searchInput = document.getElementById('toolSearchInput');
  const sections = document.querySelectorAll('.home-tool-section');
  const noResults = document.getElementById('noResults');

  if (searchInput) {
    searchInput.addEventListener('input', function(e) {
      const q = e.target.value.toLowerCase().trim();
      let totalVisible = 0;

      sections.forEach(section => {
        const items = section.querySelectorAll('.home-tool-item');
        let sectionVisibleCount = 0;

        items.forEach(item => {
          const name = item.getAttribute('data-tool-name') || '';
          if (q === '' || name.includes(q)) {
            item.style.display = 'flex';
            sectionVisibleCount++;
            totalVisible++;
          } else {
            item.style.display = 'none';
          }
        });

        if (sectionVisibleCount === 0 && q !== '') {
          section.style.display = 'none';
        } else {
          section.style.display = 'block';
        }
      });

      if (noResults) {
        noResults.style.display = (totalVisible === 0 && q !== '') ? 'block' : 'none';
      }
    });
  }
</script>
@endpush
