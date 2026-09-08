@extends('layouts.app', ['title' => ($tool['label'] ?? 'AI Business Idea Validator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @php
        $industryOptions = [
            ['value' => 'saas', 'label' => 'SaaS'],
            ['value' => 'ecommerce', 'label' => 'Ecommerce'],
            ['value' => 'education', 'label' => 'Education'],
            ['value' => 'health', 'label' => 'Health'],
            ['value' => 'finance', 'label' => 'Finance'],
            ['value' => 'ai', 'label' => 'AI'],
            ['value' => 'marketplace', 'label' => 'Marketplace'],
            ['value' => 'consumer-app', 'label' => 'Consumer App'],
            ['value' => 'services', 'label' => 'Services'],
            ['value' => 'other', 'label' => 'Other'],
        ];

        $stageOptions = [
            ['value' => 'idea', 'label' => 'Idea'],
            ['value' => 'prototype', 'label' => 'Prototype'],
            ['value' => 'mvp', 'label' => 'MVP'],
            ['value' => 'launched', 'label' => 'Launched'],
        ];
    @endphp

    <style>
        .bivWrap {
            max-width: 1140px;
            margin: 0 auto;
        }

        .bivHero {
            text-align: center;
            margin-bottom: 24px;
        }

        .bivBadge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            padding: 8px 14px;
            background: rgba(249, 115, 22, 0.1);
            color: #c2410c;
            font-weight: 800;
            font-size: 12px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .bivTitle {
            margin: 14px 0 0 0;
            font-size: 38px;
            line-height: 1.08;
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        .bivSub {
            max-width: 840px;
            margin: 14px auto 0 auto;
            color: #475569;
            font-size: 15px;
            line-height: 1.65;
        }

        .bivGrid {
            display: grid;
            grid-template-columns: minmax(0, 400px) minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        @media (max-width: 960px) {
            .bivGrid {
                grid-template-columns: 1fr;
            }
        }

        .bivCard {
            background: #ffffff;
            border: 1px solid #e7ecf4;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 14px 40px rgba(15, 23, 42, 0.05);
        }

        .bivSectionTitle {
            margin: 0 0 14px 0;
            font-size: 18px;
            font-weight: 900;
            color: #0f172a;
        }

        .bivFieldLabel {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 800;
            color: #334155;
        }

        .bivField,
        .bivTextArea {
            width: 100%;
            border: 1px solid #dbe4f0;
            border-radius: 14px;
            padding: 12px 14px;
            background: #ffffff;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .bivField:focus,
        .bivTextArea:focus {
            border-color: rgba(249, 115, 22, 0.45);
            box-shadow: 0 14px 30px rgba(249, 115, 22, 0.12);
        }

        .bivTextArea {
            min-height: 170px;
            resize: vertical;
            line-height: 1.55;
        }

        .bivFormGrid {
            display: grid;
            gap: 14px;
        }

        .bivRow2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 640px) {
            .bivRow2 {
                grid-template-columns: 1fr;
            }
        }

        .bivBtn {
            width: 100%;
            border: 0;
            border-radius: 14px;
            padding: 14px 16px;
            background: linear-gradient(135deg, #ea580c 0%, #f97316 100%);
            color: #ffffff;
            font-size: 16px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 16px 34px rgba(249, 115, 22, 0.22);
        }

        .bivBtn[disabled] {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .bivHint {
            margin-top: 12px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #e7ecf4;
            padding: 14px;
            color: #475569;
            font-size: 13px;
            line-height: 1.6;
        }

        .bivError {
            display: none;
            margin-top: 14px;
            border-radius: 14px;
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #991b1b;
            padding: 12px 14px;
            font-size: 13px;
        }

        .bivEmpty {
            text-align: center;
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            padding: 40px 18px;
            border: 1px dashed #dbe4f0;
            border-radius: 16px;
            background: linear-gradient(180deg, #fcfcff 0%, #f8fbff 100%);
        }

        .bivPanels {
            display: grid;
            gap: 14px;
        }

        .bivResultHead {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
        }

        .bivResultTitle {
            margin: 0;
            font-size: 24px;
            line-height: 1.2;
            color: #0f172a;
        }

        .bivScore {
            display: inline-flex;
            margin-top: 10px;
            border-radius: 999px;
            padding: 8px 12px;
            background: rgba(249, 115, 22, 0.1);
            color: #c2410c;
            font-size: 13px;
            font-weight: 800;
        }

        .bivCopyBtn {
            border: 1px solid #dbe4f0;
            background: #f8fafc;
            color: #0f172a;
            border-radius: 12px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 800;
            white-space: nowrap;
        }

        .bivPanel {
            border: 1px solid #e7ecf4;
            border-radius: 16px;
            padding: 16px;
            background: #ffffff;
        }

        .bivPanelTitle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .bivPanelTitle h2 {
            margin: 0;
            font-size: 17px;
            color: #0f172a;
        }

        .bivText {
            color: #334155;
            font-size: 14px;
            line-height: 1.65;
            white-space: pre-wrap;
        }

        .bivList {
            display: grid;
            gap: 10px;
        }

        .bivPill {
            border: 1px solid #e7ecf4;
            border-radius: 14px;
            padding: 12px 14px;
            background: #f8fafc;
            color: #0f172a;
            line-height: 1.55;
        }

        .bivCompCard {
            border: 1px solid #e7ecf4;
            border-radius: 16px;
            padding: 14px;
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
        }

        .bivCompCard h3 {
            margin: 0 0 8px 0;
            font-size: 15px;
            color: #0f172a;
        }
    </style>

    <div class="bivWrap">
        <div class="bivHero">
            <div class="bivBadge">Founder Analysis</div>
            <h1 class="bivTitle">{{ $tool['label'] ?? 'AI Business Idea Validator' }}</h1>
            <p class="bivSub">
                Enter your startup or business idea and get AI-powered validation with market fit analysis, risk review,
                idea improvements, competitor thinking, related idea expansion, and investor-ready pitch output.
            </p>
        </div>

        <div class="bivGrid">
            <div class="bivCard">
                <h2 class="bivSectionTitle">Describe Your Idea</h2>
                <form id="bivForm" class="bivFormGrid" autocomplete="off">
                    <div>
                        <label class="bivFieldLabel" for="bivIdea">Business idea</label>
                        <textarea id="bivIdea" name="idea" class="bivTextArea" placeholder="Example: An AI tool for small restaurants that predicts inventory shortages and auto-generates supplier orders to reduce waste and stockouts." required></textarea>
                    </div>

                    <div>
                        <label class="bivFieldLabel" for="bivCustomer">Target customer</label>
                        <input id="bivCustomer" name="target_customer" class="bivField" type="text" placeholder="Example: Small restaurant owners with 1 to 5 locations">
                    </div>

                    <div class="bivRow2">
                        <div>
                            <label class="bivFieldLabel" for="bivIndustry">Industry</label>
                            <select id="bivIndustry" name="industry" class="bivField" required>
                                @foreach ($industryOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'saas')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="bivFieldLabel" for="bivStage">Stage</label>
                            <select id="bivStage" name="stage" class="bivField" required>
                                @foreach ($stageOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'idea')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <button id="bivBtn" class="bivBtn" type="submit">Validate Business Idea</button>
                </form>

                <div class="bivHint">
                    Includes:
                    market fit score, strengths, risks, improvements, competitor analysis, adjacent idea library, pitch deck outline, and investor-ready one-liner export.
                </div>

                <div id="bivError" class="bivError"></div>
            </div>

            <div class="bivCard">
                <h2 class="bivSectionTitle">Validation Output</h2>
                <div id="bivResults" class="bivEmpty">
                    Your business idea validation package will appear here after generation.
                </div>
            </div>
        </div>
    </div>

    <script>
        const bivForm = document.getElementById("bivForm");
        const bivBtn = document.getElementById("bivBtn");
        const bivError = document.getElementById("bivError");
        const bivResults = document.getElementById("bivResults");

        function setLoading(isLoading) {
            bivBtn.disabled = isLoading;
            bivBtn.textContent = isLoading ? "Analyzing..." : "Validate Business Idea";
        }

        function showError(message) {
            bivError.textContent = message;
            bivError.style.display = "block";
        }

        function hideError() {
            bivError.textContent = "";
            bivError.style.display = "none";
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
            button.className = "bivCopyBtn";
            button.textContent = "Copy";
            button.addEventListener("click", () => copyText(text, button));
            return button;
        }

        function createPanel(title, contentNode, copyValue) {
            const panel = document.createElement("section");
            panel.className = "bivPanel";

            const head = document.createElement("div");
            head.className = "bivPanelTitle";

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
            node.className = "bivText";
            node.textContent = String(text || "");
            return node;
        }

        function createList(items) {
            const list = document.createElement("div");
            list.className = "bivList";
            for (const item of items) {
                const row = document.createElement("div");
                row.className = "bivPill";
                row.textContent = String(item || "");
                list.appendChild(row);
            }
            return list;
        }

        function renderResults(result) {
            bivResults.className = "";
            bivResults.innerHTML = "";

            const wrapper = document.createElement("div");
            wrapper.className = "bivPanels";

            const head = document.createElement("div");
            head.className = "bivResultHead";

            const titleBox = document.createElement("div");
            const title = document.createElement("h2");
            title.className = "bivResultTitle";
            title.textContent = String(result.headline || "AI Business Idea Validator");
            titleBox.appendChild(title);

            const score = document.createElement("div");
            score.className = "bivScore";
            score.textContent = "Market Fit Score: " + String(result.market_fit_score || "");
            titleBox.appendChild(score);

            head.appendChild(titleBox);
            head.appendChild(createCopyButton(buildFullText(result)));

            wrapper.appendChild(head);
            wrapper.appendChild(createPanel("Idea Summary", createTextNode(result.idea_summary || ""), result.idea_summary || ""));
            wrapper.appendChild(createPanel("Market Fit Analysis", createTextNode(result.market_fit_analysis || ""), result.market_fit_analysis || ""));
            wrapper.appendChild(createPanel("Strengths", createList(result.strengths || []), (result.strengths || []).join("\n")));
            wrapper.appendChild(createPanel("Risks", createList(result.risks || []), (result.risks || []).join("\n")));
            wrapper.appendChild(createPanel("Improvements", createList(result.improvements || []), (result.improvements || []).join("\n")));

            const competitorsBox = document.createElement("div");
            competitorsBox.className = "bivList";
            for (const item of (result.competitor_analysis || [])) {
                const card = document.createElement("div");
                card.className = "bivCompCard";

                const titleNode = document.createElement("h3");
                titleNode.textContent = String(item.competitor_type || "");
                card.appendChild(titleNode);

                const threat = document.createElement("div");
                threat.className = "bivText";
                threat.textContent = "Threat: " + String(item.threat || "");
                card.appendChild(threat);

                const differentiation = document.createElement("div");
                differentiation.className = "bivText";
                differentiation.style.marginTop = "8px";
                differentiation.textContent = "Differentiation: " + String(item.differentiation || "");
                card.appendChild(differentiation);

                competitorsBox.appendChild(card);
            }
            wrapper.appendChild(createPanel("Competitor Analysis", competitorsBox, buildCompetitorText(result.competitor_analysis || [])));
            wrapper.appendChild(createPanel("Idea Library", createList(result.idea_library || []), (result.idea_library || []).join("\n")));
            wrapper.appendChild(createPanel("Pitch Deck Outline", createList(result.pitch_deck_outline || []), (result.pitch_deck_outline || []).join("\n")));

            const exportBox = document.createElement("div");
            exportBox.className = "bivList";
            exportBox.appendChild(createTextNode("One-liner: " + String(result.investor_ready_export?.one_liner || "")));
            exportBox.appendChild(createTextNode("Problem: " + String(result.investor_ready_export?.problem || "")));
            exportBox.appendChild(createTextNode("Solution: " + String(result.investor_ready_export?.solution || "")));
            exportBox.appendChild(createTextNode("Traction hint: " + String(result.investor_ready_export?.traction_hint || "")));
            wrapper.appendChild(createPanel("Investor-Ready Export", exportBox, buildInvestorText(result.investor_ready_export || {})));

            bivResults.appendChild(wrapper);
        }

        function buildCompetitorText(items) {
            return (items || []).map((item, index) => {
                return [
                    "Competitor " + (index + 1) + ": " + String(item.competitor_type || ""),
                    "Threat: " + String(item.threat || ""),
                    "Differentiation: " + String(item.differentiation || ""),
                ].join("\n");
            }).join("\n\n");
        }

        function buildInvestorText(item) {
            return [
                "One-liner: " + String(item.one_liner || ""),
                "Problem: " + String(item.problem || ""),
                "Solution: " + String(item.solution || ""),
                "Traction hint: " + String(item.traction_hint || ""),
            ].join("\n");
        }

        function buildFullText(result) {
            return [
                "Headline: " + String(result.headline || ""),
                "Market Fit Score: " + String(result.market_fit_score || ""),
                "",
                "Idea Summary:",
                String(result.idea_summary || ""),
                "",
                "Market Fit Analysis:",
                String(result.market_fit_analysis || ""),
                "",
                "Strengths:",
                ...((result.strengths || []).map((item, index) => (index + 1) + ". " + item)),
                "",
                "Risks:",
                ...((result.risks || []).map((item, index) => (index + 1) + ". " + item)),
                "",
                "Improvements:",
                ...((result.improvements || []).map((item, index) => (index + 1) + ". " + item)),
                "",
                "Competitor Analysis:",
                buildCompetitorText(result.competitor_analysis || []),
                "",
                "Idea Library:",
                ...((result.idea_library || []).map((item, index) => (index + 1) + ". " + item)),
                "",
                "Pitch Deck Outline:",
                ...((result.pitch_deck_outline || []).map((item, index) => (index + 1) + ". " + item)),
                "",
                "Investor-Ready Export:",
                buildInvestorText(result.investor_ready_export || {}),
            ].join("\n");
        }

        bivForm.addEventListener("submit", async (event) => {
            event.preventDefault();
            hideError();

            const idea = document.getElementById("bivIdea").value.trim();
            const targetCustomer = document.getElementById("bivCustomer").value.trim();
            const industry = document.getElementById("bivIndustry").value;
            const stage = document.getElementById("bivStage").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            if (!idea) {
                showError("Please enter your business idea first.");
                return;
            }

            setLoading(true);
            try {
                const response = await fetch("/api/generator/ai-business-idea-validator", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({
                        idea,
                        target_customer: targetCustomer,
                        industry,
                        stage,
                    }),
                });

                const data = await response.json().catch(() => null);
                if (!response.ok || !data || !data.ok || !data.result) {
                    showError((data && data.message) || "Failed to validate the business idea.");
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
