@extends('layouts.app', [
    'title' => 'Vintage Color Palette Generator - Retro, Pastel & Neon Schemes',
    'meta_description' => 'Generate authentic vintage, pastel, neon, and earthy color palettes with curated hex swatches, retro aesthetic presets, and CSS export. 100% free online.',
    'platforms' => $platforms
])

@section('content')
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@graph' => [
    [
      '@type' => 'SoftwareApplication',
      '@id' => 'https://free-online-convert.com/color/palette#software',
      'name' => 'Vintage Color Palette Generator',
      'url' => 'https://free-online-convert.com/color/palette',
      'applicationCategory' => 'DesignApplication',
      'operatingSystem' => 'All',
      'offers' => [
        '@type' => 'Offer',
        'price' => '0',
        'priceCurrency' => 'USD',
      ],
      'description' => 'Generate authentic vintage, retro, pastel, neon, and earthy color palettes with curated hex swatches, live branding mockups, and CSS / Tailwind code exports.',
    ],
    [
      '@type' => 'BreadcrumbList',
      '@id' => 'https://free-online-convert.com/color/palette#breadcrumb',
      'itemListElement' => [
        [
          '@type' => 'ListItem',
          'position' => 1,
          'name' => 'Home',
          'item' => 'https://free-online-convert.com',
        ],
        [
          '@type' => 'ListItem',
          'position' => 2,
          'name' => 'Color Tools',
          'item' => 'https://free-online-convert.com/colors',
        ],
        [
          '@type' => 'ListItem',
          'position' => 3,
          'name' => 'Vintage Color Palette Generator',
          'item' => 'https://free-online-convert.com/color/palette',
        ],
      ],
    ],
    [
      '@type' => 'FAQPage',
      '@id' => 'https://free-online-convert.com/color/palette#faq',
      'mainEntity' => [
        [
          '@type' => 'Question',
          'name' => 'How do I generate an authentic vintage or retro color palette?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Authentic vintage palettes rely on desaturated warm undertones, sepia biases, and mid-century ink pigment formulas. To generate one, select historical presets like 1970s Retro Earth, 1950s Mid-Century Modern, or 1920s Art Deco, or click "Generate Harmonious Palette" to let the algorithm combine muted primaries with rich earthy bases.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'What is the difference between vintage, pastel, neon, and earthy color palettes?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Vintage palettes feature muted saturation (40-65%) with warm yellow/brown undertones reminiscent of aged paper and film. Pastel palettes have high lightness (>80%) with soft low-to-medium saturation. Neon palettes utilize maximum sRGB saturation and high luminescence against dark backdrops. Earthy palettes use mineral and botanical hues like terracotta, sage, and ochre.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'How do I export and use these color palettes in CSS or Tailwind CSS?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Click "CSS Variables" to copy clean :root custom properties (e.g., --color-vintage-1: #D97706;) directly into your stylesheet, or click "Tailwind Config" to copy a ready-to-paste theme extension block for your tailwind.config.js file.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'What is the 60-30-10 rule for color distribution?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'The 60-30-10 rule is a timeless interior and web design guideline: 60% of your canvas should be a dominant background or neutral base, 30% a secondary structure or surface color, and 10% a vibrant accent hue reserved for buttons, callouts, and key interaction points.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'Can I use these generated color palettes in commercial projects and branding?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Yes, 100%. All palettes generated on Free Online Convert are free for personal, editorial, and commercial applications including website design, branding packages, mobile apps, social media graphics, and print media without attribution requirements.',
          ],
        ],
      ],
    ],
  ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>

