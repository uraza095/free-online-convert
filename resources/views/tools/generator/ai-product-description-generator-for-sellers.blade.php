@extends('layouts.app', ['title' => ($tool['label'] ?? 'AI Product Description Generator for Sellers') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @php
        $platformOptions = [
            ['value' => 'shopify', 'label' => 'Shopify'],
            ['value' => 'daraz', 'label' => 'Daraz'],
            ['value' => 'amazon', 'label' => 'Amazon'],
            ['value' => 'facebook-marketplace', 'label' => 'Facebook Marketplace'],
            ['value' => 'general', 'label' => 'General Store'],
        ];

        $toneOptions = [
            ['value' => 'professional', 'label' => 'Professional'],
            ['value' => 'persuasive', 'label' => 'Persuasive'],
            ['value' => 'friendly', 'label' => 'Friendly'],
            ['value' => 'luxury', 'label' => 'Luxury'],
            ['value' => 'minimal', 'label' => 'Minimal'],
        ];
    @endphp

    <style>
        .pdgWrap {
            max-width: 1120px;
            margin: 0 auto;
        }

        .pdgHero {
            text-align: center;
            margin-bottom: 24px;
        }

        .pdgBadge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            padding: 8px 14px;
            background: rgba(34, 197, 94, 0.1);
            color: #15803d;
            font-weight: 800;
            font-size: 12px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .pdgTitle {
            margin: 14px 0 0 0;
            font-size: 38px;
            line-height: 1.08;
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        .pdgSub {
            max-width: 820px;
            margin: 14px auto 0 auto;
            color: #475569;
            font-size: 15px;
            line-height: 1.65;
        }

        .pdgGrid {
            display: grid;
            grid-template-columns: minmax(0, 400px) minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        @media (max-width: 960px) {
            .pdgGrid {
                grid-template-columns: 1fr;
            }
        }

        .pdgCard {
            background: #ffffff;
            border: 1px solid #e7ecf4;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 14px 40px rgba(15, 23, 42, 0.05);
        }

        .pdgSectionTitle {
            margin: 0 0 14px 0;
            font-size: 18px;
            font-weight: 900;
            color: #0f172a;
        }

        .pdgFieldLabel {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 800;
            color: #334155;
        }

        .pdgField,
        .pdgTextArea {
            width: 100%;
            border: 1px solid #dbe4f0;
            border-radius: 14px;
            padding: 12px 14px;
            background: #ffffff;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .pdgField:focus,
        .pdgTextArea:focus {
            border-color: rgba(34, 197, 94, 0.45);
            box-shadow: 0 14px 30px rgba(34, 197, 94, 0.12);
        }

        .pdgTextArea {
            min-height: 140px;
            resize: vertical;
            line-height: 1.55;
        }

        .pdgFormGrid {
            display: grid;
            gap: 14px;
        }

        .pdgRow2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 640px) {
            .pdgRow2 {
                grid-template-columns: 1fr;
            }
        }

        .pdgBtn {
            width: 100%;
            border: 0;
            border-radius: 14px;
            padding: 14px 16px;
            background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
            color: #ffffff;
            font-size: 16px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 16px 34px rgba(34, 197, 94, 0.22);
        }

        .pdgBtn[disabled] {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .pdgHint {
            margin-top: 12px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #e7ecf4;
            padding: 14px;
            color: #475569;
            font-size: 13px;
            line-height: 1.6;
        }

        .pdgError {
            display: none;
            margin-top: 14px;
            border-radius: 14px;
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #991b1b;
            padding: 12px 14px;
            font-size: 13px;
        }

        .pdgEmpty {
            text-align: center;
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            padding: 40px 18px;
            border: 1px dashed #dbe4f0;
            border-radius: 16px;
            background: linear-gradient(180deg, #fcfcff 0%, #f8fbff 100%);
        }

        .pdgPanels {
            display: grid;
            gap: 14px;
        }

        .pdgResultHead {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
        }

        .pdgResultTitle {
            margin: 0;
            font-size: 24px;
            line-height: 1.2;
            color: #0f172a;
        }

        .pdgCopyBtn {
            border: 1px solid #dbe4f0;
            background: #f8fafc;
            color: #0f172a;
            border-radius: 12px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 800;
            white-space: nowrap;
        }

        .pdgPanel {
            border: 1px solid #e7ecf4;
            border-radius: 16px;
            padding: 16px;
            background: #ffffff;
        }

        .pdgPanelTitle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .pdgPanelTitle h2 {
            margin: 0;
            font-size: 17px;
            color: #0f172a;
        }

        .pdgText {
            color: #334155;
            font-size: 14px;
            line-height: 1.65;
            white-space: pre-wrap;
        }

        .pdgList {
            display: grid;
            gap: 10px;
        }

        .pdgPill {
            border: 1px solid #e7ecf4;
            border-radius: 14px;
            padding: 12px 14px;
            background: #f8fafc;
            color: #0f172a;
            line-height: 1.55;
        }

        .pdgSeoGrid {
            display: grid;
            gap: 10px;
        }
    </style>

    <div class="pdgWrap">
        <div class="pdgHero">
            <div class="pdgBadge">Seller Copywriting</div>
            <h1 class="pdgTitle">{{ $tool['label'] ?? 'AI Product Description Generator for Sellers' }}</h1>
            <p class="pdgSub">
                Turn product details into marketplace-ready descriptions, ad copy, hashtags, and SEO metadata for
                Shopify, Daraz, Amazon, and more.
            </p>
        </div>

        <div class="pdgGrid">
            <div class="pdgCard">
                <h2 class="pdgSectionTitle">Enter Product Information</h2>
                <form id="pdgForm" class="pdgFormGrid" autocomplete="off">
                    <div>
                        <label class="pdgFieldLabel" for="pdgProductName">Product name</label>
                        <input id="pdgProductName" name="product_name" class="pdgField" type="text" placeholder="Example: Stainless Steel Vacuum Water Bottle" required>
                    </div>

                    <div>
                        <label class="pdgFieldLabel" for="pdgProductDetails">Product details</label>
                        <textarea id="pdgProductDetails" name="product_details" class="pdgTextArea" placeholder="Describe materials, features, size, benefits, colors, packaging, and what makes the product valuable." required></textarea>
                    </div>

                    <div>
                        <label class="pdgFieldLabel" for="pdgTargetAudience">Target audience</label>
                        <input id="pdgTargetAudience" name="target_audience" class="pdgField" type="text" placeholder="Example: Gym users, students, travelers, busy professionals">
                    </div>

                    <div class="pdgRow2">
                        <div>
                            <label class="pdgFieldLabel" for="pdgPlatform">Listing platform</label>
                            <select id="pdgPlatform" name="platform" class="pdgField" required>
                                @foreach ($platformOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'shopify')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="pdgFieldLabel" for="pdgTone">Tone</label>
                            <select id="pdgTone" name="tone" class="pdgField" required>
                                @foreach ($toneOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'professional')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <button id="pdgBtn" class="pdgBtn" type="submit">Generate Seller Copy</button>
                </form>

                <div class="pdgHint">
                    Includes:
                    short and long descriptions, 5 key features, 3 ad copies, 10 hashtags, and SEO title, meta description, and keywords.
                </div>

                <div id="pdgError" class="pdgError"></div>
            </div>

            <div class="pdgCard">
                <h2 class="pdgSectionTitle">Generated Content</h2>
                <div id="pdgResults" class="pdgEmpty">
                    Your seller-ready content package will appear here after generation.
                </div>
            </div>
        </div>
    </div>

    <script>
        const pdgForm = document.getElementById("pdgForm");
        const pdgBtn = document.getElementById("pdgBtn");
        const pdgError = document.getElementById("pdgError");
        const pdgResults = document.getElementById("pdgResults");

        function setLoading(isLoading) {
            pdgBtn.disabled = isLoading;
            pdgBtn.textContent = isLoading ? "Generating..." : "Generate Seller Copy";
        }

        function showError(message) {
            pdgError.textContent = message;
            pdgError.style.display = "block";
        }

        function hideError() {
            pdgError.textContent = "";
            pdgError.style.display = "none";
        }

        async function copyText(text, button) {
            try {
                await navigator.clipboard.writeText(String(text || ""));
                if (button) {
                    const original = button.textContent;
                    button.textContent = "Copied";
                    setTimeout(() => {
                        button.textContent = original;
                    }, 900);
                }
            } catch {
                showError("Copy failed. Please copy manually.");
            }
        }

        function createCopyButton(text) {
            const button = document.createElement("button");
            button.type = "button";
            button.className = "pdgCopyBtn";
            button.textContent = "Copy";
            button.addEventListener("click", () => copyText(text, button));
            return button;
        }

        function createPanel(title, contentNode, copyValue) {
            const panel = document.createElement("section");
            panel.className = "pdgPanel";

            const head = document.createElement("div");
            head.className = "pdgPanelTitle";

            const heading = document.createElement("h2");
            heading.textContent = title;
            head.appendChild(heading);

            if (copyValue) {
                head.appendChild(createCopyButton(copyValue));
            }

            panel.appendChild(head);
            panel.appendChild(contentNode);
            return panel;
        }

        function createTextNode(text) {
            const node = document.createElement("div");
            node.className = "pdgText";
            node.textContent = String(text || "");
            return node;
        }

        function createList(items) {
            const list = document.createElement("div");
            list.className = "pdgList";
            for (const item of items) {
                const row = document.createElement("div");
                row.className = "pdgPill";
                row.textContent = String(item || "");
                list.appendChild(row);
            }
            return list;
        }

        function renderResults(result) {
            pdgResults.className = "";
            pdgResults.innerHTML = "";

            const wrapper = document.createElement("div");
            wrapper.className = "pdgPanels";

            const head = document.createElement("div");
            head.className = "pdgResultHead";

            const titleBox = document.createElement("div");
            const title = document.createElement("h2");
            title.className = "pdgResultTitle";
            title.textContent = String(result.headline || "Generated Product Copy");
            titleBox.appendChild(title);
            head.appendChild(titleBox);
            head.appendChild(createCopyButton(buildFullText(result)));

            wrapper.appendChild(head);
            wrapper.appendChild(createPanel("Short Description", createTextNode(result.short_description || ""), result.short_description || ""));
            wrapper.appendChild(createPanel("Long Description", createTextNode(result.long_description || ""), result.long_description || ""));
            wrapper.appendChild(createPanel("Key Features", createList(result.key_features || []), (result.key_features || []).join("\n")));
            wrapper.appendChild(createPanel("Ad Copies", createList(result.ad_copies || []), (result.ad_copies || []).join("\n\n")));
            wrapper.appendChild(createPanel("Hashtags", createList(result.hashtags || []), (result.hashtags || []).join(" ")));

            const seoBox = document.createElement("div");
            seoBox.className = "pdgSeoGrid";
            seoBox.appendChild(createTextNode("SEO Title: " + String(result.seo?.title || "")));
            seoBox.appendChild(createTextNode("Meta Description: " + String(result.seo?.meta_description || "")));
            seoBox.appendChild(createList(result.seo?.keywords || []));
            wrapper.appendChild(createPanel("SEO Optimization", seoBox, buildSeoText(result.seo || {})));

            pdgResults.appendChild(wrapper);
        }

        function buildSeoText(seo) {
            return [
                "SEO Title: " + String(seo.title || ""),
                "Meta Description: " + String(seo.meta_description || ""),
                "Keywords:",
                ...((seo.keywords || []).map((item) => "- " + item)),
            ].join("\n");
        }

        function buildFullText(result) {
            return [
                "Headline: " + String(result.headline || ""),
                "",
                "Short Description:",
                String(result.short_description || ""),
                "",
                "Long Description:",
                String(result.long_description || ""),
                "",
                "Key Features:",
                ...((result.key_features || []).map((item, index) => (index + 1) + ". " + item)),
                "",
                "Ad Copies:",
                ...((result.ad_copies || []).map((item, index) => (index + 1) + ". " + item)),
                "",
                "Hashtags:",
                (result.hashtags || []).join(" "),
                "",
                buildSeoText(result.seo || {}),
            ].join("\n");
        }

        pdgForm.addEventListener("submit", async (event) => {
            event.preventDefault();
            hideError();

            const productName = document.getElementById("pdgProductName").value.trim();
            const productDetails = document.getElementById("pdgProductDetails").value.trim();
            const targetAudience = document.getElementById("pdgTargetAudience").value.trim();
            const platform = document.getElementById("pdgPlatform").value;
            const tone = document.getElementById("pdgTone").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            if (!productName || !productDetails) {
                showError("Please enter the product name and details first.");
                return;
            }

            setLoading(true);
            try {
                const response = await fetch("/api/generator/ai-product-description-generator-for-sellers", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({
                        product_name: productName,
                        product_details: productDetails,
                        target_audience: targetAudience,
                        platform,
                        tone,
                    }),
                });

                const data = await response.json().catch(() => null);
                if (!response.ok || !data || !data.ok || !data.result) {
                    showError((data && data.message) || "Failed to generate seller content.");
                    return;
                }

                renderResults(data.result);
            } catch {
                showError("Network error. Please try again.");
            } finally {
                setLoading(false);
            }
        });
    </script>
@endsection
