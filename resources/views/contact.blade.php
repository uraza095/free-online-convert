@extends('layouts.app', [
    'title' => 'Contact Us - Free Online Convert Support & Tool Requests',
    'description' => 'Contact the Free Online Convert team for tool requests, feedback, technical support, or partnership inquiries. Email us at uraza095@gmail.com.',
    'canonical' => url('/contact')
])

@push('head')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "ContactPage",
  "@@id": "{{ url('/contact') }}#contactpage",
  "url": "{{ url('/contact') }}",
  "name": "Contact Free Online Convert",
  "description": "Contact the Free Online Convert team for tool requests, feedback, technical support, or partnership inquiries.",
  "mainEntity": {
    "@@type": "Organization",
    "name": "Free Online Convert",
    "url": "https://free-online-convert.com",
    "email": "uraza095@gmail.com",
    "contactPoint": {
      "@@type": "ContactPoint",
      "contactType": "customer support",
      "email": "uraza095@gmail.com",
      "availableLanguage": "English"
    }
  }
}
</script>
@endpush

@section('content')
<div style="max-width: 900px; margin: 0 auto; padding: 40px 16px;">
    <!-- Hero Header -->
    <div style="text-align: center; margin-bottom: 40px;">
        <span style="display: inline-block; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: #2563eb; background: #eff6ff; padding: 6px 14px; border-radius: 99px; margin-bottom: 14px; border: 1px solid #dbeafe;">
            Get In Touch
        </span>
        <h1 style="font-family: 'Outfit', sans-serif; font-size: 36px; font-weight: 800; color: #0f172a; margin-bottom: 12px; line-height: 1.25;">
            Contact Our Support Team
        </h1>
        <p style="font-size: 16px; color: #64748b; max-width: 620px; margin: 0 auto; line-height: 1.6;">
            Have a question, encountered an issue, or want to suggest a new online tool? We'd love to hear from you.
        </p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1.4fr; gap: 32px; align-items: start;">
        <!-- Contact Information Cards -->
        <div style="display: flex; flex-direction: column; gap: 16px;">
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                <div style="width: 42px; height: 42px; border-radius: 10px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 14px;">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">Email Us Directly</h3>
                <p style="font-size: 13.5px; color: #64748b; margin-bottom: 12px; line-height: 1.5;">
                    Send us an email anytime and our technical team will get back to you within 24–48 hours.
                </p>
                <a href="mailto:uraza095@gmail.com" style="font-size: 14px; font-weight: 700; color: #2563eb; text-decoration: none;">
                    uraza095@gmail.com
                </a>
            </div>

            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                <div style="width: 42px; height: 42px; border-radius: 10px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 14px;">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">Feature & Tool Requests</h3>
                <p style="font-size: 13.5px; color: #64748b; margin: 0; line-height: 1.5;">
                    Need a specialized calculator or format converter that isn't on our platform yet? Let us know and we'll prioritize building it!
                </p>
            </div>

            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                <div style="width: 42px; height: 42px; border-radius: 10px; background: #fef2f2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 14px;">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">Privacy & Security Inquiries</h3>
                <p style="font-size: 13.5px; color: #64748b; margin: 0; line-height: 1.5;">
                    Have questions regarding your data or want to review our policies? Visit our <a href="/privacy-policy" style="color: #2563eb; font-weight: 600; text-decoration: underline;">Privacy Policy</a>.
                </p>
            </div>
        </div>

        <!-- Contact Form -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 32px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
            <h2 style="font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 8px;">
                Send a Message
            </h2>
            <p style="font-size: 13.5px; color: #64748b; margin-bottom: 24px;">
                Fill out the form below and we'll reply promptly.
            </p>

            <form action="mailto:support@free-online-convert.com" method="GET" style="display: flex; flex-direction: column; gap: 18px;">
                <div>
                    <label for="contact_name" style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px;">Your Name</label>
                    <input type="text" id="contact_name" name="name" placeholder="John Doe" required style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.15s ease;">
                </div>

                <div>
                    <label for="contact_email" style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px;">Email Address</label>
                    <input type="email" id="contact_email" name="email" placeholder="john@example.com" required style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.15s ease;">
                </div>

                <div>
                    <label for="contact_subject" style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px;">Subject</label>
                    <select id="contact_subject" name="subject" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #fff; outline: none;">
                        <option value="General Question">General Question</option>
                        <option value="Tool Bug / Issue">Tool Bug / Issue</option>
                        <option value="Feature / Tool Request">Feature / Tool Request</option>
                        <option value="Partnership / Business">Partnership / Business</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div>
                    <label for="contact_message" style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px;">Message</label>
                    <textarea id="contact_message" name="body" rows="5" placeholder="How can we assist you today?" required style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; resize: vertical; line-height: 1.5; font-family: inherit;"></textarea>
                </div>

                <button type="submit" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; font-size: 14px; font-weight: 700; color: #ffffff; background: #2563eb; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; transition: background 0.15s ease;">
                    <i class="fas fa-paper-plane"></i>
                    <span>Send Message</span>
                </button>
            </form>
        </div>
    </div>

    <!-- FAQ & Assistance Guide Section (High text-to-HTML ratio & user value) -->
    <div style="margin-top: 48px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 36px 32px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
        <div style="text-align: center; max-width: 680px; margin: 0 auto 32px;">
            <h2 style="font-family: 'Outfit', sans-serif; font-size: 26px; font-weight: 800; color: #0f172a; margin-bottom: 8px;">
                Frequently Asked Support Questions
            </h2>
            <p style="font-size: 14.5px; color: #64748b; line-height: 1.6; margin: 0;">
                Find fast answers regarding file conversions, calculations, browser processing, security assurances, and bug reports.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px;">
                <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 0 0 8px 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-circle-question" style="color: #2563eb; font-size: 15px;"></i>
                    Are tools on Free Online Convert truly free?
                </h3>
                <p style="font-size: 13.5px; color: #475569; line-height: 1.6; margin: 0;">
                    Yes, every converter, calculator, generator, and visual tool available on Free Online Convert is 100% free to use. There are no subscriptions, no account paywalls, no download restrictions, and no hidden trial periods.
                </p>
            </div>

            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px;">
                <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 0 0 8px 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-lock" style="color: #10b981; font-size: 15px;"></i>
                    Is my uploaded data and files secure?
                </h3>
                <p style="font-size: 13.5px; color: #475569; line-height: 1.6; margin: 0;">
                    Your privacy is our primary engineering focus. Most calculations, image processing, and formatting utilities run entirely within your local browser sandbox via modern HTML5 Canvas, WebAssembly, and JavaScript APIs. We never retain, store, or sell your files or input values.
                </p>
            </div>

            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px;">
                <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 0 0 8px 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-wrench" style="color: #f59e0b; font-size: 15px;"></i>
                    How do I report an inaccurate calculation or bug?
                </h3>
                <p style="font-size: 13.5px; color: #475569; line-height: 1.6; margin: 0;">
                    If you identify any discrepancy in our conversion formulas or encounter unexpected output, select "Tool Bug / Issue" in the contact form above. Please include the URL of the tool, the numbers or files you tested, and the expected versus actual output so our engineering team can replicate and patch it quickly.
                </p>
            </div>

            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px;">
                <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 0 0 8px 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-lightbulb" style="color: #8b5cf6; font-size: 15px;"></i>
                    Can I request a custom calculator or converter?
                </h3>
                <p style="font-size: 13.5px; color: #475569; line-height: 1.6; margin: 0;">
                    Absolutely! We actively expand our directory based on suggestions from creators, builders, students, and engineers. Send us your request describing what formulas, unit systems, or features you require, and we will consider it for upcoming product updates.
                </p>
            </div>

            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px;">
                <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 0 0 8px 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-mobile-screen" style="color: #0ea5e9; font-size: 15px;"></i>
                    Are all tools compatible with mobile phones and tablets?
                </h3>
                <p style="font-size: 13.5px; color: #475569; line-height: 1.6; margin: 0;">
                    Yes, every page and tool is fully responsive and touch-optimized. Whether you are using an iPhone, iPad, Android smartphone, or tablet, the interfaces adjust seamlessly with high-contrast inputs, touch-friendly sliders, and instant clipboard copy buttons.
                </p>
            </div>

            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px;">
                <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 0 0 8px 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-arrows-rotate" style="color: #ec4899; font-size: 15px;"></i>
                    How frequently are mathematical algorithms updated?
                </h3>
                <p style="font-size: 13.5px; color: #475569; line-height: 1.6; margin: 0;">
                    We conduct bi-monthly audits of all financial formulas, exchange rate mechanisms, tax estimation logic, and unit conversion coefficients against published benchmarks from central banks, NIST tables, and the International Bureau of Weights and Measures (BIPM).
                </p>
            </div>
        </div>

        <div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid #e2e8f0; font-size: 13.5px; color: #64748b; line-height: 1.6;">
            <p style="margin: 0 0 10px 0;">
                <strong>Response Time Commitment:</strong> Our engineering support team typically reviews and replies to all verified technical queries within 24–48 business hours. For corporate inquiries, partnerships, or editorial clarifications, please state your organization name and relevant details in your message.
            </p>
            <p style="margin: 0 0 16px 0;">
                For detailed information on how we test and verify algorithms, see our <a href="/editorial-policy" style="color: #2563eb; font-weight: 600; text-decoration: underline;">Editorial Policy &amp; Standards</a>, or read our <a href="/about" style="color: #2563eb; font-weight: 600; text-decoration: underline;">About Us</a> page to learn more about our platform mission.
            </p>

            <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 20px 0 8px 0;">
                How We Handle User Inquiries and Technical Support
            </h3>
            <p style="margin: 0 0 10px 0; color: #475569;">
                When you submit a support ticket or inquiry, your request is reviewed directly by our core software engineers and computational specialists. For calculation discrepancies, our quality assurance process involves comparing your input values against international standards, including the National Institute of Standards and Technology (NIST) conversion factors, IEEE 754 floating-point standards, and industry-accepted building codes.
            </p>
            <p style="margin: 0 0 10px 0; color: #475569;">
                For bug reports concerning client-side browser performance, please include your operating system version, browser model (such as Chrome, Firefox, Safari, or Edge), and whether you are accessing the tool on desktop or mobile. Providing this context allows us to swiftly test device compatibility, reproduce browser rendering quirks, and ship zero-downtime hotfixes within hours.
            </p>
            <p style="margin: 0 0 16px 0; color: #475569;">
                We maintain an open-door policy for community feedback, feature suggestions, and educational collaboration. Whether you are a student utilizing our finance calculators, a contractor calculating concrete yardage on a job site, or a digital marketer analyzing social media metrics, your user experience shapes the ongoing development roadmap of Free Online Convert.
            </p>

            <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 24px 0 8px 0;">
                Our Zero Data Retention &amp; Privacy Architecture
            </h3>
            <p style="margin: 0 0 10px 0; color: #475569;">
                We understand that privacy is paramount when converting sensitive documents, calculating personal financial spreadsheets, or processing client imagery. Unlike traditional online conversion websites that upload your files to centralized servers where they may sit indefinitely, our platform is intentionally engineered with client-side execution wherever technically feasible.
            </p>
            <p style="margin: 0 0 10px 0; color: #475569;">
                When you use our image resizers, color palette extractors, unit converters, and financial planning calculators, your data never leaves your device. The mathematical operations run in your browser's isolated JavaScript sandbox. For the small subset of heavy document formats that require specialized server-side software to render, files are streamed via TLS 1.3 / 256-bit SSL encrypted pipelines and purged automatically from volatile RAM immediately upon completion of your download.
            </p>

            <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 24px 0 8px 0;">
                Partnership, API &amp; Academic Research Inquiries
            </h3>
            <p style="margin: 0 0 10px 0; color: #475569;">
                Are you an educator, academic researcher, or open-source software developer interested in utilizing our computational methodologies or integrating our free tools into your classroom curriculum? We regularly collaborate with universities, vocational trade schools, and educational STEM platforms to provide free, ad-free educational access to our conversion and mathematical models.
            </p>
            <p style="margin: 0 0 16px 0; color: #475569;">
                For institutional inquiries or syndication permissions, select "Partnership / Business" in the contact form, and please include a brief overview of your organization and intended use case. We look forward to building a faster, more accessible web together.
            </p>

            <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 24px 0 8px 0;">
                Continuous Deployment, Unit Testing &amp; Reliability
            </h3>
            <p style="margin: 0 0 10px 0; color: #475569;">
                Every tool featured on Free Online Convert is backed by automated continuous integration (CI) test suites running over 100 assertion benchmarks before any code is deployed to production. This automated testing layer guards against numerical drift, rounding errors, and browser regression across major updates to Chrome, Safari, Firefox, and mobile rendering engines.
            </p>
            <p style="margin: 0; color: #475569;">
                If you manage an educational website, technical blog, or engineering forum, you are welcome to link directly to any specific tool, calculator, or image style prompt in our directory without seeking explicit prior authorization.
            </p>
        </div>
    </div>
</div>

<style>
@media (max-width: 768px) {
    div[style*="grid-template-columns: 1fr 1.4fr"] {
        grid-template-columns: 1fr !important;
    }
}
</style>
@endsection