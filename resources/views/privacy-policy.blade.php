@extends('layouts.app', [
    'title' => 'Privacy Policy & Data Security - Free Online Convert',
    'description' => 'Read the Free Online Convert Privacy Policy to understand how we protect your personal data, files, and privacy while using our online conversion tools.',
    'canonical' => url('/privacy-policy')
])

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding: 40px 0;">
    <div class="badge badge-primary">Legal</div>
    <h1>Privacy Policy</h1>
    <p class="sub">Last updated: {{ date('F d, Y') }}</p>

    <div style="margin-top: 40px; color: var(--text); line-height: 1.8;">
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">1. Introduction</h2>
        <p>Welcome to Free Online Convert. We are committed to protecting your personal information and your right to privacy. If you have any questions or concerns about our policy, or our practices with regards to your personal information, please contact us.</p>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">2. Information We Collect</h2>
        <p>We collect personal information that you voluntarily provide to us when you register on the website, express an interest in obtaining information about us or our products and services, when you participate in activities on the website or otherwise when you contact us.</p>
        <p>The personal information that we collect depends on the context of your interactions with us and the website, the choices you make and the products and features you use.</p>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">3. How We Use Your Information</h2>
        <p>We use personal information collected via our website for a variety of business purposes described below. We process your personal information for these purposes in reliance on our legitimate business interests, in order to enter into or perform a contract with you, with your consent, and/or for compliance with our legal obligations.</p>
        <ul>
            <li>To facilitate account creation and logon process.</li>
            <li>To send administrative information to you.</li>
            <li>To fulfill and manage your orders.</li>
            <li>To post testimonials.</li>
            <li>To deliver and facilitate delivery of services to the user.</li>
        </ul>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">4. Will Your Information Be Shared With Anyone?</h2>
        <p>We only share information with your consent, to comply with laws, to provide you with services, to protect your rights, or to fulfill business obligations.</p>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">5. How Long Do We Keep Your Information?</h2>
        <p>We keep your information for as long as necessary to fulfill the purposes outlined in this privacy policy unless otherwise required by law.</p>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">6. How Do We Keep Your Information Safe?</h2>
        <p>We aim to protect your personal information through a system of organizational and technical security measures.</p>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">7. Your Privacy Rights</h2>
        <p>In some regions, such as the European Economic Area (EEA) and United Kingdom (UK), you have rights that allow you greater access to and control over your personal information. You may review, change, or terminate your account at any time.</p>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">8. Updates To This Policy</h2>
        <p>We may update this privacy policy from time to time. The updated version will be indicated by an updated "Revised" date and the updated version will be effective as soon as it is accessible.</p>

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 24px; margin-top: 32px;">9. Contact Us</h2>
        <p>If you have questions or comments about this policy, you may email us at support@free-online-convert.com</p>
    </div>
</div>
@endsection
