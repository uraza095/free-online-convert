@extends('layouts.app', [
    'title' => 'Privacy Policy & Data Protection - Free Online Convert',
    'description' => 'Read the Free Online Convert Privacy Policy to understand how our free, client-side tools protect your privacy, how Google AdSense uses cookies, and your data rights.',
    'canonical' => url('/privacy-policy')
])

@section('content')
<div style="max-width: 900px; margin: 0 auto; padding: 40px 16px;">
    <!-- Header -->
    <div style="text-align: center; margin-bottom: 40px;">
        <span style="display: inline-block; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: #2563eb; background: #eff6ff; padding: 6px 14px; border-radius: 99px; margin-bottom: 14px; border: 1px solid #dbeafe;">
            Legal &amp; Privacy
        </span>
        <h1 style="font-family: 'Outfit', sans-serif; font-size: 36px; font-weight: 800; color: #0f172a; margin-bottom: 12px; line-height: 1.25;">
            Privacy Policy
        </h1>
        <p style="font-size: 14.5px; color: #64748b; margin: 0;">
            Last updated: {{ date('F d, Y') }}
        </p>
    </div>

    <!-- Quick Highlights Box -->
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 40px;">
        <h3 style="font-family: 'Outfit', sans-serif; font-size: 17px; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-shield-halved text-primary"></i> Summary of Key Privacy Principles
        </h3>
        <ul style="margin: 0; padding-left: 20px; color: #475569; font-size: 14px; line-height: 1.7;">
            <li><strong>No User Accounts Required:</strong> We do not require registration, login credentials, or payment details to use any of our tools.</li>
            <li><strong>Client-Side Execution:</strong> Most calculations, unit conversions, and document/image operations execute entirely in your web browser. Your input numbers and uploaded files are never uploaded to or stored on our servers.</li>
            <li><strong>Monetized by Google AdSense:</strong> We display third-party advertisements served by Google AdSense to fund our free tools. Google uses cookies to serve relevant ads.</li>
            <li><strong>Zero Data Selling:</strong> We do not sell, rent, or trade any personal user data to third parties.</li>
        </ul>
    </div>

    <!-- Main Content -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 36px; color: #334155; line-height: 1.8; font-size: 15px;">
        
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 14px;">1. Introduction</h2>
        <p>Free Online Convert (accessible at <a href="https://free-online-convert.com" style="color: #2563eb; text-decoration: underline;">https://free-online-convert.com</a>, referred to as &ldquo;we&rdquo;, &ldquo;us&rdquo;, or &ldquo;our&rdquo;) provides a comprehensive suite of free, browser-based online tools including calculators, converters, generators, and digital utilities. We are deeply committed to transparency and respecting your personal privacy.</p>
        <p>This Privacy Policy explains what information is collected when you visit our website, how that data is used, how third-party advertising partners (such as Google AdSense) utilize cookies, and the controls available to you.</p>

        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 32px 0;">

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 14px;">2. What Data We Collect (And What We Do Not Collect)</h2>
        
        <h3 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-top: 20px; margin-bottom: 8px;">A. No Account or Registration Data</h3>
        <p>Our website is 100% free and open. We do not maintain user accounts, profiles, shopping carts, or order management databases. We never ask for your name, email address, physical address, phone number, or payment details to access our tools.</p>

        <h3 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-top: 20px; margin-bottom: 8px;">B. Client-Side Tool Processing (Zero Server Retention)</h3>
        <p>The vast majority of our digital utilities—including all financial and math calculators, unit converters, color pickers, and browser-based file tools (such as PDF and PNG processing)—run entirely client-side using JavaScript, Canvas, and WebAssembly in your browser:</p>
        <ul style="margin-bottom: 16px; padding-left: 20px;">
            <li>Input values, mathematical variables, and uploaded documents/images stay within your local device memory.</li>
            <li>No calculation inputs, converted documents, or processed images are uploaded to, saved on, or viewable by our web servers.</li>
        </ul>

        <h3 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-top: 20px; margin-bottom: 8px;">C. Server-Side Requests &amp; Generative Tools</h3>
        <p>For specific generative tools that communicate with backend API endpoints (such as AI content or script generators), the text prompts you enter are transmitted securely via encrypted HTTPS to generate the requested output in real time. These inputs are processed ephemerally to return your results and are not linked to any personal user profile.</p>

        <h3 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-top: 20px; margin-bottom: 8px;">D. Standard Server Access Logs</h3>
        <p>Like almost all websites, our web servers automatically record standard network traffic logs when pages are requested. This may include:</p>
        <ul style="margin-bottom: 16px; padding-left: 20px;">
            <li>Your Internet Protocol (IP) address (anonymized where feasible)</li>
            <li>Browser type and version (User-Agent)</li>
            <li>Operating system and device platform</li>
            <li>Referring website address and requested page URLs</li>
            <li>Date and time stamp of requests</li>
        </ul>
        <p>These server logs are used exclusively for security monitoring, DDoS prevention, troubleshooting server errors, and maintaining high platform availability.</p>

        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 32px 0;">

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 14px;">3. Google AdSense &amp; Third-Party Advertising</h2>
        <p>We use <strong>Google AdSense</strong> to display advertisements on our website. These ads help support the ongoing development, hosting, and free availability of our digital tools.</p>
        <ul style="margin-bottom: 16px; padding-left: 20px;">
            <li>Third-party vendors, including Google, use cookies to serve ads based on a user's prior visits to our website or other websites across the Internet.</li>
            <li>Google's use of advertising cookies enables it and its partners to serve personalized ads to our users based on their browsing activity across websites.</li>
            <li>Users may opt out of personalized advertising by visiting <a href="https://www.google.com/settings/ads" target="_blank" rel="noopener noreferrer" style="color: #2563eb; text-decoration: underline;">Google Ads Settings</a> or through the <a href="https://policies.google.com/technologies/ads" target="_blank" rel="noopener noreferrer" style="color: #2563eb; text-decoration: underline;">Google Advertising &amp; Privacy Policy</a>.</li>
        </ul>
        <p>For more detailed information on how Google collects and manages data in its advertising network, please review <a href="https://policies.google.com/technologies/ads" target="_blank" rel="noopener noreferrer" style="color: #2563eb; text-decoration: underline; font-weight: 600;">How Google uses information from sites or apps that use our services</a>.</p>

        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 32px 0;">

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 14px;">4. Cookies &amp; How to Opt Out</h2>
        <p>A cookie is a small text file placed on your device by your web browser. Cookies on our site fall into the following categories:</p>
        <ul style="margin-bottom: 16px; padding-left: 20px;">
            <li><strong>Essential &amp; Functional Cookies:</strong> Used for site navigation, CSRF security verification, and remembering local user preferences (such as theme choice or recent calculation parameters).</li>
            <li><strong>Performance &amp; Analytics:</strong> Used to understand general traffic volume and aggregate usage patterns to optimize tool load times.</li>
            <li><strong>Advertising Cookies:</strong> Set by Google and accredited advertising networks to manage ad frequency, track ad viewability, and serve relevant promotional content.</li>
        </ul>

        <h3 style="font-size: 17px; font-weight: 700; color: #0f172a; margin-top: 20px; margin-bottom: 8px;">How to Control and Disable Cookies</h3>
        <p>You have full control over your cookie preferences:</p>
        <ul style="margin-bottom: 16px; padding-left: 20px;">
            <li><strong>Browser Controls:</strong> Most web browsers (Chrome, Edge, Firefox, Safari) allow you to block third-party cookies, delete existing cookies, or reject cookies entirely through their Settings / Privacy menus. Note that blocking essential cookies may affect some site functionality.</li>
            <li><strong>Ad Industry Opt-Outs:</strong> You can opt out of interest-based advertising from participating ad networks via the <a href="https://www.aboutads.info/choices/" target="_blank" rel="noopener noreferrer" style="color: #2563eb; text-decoration: underline;">Digital Advertising Alliance (DAA)</a> or the <a href="https://www.youronlinechoices.com/" target="_blank" rel="noopener noreferrer" style="color: #2563eb; text-decoration: underline;">European Interactive Digital Advertising Alliance (EDAA)</a>.</li>
        </ul>

        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 32px 0;">

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 14px;">5. European Privacy Rights (GDPR / UK GDPR / EEA)</h2>
        <p>If you are a resident of the European Economic Area (EEA), the United Kingdom (UK), or Switzerland, you possess specific data protection rights under the General Data Protection Regulation (GDPR) and UK GDPR, including the right to access, rectify, or request deletion of any personal log data we hold, as well as the right to object to or restrict certain data processing.</p>
        
        <div style="background: #eff6ff; border-left: 4px solid #2563eb; padding: 16px 20px; border-radius: 0 8px 8px 0; margin: 20px 0;">
            <strong style="color: #1e40af;">Consent Management Platform (CMP) Notice:</strong>
            <p style="margin: 6px 0 0; font-size: 14px; color: #1e3a8a;">
                In accordance with Google&rsquo;s EU User Consent Policy and IAB Europe Transparency and Consent Framework (TCF v2.2), a Google-certified Consent Management Platform (CMP) is used to obtain, record, and manage explicit consent from visitors in the EEA and UK before any personalized advertising cookies or tracking scripts are deployed. You can review or modify your ad consent choices at any time via the consent settings link on our site.
            </p>
        </div>

        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 32px 0;">

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 14px;">6. California Consumer Privacy Rights (CCPA / CPRA)</h2>
        <p>Under the California Consumer Privacy Act (CCPA) and California Privacy Rights Act (CPRA), California residents have specific rights regarding their personal information:</p>
        <ul style="margin-bottom: 16px; padding-left: 20px;">
            <li>The right to know what categories of personal information are collected.</li>
            <li>The right to request deletion of personal information.</li>
            <li>The right to opt out of the &ldquo;sale&rdquo; or &ldquo;sharing&rdquo; of personal information for cross-context behavioral advertising.</li>
        </ul>
        <p>We do not sell personal information in exchange for monetary consideration. You can manage personalized advertising preferences via the opt-out mechanisms linked in Section 4.</p>

        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 32px 0;">

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 14px;">7. Children's Privacy (COPPA Compliance)</h2>
        <p>Our website and online utilities are intended for general audiences and are not directed at children under the age of 13 (or under 16 in the EEA/UK). We do not knowingly collect, request, or store personally identifiable information from children under 13 in compliance with the Children's Online Privacy Protection Act (COPPA).</p>
        <p>If you are a parent or guardian and believe that a child has submitted personal information through our website, please contact us immediately at <a href="mailto:uraza095@gmail.com" style="color: #2563eb; text-decoration: underline;">uraza095@gmail.com</a> so that we can promptly remove the relevant log entries.</p>

        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 32px 0;">

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 14px;">8. Data Security</h2>
        <p>We implement appropriate technical and organizational safeguards to protect data transmission across our website. All traffic between your browser and our servers is secured using modern Transport Layer Security (HTTPS/TLS encryption). Because our computational and conversion utilities run locally in your web browser, your files and private figures remain securely on your own device.</p>

        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 32px 0;">

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 14px;">9. Third-Party Links</h2>
        <p>Our website may contain links to external websites, documentation, or services. We have no control over and assume no responsibility for the content, privacy policies, or practices of any third-party websites. We encourage you to review the privacy policy of every site you visit.</p>

        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 32px 0;">

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 14px;">10. Updates to This Policy</h2>
        <p>We may update this Privacy Policy from time to time to reflect operational changes, updates to our service offerings, or new regulatory requirements. Any modifications will be posted directly on this page with an updated &ldquo;Last updated&rdquo; date at the top.</p>

        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 32px 0;">

        <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 0; margin-bottom: 14px;">11. Contact Us</h2>
        <p>If you have any questions, comments, or data privacy requests regarding this Privacy Policy or our practices, please reach out to us:</p>
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px 22px; margin-top: 16px;">
            <p style="margin: 0 0 8px 0;"><strong>Free Online Convert</strong></p>
            <p style="margin: 0 0 8px 0;"><strong>Website:</strong> <a href="https://free-online-convert.com" style="color: #2563eb; text-decoration: underline;">https://free-online-convert.com</a></p>
            <p style="margin: 0;"><strong>Privacy Inquiries &amp; Support:</strong> <a href="mailto:uraza095@gmail.com" style="color: #2563eb; text-decoration: underline; font-weight: 600;">uraza095@gmail.com</a></p>
        </div>
    </div>
</div>
@endsection
