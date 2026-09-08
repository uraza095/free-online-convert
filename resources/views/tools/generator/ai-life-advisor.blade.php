@extends('layouts.app', ['title' => ($tool['label'] ?? 'AI Life Advisor') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @php
        $urgencyOptions = [
            ['value' => 'low', 'label' => 'Low'],
            ['value' => 'medium', 'label' => 'Medium'],
            ['value' => 'high', 'label' => 'High'],
        ];

        $styleOptions = [
            ['value' => 'balanced', 'label' => 'Balanced'],
            ['value' => 'direct', 'label' => 'Direct'],
            ['value' => 'practical', 'label' => 'Practical'],
            ['value' => 'empathetic', 'label' => 'Empathetic'],
            ['value' => 'strategic', 'label' => 'Strategic'],
        ];
    @endphp

    <style>
        .lifeWrap {
            max-width: 1120px;
            margin: 0 auto;
        }

        .lifeHero {
            text-align: center;
            margin-bottom: 24px;
        }

        .lifeBadge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            padding: 8px 14px;
            background: rgba(14, 165, 233, 0.1);
            color: #0369a1;
            font-weight: 800;
            font-size: 12px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .lifeTitle {
            margin: 14px 0 0 0;
            font-size: 38px;
            line-height: 1.08;
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        .lifeSub {
            max-width: 780px;
            margin: 14px auto 0 auto;
            color: #475569;
            font-size: 15px;
            line-height: 1.65;
        }

        .lifeGrid {
            display: grid;
            grid-template-columns: minmax(0, 400px) minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        @media (max-width: 960px) {
            .lifeGrid {
                grid-template-columns: 1fr;
            }
        }

        .lifeCard {
            background: #ffffff;
            border: 1px solid #e7ecf4;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 14px 40px rgba(15, 23, 42, 0.05);
        }

        .lifeSectionTitle {
            margin: 0 0 14px 0;
            font-size: 18px;
            font-weight: 900;
            color: #0f172a;
        }

        .lifeFieldLabel {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 800;
            color: #334155;
        }

        .lifeField,
        .lifeTextArea {
            width: 100%;
            border: 1px solid #dbe4f0;
            border-radius: 14px;
            padding: 12px 14px;
            background: #ffffff;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .lifeField:focus,
        .lifeTextArea:focus {
            border-color: rgba(14, 165, 233, 0.45);
            box-shadow: 0 14px 30px rgba(14, 165, 233, 0.12);
        }

        .lifeTextArea {
            min-height: 150px;
            resize: vertical;
            line-height: 1.55;
        }

        .lifeFormGrid {
            display: grid;
            gap: 14px;
        }

        .lifeRow2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 640px) {
            .lifeRow2 {
                grid-template-columns: 1fr;
            }
        }

        .lifeBtn {
            width: 100%;
            border: 0;
            border-radius: 14px;
            padding: 14px 16px;
            background: linear-gradient(135deg, #0284c7 0%, #0ea5e9 100%);
            color: #ffffff;
            font-size: 16px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 16px 34px rgba(14, 165, 233, 0.22);
        }

        .lifeBtn[disabled] {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .lifeHint {
            margin-top: 12px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #e7ecf4;
            padding: 14px;
            color: #475569;
            font-size: 13px;
            line-height: 1.6;
        }

        .lifeError {
            display: none;
            margin-top: 14px;
            border-radius: 14px;
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #991b1b;
            padding: 12px 14px;
            font-size: 13px;
        }

        .lifeEmpty {
            text-align: center;
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            padding: 40px 18px;
            border: 1px dashed #dbe4f0;
            border-radius: 16px;
            background: linear-gradient(180deg, #fcfcff 0%, #f8fbff 100%);
        }

        .lifePanels {
            display: grid;
            gap: 14px;
        }

        .lifeResultHead {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
        }

        .lifeResultTitle {
            margin: 0;
            font-size: 24px;
            line-height: 1.2;
            color: #0f172a;
        }

        .lifeCopyBtn {
            border: 1px solid #dbe4f0;
            background: #f8fafc;
            color: #0f172a;
            border-radius: 12px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 800;
            white-space: nowrap;
        }

        .lifePanel {
            border: 1px solid #e7ecf4;
            border-radius: 16px;
            padding: 16px;
            background: #ffffff;
        }

        .lifePanelTitle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .lifePanelTitle h2 {
            margin: 0;
            font-size: 17px;
            color: #0f172a;
        }

        .lifeText {
            color: #334155;
            font-size: 14px;
            line-height: 1.65;
            white-space: pre-wrap;
        }

        .lifeList {
            display: grid;
            gap: 10px;
        }

        .lifePill {
            border: 1px solid #e7ecf4;
            border-radius: 14px;
            padding: 12px 14px;
            background: #f8fafc;
            color: #0f172a;
            line-height: 1.55;
        }

        .lifeOption {
            border: 1px solid #e7ecf4;
            border-radius: 16px;
            padding: 14px;
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
        }

        .lifeOptionTitle {
            margin: 0 0 10px 0;
            font-size: 16px;
            color: #0f172a;
        }

        .lifeMiniGrid {
            display: grid;
            gap: 10px;
            margin-top: 10px;
        }

        .lifeOutcome {
            border: 1px solid #e7ecf4;
            border-radius: 16px;
            padding: 14px;
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
        }

        .lifeOutcomeTag {
            display: inline-block;
            margin-bottom: 10px;
            border-radius: 999px;
            padding: 6px 10px;
            background: rgba(14, 165, 233, 0.1);
            color: #0369a1;
            font-size: 12px;
            font-weight: 800;
        }
    </style>

    <div class="lifeWrap">
        <div class="lifeHero">
            <div class="lifeBadge">Decision-Making App</div>
            <h1 class="lifeTitle">{{ $tool['label'] ?? 'AI Life Advisor' }}</h1>
            <p class="lifeSub">
                Describe your situation and get structured advice with a clear recommendation, pros and cons,
                practical next steps, and future outcome simulation for different paths.
            </p>
        </div>

        <div class="lifeGrid">
            <div class="lifeCard">
                <h2 class="lifeSectionTitle">Describe Your Situation</h2>
                <form id="lifeForm" class="lifeFormGrid" autocomplete="off">
                    <div>
                        <label class="lifeFieldLabel" for="lifeProblem">What problem are you facing?</label>
                        <textarea id="lifeProblem" name="problem" class="lifeTextArea" placeholder="Example: I have a stable job offer in my city, but I also want to move abroad to try building a business. I do not know which path is smarter right now." required></textarea>
                    </div>

                    <div>
                        <label class="lifeFieldLabel" for="lifeContext">Extra context</label>
                        <textarea id="lifeContext" name="context" class="lifeTextArea" placeholder="Add any important details such as finances, family situation, time pressure, goals, or fears."></textarea>
                    </div>

                    <div class="lifeRow2">
                        <div>
                            <label class="lifeFieldLabel" for="lifeUrgency">Urgency</label>
                            <select id="lifeUrgency" name="urgency" class="lifeField" required>
                                @foreach ($urgencyOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'medium')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="lifeFieldLabel" for="lifeStyle">Advice style</label>
                            <select id="lifeStyle" name="style" class="lifeField" required>
                                @foreach ($styleOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'balanced')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <button id="lifeBtn" class="lifeBtn" type="submit">Get Structured Advice</button>
                </form>

                <div class="lifeHint">
                    Includes:
                    a recommended action, 3 decision paths, pros and cons, 5 next steps, 3 future outcome simulations, and 4 reflection questions.
                </div>

                <div id="lifeError" class="lifeError"></div>
            </div>

            <div class="lifeCard">
                <h2 class="lifeSectionTitle">Advice Output</h2>
                <div id="lifeResults" class="lifeEmpty">
                    Your structured advice will appear here after generation.
                </div>
            </div>
        </div>
    </div>

    <script>
        const lifeForm = document.getElementById("lifeForm");
        const lifeBtn = document.getElementById("lifeBtn");
        const lifeError = document.getElementById("lifeError");
        const lifeResults = document.getElementById("lifeResults");

        function setLoading(isLoading) {
            lifeBtn.disabled = isLoading;
            lifeBtn.textContent = isLoading ? "Analyzing..." : "Get Structured Advice";
        }

        function showError(message) {
            lifeError.textContent = message;
            lifeError.style.display = "block";
        }

        function hideError() {
            lifeError.textContent = "";
            lifeError.style.display = "none";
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
            button.className = "lifeCopyBtn";
            button.textContent = "Copy";
            button.addEventListener("click", () => copyText(text, button));
            return button;
        }

        function createPanel(title, contentNode, copyValue) {
            const panel = document.createElement("section");
            panel.className = "lifePanel";

            const head = document.createElement("div");
            head.className = "lifePanelTitle";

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
            node.className = "lifeText";
            node.textContent = String(text || "");
            return node;
        }

        function createList(items) {
            const list = document.createElement("div");
            list.className = "lifeList";
            for (const item of items) {
                const row = document.createElement("div");
                row.className = "lifePill";
                row.textContent = String(item || "");
                list.appendChild(row);
            }
            return list;
        }

        function createMiniList(title, items) {
            const box = document.createElement("div");
            box.className = "lifePill";
            box.innerHTML = "<strong>" + escapeHtml(title) + ":</strong><br>" + (items || []).map((item) => "• " + escapeHtml(String(item || ""))).join("<br>");
            return box;
        }

        function renderResults(result) {
            lifeResults.className = "";
            lifeResults.innerHTML = "";

            const wrapper = document.createElement("div");
            wrapper.className = "lifePanels";

            const head = document.createElement("div");
            head.className = "lifeResultHead";

            const titleBox = document.createElement("div");
            const title = document.createElement("h2");
            title.className = "lifeResultTitle";
            title.textContent = String(result.headline || "AI Life Advisor");
            titleBox.appendChild(title);
            head.appendChild(titleBox);
            head.appendChild(createCopyButton(buildFullText(result)));

            wrapper.appendChild(head);
            wrapper.appendChild(createPanel("Situation Summary", createTextNode(result.situation_summary || ""), result.situation_summary || ""));
            wrapper.appendChild(createPanel("Recommended Action", createTextNode(result.recommended_action || ""), result.recommended_action || ""));
            wrapper.appendChild(createPanel("Why This Path", createTextNode(result.why_this_path || ""), result.why_this_path || ""));

            const optionsBox = document.createElement("div");
            optionsBox.className = "lifeList";
            for (const item of (result.options || [])) {
                const card = document.createElement("div");
                card.className = "lifeOption";

                const optionTitle = document.createElement("h3");
                optionTitle.className = "lifeOptionTitle";
                optionTitle.textContent = String(item.option || "");
                card.appendChild(optionTitle);

                const bestWhen = document.createElement("div");
                bestWhen.className = "lifeText";
                bestWhen.innerHTML = "<strong>Best when:</strong> " + escapeHtml(String(item.best_when || ""));
                card.appendChild(bestWhen);

                const miniGrid = document.createElement("div");
                miniGrid.className = "lifeMiniGrid";
                miniGrid.appendChild(createMiniList("Pros", item.pros || []));
                miniGrid.appendChild(createMiniList("Cons", item.cons || []));
                card.appendChild(miniGrid);

                optionsBox.appendChild(card);
            }
            wrapper.appendChild(createPanel("Decision Paths", optionsBox, buildOptionsText(result.options || [])));
            wrapper.appendChild(createPanel("Next Steps", createList(result.next_steps || []), (result.next_steps || []).join("\n")));

            const outcomesBox = document.createElement("div");
            outcomesBox.className = "lifeList";
            for (const item of (result.future_outcomes || [])) {
                const card = document.createElement("div");
                card.className = "lifeOutcome";

                const tag = document.createElement("div");
                tag.className = "lifeOutcomeTag";
                tag.textContent = String(item.path || "");
                card.appendChild(tag);

                const shortTerm = document.createElement("div");
                shortTerm.className = "lifeText";
                shortTerm.innerHTML = "<strong>Short term:</strong> " + escapeHtml(String(item.short_term || ""));
                card.appendChild(shortTerm);

                const longTerm = document.createElement("div");
                longTerm.className = "lifeText";
                longTerm.style.marginTop = "8px";
                longTerm.innerHTML = "<strong>Long term:</strong> " + escapeHtml(String(item.long_term || ""));
                card.appendChild(longTerm);

                outcomesBox.appendChild(card);
            }
            wrapper.appendChild(createPanel("Future Outcome Simulation", outcomesBox, buildOutcomesText(result.future_outcomes || [])));
            wrapper.appendChild(createPanel("Reflection Questions", createList(result.reflection_questions || []), (result.reflection_questions || []).join("\n")));

            lifeResults.appendChild(wrapper);
        }

        function buildOptionsText(items) {
            return (items || []).map((item, index) => {
                return [
                    "Option " + (index + 1) + ": " + String(item.option || ""),
                    "Best when: " + String(item.best_when || ""),
                    "Pros:",
                    ...(item.pros || []).map((entry) => "- " + entry),
                    "Cons:",
                    ...(item.cons || []).map((entry) => "- " + entry),
                ].join("\n");
            }).join("\n\n");
        }

        function buildOutcomesText(items) {
            return (items || []).map((item) => {
                return [
                    "Path: " + String(item.path || ""),
                    "Short term: " + String(item.short_term || ""),
                    "Long term: " + String(item.long_term || ""),
                ].join("\n");
            }).join("\n\n");
        }

        function buildFullText(result) {
            return [
                "Headline: " + String(result.headline || ""),
                "",
                "Situation Summary:",
                String(result.situation_summary || ""),
                "",
                "Recommended Action:",
                String(result.recommended_action || ""),
                "",
                "Why This Path:",
                String(result.why_this_path || ""),
                "",
                "Decision Paths:",
                buildOptionsText(result.options || []),
                "",
                "Next Steps:",
                ...(result.next_steps || []).map((item, index) => (index + 1) + ". " + item),
                "",
                "Future Outcome Simulation:",
                buildOutcomesText(result.future_outcomes || []),
                "",
                "Reflection Questions:",
                ...(result.reflection_questions || []).map((item, index) => (index + 1) + ". " + item),
            ].join("\n");
        }

        function escapeHtml(value) {
            return String(value || "")
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#39;");
        }

        lifeForm.addEventListener("submit", async (event) => {
            event.preventDefault();
            hideError();

            const problem = document.getElementById("lifeProblem").value.trim();
            const context = document.getElementById("lifeContext").value.trim();
            const urgency = document.getElementById("lifeUrgency").value;
            const style = document.getElementById("lifeStyle").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            if (!problem) {
                showError("Please describe your problem first.");
                return;
            }

            setLoading(true);
            try {
                const response = await fetch("/api/generator/ai-life-advisor", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({
                        problem,
                        context,
                        urgency,
                        style,
                    }),
                });

                const data = await response.json().catch(() => null);
                if (!response.ok || !data || !data.ok || !data.result) {
                    showError((data && data.message) || "Failed to generate structured advice.");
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
