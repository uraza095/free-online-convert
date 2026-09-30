@extends('layouts.app', [
    'title' => 'About Us - Free Online Converters, Calculators & Tools',
    'description' => 'Learn about Free Online Convert: our mission to provide 200+ lightning-fast, private, and 100% free online converters, calculators, and digital tools. No signup required.',
    'canonical' => url('/about')
])

@push('head')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "AboutPage",
  "@@id": "{{ url('/about') }}#aboutpage",
  "url": "{{ url('/about') }}",
  "name": "About Free Online Convert",
  "description": "Learn about Free Online Convert: our mission to provide 200+ lightning-fast, private, and 100% free online converters, calculators, and digital tools.",
  "mainEntity": {
    "@@type": "Organization",
    "name": "Free Online Convert",
    "url": "https://free-online-convert.com",
    "foundingDate": "2024",
    "founder": {
      "@@type": "Person",
      "name": "Urraish Raza",
      "jobTitle": "Lead Software Engineer"
    }
  }
}
</script>
@endpush

@section('content')
<div style="max-width: 900px; margin: 0 auto; padding: 40px 16px;">
    <!-- Hero Header -->
    <div style="text-align: center; margin-bottom: 44px;">
        <span style="display: inline-block; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: #2563eb; background: #eff6ff; padding: 6px 14px; border-radius: 99px; margin-bottom: 14px; border: 1px solid #dbeafe;">
            Our Story & Mission
        </span>
        <h1 style="font-family: 'Outfit', sans-serif; font-size: 36px; font-weight: 800; color: #0f172a; margin-bottom: 14px; line-height: 1.25;">
            Empowering Everyone with Fast, Private & Free Digital Tools
        </h1>
        <p style="font-size: 16px; color: #64748b; max-width: 680px; margin: 0 auto; line-height: 1.6;">
            <strong>Free Online Convert</strong> was built with a simple goal: provide everyday creators, developers, students, and businesses with high-performance online utilities that respect privacy and work right in your browser.
        </p>
    </div>

    <!-- Core Pillars / Value Proposition -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 48px;">
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 16px;">
                <i class="fas fa-bolt"></i>
            </div>
            <h3 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">Instant & Client-Side Speed</h3>
            <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin: 0;">
                No long queues or unnecessary wait times. Most calculations and conversions process in real-time within your web browser.
            </p>
        </div>

        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 16px;">
                <i class="fas fa-shield-halved"></i>
            </div>
            <h3 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">100% Privacy by Design</h3>
            <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin: 0;">
                We respect your personal files and data. No user registrations required, no file retention, and no selling of personal data.
            </p>
        </div>

        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #fef2f2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 16px;">
                <i class="fas fa-heart"></i>
            </div>
            <h3 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">100% Free Forever</h3>
            <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin: 0;">
                No hidden paywalls, subscription fees, or trial limitations. Enjoy unrestricted access to hundreds of premium tools.
            </p>
        </div>
    </div>

    <!-- Editorial & Authority Story -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 32px; margin-bottom: 40px; color: #334155; line-height: 1.8;">
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 16px;">
            Who We Are & What We Do
        </h2>
        <p style="font-size: 14.5px; margin-bottom: 18px;">
            At <strong>Free Online Convert</strong>, we engineer lightweight, accessible web utilities that solve practical challenges every single day. From converting multimedia formats (PNG, JPG, SVG, WebP, PDF) to calculating construction estimates (concrete, gravel, mulch, cubic yards) and social media growth strategies, our suite is designed to be your all-in-one digital toolbox.
        </p>

        <h3 style="font-family: 'Outfit', sans-serif; font-size: 19px; font-weight: 700; color: #0f172a; margin: 28px 0 12px;">
            Our Comprehensive Toolkit
        </h3>
        <p style="font-size: 14.5px; margin-bottom: 12px;">
            We currently curate and maintain specialized tools across several essential domains:
        </p>
        <ul style="padding-left: 20px; font-size: 14px; margin-bottom: 24px;">
            <li style="margin-bottom: 8px;"><strong>File & Image Converters:</strong> Seamlessly transcode photos, documents, and graphics with lossless compression and rapid processing.</li>
            <li style="margin-bottom: 8px;"><strong>Calculators & Measurement Utilities:</strong> Industry-standard formulas for construction volume, financial planning, mathematical calculations, and unit conversions.</li>
            <li style="margin-bottom: 8px;"><strong>Social Media & AI Generators:</strong> Content discovery, caption formatting, hashtag analytics, and engagement metrics for YouTube, TikTok, Instagram, and X (Twitter).</li>
            <li style="margin-bottom: 8px;"><strong>Design & Color Palettes:</strong> Real-time color wheel harmonies, HEX-to-RGB conversions, gradient generators, and accessible palette tools for designers.</li>
        </ul>

        <h3 style="font-family: 'Outfit', sans-serif; font-size: 19px; font-weight: 700; color: #0f172a; margin: 28px 0 12px;">
            Editorial Standards & Reliability
        </h3>
        <p style="font-size: 14.5px; margin-bottom: 24px;">
            Every calculator and converter on our site is continually benchmarked against official international standards (SI units, NIST references, and standard financial models) to ensure complete accuracy. We actively test and refine our algorithms so you can trust the results whether you are completing homework, budgeting for a home renovation, or optimizing your digital workflow. Learn more about our accuracy guidelines in our <a href="/editorial-policy" style="color: #2563eb; font-weight: 600; text-decoration: underline;">Editorial Policy &amp; Standards</a>.
        </p>

        <!-- Author & Editorial Leadership Card (E-E-A-T) -->
        <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 24px; display: flex; gap: 20px; align-items: center; flex-wrap: wrap;">
            <div style="width: 64px; height: 64px; border-radius: 50%; background: #2563eb; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 800; font-family: 'Outfit', sans-serif; flex-shrink: 0; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25);">
                UR
            </div>
            <div style="flex: 1; min-width: 240px;">
                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 4px;">
                    <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0; font-family: 'Outfit', sans-serif;">Urraish Raza</h3>
                    <span style="font-size: 11px; font-weight: 700; color: #2563eb; background: #eff6ff; padding: 2px 10px; border-radius: 99px; border: 1px solid #bfdbfe;">Lead Engineer &amp; Founder</span>
                </div>
                <p style="font-size: 13.5px; color: #475569; margin: 0 0 10px 0; line-height: 1.55;">
                    Lead developer and technical architect behind Free Online Convert. Dedicated to building hyper-optimized, privacy-preserving browser utilities, algorithmic converters, and open digital tools for creators worldwide.
                </p>
                <div style="display: flex; gap: 16px; align-items: center; font-size: 13px; font-weight: 600;">
                    <a href="mailto:uraza095@gmail.com" style="color: #2563eb; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fas fa-envelope"></i>
                        <span>uraza095@gmail.com</span>
                    </a>
                    <a href="/contact" style="color: #64748b; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fas fa-paper-plane"></i>
                        <span>Contact Page</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Navigation to Categories -->
    <div style="text-align: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 28px;">
        <h3 style="font-family: 'Outfit', sans-serif; font-size: 20px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">
            Ready to get started?
        </h3>
        <p style="font-size: 14px; color: #64748b; margin-bottom: 20px;">
            Discover hundreds of free online tools without downloading any software or creating an account.
        </p>
        <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
            <a href="/" style="display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 700; color: #ffffff; background: #2563eb; padding: 10px 22px; border-radius: 8px; text-decoration: none; transition: background 0.15s;">
                <i class="fas fa-th"></i>
                <span>Explore All Tools</span>
            </a>
            <a href="/privacy-policy" style="display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 700; color: #334155; background: #ffffff; border: 1px solid #cbd5e1; padding: 10px 22px; border-radius: 8px; text-decoration: none; transition: background 0.15s;">
                <i class="fas fa-shield-halved"></i>
                <span>Privacy Policy</span>
            </a>
        </div>
    </div>
</div>
@endsection