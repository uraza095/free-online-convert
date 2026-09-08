@extends('layouts.app', ['title' => 'Instagram Post Generator - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @php
        $styles = [
            ['value' => 'editorial', 'label' => 'Editorial'],
            ['value' => 'minimal', 'label' => 'Minimal'],
            ['value' => 'luxury', 'label' => 'Luxury'],
            ['value' => 'modern', 'label' => 'Modern'],
            ['value' => 'playful', 'label' => 'Playful'],
            ['value' => 'bold', 'label' => 'Bold'],
            ['value' => 'cinematic', 'label' => 'Cinematic'],
            ['value' => 'illustration', 'label' => 'Illustration'],
        ];

        $moods = [
            ['value' => 'clean', 'label' => 'Clean'],
            ['value' => 'energetic', 'label' => 'Energetic'],
            ['value' => 'elegant', 'label' => 'Elegant'],
            ['value' => 'cozy', 'label' => 'Cozy'],
            ['value' => 'premium', 'label' => 'Premium'],
            ['value' => 'dramatic', 'label' => 'Dramatic'],
            ['value' => 'bright', 'label' => 'Bright'],
            ['value' => 'trendy', 'label' => 'Trendy'],
        ];

        $formats = [
            ['value' => 'square', 'label' => 'Square Post', 'hint' => 'Best for classic feed posts'],
            ['value' => 'portrait', 'label' => 'Portrait Post', 'hint' => 'Takes more vertical feed space'],
            ['value' => 'landscape', 'label' => 'Landscape Post', 'hint' => 'Good for banners and showcases'],
        ];

        $examples = [
            'Luxury skincare jar on a marble pedestal with soft pink lighting, rose petals, subtle shadows, premium beauty campaign',
            'Streetwear sneaker launch post with bold neon lighting, smoky background, floating product display, energetic urban mood',
            'Cozy cafe breakfast Instagram post with pancakes, coffee, warm sunlight, natural wood table, lifestyle photography',
            'Modern real estate promo for a luxury apartment interior, clean typography space, elegant neutral tones, magazine look',
        ];
    @endphp

    <style>
        .igPostWrap {
            max-width: 1140px;
            margin: 0 auto;
        }

        .igPostHero {
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(340px, 0.95fr);
            gap: 24px;
            align-items: stretch;
        }

        .igPostCard {
            background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 22px;
            padding: 24px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.05);
        }

        .igPostBadge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: linear-gradient(135deg, rgba(244, 114, 182, 0.15) 0%, rgba(99, 102, 241, 0.12) 100%);
            color: #be185d;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .igPostTitle {
            margin: 16px 0 0 0;
            font-size: 40px;
            line-height: 1.05;
            letter-spacing: -0.03em;
            color: #0f172a;
        }

        .igPostSub {
            margin: 14px 0 0 0;
            color: #475569;
            font-size: 15px;
            line-height: 1.7;
            max-width: 720px;
        }

        .igPostForm {
            margin-top: 22px;
            display: grid;
            gap: 14px;
        }

        .igPostGrid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .igPostFieldWrap {
            display: grid;
            gap: 8px;
        }

        .igPostLabel {
            font-size: 13px;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .igPostField,
        .igPostSelect,
        .igPostTextarea {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px 16px;
            font-size: 14px;
            background: #ffffff;
            color: #0f172a;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .igPostField:focus,
        .igPostSelect:focus,
        .igPostTextarea:focus {
            border-color: rgba(79, 70, 229, 0.32);
            box-shadow: 0 12px 28px rgba(79, 70, 229, 0.1);
        }

        .igPostTextarea {
            min-height: 170px;
            resize: vertical;
        }

        .igPostHint {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .igPostExamples {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .igPostChip {
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            background: #ffffff;
            padding: 10px 14px;
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            cursor: pointer;
        }

        .igPostActions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 4px;
        }

        .igPostBtn {
            border: 0;
            border-radius: 14px;
            padding: 14px 18px;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
        }

        .igPostBtnPrimary {
            background: linear-gradient(135deg, #f43f5e 0%, #8b5cf6 100%);
            color: #ffffff;
            box-shadow: 0 14px 28px rgba(244, 63, 94, 0.16);
        }

        .igPostBtnMuted {
            background: #f8fafc;
            color: #0f172a;
            border: 1px solid #e2e8f0;
        }

        .igPostBtn[disabled] {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .igPostError {
            display: none;
            margin-top: 10px;
            border-radius: 14px;
            border: 1px solid rgba(239, 68, 68, 0.22);
            background: rgba(254, 242, 242, 0.95);
            color: #991b1b;
            padding: 12px 14px;
            font-size: 14px;
        }

        .igPostStatus {
            min-height: 22px;
            margin-top: 8px;
            color: #475569;
            font-size: 14px;
            font-weight: 600;
        }

        .igPostPreviewCard {
            display: flex;
            flex-direction: column;
        }

        .igPostPreviewHead {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .igPostPreviewTitle {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
        }

        .igPostPreviewSub {
            margin: 8px 0 0 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .igPostPreviewFrame {
            margin-top: 18px;
            flex: 1;
            min-height: 420px;
            border-radius: 22px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            background:
                radial-gradient(circle at top left, rgba(255, 255, 255, 0.18), transparent 32%),
                linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #be185d 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .igPostPreviewImg {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            background: #ffffff;
        }

        .igPostPreviewImg[hidden] {
            display: none !important;
        }

        .igPostPlaceholder {
            padding: 28px;
            text-align: center;
            color: rgba(255, 255, 255, 0.84);
            line-height: 1.7;
            max-width: 320px;
        }

        .igPostMeta {
            margin-top: 16px;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .igPostMetaCard {
            border: 1px solid #eef2f7;
            border-radius: 16px;
            padding: 14px 16px;
            background: #f8fafc;
        }

        .igPostMetaLabel {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-weight: 800;
            color: #64748b;
        }

        .igPostMetaValue {
            margin-top: 6px;
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            word-break: break-word;
        }

        .igPostPromptBox {
            margin-top: 16px;
            border: 1px solid #eef2f7;
            border-radius: 16px;
            background: #ffffff;
            padding: 16px;
        }

        .igPostPromptTitle {
            margin: 0;
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
        }

        .igPostPromptText {
            margin: 10px 0 0 0;
            color: #475569;
            font-size: 14px;
            line-height: 1.7;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .igPostInfoGrid {
            margin-top: 24px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .igPostInfoCard {
            border: 1px solid #eef2f7;
            border-radius: 18px;
            background: #ffffff;
            padding: 20px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
        }

        .igPostInfoCard h3 {
            margin: 0;
            font-size: 18px;
            color: #0f172a;
        }

        .igPostInfoCard p {
            margin: 10px 0 0 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        @media (max-width: 960px) {
            .igPostHero,
            .igPostInfoGrid,
            .igPostGrid {
                grid-template-columns: 1fr;
            }

            .igPostPreviewFrame {
                min-height: 360px;
            }
        }

        @media (max-width: 640px) {
            .igPostTitle {
                font-size: 32px;
            }

            .igPostMeta {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="igPostWrap">
        <div class="igPostHero">
            <section class="igPostCard">
                <span class="igPostBadge"><i class="fab fa-instagram"></i> Instagram AI Tool</span>
                <h1 class="igPostTitle">Instagram Post Generator</h1>
                <p class="igPostSub">Describe the image you want, choose a style and mood, and generate an Instagram-ready post visual with OpenAI.</p>

                <form id="igPostForm" class="igPostForm" autocomplete="off">
                    <div class="igPostFieldWrap">
                        <label class="igPostLabel" for="igPostDetails">Image Details</label>
                        <textarea
                            id="igPostDetails"
                            class="igPostTextarea"
                            placeholder="Describe the Instagram post image you want to create..."
                            required
                        >{{ $examples[0] }}</textarea>
                        <div class="igPostHint">Include the subject, background, lighting, composition, props, and overall campaign vibe for better results.</div>
                    </div>

                    <div class="igPostExamples">
                        @foreach ($examples as $example)
                            <button type="button" class="igPostChip" data-example="{{ $example }}">Use Example</button>
                        @endforeach
                    </div>

                    <div class="igPostGrid">
                        <div class="igPostFieldWrap">
                            <label class="igPostLabel" for="igPostStyle">Style</label>
                            <select id="igPostStyle" class="igPostSelect" required>
                                @foreach ($styles as $style)
                                    <option value="{{ $style['value'] }}" @selected($style['value'] === 'editorial')>{{ $style['label'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="igPostFieldWrap">
                            <label class="igPostLabel" for="igPostMood">Mood</label>
                            <select id="igPostMood" class="igPostSelect" required>
                                @foreach ($moods as $mood)
                                    <option value="{{ $mood['value'] }}" @selected($mood['value'] === 'premium')>{{ $mood['label'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="igPostFieldWrap">
                            <label class="igPostLabel" for="igPostFormat">Format</label>
                            <select id="igPostFormat" class="igPostSelect" required>
                                @foreach ($formats as $format)
                                    <option value="{{ $format['value'] }}" @selected($format['value'] === 'square')>{{ $format['label'] }} - {{ $format['hint'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="igPostFieldWrap">
                            <label class="igPostLabel" for="igPostColors">Brand Colors</label>
                            <input id="igPostColors" class="igPostField" type="text" maxlength="160" placeholder="e.g. blush pink, gold, white">
                        </div>
                    </div>

                    <div class="igPostFieldWrap">
                        <label class="igPostLabel" for="igPostTextOverlay">Optional Text Overlay</label>
                        <input id="igPostTextOverlay" class="igPostField" type="text" maxlength="120" placeholder="e.g. New Collection, Grand Opening, Summer Sale">
                        <div class="igPostHint">Short phrases work best. Image models may not render long text perfectly.</div>
                    </div>

                    <div class="igPostActions">
                        <button id="igPostGenerateBtn" class="igPostBtn igPostBtnPrimary" type="submit">Generate Instagram Post</button>
                        <button id="igPostResetBtn" class="igPostBtn igPostBtnMuted" type="button">Reset</button>
                        <a id="igPostDownloadBtn" class="igPostBtn igPostBtnMuted" href="#" download="instagram-post.png" aria-disabled="true">Download Image</a>
                    </div>
                </form>

                <div id="igPostError" class="igPostError"></div>
                <div id="igPostStatus" class="igPostStatus"></div>
            </section>

            <section class="igPostCard igPostPreviewCard">
                <div class="igPostPreviewHead">
                    <div>
                        <h2 class="igPostPreviewTitle">Generated Preview</h2>
                        <p class="igPostPreviewSub">Your Instagram post image appears here after generation. You can preview it and download the result instantly.</p>
                    </div>
                </div>

                <div class="igPostPreviewFrame">
                    <img id="igPostPreviewImg" class="igPostPreviewImg" alt="Generated Instagram post preview" hidden>
                    <div id="igPostPlaceholder" class="igPostPlaceholder">
                        Describe a post idea, generate it with OpenAI, and your Instagram-ready visual will appear here.
                    </div>
                </div>

                <div class="igPostMeta">
                    <div class="igPostMetaCard">
                        <div class="igPostMetaLabel">Format</div>
                        <div id="igPostMetaFormat" class="igPostMetaValue">Square</div>
                    </div>
                    <div class="igPostMetaCard">
                        <div class="igPostMetaLabel">Output Size</div>
                        <div id="igPostMetaSize" class="igPostMetaValue">1024x1024</div>
                    </div>
                </div>

                <div class="igPostPromptBox">
                    <h3 class="igPostPromptTitle">OpenAI Revised Prompt</h3>
                    <p id="igPostPromptText" class="igPostPromptText">No prompt returned yet.</p>
                </div>
            </section>
        </div>

        <section class="igPostInfoGrid">
            <div class="igPostInfoCard">
                <h3>How To Use</h3>
                <p>Write detailed visual instructions, pick the desired style and mood, then generate a polished image you can use as an Instagram post.</p>
            </div>
            <div class="igPostInfoCard">
                <h3>Prompt Tips</h3>
                <p>Specify the subject, camera angle, scene, lighting, props, and color direction. Better prompt detail usually produces stronger post concepts.</p>
            </div>
            <div class="igPostInfoCard">
                <h3>Best For</h3>
                <p>Create promo creatives, product posts, lifestyle visuals, launch announcements, quote graphics, and branded campaign imagery for Instagram.</p>
            </div>
        </section>
    </div>

    <script>
        (function () {
            const form = document.getElementById("igPostForm");
            const details = document.getElementById("igPostDetails");
            const style = document.getElementById("igPostStyle");
            const mood = document.getElementById("igPostMood");
            const format = document.getElementById("igPostFormat");
            const colors = document.getElementById("igPostColors");
            const textOverlay = document.getElementById("igPostTextOverlay");
            const generateBtn = document.getElementById("igPostGenerateBtn");
            const resetBtn = document.getElementById("igPostResetBtn");
            const downloadBtn = document.getElementById("igPostDownloadBtn");
            const errorBox = document.getElementById("igPostError");
            const statusBox = document.getElementById("igPostStatus");
            const previewImg = document.getElementById("igPostPreviewImg");
            const placeholder = document.getElementById("igPostPlaceholder");
            const metaFormat = document.getElementById("igPostMetaFormat");
            const metaSize = document.getElementById("igPostMetaSize");
            const promptText = document.getElementById("igPostPromptText");
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";
            const exampleButtons = Array.from(document.querySelectorAll("[data-example]"));

            function setLoading(isLoading) {
                generateBtn.disabled = isLoading;
                resetBtn.disabled = isLoading;
                generateBtn.textContent = isLoading ? "Generating..." : "Generate Instagram Post";
            }

            function showError(message) {
                errorBox.textContent = message;
                errorBox.style.display = "block";
            }

            function hideError() {
                errorBox.textContent = "";
                errorBox.style.display = "none";
            }

            function setStatus(message) {
                statusBox.textContent = message;
            }

            function setDownloadState(enabled, href) {
                if (enabled && href) {
                    downloadBtn.href = href;
                    downloadBtn.setAttribute("aria-disabled", "false");
                    downloadBtn.style.pointerEvents = "";
                    downloadBtn.style.opacity = "1";
                } else {
                    downloadBtn.href = "#";
                    downloadBtn.setAttribute("aria-disabled", "true");
                    downloadBtn.style.pointerEvents = "none";
                    downloadBtn.style.opacity = "0.65";
                }
            }

            function titleCase(value) {
                return String(value || "")
                    .split("-")
                    .map(function (part) {
                        return part ? part.charAt(0).toUpperCase() + part.slice(1) : "";
                    })
                    .join(" ");
            }

            exampleButtons.forEach(function (button) {
                button.addEventListener("click", function () {
                    details.value = button.getAttribute("data-example") || "";
                    details.focus();
                });
            });

            resetBtn.addEventListener("click", function () {
                form.reset();
                details.value = @json($examples[0]);
                style.value = "editorial";
                mood.value = "premium";
                format.value = "square";
                hideError();
                setStatus("");
                previewImg.hidden = true;
                previewImg.removeAttribute("src");
                placeholder.hidden = false;
                metaFormat.textContent = "Square";
                metaSize.textContent = "1024x1024";
                promptText.textContent = "No prompt returned yet.";
                setDownloadState(false);
            });

            setDownloadState(false);

            form.addEventListener("submit", async function (event) {
                event.preventDefault();
                hideError();
                setStatus("Generating your Instagram post image...");
                setLoading(true);
                setDownloadState(false);

                try {
                    const response = await fetch("/api/instagram/post-generator", {
                        method: "POST",
                        headers: {
                            "content-type": "application/json",
                            accept: "application/json",
                            "x-requested-with": "XMLHttpRequest",
                            "X-CSRF-TOKEN": csrfToken,
                        },
                        body: JSON.stringify({
                            details: details.value,
                            style: style.value,
                            mood: mood.value,
                            format: format.value,
                            brand_colors: colors.value,
                            text_overlay: textOverlay.value,
                        }),
                    });

                    const data = await response.json().catch(function () {
                        return {};
                    });

                    if (!response.ok || !data.ok || !data.image_data_url) {
                        throw new Error(data.message || "Failed to generate Instagram post image.");
                    }

                    previewImg.src = data.image_data_url;
                    previewImg.hidden = false;
                    placeholder.hidden = true;
                    metaFormat.textContent = titleCase(data.format || format.value);
                    metaSize.textContent = String(data.size || "1024x1024");
                    promptText.textContent = data.revised_prompt || "No revised prompt returned.";
                    setDownloadState(true, data.image_data_url);
                    setStatus("Image generated successfully. You can now download it.");
                } catch (error) {
                    showError(error instanceof Error ? error.message : "Something went wrong while generating the image.");
                    setStatus("");
                } finally {
                    setLoading(false);
                }
            });
        })();
    </script>
@endsection
