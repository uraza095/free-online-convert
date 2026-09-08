@extends('layouts.app', [
    'title' => ($pageTitle ?? 'Explore AI Image Style Prompts - Free Online Convert'),
    'description' => 'Explore creative AI image style prompts, categories, and visual generators to create stunning artwork and digital graphics.',
    'canonical' => url('/image-style-prompt'),
    'platforms' => $platforms
])

@push('head')
    <link rel="stylesheet" href="{{ asset('css/platform.css') }}?v=1.2">
@endpush

@section('content')
<div class="img-hub-wrap">
    <!-- Hero Section -->
    <div class="img-hero-card">
        <i class="fas fa-wand-magic-sparkles img-hero-watermark"></i>

        <div style="position: relative; z-index: 2;">
            <div class="img-hero-badge">
                <i class="fas fa-palette"></i>
                <span>Visual Prompt Library</span>
            </div>

            <h1 class="img-hero-title">{{ $pageHeading ?? 'Image Style Prompts' }}</h1>
            <p class="img-hero-desc">
                Explore curated AI image style prompts, presets, and transformations. Create photorealistic, anime, cyberpunk, and artistic renders with one click.
            </p>

            <div class="img-search-box">
                <i class="fas fa-search"></i>
                <input 
                    type="text" 
                    id="imageStyleSearch" 
                    placeholder="Search image styles (e.g. Cyberpunk, Watercolor, 3D Render)..." 
                    class="img-search-input"
                />
            </div>

            <div class="img-stats-row">
                <div>
                    <i class="fas fa-images" style="color: #818cf8;"></i>
                    <span><strong style="color: #fff;">{{ count($imageTools ?? []) }}</strong> Style Presets</span>
                </div>
                <div>
                    <i class="fas fa-sparkles" style="color: #fbbf24;"></i>
                    <span>Optimized for Midjourney & DALL-E</span>
                </div>
                <div>
                    <i class="fas fa-bolt" style="color: #34d399;"></i>
                    <span>1-Click Prompt Copy</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Navigation Pills -->
    <div class="cat-nav-bar">
        <span class="cat-nav-label">Categories:</span>
        <a href="/" class="cat-nav-pill">All Tools</a>
        @foreach($platforms as $p)
            @php $isCurrent = ($p['key'] ?? '') === 'images'; @endphp
            <a href="/{{ $p['key'] }}" class="cat-nav-pill {{ $isCurrent ? 'active' : '' }}">
                {{ $p['label'] }}
            </a>
        @endforeach
    </div>

    <!-- Styles Grid -->
    @if (!empty($imageTools))
        <div class="img-grid" id="imageToolsGrid">
            @foreach ($imageTools as $tool)
                <a
                    href="/{{ $tool['slug'] }}"
                    class="img-tool-card"
                    data-search="{{ strtolower(($tool['label'] ?? '').' '.($tool['slug'] ?? '')) }}"
                >
                    <div class="img-thumb-wrap">
                        @if (!empty($tool['feature_image_url']))
                            <img 
                                src="{{ $tool['feature_image_url'] }}" 
                                alt="{{ $tool['label'] }}" 
                                loading="lazy"
                            />
                        @else
                            <div style="width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; background: linear-gradient(135deg, #eef2ff, #f5f3ff); color: #6366f1;">
                                <i class="fas fa-wand-magic-sparkles" style="font-size: 28px; margin-bottom: 6px;"></i>
                                <span style="font-size: 11px; font-weight: 600; color: #64748b;">AI Visual Style</span>
                            </div>
                        @endif
                        <span class="img-badge">Prompt</span>
                    </div>

                    <div class="img-card-body">
                        <h2 class="img-card-title">{{ $tool['label'] }}</h2>
                        <p class="img-card-desc">{{ $tool['description'] ?? 'Generate unique AI images with this style prompt.' }}</p>

                        <div class="img-card-footer">
                            <span>Use Style Prompt</span>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div style="padding: 48px; text-align: center; background: #f8fafc; border-radius: 18px; border: 1px dashed #cbd5e1; color: #64748b;">
            <i class="fas fa-palette" style="font-size: 32px; color: #818cf8; margin-bottom: 10px; display: block;"></i>
            <h3 style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 0 0 4px 0;">No image styles available yet</h3>
            <p style="font-size: 13px; margin: 0;">Please check back soon for new AI prompt styles.</p>
        </div>
    @endif

    <!-- Comprehensive AI Image Style Guide & Prompt Architecture Section -->
    <div style="margin-top: 40px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 32px 36px; box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.03);">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid #f1f5f9;">
            <div style="width: 42px; height: 42px; border-radius: 12px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fas fa-wand-magic-sparkles"></i>
            </div>
            <div>
                <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; margin: 0; font-family: 'Outfit', sans-serif;">Complete Guide to AI Image Style Prompts &amp; Generative Art</h2>
                <p style="font-size: 13.5px; color: #64748b; margin: 3px 0 0 0;">How to master visual styles, lighting modifiers, camera angles, and rendering engines across Midjourney, DALL-E 3, and Stable Diffusion.</p>
            </div>
        </div>

        <div style="color: #334155; font-size: 14.5px; line-height: 1.8;">
            <p>
                Artificial intelligence image generators rely heavily on descriptive style modifiers, medium descriptors, lighting setups, and camera composition cues to convert text into coherent digital masterpieces. Whether you are generating high-concept fantasy artwork, photorealistic architectural photography, retro pixel sprites, or cyberpunk character portraits, choosing the appropriate style prompt provides consistent aesthetic direction across your generative projects.
            </p>

            <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 24px 0 10px; font-family: 'Outfit', sans-serif;">
                Anatomy of a High-Performance AI Image Prompt
            </h3>
            <p>
                Professional digital artists and prompt engineers structure text prompts into distinct modular components. Combining these elements systematically ensures predictable, high-fidelity results across leading models including Midjourney v6, Stable Diffusion XL (SDXL), and OpenAI DALL-E 3:
            </p>
            <ul style="padding-left: 20px; margin-bottom: 16px;">
                <li><strong>Subject Matter:</strong> The primary focal entity or scene (e.g., <em>an ancient cybernetic samurai warrior</em>).</li>
                <li><strong>Artistic Style &amp; Medium:</strong> The aesthetic framework (e.g., <em>watercolor illustration, isometric 3D render, ukiyo-e woodblock print, oil on canvas</em>).</li>
                <li><strong>Lighting &amp; Atmosphere:</strong> Dynamic light conditions that establish tone (e.g., <em>golden hour rim lighting, volumetric fog, neon backlighting, chiaroscuro</em>).</li>
                <li><strong>Color Palette:</strong> Cohesive chromatic schemes (e.g., <em>monochromatic slate and teal, pastel hues, vibrant synthwave neon</em>).</li>
                <li><strong>Camera &amp; Lens Specifications:</strong> Perspective cues for photorealism (e.g., <em>85mm portrait lens, f/1.8 aperture, cinematic wide shot, macro photography</em>).</li>
                <li><strong>Rendering &amp; Engine Modifiers:</strong> Detail refinement parameters (e.g., <em>Unreal Engine 5 render, Octane Render, 8k resolution, ray tracing</em>).</li>
            </ul>

            <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 24px 0 10px; font-family: 'Outfit', sans-serif;">
                Popular AI Visual Art Categories
            </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin: 18px 0 24px;">
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px;">
                    <h4 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;"><i class="fas fa-camera text-blue-600" style="margin-right: 6px;"></i> Photorealism &amp; Editorial</h4>
                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 1.5;">Simulates real-world photography with natural skin textures, candid expressions, authentic depth of field, and natural ambient light.</p>
                </div>
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px;">
                    <h4 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;"><i class="fas fa-brush text-purple-600" style="margin-right: 6px;"></i> Traditional Art &amp; Painterly</h4>
                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 1.5;">Recreates tactile textures of physical media, including wet-on-wet watercolor washes, thick impasto oil strokes, gouache, and charcoal sketches.</p>
                </div>
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px;">
                    <h4 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;"><i class="fas fa-cube text-emerald-600" style="margin-right: 6px;"></i> 3D Render &amp; Digital CGI</h4>
                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 1.5;">Smooth isometric modeling, claymation characters, Blender cycles lighting, sub-surface scattering, and product design prototypes.</p>
                </div>
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px;">
                    <h4 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;"><i class="fas fa-film text-amber-500" style="margin-right: 6px;"></i> Anime, Manga &amp; Comics</h4>
                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 1.5;">Bold cell shading, expressive eyes, dynamic action lines, vintage 90s anime grain, and Japanese manga ink line art.</p>
                </div>
            </div>

            <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 24px 0 12px; font-family: 'Outfit', sans-serif;">
                Frequently Asked Questions About AI Image Prompts
            </h3>
            <div style="display: flex; flex-direction: column; gap: 14px;">
                <div style="border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
                    <h4 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 4px 0;">How do I use these prompts in Midjourney or Stable Diffusion?</h4>
                    <p style="font-size: 13.5px; color: #475569; margin: 0; line-height: 1.6;">Click on any style card in our directory to copy its proven prompt formula. In Midjourney, type <code>/imagine prompt:</code> followed by the copied style text, replacing the placeholder subject with your own concept. In Stable Diffusion or Automatic1111, paste the text into the positive prompt box.</p>
                </div>
                <div style="border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
                    <h4 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 4px 0;">What are aspect ratio parameters and why do they matter?</h4>
                    <p style="font-size: 13.5px; color: #475569; margin: 0; line-height: 1.6;">By default, many AI models generate square (1:1) images. Adding aspect ratio flags such as <code>--ar 16:9</code> for widescreen cinematic landscapes, <code>--ar 9:16</code> for smartphone wallpaper and Instagram Reels, or <code>--ar 4:5</code> for social feed portraits ensures proper composition without cropping artifacts.</p>
                </div>
                <div style="border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
                    <h4 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 4px 0;">Are these AI image prompts completely free to use commercially?</h4>
                    <p style="font-size: 13.5px; color: #475569; margin: 0; line-height: 1.6;">Yes. All prompt formulas, stylistic keywords, and presets provided by Free Online Convert are 100% free and open to use for both personal creative endeavors and commercial client design projects without royalties or attribution requirements.</p>
                </div>
                <div style="border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
                    <h4 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 4px 0;">Can I combine multiple styles in a single prompt?</h4>
                    <p style="font-size: 13.5px; color: #475569; margin: 0; line-height: 1.6;">Yes, hybrid prompt design is one of the most exciting aspects of generative AI. You can blend unexpected aesthetics—such as pairing <em>Cyberpunk neon lighting</em> with <em>Baroque oil painting textures</em>—to generate completely novel visual styles that stand out from conventional generations.</p>
                </div>
                <div style="border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
                    <h4 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 4px 0;">What is negative prompting and when should I use it?</h4>
                    <p style="font-size: 13.5px; color: #475569; margin: 0; line-height: 1.6;">Negative prompting tells generative models what visual flaws or unwanted elements to suppress during diffusion sampling. Common negative tokens include <code>extra limbs, deformed fingers, low resolution, blurry, watermark, bad anatomy, duplicate objects, oversaturated</code>. Using negative prompts dramatically cleans up anatomy and background clutter in complex character portraits.</p>
                </div>
                <div>
                    <h4 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 4px 0;">How do model parameters differ across Midjourney versions?</h4>
                    <p style="font-size: 13.5px; color: #475569; margin: 0; line-height: 1.6;">Different model versions interpret tokens differently. For instance, Midjourney v5 was tuned for painterly artistic interpretation, whereas Midjourney v6 possesses superior natural language comprehension, handles photorealistic human textures with greater fidelity, and renders readable on-image typography. Adding parameter tags such as <code>--stylize [0-1000]</code> allows you to dial in either strict prompt adherence or artistic AI flair.</p>
                </div>
            </div>

            <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 28px 0 10px; font-family: 'Outfit', sans-serif;">
                Step-by-Step AI Art Generation Workflow
            </h3>
            <p>
                To achieve gallery-grade outcomes when generating AI artwork, professional digital artists follow a systematic 5-stage iterative pipeline:
            </p>
            <ol style="padding-left: 20px; margin-bottom: 20px; line-height: 1.8;">
                <li><strong>Conceptual Foundation:</strong> Establish your core subject and focal story before adding styling adjectives. Keep the primary noun clear and specific.</li>
                <li><strong>Aesthetic Anchoring:</strong> Select a definitive visual medium from our style library (e.g., retro synthwave, isometric vector, oil impressionism) to establish baseline texture and lighting behavior.</li>
                <li><strong>Composition &amp; Framing:</strong> Define camera focal lengths (wide shot, macro lens, overhead aerial view) and specify aspect ratios to format the canvas appropriately for your intended medium.</li>
                <li><strong>Seed &amp; Variation Iteration:</strong> Generate an initial 4-image grid. Pick the strongest quadrant and explore subtle variations (subtle vs. strong) or adjust weight parameters to refine unwanted elements.</li>
                <li><strong>Post-Processing &amp; Upscaling:</strong> Upscale your selected candidate using neural super-resolution models to 4K or 8K resolution, ensuring crisp edges for print, web backgrounds, or merchandise.</li>
            </ol>

            <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 24px 0 10px; font-family: 'Outfit', sans-serif;">
                Lighting &amp; Rendering Engine Modifiers Explained
            </h3>
            <p>
                Lighting is the single most critical factor distinguishing amateur generations from professional digital art. Incorporating specific physical lighting setups dictates how shadows fall across surfaces, gives depth to characters, and establishes mood:
            </p>
            <ul style="padding-left: 20px; margin-bottom: 16px; line-height: 1.8;">
                <li><strong>Volumetric Ray Lighting (God Rays):</strong> Visible beams of light piercing through dust, smoke, foliage, or stained glass windows, creating cinematic drama.</li>
                <li><strong>Chiaroscuro &amp; Rembrandt Lighting:</strong> High-contrast chiaroscuro techniques featuring deep shadows, dramatic highlights, and the classic inverted triangle of illumination beneath the subject's eye.</li>
                <li><strong>Bioluminescence &amp; Neon Glow:</strong> Emissive self-illuminating flora, cybernetic circuits, or deep-sea fauna that produce futuristic electric palettes against dark backgrounds.</li>
                <li><strong>Subsurface Scattering (SSS):</strong> Translucent light penetration through skin, wax, marble, or leaves, preventing models from rendering with plastic or artificial surfaces.</li>
                <li><strong>Global Illumination &amp; Octane Render:</strong> Physical ray-traced ambient occlusion that realistically bounces indirect light between surfaces and colored environment objects.</li>
            </ul>
        </div>

        <!-- Trust & Mission Footer -->
        <div style="margin-top: 28px; padding-top: 18px; border-top: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <div style="font-size: 13px; color: #64748b;">
                <strong>Free Online Convert Visual Prompt Library:</strong> Inspiring digital creators, designers, and prompt engineers worldwide.
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="/about" style="display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; font-weight: 700; color: #2563eb; background: #eff6ff; padding: 6px 14px; border-radius: 99px; text-decoration: none; border: 1px solid #dbeafe;">
                    <span>About Us</span>
                    <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
                </a>
                <a href="/editorial-policy" style="display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; font-weight: 700; color: #475569; background: #f8fafc; padding: 6px 14px; border-radius: 99px; text-decoration: none; border: 1px solid #e2e8f0;">
                    <span>Editorial Standards</span>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('imageStyleSearch');
    const cards = document.querySelectorAll('.img-tool-card');

    if (searchInput && cards.length > 0) {
        searchInput.addEventListener('input', function() {
            const query = (this.value || '').trim().toLowerCase();
            cards.forEach(card => {
                const haystack = card.getAttribute('data-search') || '';
                if (query === '' || haystack.includes(query)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
});
</script>
@endpush
@endsection

