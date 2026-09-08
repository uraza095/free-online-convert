@extends('layouts.app', [
    'title' => 'Editorial Policy & Standards - Free Online Convert',
    'description' => 'Read our Editorial Policy: our commitment to algorithmic accuracy, fact-checking, unbiased technical utilities, authoritative citations, and transparency.',
    'canonical' => url('/editorial-policy')
])

@section('content')
<div style="max-width: 860px; margin: 0 auto; padding: 40px 16px;">
    <!-- Breadcrumb -->
    <nav style="font-size: 13px; color: #64748b; margin-bottom: 20px;" aria-label="Breadcrumb">
        <a href="/" style="color: #2563eb; text-decoration: none;">Home</a>
        <span style="margin: 0 8px;">/</span>
        <span style="color: #0f172a; font-weight: 600;">Editorial Policy</span>
    </nav>

    <!-- Header -->
    <div style="margin-bottom: 36px; border-bottom: 1px solid #e2e8f0; padding-bottom: 28px;">
        <span style="display: inline-block; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: #059669; background: #ecfdf5; padding: 6px 14px; border-radius: 99px; margin-bottom: 14px; border: 1px solid #a7f3d0;">
            <i class="fas fa-shield-check" style="margin-right: 4px;"></i> E-E-A-T Quality & Trust
        </span>
        <h1 style="font-family: 'Outfit', sans-serif; font-size: 34px; font-weight: 800; color: #0f172a; margin: 0 0 12px 0; line-height: 1.25;">
            Editorial Policy &amp; Standards
        </h1>
        <p style="font-size: 15px; color: #64748b; margin: 0; line-height: 1.6;">
            Our rigorous methodology for building accurate calculators, verifying technical documentation, maintaining transparency, and citing authoritative sources.
        </p>
        <div style="margin-top: 14px; font-size: 12.5px; color: #94a3b8; display: flex; gap: 16px; flex-wrap: wrap;">
            <span><i class="fas fa-calendar-check" style="margin-right: 4px;"></i> Effective Date: January 15, 2024</span>
            <span><i class="fas fa-clock-rotate-left" style="margin-right: 4px;"></i> Last Reviewed: {{ date('F Y') }}</span>
            <span><i class="fas fa-user-check" style="margin-right: 4px;"></i> Editor: Urraish Raza</span>
        </div>
    </div>

    <!-- Content Sections -->
    <div style="color: #334155; font-size: 14.5px; line-height: 1.8;">
        
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 800; color: #0f172a; margin: 32px 0 12px;">
            1. Purpose and Editorial Mission
        </h2>
        <p>
            At <strong>Free Online Convert</strong> (<a href="https://free-online-convert.com" style="color: #2563eb; text-decoration: underline;">free-online-convert.com</a>), our mission is to provide accessible, lightning-fast, and trustworthy online calculation tools, file transcoders, and technical documentation. We believe that critical engineering formulas, unit conversions, and media utilities should be freely accessible without subscription paywalls, intrusive tracking, or hidden compromises.
        </p>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 800; color: #0f172a; margin: 32px 0 12px;">
            2. Algorithmic Integrity &amp; Factual Accuracy
        </h2>
        <p>
            Accuracy is the cornerstone of our platform. Every tool and calculator published on our website is developed and peer-tested against recognized industry benchmarks:
        </p>
        <ul style="padding-left: 22px; margin-bottom: 18px;">
            <li style="margin-bottom: 8px;"><strong>International Scientific &amp; Unit Standards:</strong> Engineering and mathematical tools strictly follow the International System of Units (SI) and the National Institute of Standards and Technology (<a href="https://www.nist.gov" target="_blank" rel="noopener noreferrer" style="color: #2563eb; text-decoration: underline;">NIST</a>) guidelines.</li>
            <li style="margin-bottom: 8px;"><strong>IEEE-754 Computing Precision:</strong> Mathematical formulas are evaluated using double-precision floating-point arithmetic standards (<a href="https://en.wikipedia.org/wiki/IEEE_754" target="_blank" rel="noopener noreferrer" style="color: #2563eb; text-decoration: underline;">IEEE 754 standard</a>), with explicit edge-case protections against zero-division and precision overflow.</li>
            <li style="margin-bottom: 8px;"><strong>W3C &amp; Media Specifications:</strong> File converters and web format utilities comply with the World Wide Web Consortium (<a href="https://www.w3.org" target="_blank" rel="noopener noreferrer" style="color: #2563eb; text-decoration: underline;">W3C</a>), PNG Development Group, and PDF/A ISO specifications.</li>
        </ul>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 800; color: #0f172a; margin: 32px 0 12px;">
            3. Author Attribution &amp; Accountability (E-E-A-T)
        </h2>
        <p>
            To uphold Google's Experience, Expertise, Authoritativeness, and Trustworthiness (E-E-A-T) guidelines, every technical guide and tool preview features verifiable author attribution:
        </p>
        <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 20px; margin: 18px 0; display: flex; gap: 16px; align-items: center; flex-wrap: wrap;">
            <div style="width: 50px; height: 50px; border-radius: 50%; background: #2563eb; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px; font-family: 'Outfit', sans-serif; flex-shrink: 0;">
                UR
            </div>
            <div>
                <div style="font-size: 16px; font-weight: 800; color: #0f172a;">Urraish Raza &bull; <span style="font-size: 12.5px; font-weight: 600; color: #2563eb;">Lead Software Engineer &amp; Founder</span></div>
                <div style="font-size: 13px; color: #64748b; margin-top: 4px;">
                    Oversees algorithmic verification, code quality, and technical documentation. Direct contact: <a href="mailto:uraza095@gmail.com" style="color: #2563eb; text-decoration: none;">uraza095@gmail.com</a>
                </div>
            </div>
        </div>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 800; color: #0f172a; margin: 32px 0 12px;">
            4. Authoritative Citations &amp; Source Verification
        </h2>
        <p>
            We require all factual claims, industry equations, and technical explanations to reference primary source materials:
        </p>
        <ul style="padding-left: 22px; margin-bottom: 18px;">
            <li style="margin-bottom: 8px;"><strong>Peer-Reviewed &amp; Standard Bodies:</strong> References cite authoritative sources such as <a href="https://en.wikipedia.org" target="_blank" rel="noopener noreferrer" style="color: #2563eb; text-decoration: underline;">Wikipedia</a>, ISO standards, NIST, ASTM International, or official browser vendor documentation (MDN Web Docs).</li>
            <li style="margin-bottom: 8px;"><strong>Unbiased Content:</strong> We do not accept sponsored content, paid placement, or affiliate distortion in our technical guides. Tool descriptions objectively present benefits, limitations, and standard practices.</li>
            <li style="margin-bottom: 8px;"><strong>Healthy Link Density:</strong> Contextual internal links are kept concise and intentional (under 10-15% link density) to avoid manipulative search optimization and prioritize user readability.</li>
        </ul>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 800; color: #0f172a; margin: 32px 0 12px;">
            5. Corrections &amp; Continuous Updates
        </h2>
        <p>
            Mathematical formulas, civil engineering regulations, social network API terms, and browser specifications evolve. We welcome user audits, error reports, and peer verification:
        </p>
        <ul style="padding-left: 22px; margin-bottom: 18px;">
            <li style="margin-bottom: 8px;"><strong>Auditing Schedule:</strong> Core calculators undergo periodic reviews to confirm adherence to modern browser standards and algorithmic accuracy.</li>
            <li style="margin-bottom: 8px;"><strong>Error Reporting:</strong> If you discover a discrepancy in any calculation or article, please email our editorial desk at <a href="mailto:uraza095@gmail.com" style="color: #2563eb; text-decoration: underline;">uraza095@gmail.com</a> or visit our <a href="/contact" style="color: #2563eb; text-decoration: underline;">Contact Page</a>. Verified errors are addressed and corrected promptly.</li>
            <li style="margin-bottom: 8px;"><strong>Revision Transparency:</strong> Material updates to guides or tools reflect updated modification timestamps visible on each page.</li>
        </ul>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 800; color: #0f172a; margin: 32px 0 12px;">
            6. Privacy-First Technology Ethics
        </h2>
        <p>
            Editorial integrity extends to how our tools interact with user data. We enforce a strict Client-Side Sandbox Policy: our utilities execute in the user's web browser using modern JavaScript and WebAssembly wherever possible, ensuring confidential spreadsheets, sensitive documents, and personal images are never transmitted or stored on remote servers. For details, please review our <a href="/privacy-policy" style="color: #2563eb; text-decoration: underline;">Privacy Policy</a>.
        </p>

        <!-- CTA Box -->
        <div style="margin-top: 36px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 24px; text-align: center;">
            <h3 style="font-size: 18px; font-weight: 800; color: #1e3a8a; margin: 0 0 8px 0;">Have an Editorial Inquiry or Feedback?</h3>
            <p style="font-size: 13.5px; color: #1e40af; margin: 0 0 16px 0;">
                We are committed to continuous improvement. Reach out to our lead engineer or submit your query through our official channels.
            </p>
            <div style="display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;">
                <a href="/contact" style="background: #2563eb; color: #ffffff; padding: 9px 20px; border-radius: 8px; font-size: 13.5px; font-weight: 700; text-decoration: none;">
                    Contact Us
                </a>
                <a href="/about" style="background: #ffffff; color: #1e40af; border: 1px solid #bfdbfe; padding: 9px 20px; border-radius: 8px; font-size: 13.5px; font-weight: 700; text-decoration: none;">
                    About Urraish Raza
                </a>
            </div>
        </div>
    </div>
</div>
@endsection