<style>
    .vcgWrap {
        max-width: 1060px;
        margin: 0 auto 40px auto;
        font-family: inherit;
    }
    .vcgHeader {
        text-align: center;
        margin-bottom: 30px;
    }
    .vcgBadges {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .vcgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
        font-weight: 700;
        font-size: 12px;
        padding: 4px 12px;
        border-radius: 99px;
    }
    .vcgBadgeDate {
        background: #ede9fe;
        color: #6b21a8;
        border-color: #ddd6fe;
    }
    .vcgBadgeFree {
        background: #ecfdf5;
        color: #065f46;
        border-color: #a7f3d0;
    }
    .vcgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 12px;
        color: #0f172a;
        line-height: 1.25;
    }
    .vcgSub {
        font-size: 15.5px;
        color: #475569;
        max-width: 760px;
        margin: 0 auto;
        line-height: 1.6;
    }
    .vcgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 32px;
    }

    /* Category Pill Selector */
    .vcgCatPills {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }
    .vcgPill {
        padding: 8px 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        transition: all 0.15s;
    }
    .vcgPill:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .vcgPill.active {
        background: #92400e;
        color: #ffffff;
        border-color: #78350f;
        box-shadow: 0 4px 10px rgba(146, 64, 14, 0.2);
    }

    /* Controls Bar */
    .vcgControlBar {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        align-items: center;
        justify-content: space-between;
        background: #fffbeb;
        border: 1px solid #fef3c7;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .vcgControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        flex: 1;
    }
    .vcgSelect {
        padding: 10px 14px;
        border: 1px solid #d97706;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #78350f;
        outline: none;
        background: #ffffff;
        min-width: 260px;
        cursor: pointer;
    }
    .vcgSelect:focus { border-color: #b45309; }

    .vcgBtnGroup {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .vcgGenBtn {
        height: 42px;
        padding: 0 20px;
        border-radius: 8px;
        border: none;
        background: #b45309;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(180, 83, 9, 0.25);
        transition: all 0.15s;
    }
    .vcgGenBtn:hover {
        background: #92400e;
        transform: translateY(-1px);
    }
    .vcgRandBtn {
        height: 42px;
        padding: 0 16px;
        border-radius: 8px;
        border: 1px solid #d97706;
        background: #ffffff;
        color: #92400e;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.15s;
    }
    .vcgRandBtn:hover {
        background: #fef3c7;
    }

    /* 5-Color Interactive Strip */
    .vcgPaletteGrid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        height: 250px;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 24px;
        border: 1px solid rgba(0,0,0,0.08);
        box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    }
    @media (max-width: 768px) {
        .vcgPaletteGrid { grid-template-columns: 1fr; height: 500px; }
    }
    .vcgColumn {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 18px 14px;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
        position: relative;
    }
    .vcgColumn:hover {
        transform: scale(1.02);
        z-index: 2;
        box-shadow: 0 8px 20px rgba(0,0,0,0.14);
    }
    .vcgColumnTop {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 6px;
    }
    .vcgTag {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 4px 8px;
        border-radius: 6px;
        letter-spacing: 0.04em;
    }
    .vcgLockBtn {
        background: transparent;
        border: none;
        cursor: pointer;
        padding: 4px;
        font-size: 12px;
        opacity: 0.65;
        transition: opacity 0.15s;
    }
    .vcgLockBtn:hover, .vcgLockBtn.locked {
        opacity: 1;
    }
    .vcgHex {
        font-size: 20px;
        font-weight: 800;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        letter-spacing: -0.02em;
        margin-bottom: 2px;
    }
    .vcgRgbHsl {
        font-size: 11px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* UI Brand Mockup Card */
    .vcgMockupCard {
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
        display: grid;
        grid-template-columns: 1fr 220px;
        gap: 20px;
        align-items: center;
        transition: all 0.2s ease;
    }
    @media (max-width: 680px) {
        .vcgMockupCard { grid-template-columns: 1fr; }
    }

    /* Export Bar */
    .vcgExportBar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        justify-content: space-between;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 18px;
        margin-bottom: 28px;
    }
    .vcgExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .vcgBtnSec {
        padding: 8px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s;
    }
    .vcgBtnSec:hover {
        border-color: #b45309;
        color: #b45309;
    }

    /* Themed Sections Container */
    .vcgThemedSection {
        margin-top: 40px;
        padding-top: 32px;
        border-top: 1px solid #e2e8f0;
    }
    .vcgThemeH2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 10px 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .vcgThemeIntro {
        font-size: 14.5px;
        color: #475569;
        line-height: 1.65;
        margin-bottom: 20px;
        max-width: 860px;
    }
    .vcgPaletteCardsGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .vcgPaletteCardsGrid { grid-template-columns: 1fr; }
    }
    .vcgCardBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        transition: transform 0.15s, border-color 0.15s;
    }
    .vcgCardBox:hover {
        transform: translateY(-2px);
        border-color: #cbd5e1;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
    }
    .vcgCardHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .vcgCardTitle {
        font-size: 14.5px;
        font-weight: 800;
        color: #0f172a;
    }
    .vcgApplyBtn {
        font-size: 11.5px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        cursor: pointer;
        transition: all 0.15s;
    }
    .vcgApplyBtn:hover {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .vcgCardStrip {
        display: flex;
        height: 54px;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 12px;
        border: 1px solid rgba(0,0,0,0.08);
    }
    .vcgCardSlice {
        flex: 1;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding-bottom: 4px;
        cursor: pointer;
        position: relative;
        transition: opacity 0.15s;
    }
    .vcgCardSlice:hover {
        opacity: 0.9;
    }
    .vcgCardSliceHex {
        font-size: 9.5px;
        font-weight: 800;
        font-family: monospace;
        padding: 2px 4px;
        border-radius: 4px;
        background: rgba(0,0,0,0.4);
        color: #ffffff;
    }
    .vcgHexButtons {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .vcgHexMiniBtn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11.5px;
        font-weight: 700;
        font-family: monospace;
        padding: 3px 8px;
        border-radius: 6px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s;
    }
    .vcgHexMiniBtn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
        color: #0f172a;
    }

    /* Content & Color Theory Box */
    .vcgTheoryBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-top: 36px;
    }
    .vcgTheoryTitle {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 14px 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .vcgTheoryText {
        font-size: 14px;
        color: #475569;
        line-height: 1.7;
        margin-bottom: 12px;
    }

    /* FAQ Section */
    .vcgSectionH2 {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 36px 0 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .vcgAccordion {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 30px;
    }
    .vcgAccordionItem {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        transition: border-color 0.15s;
    }
    .vcgAccordionItem.open {
        border-color: #d97706;
    }
    .vcgAccordionHeader {
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        font-weight: 700;
        font-size: 15px;
        color: #0f172a;
        background: #ffffff;
        user-select: none;
    }
    .vcgAccordionHeader:hover {
        background: #f8fafc;
    }
    .vcgAccordionBody {
        padding: 0 20px 16px;
        font-size: 14px;
        color: #475569;
        line-height: 1.65;
        display: none;
    }
    .vcgAccordionItem.open .vcgAccordionBody {
        display: block;
    }

    /* Related Tools Bar */
    .vcgRelatedBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 30px;
    }
</style>

<div class="vcgWrap">
    <div class="vcgHeader">
        <div class="vcgBadges">
            <span class="vcgBadge"><i class="fas fa-camera-retro"></i> Historic &amp; Aesthetic Schemes</span>
            <span class="vcgBadge vcgBadgeDate"><i class="fas fa-clock"></i> Updated September 2026</span>
            <span class="vcgBadge vcgBadgeFree"><i class="fas fa-bolt"></i> 100% Free Online</span>
        </div>
        <h1 class="vcgTitle">Vintage Color Palette Generator &amp; Themed Color Schemes</h1>
        <p class="vcgSub">
            Generate authentic vintage, retro, pastel, neon, and earthy color palettes inspired by design eras from 1920s Art Deco to 1970s Kodachrome and futuristic cyberpunk aesthetics. Explore curated hex swatches, inspect real-time brand mockups, and export CSS variables or Tailwind configs instantly.
        </p>
    </div>

    <div class="vcgCard">
        <!-- Theme Filter Pills -->
        <div class="vcgCatPills">
            <button type="button" class="vcgPill active" data-filter="all">All Aesthetic Themes</button>
            <button type="button" class="vcgPill" data-filter="vintage">Vintage &amp; Retro</button>
            <button type="button" class="vcgPill" data-filter="pastel">Pastel &amp; Soft</button>
            <button type="button" class="vcgPill" data-filter="neon">Neon &amp; Cyberpunk</button>
            <button type="button" class="vcgPill" data-filter="earthy">Earthy &amp; Nature</button>
        </div>

        <!-- Controls Bar -->
        <div class="vcgControlBar">
            <div class="vcgControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #78350f;">Aesthetic Preset / Era:</label>
                <select id="vcgEraSelect" class="vcgSelect">
                    <!-- Vintage Presets -->
                    <optgroup label="Vintage & Retro Eras" data-group="vintage">
                        <option value="1970s" selected>1970s Retro Earth (Mustard, Rust &amp; Avocado)</option>
                        <option value="1950s">1950s Mid-Century Modern (Atomic Teal &amp; Coral)</option>
                        <option value="artdeco">1920s Art Deco Luxury (Gilded Gold &amp; Emerald)</option>
                        <option value="kodachrome">Analog Kodachrome Film (Warm Sunlight &amp; Sepia)</option>
                        <option value="victorian">Victorian Antique (Burgundy Damask &amp; Velvet)</option>
                        <option value="1980s">1980s Retro Synthwave (Neon Pink &amp; Cyan Mist)</option>
                        <option value="grunge">1990s Grunge Flannel (Olive Drab &amp; Plaid Maroon)</option>
                    </optgroup>
                    <!-- Pastel Presets -->
                    <optgroup label="Pastel & Soft Aesthetics" data-group="pastel">
                        <option value="pastel-lavender">Pastel Lavender &amp; Mint Sorbet</option>
                        <option value="pastel-sakura">Pastel Sakura Blossom &amp; Baby Blue</option>
                        <option value="pastel-buttercream">Pastel Buttercream &amp; Frosted Sage</option>
                        <option value="pastel-peach">Pastel Muted Peach &amp; Lilac Sunset</option>
                    </optgroup>
                    <!-- Neon Presets -->
                    <optgroup label="Neon & Cyberpunk Aesthetics" data-group="neon">
                        <option value="neon-cyberpunk">Cyberpunk Cyan &amp; Hot Magenta</option>
                        <option value="neon-matrix">Acid Lime &amp; Obsidian Matrix</option>
                        <option value="neon-violet">Electric Violet &amp; Laser Yellow</option>
                        <option value="neon-tokyo">Tokyo Night Neon Glow</option>
                    </optgroup>
                    <!-- Earthy Presets -->
                    <optgroup label="Earthy & Nature-Inspired" data-group="earthy">
                        <option value="earthy-forest">Deep Forest Green &amp; Canyon Moss</option>
                        <option value="earthy-terracotta">Terracotta Clay &amp; Desert Sand</option>
                        <option value="earthy-driftwood">Coastal Driftwood &amp; Weathered Slate</option>
                        <option value="earthy-ochre">Warm Autumn Ochre &amp; Burnt Umber</option>
                    </optgroup>
                </select>
            </div>

            <div class="vcgBtnGroup">
                <button type="button" class="vcgGenBtn" id="vcgGenBtn">
                    <i class="fas fa-wand-magic-sparkles"></i> Generate Harmonious Palette
                </button>
                <button type="button" class="vcgRandBtn" id="vcgRandBtn">
                    <i class="fas fa-dice"></i> Randomize
                </button>
            </div>
        </div>

        <!-- 5-Color Interactive Strip -->
        <div class="vcgPaletteGrid" id="vcgPaletteGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- Live Brand & UI Mockup Preview -->
        <div style="font-size: 13.5px; font-weight: 800; color: #334155; text-transform: uppercase; margin-bottom: 10px; letter-spacing: 0.04em;">
            <i class="fas fa-layer-group text-amber-600"></i> Live UI Component &amp; Branding Mockup
        </div>
        <div class="vcgMockupCard" id="vcgMockupCard">
            <div>
                <span id="vcgMockupBadge" style="display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800; text-transform: uppercase; margin-bottom: 8px;">Est. 1974</span>
                <h3 style="margin: 0 0 6px; font-size: 20px; font-weight: 800;" id="vcgMockupHeading">Harmonious Aesthetic Balance</h3>
                <p style="margin: 0; font-size: 13.5px; opacity: 0.9; line-height: 1.5;" id="vcgMockupText">
                    Carefully balanced luminance and chroma ensure seamless typography readability, authentic era atmosphere, and high visual appeal across editorial layouts and UI design systems.
                </p>
            </div>
            <div style="text-align: right;">
                <button type="button" id="vcgMockupBtn" style="padding: 12px 22px; border-radius: 10px; font-weight: 800; font-size: 13.5px; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.15); width: 100%; transition: transform 0.15s;">
                    Discover Palette &rarr;
                </button>
            </div>
        </div>

        <!-- Export Bar -->
        <div class="vcgExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                <i class="far fa-copy"></i> Click any swatch to copy HEX code.
            </span>

            <div class="vcgExportBtns">
                <button type="button" class="vcgBtnSec" id="vcgCopyAll">
                    <i class="far fa-copy"></i> Copy All HEX
                </button>
                <button type="button" class="vcgBtnSec" id="vcgCopyCss">
                    <i class="fas fa-code"></i> CSS Variables
                </button>
                <button type="button" class="vcgBtnSec" id="vcgCopyTailwind">
                    <i class="fas fa-wind"></i> Tailwind Config
                </button>
            </div>
        </div>
    </div>

    <!-- Themed Curated Palette Showcase Sections with H2s -->
    
    <!-- Section 1: Vintage & Retro Color Palettes -->
    <div class="vcgThemedSection" id="section-vintage">
        <h2 class="vcgThemeH2"><i class="fas fa-camera-retro text-amber-700"></i> Vintage &amp; Retro Color Palettes</h2>
        <p class="vcgThemeIntro">
            Vintage color palettes are characterized by organic, low-to-medium saturation (typically 35% to 65%), warm yellow or sepia undertones, and nostalgic earth pigments. Drawing from 1920s Art Deco luxury, 1950s mid-century atomic design, and 1970s Kodachrome film photography, these palettes ground web interfaces, packaging, and brand identities in timeless craftsmanship.
        </p>

        <div class="vcgPaletteCardsGrid">
            <!-- 1970s Warm Earth -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">1970s Warm Earth (Mustard &amp; Avocado)</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#4A2E18', '#A0522D', '#D97706', '#65A30D', '#FEF3C7'], '1970s Warm Earth')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #4A2E18;" onclick="copyDirectHex('#4A2E18', this)"><span class="vcgCardSliceHex">#4A2E18</span></div>
                    <div class="vcgCardSlice" style="background: #A0522D;" onclick="copyDirectHex('#A0522D', this)"><span class="vcgCardSliceHex">#A0522D</span></div>
                    <div class="vcgCardSlice" style="background: #D97706;" onclick="copyDirectHex('#D97706', this)"><span class="vcgCardSliceHex">#D97706</span></div>
                    <div class="vcgCardSlice" style="background: #65A30D;" onclick="copyDirectHex('#65A30D', this)"><span class="vcgCardSliceHex">#65A30D</span></div>
                    <div class="vcgCardSlice" style="background: #FEF3C7;" onclick="copyDirectHex('#FEF3C7', this)"><span class="vcgCardSliceHex">#FEF3C7</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#4A2E18', this)">#4A2E18</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#A0522D', this)">#A0522D</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#D97706', this)">#D97706</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#65A30D', this)">#65A30D</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#FEF3C7', this)">#FEF3C7</button>
                </div>
            </div>

            <!-- 1950s Mid-Century Modern -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">1950s Mid-Century Modern (Atomic Teal &amp; Coral)</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#0E7490', '#065F46', '#F59E0B', '#E11D48', '#F5F5F4'], '1950s Mid-Century')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #0E7490;" onclick="copyDirectHex('#0E7490', this)"><span class="vcgCardSliceHex">#0E7490</span></div>
                    <div class="vcgCardSlice" style="background: #065F46;" onclick="copyDirectHex('#065F46', this)"><span class="vcgCardSliceHex">#065F46</span></div>
                    <div class="vcgCardSlice" style="background: #F59E0B;" onclick="copyDirectHex('#F59E0B', this)"><span class="vcgCardSliceHex">#F59E0B</span></div>
                    <div class="vcgCardSlice" style="background: #E11D48;" onclick="copyDirectHex('#E11D48', this)"><span class="vcgCardSliceHex">#E11D48</span></div>
                    <div class="vcgCardSlice" style="background: #F5F5F4;" onclick="copyDirectHex('#F5F5F4', this)"><span class="vcgCardSliceHex">#F5F5F4</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#0E7490', this)">#0E7490</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#065F46', this)">#065F46</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#F59E0B', this)">#F59E0B</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#E11D48', this)">#E11D48</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#F5F5F4', this)">#F5F5F4</button>
                </div>
            </div>

            <!-- 1920s Art Deco Luxury -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">1920s Art Deco Luxury (Gold &amp; Emerald)</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#091E2A', '#064E3B', '#B45309', '#D4AF37', '#F5F5DC'], '1920s Art Deco')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #091E2A;" onclick="copyDirectHex('#091E2A', this)"><span class="vcgCardSliceHex">#091E2A</span></div>
                    <div class="vcgCardSlice" style="background: #064E3B;" onclick="copyDirectHex('#064E3B', this)"><span class="vcgCardSliceHex">#064E3B</span></div>
                    <div class="vcgCardSlice" style="background: #B45309;" onclick="copyDirectHex('#B45309', this)"><span class="vcgCardSliceHex">#B45309</span></div>
                    <div class="vcgCardSlice" style="background: #D4AF37;" onclick="copyDirectHex('#D4AF37', this)"><span class="vcgCardSliceHex">#D4AF37</span></div>
                    <div class="vcgCardSlice" style="background: #F5F5DC;" onclick="copyDirectHex('#F5F5DC', this)"><span class="vcgCardSliceHex">#F5F5DC</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#091E2A', this)">#091E2A</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#064E3B', this)">#064E3B</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#B45309', this)">#B45309</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#D4AF37', this)">#D4AF37</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#F5F5DC', this)">#F5F5DC</button>
                </div>
            </div>

            <!-- Analog Kodachrome Film -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">Analog Kodachrome Film (Warm Sepia &amp; Azure)</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#1C1917', '#9A3412', '#D97706', '#0284C7', '#FFFBEB'], 'Analog Kodachrome')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #1C1917;" onclick="copyDirectHex('#1C1917', this)"><span class="vcgCardSliceHex">#1C1917</span></div>
                    <div class="vcgCardSlice" style="background: #9A3412;" onclick="copyDirectHex('#9A3412', this)"><span class="vcgCardSliceHex">#9A3412</span></div>
                    <div class="vcgCardSlice" style="background: #D97706;" onclick="copyDirectHex('#D97706', this)"><span class="vcgCardSliceHex">#D97706</span></div>
                    <div class="vcgCardSlice" style="background: #0284C7;" onclick="copyDirectHex('#0284C7', this)"><span class="vcgCardSliceHex">#0284C7</span></div>
                    <div class="vcgCardSlice" style="background: #FFFBEB;" onclick="copyDirectHex('#FFFBEB', this)"><span class="vcgCardSliceHex">#FFFBEB</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#1C1917', this)">#1C1917</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#9A3412', this)">#9A3412</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#D97706', this)">#D97706</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#0284C7', this)">#0284C7</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#FFFBEB', this)">#FFFBEB</button>
                </div>
            </div>

            <!-- 1980s Retro Synthwave -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">1980s Retro Synthwave (Neon Fuchsia &amp; Indigo)</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#1E1B4B', '#4C1D95', '#DB2777', '#06B6D4', '#EDE9FE'], '1980s Synthwave')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #1E1B4B;" onclick="copyDirectHex('#1E1B4B', this)"><span class="vcgCardSliceHex">#1E1B4B</span></div>
                    <div class="vcgCardSlice" style="background: #4C1D95;" onclick="copyDirectHex('#4C1D95', this)"><span class="vcgCardSliceHex">#4C1D95</span></div>
                    <div class="vcgCardSlice" style="background: #DB2777;" onclick="copyDirectHex('#DB2777', this)"><span class="vcgCardSliceHex">#DB2777</span></div>
                    <div class="vcgCardSlice" style="background: #06B6D4;" onclick="copyDirectHex('#06B6D4', this)"><span class="vcgCardSliceHex">#06B6D4</span></div>
                    <div class="vcgCardSlice" style="background: #EDE9FE;" onclick="copyDirectHex('#EDE9FE', this)"><span class="vcgCardSliceHex">#EDE9FE</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#1E1B4B', this)">#1E1B4B</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#4C1D95', this)">#4C1D95</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#DB2777', this)">#DB2777</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#06B6D4', this)">#06B6D4</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#EDE9FE', this)">#EDE9FE</button>
                </div>
            </div>

            <!-- 1990s Grunge Flannel -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">1990s Grunge Flannel (Plaid Maroon &amp; Olive)</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#1C1917', '#2E3A23', '#881337', '#92400E', '#E7E5E4'], '1990s Grunge')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #1C1917;" onclick="copyDirectHex('#1C1917', this)"><span class="vcgCardSliceHex">#1C1917</span></div>
                    <div class="vcgCardSlice" style="background: #2E3A23;" onclick="copyDirectHex('#2E3A23', this)"><span class="vcgCardSliceHex">#2E3A23</span></div>
                    <div class="vcgCardSlice" style="background: #881337;" onclick="copyDirectHex('#881337', this)"><span class="vcgCardSliceHex">#881337</span></div>
                    <div class="vcgCardSlice" style="background: #92400E;" onclick="copyDirectHex('#92400E', this)"><span class="vcgCardSliceHex">#92400E</span></div>
                    <div class="vcgCardSlice" style="background: #E7E5E4;" onclick="copyDirectHex('#E7E5E4', this)"><span class="vcgCardSliceHex">#E7E5E4</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#1C1917', this)">#1C1917</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#2E3A23', this)">#2E3A23</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#881337', this)">#881337</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#92400E', this)">#92400E</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#E7E5E4', this)">#E7E5E4</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 2: Pastel & Soft Aesthetic Color Palettes -->
    <div class="vcgThemedSection" id="section-pastel">
        <h2 class="vcgThemeH2"><i class="fas fa-wand-magic-sparkles text-pink-500"></i> Pastel &amp; Soft Aesthetic Color Palettes</h2>
        <p class="vcgThemeIntro">
            Pastel color palettes emphasize high lightness (typically 75% to 92%) and delicate chroma levels. Ideal for mindfulness applications, wellness brands, editorial blogs, baby products, and clean minimalist user interfaces, these soothing combinations reduce cognitive fatigue and evoke airy serenity.
        </p>

        <div class="vcgPaletteCardsGrid">
            <!-- Lavender & Mint -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">Lavender &amp; Mint Sorbet</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#312E81', '#818CF8', '#A7F3D0', '#6EE7B7', '#F0FDF4'], 'Lavender Mint')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #312E81;" onclick="copyDirectHex('#312E81', this)"><span class="vcgCardSliceHex">#312E81</span></div>
                    <div class="vcgCardSlice" style="background: #818CF8;" onclick="copyDirectHex('#818CF8', this)"><span class="vcgCardSliceHex">#818CF8</span></div>
                    <div class="vcgCardSlice" style="background: #A7F3D0;" onclick="copyDirectHex('#A7F3D0', this)"><span class="vcgCardSliceHex">#A7F3D0</span></div>
                    <div class="vcgCardSlice" style="background: #6EE7B7;" onclick="copyDirectHex('#6EE7B7', this)"><span class="vcgCardSliceHex">#6EE7B7</span></div>
                    <div class="vcgCardSlice" style="background: #F0FDF4;" onclick="copyDirectHex('#F0FDF4', this)"><span class="vcgCardSliceHex">#F0FDF4</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#312E81', this)">#312E81</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#818CF8', this)">#818CF8</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#A7F3D0', this)">#A7F3D0</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#6EE7B7', this)">#6EE7B7</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#F0FDF4', this)">#F0FDF4</button>
                </div>
            </div>

            <!-- Sakura Pink & Baby Blue -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">Sakura Pink &amp; Baby Blue</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#831843', '#F472B6', '#38BDF8', '#BAE6FD', '#FFF1F2'], 'Sakura & Sky')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #831843;" onclick="copyDirectHex('#831843', this)"><span class="vcgCardSliceHex">#831843</span></div>
                    <div class="vcgCardSlice" style="background: #F472B6;" onclick="copyDirectHex('#F472B6', this)"><span class="vcgCardSliceHex">#F472B6</span></div>
                    <div class="vcgCardSlice" style="background: #38BDF8;" onclick="copyDirectHex('#38BDF8', this)"><span class="vcgCardSliceHex">#38BDF8</span></div>
                    <div class="vcgCardSlice" style="background: #BAE6FD;" onclick="copyDirectHex('#BAE6FD', this)"><span class="vcgCardSliceHex">#BAE6FD</span></div>
                    <div class="vcgCardSlice" style="background: #FFF1F2;" onclick="copyDirectHex('#FFF1F2', this)"><span class="vcgCardSliceHex">#FFF1F2</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#831843', this)">#831843</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#F472B6', this)">#F472B6</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#38BDF8', this)">#38BDF8</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#BAE6FD', this)">#BAE6FD</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#FFF1F2', this)">#FFF1F2</button>
                </div>
            </div>

            <!-- Buttercream & Sage Blossom -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">Buttercream &amp; Sage Blossom</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#14532D', '#4ADE80', '#FACC15', '#FEF08A', '#FEFCE8'], 'Buttercream Sage')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #14532D;" onclick="copyDirectHex('#14532D', this)"><span class="vcgCardSliceHex">#14532D</span></div>
                    <div class="vcgCardSlice" style="background: #4ADE80;" onclick="copyDirectHex('#4ADE80', this)"><span class="vcgCardSliceHex">#4ADE80</span></div>
                    <div class="vcgCardSlice" style="background: #FACC15;" onclick="copyDirectHex('#FACC15', this)"><span class="vcgCardSliceHex">#FACC15</span></div>
                    <div class="vcgCardSlice" style="background: #FEF08A;" onclick="copyDirectHex('#FEF08A', this)"><span class="vcgCardSliceHex">#FEF08A</span></div>
                    <div class="vcgCardSlice" style="background: #FEFCE8;" onclick="copyDirectHex('#FEFCE8', this)"><span class="vcgCardSliceHex">#FEFCE8</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#14532D', this)">#14532D</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#4ADE80', this)">#4ADE80</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#FACC15', this)">#FACC15</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#FEF08A', this)">#FEF08A</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#FEFCE8', this)">#FEFCE8</button>
                </div>
            </div>

            <!-- Muted Peach & Lilac Sunset -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">Muted Peach &amp; Lilac Sunset</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#4C1D95', '#A855F7', '#FB923C', '#FED7AA', '#FAF5FF'], 'Peach Lilac')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #4C1D95;" onclick="copyDirectHex('#4C1D95', this)"><span class="vcgCardSliceHex">#4C1D95</span></div>
                    <div class="vcgCardSlice" style="background: #A855F7;" onclick="copyDirectHex('#A855F7', this)"><span class="vcgCardSliceHex">#A855F7</span></div>
                    <div class="vcgCardSlice" style="background: #FB923C;" onclick="copyDirectHex('#FB923C', this)"><span class="vcgCardSliceHex">#FB923C</span></div>
                    <div class="vcgCardSlice" style="background: #FED7AA;" onclick="copyDirectHex('#FED7AA', this)"><span class="vcgCardSliceHex">#FED7AA</span></div>
                    <div class="vcgCardSlice" style="background: #FAF5FF;" onclick="copyDirectHex('#FAF5FF', this)"><span class="vcgCardSliceHex">#FAF5FF</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#4C1D95', this)">#4C1D95</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#A855F7', this)">#A855F7</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#FB923C', this)">#FB923C</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#FED7AA', this)">#FED7AA</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#FAF5FF', this)">#FAF5FF</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 3: Neon & Cyberpunk Color Palettes -->
    <div class="vcgThemedSection" id="section-neon">
        <h2 class="vcgThemeH2"><i class="fas fa-bolt text-cyan-500"></i> Neon &amp; Cyberpunk Color Palettes</h2>
        <p class="vcgThemeIntro">
            Neon and cyberpunk color schemes pair hyper-saturated fluorescent accents (100% chroma) with pitch-black obsidian backgrounds. Perfect for web3 applications, gaming interfaces, developer tools, esports branding, and futuristic OLED dark modes, these palettes command maximum attention and high contrast.
        </p>

        <div class="vcgPaletteCardsGrid">
            <!-- Cyberpunk Cyan & Magenta -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">Cyberpunk Cyan &amp; Hot Magenta</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#050505', '#0D0221', '#7000FF', '#FF007F', '#00F0FF'], 'Cyberpunk')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #050505;" onclick="copyDirectHex('#050505', this)"><span class="vcgCardSliceHex">#050505</span></div>
                    <div class="vcgCardSlice" style="background: #0D0221;" onclick="copyDirectHex('#0D0221', this)"><span class="vcgCardSliceHex">#0D0221</span></div>
                    <div class="vcgCardSlice" style="background: #7000FF;" onclick="copyDirectHex('#7000FF', this)"><span class="vcgCardSliceHex">#7000FF</span></div>
                    <div class="vcgCardSlice" style="background: #FF007F;" onclick="copyDirectHex('#FF007F', this)"><span class="vcgCardSliceHex">#FF007F</span></div>
                    <div class="vcgCardSlice" style="background: #00F0FF;" onclick="copyDirectHex('#00F0FF', this)"><span class="vcgCardSliceHex">#00F0FF</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#050505', this)">#050505</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#0D0221', this)">#0D0221</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#7000FF', this)">#7000FF</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#FF007F', this)">#FF007F</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#00F0FF', this)">#00F0FF</button>
                </div>
            </div>

            <!-- Acid Lime & Obsidian Matrix -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">Acid Lime &amp; Obsidian Matrix</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#000000', '#051A10', '#0A2F1D', '#00FF66', '#39FF14'], 'Acid Matrix')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #000000;" onclick="copyDirectHex('#000000', this)"><span class="vcgCardSliceHex">#000000</span></div>
                    <div class="vcgCardSlice" style="background: #051A10;" onclick="copyDirectHex('#051A10', this)"><span class="vcgCardSliceHex">#051A10</span></div>
                    <div class="vcgCardSlice" style="background: #0A2F1D;" onclick="copyDirectHex('#0A2F1D', this)"><span class="vcgCardSliceHex">#0A2F1D</span></div>
                    <div class="vcgCardSlice" style="background: #00FF66;" onclick="copyDirectHex('#00FF66', this)"><span class="vcgCardSliceHex">#00FF66</span></div>
                    <div class="vcgCardSlice" style="background: #39FF14;" onclick="copyDirectHex('#39FF14', this)"><span class="vcgCardSliceHex">#39FF14</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#000000', this)">#000000</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#051A10', this)">#051A10</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#0A2F1D', this)">#0A2F1D</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#00FF66', this)">#00FF66</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#39FF14', this)">#39FF14</button>
                </div>
            </div>

            <!-- Electric Violet & Laser Yellow -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">Electric Violet &amp; Laser Yellow</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#080010', '#190033', '#5B00FF', '#9D00FF', '#FFE600'], 'Laser Yellow')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #080010;" onclick="copyDirectHex('#080010', this)"><span class="vcgCardSliceHex">#080010</span></div>
                    <div class="vcgCardSlice" style="background: #190033;" onclick="copyDirectHex('#190033', this)"><span class="vcgCardSliceHex">#190033</span></div>
                    <div class="vcgCardSlice" style="background: #5B00FF;" onclick="copyDirectHex('#5B00FF', this)"><span class="vcgCardSliceHex">#5B00FF</span></div>
                    <div class="vcgCardSlice" style="background: #9D00FF;" onclick="copyDirectHex('#9D00FF', this)"><span class="vcgCardSliceHex">#9D00FF</span></div>
                    <div class="vcgCardSlice" style="background: #FFE600;" onclick="copyDirectHex('#FFE600', this)"><span class="vcgCardSliceHex">#FFE600</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#080010', this)">#080010</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#190033', this)">#190033</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#5B00FF', this)">#5B00FF</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#9D00FF', this)">#9D00FF</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#FFE600', this)">#FFE600</button>
                </div>
            </div>

            <!-- Tokyo Night Neon Glow -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">Tokyo Night Neon Sunset</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#110022', '#330066', '#FF0055', '#FF5500', '#FFAA00'], 'Tokyo Sunset')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #110022;" onclick="copyDirectHex('#110022', this)"><span class="vcgCardSliceHex">#110022</span></div>
                    <div class="vcgCardSlice" style="background: #330066;" onclick="copyDirectHex('#330066', this)"><span class="vcgCardSliceHex">#330066</span></div>
                    <div class="vcgCardSlice" style="background: #FF0055;" onclick="copyDirectHex('#FF0055', this)"><span class="vcgCardSliceHex">#FF0055</span></div>
                    <div class="vcgCardSlice" style="background: #FF5500;" onclick="copyDirectHex('#FF5500', this)"><span class="vcgCardSliceHex">#FF5500</span></div>
                    <div class="vcgCardSlice" style="background: #FFAA00;" onclick="copyDirectHex('#FFAA00', this)"><span class="vcgCardSliceHex">#FFAA00</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#110022', this)">#110022</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#330066', this)">#330066</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#FF0055', this)">#FF0055</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#FF5500', this)">#FF5500</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#FFAA00', this)">#FFAA00</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 4: Earthy & Nature-Inspired Color Palettes -->
    <div class="vcgThemedSection" id="section-earthy">
        <h2 class="vcgThemeH2"><i class="fas fa-tree text-emerald-700"></i> Earthy &amp; Nature-Inspired Color Palettes</h2>
        <p class="vcgThemeIntro">
            Earthy color palettes are grounded in biophilic design principles, mirroring natural stone, evergreen forests, terracotta clays, and desert flora. These grounded pigments create an immediate sense of organic reliability, sustainability, and authentic luxury for eco-conscious consumer products and modern architectural branding.
        </p>

        <div class="vcgPaletteCardsGrid">
            <!-- Deep Forest & Moss -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">Deep Forest &amp; Moss Canopy</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#1B4332', '#2D6A4F', '#52B788', '#74C69D', '#D8F3DC'], 'Deep Forest')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #1B4332;" onclick="copyDirectHex('#1B4332', this)"><span class="vcgCardSliceHex">#1B4332</span></div>
                    <div class="vcgCardSlice" style="background: #2D6A4F;" onclick="copyDirectHex('#2D6A4F', this)"><span class="vcgCardSliceHex">#2D6A4F</span></div>
                    <div class="vcgCardSlice" style="background: #52B788;" onclick="copyDirectHex('#52B788', this)"><span class="vcgCardSliceHex">#52B788</span></div>
                    <div class="vcgCardSlice" style="background: #74C69D;" onclick="copyDirectHex('#74C69D', this)"><span class="vcgCardSliceHex">#74C69D</span></div>
                    <div class="vcgCardSlice" style="background: #D8F3DC;" onclick="copyDirectHex('#D8F3DC', this)"><span class="vcgCardSliceHex">#D8F3DC</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#1B4332', this)">#1B4332</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#2D6A4F', this)">#2D6A4F</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#52B788', this)">#52B788</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#74C69D', this)">#74C69D</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#D8F3DC', this)">#D8F3DC</button>
                </div>
            </div>

            <!-- Terracotta & Desert Sand -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">Terracotta &amp; Desert Sand</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#7F2914', '#C05621', '#DD6B20', '#FBD38D', '#FFFAF0'], 'Terracotta Sand')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #7F2914;" onclick="copyDirectHex('#7F2914', this)"><span class="vcgCardSliceHex">#7F2914</span></div>
                    <div class="vcgCardSlice" style="background: #C05621;" onclick="copyDirectHex('#C05621', this)"><span class="vcgCardSliceHex">#C05621</span></div>
                    <div class="vcgCardSlice" style="background: #DD6B20;" onclick="copyDirectHex('#DD6B20', this)"><span class="vcgCardSliceHex">#DD6B20</span></div>
                    <div class="vcgCardSlice" style="background: #FBD38D;" onclick="copyDirectHex('#FBD38D', this)"><span class="vcgCardSliceHex">#FBD38D</span></div>
                    <div class="vcgCardSlice" style="background: #FFFAF0;" onclick="copyDirectHex('#FFFAF0', this)"><span class="vcgCardSliceHex">#FFFAF0</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#7F2914', this)">#7F2914</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#C05621', this)">#C05621</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#DD6B20', this)">#DD6B20</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#FBD38D', this)">#FBD38D</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#FFFAF0', this)">#FFFAF0</button>
                </div>
            </div>

            <!-- Coastal Driftwood & Slate -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">Coastal Driftwood &amp; Slate</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#1E293B', '#334155', '#64748B', '#94A3B8', '#F1F5F9'], 'Coastal Slate')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #1E293B;" onclick="copyDirectHex('#1E293B', this)"><span class="vcgCardSliceHex">#1E293B</span></div>
                    <div class="vcgCardSlice" style="background: #334155;" onclick="copyDirectHex('#334155', this)"><span class="vcgCardSliceHex">#334155</span></div>
                    <div class="vcgCardSlice" style="background: #64748B;" onclick="copyDirectHex('#64748B', this)"><span class="vcgCardSliceHex">#64748B</span></div>
                    <div class="vcgCardSlice" style="background: #94A3B8;" onclick="copyDirectHex('#94A3B8', this)"><span class="vcgCardSliceHex">#94A3B8</span></div>
                    <div class="vcgCardSlice" style="background: #F1F5F9;" onclick="copyDirectHex('#F1F5F9', this)"><span class="vcgCardSliceHex">#F1F5F9</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#1E293B', this)">#1E293B</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#334155', this)">#334155</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#64748B', this)">#64748B</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#94A3B8', this)">#94A3B8</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#F1F5F9', this)">#F1F5F9</button>
                </div>
            </div>

            <!-- Warm Autumn Ochre -->
            <div class="vcgCardBox">
                <div class="vcgCardHeader">
                    <div class="vcgCardTitle">Warm Autumn Ochre &amp; Burnt Umber</div>
                    <button type="button" class="vcgApplyBtn" onclick="loadCustomPalette(['#582F0E', '#7F4F24', '#936639', '#A68A56', '#EDE0D4'], 'Autumn Ochre')">Apply &rarr;</button>
                </div>
                <div class="vcgCardStrip">
                    <div class="vcgCardSlice" style="background: #582F0E;" onclick="copyDirectHex('#582F0E', this)"><span class="vcgCardSliceHex">#582F0E</span></div>
                    <div class="vcgCardSlice" style="background: #7F4F24;" onclick="copyDirectHex('#7F4F24', this)"><span class="vcgCardSliceHex">#7F4F24</span></div>
                    <div class="vcgCardSlice" style="background: #936639;" onclick="copyDirectHex('#936639', this)"><span class="vcgCardSliceHex">#936639</span></div>
                    <div class="vcgCardSlice" style="background: #A68A56;" onclick="copyDirectHex('#A68A56', this)"><span class="vcgCardSliceHex">#A68A56</span></div>
                    <div class="vcgCardSlice" style="background: #EDE0D4;" onclick="copyDirectHex('#EDE0D4', this)"><span class="vcgCardSliceHex">#EDE0D4</span></div>
                </div>
                <div class="vcgHexButtons">
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#582F0E', this)">#582F0E</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#7F4F24', this)">#7F4F24</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#936639', this)">#936639</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#A68A56', this)">#A68A56</button>
                    <button class="vcgHexMiniBtn" onclick="copyDirectHex('#EDE0D4', this)">#EDE0D4</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Color Theory & Implementation Guide -->
    <div class="vcgTheoryBox">
        <h3 class="vcgTheoryTitle"><i class="fas fa-book-open text-amber-700"></i> Color Harmony &amp; Palette Composition Guide</h3>
        <p class="vcgTheoryText">
            Building a compelling aesthetic scheme requires more than picking pleasing colors in isolation; it requires disciplined functional roles:
        </p>
        <ul style="margin: 0 0 16px; padding-left: 20px; font-size: 14px; color: #475569; line-height: 1.7;">
            <li><strong>The 60-30-10 Rule:</strong> Dedicate 60% of your interface to your neutral base or background tint, 30% to secondary surface elements and typography, and 10% to your high-contrast accent pop.</li>
            <li><strong>WCAG Contrast Verification:</strong> Ensure body text maintains at least a 4.5:1 contrast ratio (AA) against its background, while large headings achieve at least 3.0:1.</li>
            <li><strong>Desaturation in Vintage Schemes:</strong> Vintage tones gain authenticity by lowering digital pure chroma down to 35%–60% while slightly warming the hue angle (+5° toward yellow/orange).</li>
        </ul>
    </div>

    <!-- 5-Question FAQ Section -->
    <h2 class="vcgSectionH2"><i class="fas fa-circle-question text-amber-600"></i> Frequently Asked Questions</h2>
    <div class="vcgAccordion">
        <div class="vcgAccordionItem open">
            <div class="vcgAccordionHeader" onclick="toggleFaq(this)">
                <span>How do I generate an authentic vintage or retro color palette?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="vcgAccordionBody">
                Authentic vintage palettes rely on desaturated warm undertones, sepia biases, and mid-century ink pigment formulas. To generate one, select historical presets like 1970s Retro Earth, 1950s Mid-Century Modern, or 1920s Art Deco, or click "Generate Harmonious Palette" to let the algorithm combine muted primaries with rich earthy bases.
            </div>
        </div>

        <div class="vcgAccordionItem">
            <div class="vcgAccordionHeader" onclick="toggleFaq(this)">
                <span>What is the difference between vintage, pastel, neon, and earthy color palettes?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="vcgAccordionBody">
                Vintage palettes feature muted saturation (40-65%) with warm yellow/brown undertones reminiscent of aged paper and film. Pastel palettes have high lightness (&gt;80%) with soft low-to-medium saturation. Neon palettes utilize maximum sRGB saturation and high luminescence against dark backdrops. Earthy palettes use mineral and botanical hues like terracotta, sage, and ochre.
            </div>
        </div>

        <div class="vcgAccordionItem">
            <div class="vcgAccordionHeader" onclick="toggleFaq(this)">
                <span>How do I export and use these color palettes in CSS or Tailwind CSS?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="vcgAccordionBody">
                Click "CSS Variables" to copy clean <code>:root</code> custom properties (e.g., <code>--color-vintage-1: #D97706;</code>) directly into your stylesheet, or click "Tailwind Config" to copy a ready-to-paste theme extension block for your <code>tailwind.config.js</code> file.
            </div>
        </div>

        <div class="vcgAccordionItem">
            <div class="vcgAccordionHeader" onclick="toggleFaq(this)">
                <span>What is the 60-30-10 rule for color distribution?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="vcgAccordionBody">
                The 60-30-10 rule is a timeless interior and web design guideline: 60% of your canvas should be a dominant background or neutral base, 30% a secondary structure or surface color, and 10% a vibrant accent hue reserved for buttons, callouts, and key interaction points.
            </div>
        </div>

        <div class="vcgAccordionItem">
            <div class="vcgAccordionHeader" onclick="toggleFaq(this)">
                <span>Can I use these generated color palettes in commercial projects and branding?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="vcgAccordionBody">
                Yes, 100%. All palettes generated on Free Online Convert are free for personal, editorial, and commercial applications including website design, branding packages, mobile apps, social media graphics, and print media without attribution requirements.
            </div>
        </div>
    </div>

    <!-- Related Color Tools Module -->
    <div class="vcgRelatedBox">
        <h4 style="margin: 0 0 12px; font-size: 15px; font-weight: 800; color: #0f172a;">
            <i class="fas fa-palette text-purple-600"></i> Explore Related Free Color &amp; Design Tools
        </h4>
        <p style="margin: 0 0 14px; font-size: 13.5px; color: #64748b; line-height: 1.6;">
            Convert individual hex codes, create subtle pastel accents, or generate high-contrast cyber themes with our companion utilities:
        </p>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="/color-code-finder" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #0284c7; text-decoration: none; transition: all 0.15s;">
                <i class="fas fa-magnifying-glass text-blue-500"></i> Color Code Finder &rarr;
            </a>
            <a href="/pastel-color-generator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                <i class="fas fa-wand-magic-sparkles text-pink-500"></i> Pastel Color Generator
            </a>
            <a href="/neon-color-generator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                <i class="fas fa-bolt text-cyan-500"></i> Neon Color Generator
            </a>
            <a href="/gradient-generator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                <i class="fas fa-brush text-purple-500"></i> CSS Gradient Generator
            </a>
            <a href="/colors" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                <i class="fas fa-swatchbook text-indigo-600"></i> All 40+ Color Tools
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const eraSelect = document.getElementById('vcgEraSelect');
    const genBtn = document.getElementById('vcgGenBtn');
    const randBtn = document.getElementById('vcgRandBtn');
    const paletteGrid = document.getElementById('vcgPaletteGrid');
    const pillButtons = document.querySelectorAll('.vcgPill');

    const mockupCard = document.getElementById('vcgMockupCard');
    const mockupBadge = document.getElementById('vcgMockupBadge');
    const mockupBtn = document.getElementById('vcgMockupBtn');
    const mockupHeading = document.getElementById('vcgMockupHeading');
    const mockupText = document.getElementById('vcgMockupText');

    const copyAllBtn = document.getElementById('vcgCopyAll');
    const copyCssBtn = document.getElementById('vcgCopyCss');
    const copyTailwindBtn = document.getElementById('vcgCopyTailwind');

    let currentColors = [];
    let lockedSlots = [false, false, false, false, false];

    const presetsConfig = {
        '1970s': { hues: [25, 45, 80, 15, 35], sat: [35, 65], baseLight: [18, 40, 50, 60, 92] },
        '1950s': { hues: [185, 150, 35, 345, 60], sat: [45, 75], baseLight: [20, 35, 55, 65, 94] },
        'artdeco': { hues: [210, 160, 40, 48, 55], sat: [40, 80], baseLight: [12, 25, 45, 60, 93] },
        'kodachrome': { hues: [20, 35, 195, 355, 45], sat: [50, 75], baseLight: [14, 38, 52, 60, 95] },
        'victorian': { hues: [350, 5, 25, 100, 280], sat: [30, 60], baseLight: [15, 30, 42, 55, 96] },
        '1980s': { hues: [260, 290, 330, 185, 45], sat: [60, 90], baseLight: [16, 32, 54, 65, 94] },
        'grunge': { hues: [25, 90, 340, 210, 35], sat: [25, 50], baseLight: [14, 26, 40, 48, 88] },

        'pastel-lavender': { hues: [240, 230, 160, 150, 140], sat: [40, 70], baseLight: [22, 65, 82, 86, 96] },
        'pastel-sakura': { hues: [335, 320, 195, 200, 345], sat: [50, 80], baseLight: [24, 70, 80, 88, 97] },
        'pastel-buttercream': { hues: [145, 130, 50, 55, 60], sat: [45, 75], baseLight: [22, 60, 78, 88, 96] },
        'pastel-peach': { hues: [270, 280, 25, 35, 285], sat: [45, 75], baseLight: [24, 62, 75, 86, 97] },

        'neon-cyberpunk': { hues: [0, 260, 270, 330, 185], sat: [85, 100], baseLight: [4, 10, 45, 55, 50] },
        'neon-matrix': { hues: [0, 150, 155, 140, 110], sat: [85, 100], baseLight: [2, 8, 16, 50, 54] },
        'neon-violet': { hues: [280, 275, 260, 270, 55], sat: [85, 100], baseLight: [3, 10, 45, 55, 50] },
        'neon-tokyo': { hues: [280, 270, 340, 20, 40], sat: [85, 100], baseLight: [6, 20, 50, 50, 50] },

        'earthy-forest': { hues: [155, 150, 145, 140, 135], sat: [35, 60], baseLight: [16, 28, 48, 64, 90] },
        'earthy-terracotta': { hues: [12, 22, 28, 38, 42], sat: [45, 75], baseLight: [22, 38, 52, 75, 96] },
        'earthy-driftwood': { hues: [220, 215, 210, 205, 200], sat: [15, 35], baseLight: [18, 30, 45, 65, 95] },
        'earthy-ochre': { hues: [28, 32, 36, 40, 35], sat: [40, 65], baseLight: [18, 32, 45, 62, 92] }
    };

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x + x).join('');
        if (clean.length !== 6) return { r: 0, g: 0, b: 0 };
        return {
            r: parseInt(clean.substring(0, 2), 16),
            g: parseInt(clean.substring(2, 4), 16),
            b: parseInt(clean.substring(4, 6), 16)
        };
    }

    function hslToRgb(h, s, l) {
        h = ((h % 360) + 360) % 360;
        h /= 360; s /= 100; l /= 100;
        let r, g, b;
        if (s === 0) {
            r = g = b = l;
        } else {
            const hue2rgb = (p, q, t) => {
                if (t < 0) t += 1;
                if (t > 1) t -= 1;
                if (t < 1/6) return p + (q - p) * 6 * t;
                if (t < 1/2) return q;
                if (t < 2/3) return p + (q - p) * (2/3 - t) * 6;
                return p;
            };
            const q = l < 0.5 ? l * (1 + s) : l + s - l * s;
            const p = 2 * l - q;
            r = hue2rgb(p, q, h + 1/3);
            g = hue2rgb(p, q, h);
            b = hue2rgb(p, q, h - 1/3);
        }
        return {
            r: Math.round(r * 255),
            g: Math.round(g * 255),
            b: Math.round(b * 255)
        };
    }

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
    }

    function rgbToHsl(r, g, b) {
        r /= 255; g /= 255; b /= 255;
        const max = Math.max(r, g, b), min = Math.min(r, g, b);
        let h, s, l = (max + min) / 2;
        if (max === min) {
            h = s = 0;
        } else {
            const d = max - min;
            s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
            switch (max) {
                case r: h = (g - b) / d + (g < b ? 6 : 0); break;
                case g: h = (b - r) / d + 2; break;
                case b: h = (r - g) / d + 4; break;
            }
            h /= 6;
        }
        return { h: Math.round(h * 360), s: Math.round(s * 100), l: Math.round(l * 100) };
    }

    function generatePalette() {
        const era = eraSelect.value;
        const cfg = presetsConfig[era] || presetsConfig['1970s'];
        const roleLabels = ['Deep Tone', 'Core Mid', 'Pop Accent', 'Highlight', 'Base Tint'];

        cfg.hues.forEach((baseH, i) => {
            if (lockedSlots[i] && currentColors[i]) return;

            const jitterH = (baseH + Math.floor(Math.random() * 12 - 6) + 360) % 360;
            const s = Math.floor(Math.random() * (cfg.sat[1] - cfg.sat[0])) + cfg.sat[0];
            const l = Math.max(2, Math.min(98, cfg.baseLight[i] + Math.floor(Math.random() * 6 - 3)));

            const rgb = hslToRgb(jitterH, s, l);
            const hex = rgbToHex(rgb.r, rgb.g, rgb.b);

            currentColors[i] = {
                label: roleLabels[i],
                hex: hex,
                rgb: rgb,
                hsl: { h: jitterH, s, l }
            };
        });

        renderPaletteView();
    }

    function renderPaletteView() {
        paletteGrid.innerHTML = currentColors.map((item, idx) => {
            const yiq = ((item.rgb.r * 299) + (item.rgb.g * 587) + (item.rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';
            const badgeBg = yiq >= 128 ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.22)';
            const isLocked = lockedSlots[idx];

            return `
                <div class="vcgColumn" style="background: ${item.hex}; color: ${textColor};" onclick="copyCardDirect('${item.hex}', this)">
                    <div class="vcgColumnTop">
                        <span class="vcgTag" style="background: ${badgeBg};">${item.label}</span>
                        <button type="button" class="vcgLockBtn ${isLocked ? 'locked' : ''}" style="color: ${textColor};" onclick="event.stopPropagation(); toggleLock(${idx});" title="${isLocked ? 'Unlock color' : 'Lock color'}">
                            <i class="fas ${isLocked ? 'fa-lock' : 'fa-lock-open'}"></i>
                        </button>
                    </div>
                    <div>
                        <div class="vcgHex">${item.hex}</div>
                        <div class="vcgRgbHsl">rgb(${item.rgb.r}, ${item.rgb.g}, ${item.rgb.b})</div>
                        <div class="vcgRgbHsl">hsl(${item.hsl.h}°, ${item.hsl.s}%, ${item.hsl.l}%)</div>
                    </div>
                </div>
            `;
        }).join('');

        // Update UI Mockup Card
        const c1 = currentColors[0].hex, rgb1 = hexToRgb(c1);
        const c2 = currentColors[1].hex, rgb2 = hexToRgb(c2);
        const c3 = currentColors[2].hex, rgb3 = hexToRgb(c3);
        const c5 = currentColors[4].hex, rgb5 = hexToRgb(c5);

        const yiq1 = ((rgb1.r * 299) + (rgb1.g * 587) + (rgb1.b * 114)) / 1000;
        const yiq2 = ((rgb2.r * 299) + (rgb2.g * 587) + (rgb2.b * 114)) / 1000;
        const yiq3 = ((rgb3.r * 299) + (rgb3.g * 587) + (rgb3.b * 114)) / 1000;

        mockupCard.style.background = c1;
        mockupCard.style.color = yiq1 >= 128 ? '#0f172a' : '#ffffff';

        mockupBadge.style.background = c2;
        mockupBadge.style.color = yiq2 >= 128 ? '#0f172a' : '#ffffff';

        mockupBtn.style.background = c3;
        mockupBtn.style.color = yiq3 >= 128 ? '#0f172a' : '#ffffff';
    }

    window.toggleLock = function(idx) {
        lockedSlots[idx] = !lockedSlots[idx];
        renderPaletteView();
    };

    window.copyCardDirect = function(hex, el) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = el.querySelector('.vcgHex');
            if (hexEl) {
                const orig = hexEl.textContent;
                hexEl.textContent = 'COPIED!';
                setTimeout(() => { hexEl.textContent = orig; }, 1000);
            }
        });
    };

    window.copyDirectHex = function(hex, el) {
        navigator.clipboard.writeText(hex).then(() => {
            const orig = el.textContent;
            el.textContent = 'COPIED!';
            setTimeout(() => { el.textContent = orig; }, 1000);
        });
    };

    window.loadCustomPalette = function(hexArr, name) {
        const roleLabels = ['Deep Tone', 'Core Mid', 'Pop Accent', 'Highlight', 'Base Tint'];
        lockedSlots = [false, false, false, false, false];
        currentColors = hexArr.map((hex, i) => {
            const rgb = hexToRgb(hex);
            const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);
            return {
                label: roleLabels[i],
                hex: hex,
                rgb: rgb,
                hsl: hsl
            };
        });
        renderPaletteView();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    window.toggleFaq = function(header) {
        const item = header.parentElement;
        item.classList.toggle('open');
    };

    pillButtons.forEach(pill => {
        pill.addEventListener('click', function() {
            pillButtons.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            const filter = this.getAttribute('data-filter');

            const optgroups = eraSelect.querySelectorAll('optgroup');
            optgroups.forEach(og => {
                const group = og.getAttribute('data-group');
                if (filter === 'all' || group === filter) {
                    og.style.display = '';
                    og.disabled = false;
                } else {
                    og.style.display = 'none';
                    og.disabled = true;
                }
            });

            // If current selected option is hidden, select first visible
            const selectedOpt = eraSelect.options[eraSelect.selectedIndex];
            if (selectedOpt && selectedOpt.disabled) {
                for (let i = 0; i < eraSelect.options.length; i++) {
                    if (!eraSelect.options[i].disabled) {
                        eraSelect.selectedIndex = i;
                        break;
                    }
                }
            }
            generatePalette();
        });
    });

    copyAllBtn.addEventListener('click', function() {
        const str = currentColors.map(p => p.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        let str = ":root {\n";
        currentColors.forEach((p, i) => {
            str += `  --color-palette-${i + 1}: ${p.hex};\n`;
        });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied CSS!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        let str = "colors: {\n  palette: {\n";
        currentColors.forEach((p, i) => {
            str += `    '${i + 1}': '${p.hex}',\n`;
        });
        str += "  }\n}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyTailwindBtn.innerHTML;
            copyTailwindBtn.innerHTML = '<i class="fas fa-check"></i> Copied Tailwind!';
            setTimeout(() => { copyTailwindBtn.innerHTML = orig; }, 1500);
        });
    });

    randBtn.addEventListener('click', function() {
        const enabledOptions = Array.from(eraSelect.options).filter(o => !o.disabled);
        if (enabledOptions.length > 0) {
            const randOpt = enabledOptions[Math.floor(Math.random() * enabledOptions.length)];
            eraSelect.value = randOpt.value;
        }
        generatePalette();
    });

    genBtn.addEventListener('click', generatePalette);
    eraSelect.addEventListener('change', generatePalette);

    generatePalette();
});
</script>
@endsection
