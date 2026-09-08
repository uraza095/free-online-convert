@extends('layouts.app', [
    'title' => 'Terms of Service & Usage Policy - Free Online Convert',
    'description' => 'Review the Terms of Service for Free Online Convert covering tool usage guidelines, intellectual property rights, and user responsibilities.',
    'canonical' => url('/terms-of-service')
])

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding: 40px 0;">
    <div class="badge badge-primary">Legal</div>
    <h1>Terms of Service</h1>
    <p class="sub">Last updated: {{ date('F d, Y') }}</p>

    <div style="margin-top: 40px; color: var(--text); line-height: 1.8;">
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">1. Agreement to Terms</h2>
        <p>These Terms of Service constitute a legally binding agreement made between you, whether personally or on behalf of an entity (“you”) and Free Online Convert (“we”, “us”, or “our”), concerning your access to and use of the free-online-convert.com website as well as any other media form, media channel, mobile website or mobile application related, linked, or otherwise connected thereto.</p>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">2. Intellectual Property Rights</h2>
        <p>Unless otherwise indicated, the Site is our proprietary property and all source code, databases, functionality, software, website designs, audio, video, text, photographs, and graphics on the Site (collectively, the “Content”) and the trademarks, service marks, and logos contained therein (the “Marks”) are owned or controlled by us or licensed to us, and are protected by copyright and trademark laws.</p>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">3. User Representations</h2>
        <p>By using the Site, you represent and warrant that: (1) all registration information you submit will be true, accurate, current, and complete; (2) you will maintain the accuracy of such information and promptly update such registration information as necessary; (3) you have the legal capacity and you agree to comply with these Terms of Service.</p>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">4. Prohibited Activities</h2>
        <p>You may not access or use the Site for any purpose other than that for which we make the Site available. The Site may not be used in connection with any commercial endeavors except those that are specifically endorsed or approved by us.</p>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">5. AI Content Generation</h2>
        <p>Our website provides AI-powered content generation tools. You are responsible for the content you generate. You agree not to generate content that is illegal, harmful, threatening, abusive, harassing, defamatory, vulgar, obscene, or otherwise objectionable.</p>
        <p>While our website may offer auto-posting features, you remain responsible for the content posted to your social media accounts. You must comply with the terms of service of any third-party platform you connect to.</p>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">6. Modifications and Interruptions</h2>
        <p>We reserve the right to change, modify, or remove the contents of the Site at any time or for any reason at our sole discretion without notice. However, we have no obligation to update any information on our Site.</p>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">7. Governing Law</h2>
        <p>These Terms of Service and your use of the Site are governed by and construed in accordance with the laws of the State/Country without regard to its conflict of law principles.</p>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">8. Disclaimer</h2>
        <p>THE SITE IS PROVIDED ON AN AS-IS AND AS-AVAILABLE BASIS. YOU AGREE THAT YOUR USE OF THE SITE AND OUR SERVICES WILL BE AT YOUR SOLE RISK.</p>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">9. Contact Us</h2>
        <p>In order to resolve a complaint regarding the Site or to receive further information regarding use of the Site, please contact us at support@free-online-convert.com</p>
    </div>
</div>
@endsection
