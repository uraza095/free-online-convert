@extends('layouts.app', ['title' => ($toolRecord?->seo_title ?: (($toolRecord?->page_title ?: ($tool['label'] ?? 'Image Style Prompt')) . ' - Free Online AI Image Tool')), 'platforms' => $platforms])

@section('content')
    @php
        $toolLabel = $toolRecord?->label ?: ($tool['label'] ?? 'Image Style Prompt');
        $intro = $toolRecord?->page_intro ?: $toolRecord?->description ?: 'Upload your image and generate this AI image style with the saved admin prompt.';
        $howHeading = $toolRecord?->page_how_heading ?: 'How It Works';
        $howSteps = $toolRecord?->page_how_steps ?: [
            ['title' => 'Upload your image', 'description' => 'Choose the source image you want to transform.'],
            ['title' => 'Click generate', 'description' => 'We send your uploaded image and this tool prompt to OpenAI.'],
            ['title' => 'Download result', 'description' => 'Preview the styled result and save it to your device.'],
        ];
        $featuresHeading = $toolRecord?->page_features_heading ?: 'Why Use This Style';
        $features = $toolRecord?->page_features ?: [
            ['title' => 'Dynamic admin prompt', 'description' => 'Each image style prompt can use its own admin-managed prompt.'],
            ['title' => 'Identity preserved', 'description' => 'The uploaded subject remains the source of the generated result.'],
            ['title' => 'Simple workflow', 'description' => 'Upload, generate, preview, and download from one page.'],
        ];
        $faqHeading = $toolRecord?->page_faq_heading ?: 'Frequently Asked Questions';
        $faqs = $toolRecord?->page_faqs ?: [
            ['question' => 'What image should I upload?', 'answer' => 'Use a clear JPG, PNG, or WEBP image for the best result.'],
            ['question' => 'Where does the style come from?', 'answer' => 'The style instructions are managed by the admin prompt saved for this tool.'],
            ['question' => 'Can I download the result?', 'answer' => 'Yes, after generation you can download the styled image.'],
        ];
        $savedPrompt = trim((string) ($toolRecord?->image_prompt ?? ''));
        $promptDisplay = $savedPrompt !== '' ? $savedPrompt : 'No prompt added yet.';
        $selectedCategory = $toolRecord?->imageStyleCategory;
        $buttonLink = trim((string) ($selectedCategory?->tool_url ?? ''));
        $buttonHref = null;
        if ($buttonLink !== '') {
            if (preg_match('/^(https?:\/\/|mailto:|tel:)/i', $buttonLink) === 1) {
                $buttonHref = $buttonLink;
            } elseif (str_starts_with($buttonLink, '/')) {
                $buttonHref = url($buttonLink);
            }
        }
        $buttonUrlLabel = $buttonHref ?: $buttonLink;
        $relatedTools = collect();
        if ($toolRecord?->platform_id && \Illuminate\Support\Facades\Schema::hasTable('tools')) {
            $relatedTools = \App\Models\Tool::query()
                ->where('platform_id', $toolRecord->platform_id)
                ->where('is_active', true)
                ->where('slug', '!=', $toolRecord->slug)
                ->orderBy('sort_order')
                ->orderBy('label')
                ->limit(8)
                ->get(['slug', 'label']);
        }
    @endphp

    <style>
        .imgStyleTool {
            max-width: 1140px;
            margin: 0 auto;
        }

        .imgStyleHeroCard,
        .imgStyleSectionCard {
            border-radius: 24px;
            padding: 28px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.06);
        }

        .imgStyleHero {
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 24px;
            align-items: center;
        }

        .imgStyleSample {
            border-radius: 22px;
            overflow: hidden;
            background: #eef2ff;
            border: 1px solid #dbe4ee;
            min-height: 320px;
        }

        .imgStyleSample img {
            width: 100%;
            height: 100%;
            min-height: 320px;
            object-fit: cover;
            display: block;
        }

        .imgStyleSampleButton {
            display: block;
            width: 100%;
            padding: 0;
            border: 0;
            background: transparent;
            cursor: zoom-in;
        }

        .imgStyleSampleFallback {
            min-height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 12px;
            padding: 28px;
            color: #475569;
            text-align: center;
            background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 100%);
        }

        .imgStyleBadge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            padding: 8px 14px;
            background: #eef2ff;
            color: #4f46e5;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .imgStyleTitle {
            margin: 14px 0 0 0;
            color: #0f172a;
            font-size: 42px;
            line-height: 1.08;
        }

        .imgStyleLead {
            max-width: 760px;
            margin: 12px 0 0 0;
            color: #64748b;
            font-size: 15px;
            line-height: 1.7;
        }

        .imgPromptActions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 18px;
        }

        .imgBtn {
            border: 0;
            border-radius: 14px;
            padding: 13px 18px;
            font-weight: 800;
            cursor: pointer;
            font-size: 14px;
        }

        .imgBtnPrimary {
            background: #4f46e5;
            color: #ffffff;
        }

        .imgPromptBox {
            margin-top: 24px;
            padding: 18px;
            border-radius: 18px;
            border: 1px solid #e5e7eb;
            background: #f8fafc;
        }

        .imgPromptLabel {
            color: #4f46e5;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .imgPromptText {
            margin: 10px 0 0 0;
            color: #334155;
            font-size: 14px;
            line-height: 1.7;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .imgLinkBtn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .imgPromptActionMeta {
            margin-top: 10px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
            word-break: break-word;
        }

        .imgPromptModal {
            position: fixed;
            inset: 0;
            display: none;
            align-items: flex-start;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.58);
            z-index: 1000;
        }

        .imgPromptModal.is-visible {
            display: flex;
        }

        .imgPromptModalCard {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 420px;
            border-radius: 22px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 28px 70px rgba(15, 23, 42, 0.2);
            padding: 28px 24px;
            text-align: center;
        }

        .imgPromptModalTitle {
            margin: 0;
            color: #0f172a;
            font-size: 24px;
            font-weight: 800;
        }

        .imgPromptModalText {
            margin: 12px 0 0 0;
            color: #64748b;
            font-size: 15px;
            line-height: 1.7;
        }

        .imgPromptModalCount {
            margin-top: 16px;
            color: #4f46e5;
            font-size: 34px;
            line-height: 1;
            font-weight: 900;
        }

        .imgLightbox {
            position: fixed;
            inset: 0;
            display: none;
            align-items: flex-start;
            justify-content: center;
            padding: 32px;
            background: rgba(15, 23, 42, 0.82);
            z-index: 1100;
            overflow: auto;
        }

        .imgLightbox.is-visible {
            display: flex;
        }

        .imgLightboxDialog {
            position: relative;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            width: 100%;
        }

        .imgLightboxImage {
            display: block;
            width: auto;
            height: auto;
            margin: auto;
            max-width: min(1100px, calc(100vw - 64px));
            max-height: calc(100vh - 153px);
            border-radius: 18px;
            box-shadow: 0 28px 70px rgba(15, 23, 42, 0.35);
            object-fit: contain;
        }

        .imgLightboxClose {
            position: fixed;
            top: 20px;
            right: 20px;
            width: 42px;
            height: 42px;
            border: 0;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.72);
            color: #ffffff;
            cursor: pointer;
            font-size: 24px;
            line-height: 1;
        }

        .imgMetaSection {
            margin-top: 24px;
        }

        .imgMetaTitle {
            margin: 0 0 18px 0;
            color: #0f172a;
            font-size: 28px;
            font-weight: 800;
        }

        .imgHowGrid,
        .imgFeaturesGrid,
        .imgRelatedGrid {
            display: grid;
            gap: 18px;
        }

        .imgHowGrid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .imgFeaturesGrid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .imgRelatedGrid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .imgMetaBox,
        .imgRelatedCard {
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            background: #ffffff;
            padding: 20px;
        }

        .imgMetaBox h3,
        .imgRelatedCard span {
            color: #0f172a;
            font-size: 18px;
            font-weight: 800;
        }

        .imgMetaBox p {
            margin: 10px 0 0 0;
            color: #64748b;
            line-height: 1.7;
            font-size: 14px;
        }

        .imgFaqList {
            display: grid;
            gap: 14px;
        }

        .imgFaqItem {
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            background: #ffffff;
            overflow: hidden;
        }

        .imgFaqItem summary {
            cursor: pointer;
            list-style: none;
            padding: 18px 20px;
            font-weight: 800;
            color: #0f172a;
        }

        .imgFaqItem summary::-webkit-details-marker {
            display: none;
        }

        .imgFaqAnswer {
            padding: 0 20px 18px 20px;
            color: #64748b;
            line-height: 1.7;
        }

        .imgRelatedCard {
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .imgRelatedCard:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
        }

        @media (max-width: 1024px) {
            .imgHowGrid,
            .imgFeaturesGrid,
            .imgRelatedGrid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 960px) {
            .imgStyleHero {
                grid-template-columns: 1fr;
            }

            .imgStyleTitle {
                font-size: 34px;
            }
        }

        @media (max-width: 640px) {
            .imgHowGrid,
            .imgFeaturesGrid,
            .imgRelatedGrid {
                grid-template-columns: 1fr;
            }

            .imgStyleHeroCard,
            .imgStyleSectionCard {
                padding: 20px;
            }
        }
    </style>

    <div class="imgStyleTool">
        <div class="imgStyleHeroCard">
            <div class="imgStyleHero">
                <div class="imgStyleSample">
                    @if (! empty($toolRecord?->feature_image_path))
                        <button type="button" class="imgStyleSampleButton js-lightbox-trigger" aria-label="Open image preview">
                            <img src="{{ asset('public/' . $toolRecord->feature_image_path) }}" alt="{{ $toolLabel }} sample style">
                        </button>
                    @else
                        <div class="imgStyleSampleFallback">
                            <i class="fas fa-image" style="font-size: 42px;"></i>
                            <div>Feature image will be added from admin.</div>
                        </div>
                    @endif
                </div>

                <div>
                    <span class="imgStyleBadge"><i class="fas fa-wand-magic-sparkles"></i> Saved Prompt</span>
                    <h1 class="imgStyleTitle">{{ $toolLabel }}</h1>
                    <p class="imgStyleLead">{{ $intro }}</p>
                </div>
            </div>
        </div>

        <div class="imgPromptBox">
            <div class="imgPromptLabel">Prompt</div>
            <p class="imgPromptText">{{ $promptDisplay }}</p>
        </div>

        @if ($buttonHref)
            <div class="imgPromptActions">
                <a href="{{ $buttonHref }}" target="_blank" rel="noopener noreferrer" class="imgBtn imgBtnPrimary imgLinkBtn js-copy-prompt-link" data-prompt="{{ $promptDisplay }}">Try This Prompt</a>
            </div>
        @endif

        <div class="imgPromptModal" id="imgPromptModal" aria-hidden="true">
            <div class="imgPromptModalCard" role="dialog" aria-modal="true" aria-labelledby="imgPromptModalTitle">
                <h2 class="imgPromptModalTitle" id="imgPromptModalTitle">Prompt copied</h2>
                <p class="imgPromptModalText">Redirecting you in <span id="imgPromptModalInlineCount">3</span> seconds.</p>
                <div class="imgPromptModalCount" id="imgPromptModalCount">3</div>
            </div>
        </div>

        @if (! empty($toolRecord?->feature_image_path))
            <div class="imgLightbox" id="imgLightbox" aria-hidden="true">
                <div class="imgLightboxDialog" role="dialog" aria-modal="true" aria-label="{{ $toolLabel }} image preview">
                    <button type="button" class="imgLightboxClose js-lightbox-close" aria-label="Close image preview">&times;</button>
                    <img
                        src="{{ asset('public/' . $toolRecord->feature_image_path) }}"
                        alt="{{ $toolLabel }} full size preview"
                        class="imgLightboxImage"
                    >
                </div>
            </div>
        @endif

        <div class="imgMetaSection">
            <div class="imgStyleSectionCard">
                <h2 class="imgMetaTitle">{{ $howHeading }}</h2>
                <div class="imgHowGrid">
                    @foreach ($howSteps as $index => $step)
                        @if (!empty($step['title']) || !empty($step['description']))
                            <div class="imgMetaBox">
                                <h3>{{ ($index + 1).'. '.($step['title'] ?? '') }}</h3>
                                <p>{{ $step['description'] ?? '' }}</p>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div class="imgMetaSection">
            <div class="imgStyleSectionCard">
                <h2 class="imgMetaTitle">{{ $featuresHeading }}</h2>
                <div class="imgFeaturesGrid">
                    @foreach ($features as $feature)
                        @if (!empty($feature['title']) || !empty($feature['description']))
                            <div class="imgMetaBox">
                                <h3>{{ $feature['title'] ?? '' }}</h3>
                                <p>{{ $feature['description'] ?? '' }}</p>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div class="imgMetaSection">
            <div class="imgStyleSectionCard">
                <h2 class="imgMetaTitle">{{ $faqHeading }}</h2>
                <div class="imgFaqList">
                    @foreach ($faqs as $faq)
                        @if (!empty($faq['question']) || !empty($faq['answer']))
                            <details class="imgFaqItem">
                                <summary>{{ $faq['question'] ?? '' }}</summary>
                                <div class="imgFaqAnswer">{{ $faq['answer'] ?? '' }}</div>
                            </details>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        @if ($relatedTools->isNotEmpty())
            <div class="imgMetaSection">
                <div class="imgStyleSectionCard">
                    <h2 class="imgMetaTitle">Related Image Styles</h2>
                    <div class="imgRelatedGrid">
                        @foreach ($relatedTools as $relatedTool)
                            <a href="{{ url('/'.$relatedTool->slug) }}" class="imgRelatedCard">
                                <span>{{ $relatedTool->label }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script>
        (function () {
            const copyPromptLink = document.querySelector(".js-copy-prompt-link");
            const promptModal = document.getElementById("imgPromptModal");
            const promptModalCount = document.getElementById("imgPromptModalCount");
            const promptModalInlineCount = document.getElementById("imgPromptModalInlineCount");
            const lightbox = document.getElementById("imgLightbox");
            const lightboxTrigger = document.querySelector(".js-lightbox-trigger");
            const lightboxCloseButton = document.querySelector(".js-lightbox-close");
            let redirectTimerId = null;
            let countdownIntervalId = null;

            function copyPromptFallback(prompt) {
                if (!prompt) {
                    return;
                }

                const textarea = document.createElement("textarea");
                textarea.value = prompt;
                textarea.setAttribute("readonly", "readonly");
                textarea.style.position = "fixed";
                textarea.style.opacity = "0";
                textarea.style.pointerEvents = "none";
                document.body.appendChild(textarea);
                textarea.focus();
                textarea.select();

                try {
                    document.execCommand("copy");
                } catch (error) {
                    // Ignore copy fallback errors.
                }

                document.body.removeChild(textarea);
            }

            function updateCountdown(secondsLeft) {
                const value = String(secondsLeft);
                if (promptModalCount) {
                    promptModalCount.textContent = value;
                }

                if (promptModalInlineCount) {
                    promptModalInlineCount.textContent = value;
                }
            }

            function showModal() {
                if (!promptModal) {
                    return;
                }

                promptModal.classList.add("is-visible");
                promptModal.setAttribute("aria-hidden", "false");
            }

            function hideModal() {
                if (!promptModal) {
                    return;
                }

                promptModal.classList.remove("is-visible");
                promptModal.setAttribute("aria-hidden", "true");
            }

            function showLightbox() {
                if (!lightbox) {
                    return;
                }

                lightbox.classList.add("is-visible");
                lightbox.setAttribute("aria-hidden", "false");
                document.body.style.overflow = "hidden";
            }

            function hideLightbox() {
                if (!lightbox) {
                    return;
                }

                lightbox.classList.remove("is-visible");
                lightbox.setAttribute("aria-hidden", "true");
                document.body.style.overflow = "";
            }

            function clearTimers() {
                if (redirectTimerId) {
                    window.clearTimeout(redirectTimerId);
                    redirectTimerId = null;
                }

                if (countdownIntervalId) {
                    window.clearInterval(countdownIntervalId);
                    countdownIntervalId = null;
                }
            }

            if (copyPromptLink) {
                copyPromptLink.addEventListener("click", async function (event) {
                    event.preventDefault();

                    const prompt = this.dataset.prompt || "";
                    const href = this.getAttribute("href");

                    try {
                        if (prompt && navigator.clipboard && typeof navigator.clipboard.writeText === "function") {
                            await navigator.clipboard.writeText(prompt);
                        } else {
                            copyPromptFallback(prompt);
                        }
                    } catch (error) {
                        copyPromptFallback(prompt);
                    }

                    if (href) {
                        clearTimers();
                        updateCountdown(3);
                        showModal();

                        let secondsLeft = 3;
                        countdownIntervalId = window.setInterval(function () {
                            secondsLeft -= 1;

                            if (secondsLeft > 0) {
                                updateCountdown(secondsLeft);
                            }
                        }, 1000);

                        redirectTimerId = window.setTimeout(function () {
                            clearTimers();
                            hideModal();
                            window.open(href, "_blank", "noopener,noreferrer");
                        }, 3000);
                    }
                });
            }

            if (lightboxTrigger) {
                lightboxTrigger.addEventListener("click", function () {
                    showLightbox();
                });
            }

            if (lightboxCloseButton) {
                lightboxCloseButton.addEventListener("click", function () {
                    hideLightbox();
                });
            }

            if (lightbox) {
                lightbox.addEventListener("click", function (event) {
                    if (event.target === lightbox) {
                        hideLightbox();
                    }
                });
            }

            document.addEventListener("keydown", function (event) {
                if (event.key === "Escape") {
                    hideLightbox();
                }
            });
        })();
    </script>
@endsection
