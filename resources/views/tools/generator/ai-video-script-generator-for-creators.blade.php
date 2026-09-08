@extends('layouts.app', ['title' => ($tool['label'] ?? 'AI Video Script Generator for Creators') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @php
        $platformOptions = [
            ['value' => 'tiktok', 'label' => 'TikTok'],
            ['value' => 'youtube-shorts', 'label' => 'YouTube Shorts'],
            ['value' => 'youtube', 'label' => 'YouTube'],
            ['value' => 'instagram-reels', 'label' => 'Instagram Reels'],
        ];

        $toneOptions = [
            ['value' => 'viral', 'label' => 'Viral'],
            ['value' => 'educational', 'label' => 'Educational'],
            ['value' => 'storytelling', 'label' => 'Storytelling'],
            ['value' => 'persuasive', 'label' => 'Persuasive'],
            ['value' => 'entertaining', 'label' => 'Entertaining'],
            ['value' => 'bold', 'label' => 'Bold'],
        ];

        $languageOptions = [
            ['value' => 'english', 'label' => 'English'],
            ['value' => 'spanish', 'label' => 'Spanish'],
            ['value' => 'french', 'label' => 'French'],
            ['value' => 'chinese', 'label' => 'Chinese'],
            ['value' => 'hindi', 'label' => 'Hindi'],
            ['value' => 'arabic', 'label' => 'Arabic'],
            ['value' => 'russian', 'label' => 'Russian'],
            ['value' => 'german', 'label' => 'German'],
            ['value' => 'japanese', 'label' => 'Japanese'],
            ['value' => 'indonesian', 'label' => 'Indonesian'],
            ['value' => 'vietnamese', 'label' => 'Vietnamese'],
            ['value' => 'thai', 'label' => 'Thai'],
            ['value' => 'korean', 'label' => 'Korean'],
        ];

        $durationOptions = [
            ['value' => '15', 'label' => '15 seconds'],
            ['value' => '30', 'label' => '30 seconds'],
            ['value' => '60', 'label' => '60 seconds'],
            ['value' => '90', 'label' => '90 seconds'],
        ];
    @endphp

    <style>
        .avsWrap {
            max-width: 1080px;
            margin: 0 auto;
        }

        .avsHero {
            text-align: center;
            margin-bottom: 24px;
        }

        .avsBadge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            padding: 8px 14px;
            background: rgba(79, 70, 229, 0.08);
            color: #4338ca;
            font-weight: 800;
            font-size: 12px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .avsTitle {
            margin: 14px 0 0 0;
            font-size: 38px;
            line-height: 1.08;
            letter-spacing: -0.02em;
        }

        .avsSub {
            max-width: 760px;
            margin: 14px auto 0 auto;
            color: #475569;
            font-size: 15px;
            line-height: 1.65;
        }

        .avsGrid {
            display: grid;
            grid-template-columns: minmax(0, 400px) minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        @media (max-width: 960px) {
            .avsGrid {
                grid-template-columns: 1fr;
            }
        }

        .avsCard {
            background: #ffffff;
            border: 1px solid #e7ecf4;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 14px 40px rgba(15, 23, 42, 0.05);
        }

        .avsSectionTitle {
            margin: 0 0 14px 0;
            font-size: 18px;
            font-weight: 900;
            color: #0f172a;
        }

        .avsFieldLabel {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 800;
            color: #334155;
        }

        .avsField,
        .avsTextArea {
            width: 100%;
            border: 1px solid #dbe4f0;
            border-radius: 14px;
            padding: 12px 14px;
            background: #ffffff;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .avsField:focus,
        .avsTextArea:focus {
            border-color: rgba(79, 70, 229, 0.45);
            box-shadow: 0 14px 30px rgba(79, 70, 229, 0.12);
        }

        .avsTextArea {
            min-height: 170px;
            resize: vertical;
            line-height: 1.55;
        }

        .avsFormGrid {
            display: grid;
            gap: 14px;
        }

        .avsRow2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 640px) {
            .avsRow2 {
                grid-template-columns: 1fr;
            }
        }

        .avsBtn {
            width: 100%;
            border: 0;
            border-radius: 14px;
            padding: 14px 16px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: #ffffff;
            font-size: 16px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 16px 34px rgba(79, 70, 229, 0.22);
        }

        .avsBtn[disabled] {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .avsHint {
            margin-top: 12px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #e7ecf4;
            padding: 14px;
            color: #475569;
            font-size: 13px;
            line-height: 1.6;
        }

        .avsError {
            display: none;
            margin-top: 14px;
            border-radius: 14px;
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #991b1b;
            padding: 12px 14px;
            font-size: 13px;
        }

        .avsEmpty {
            text-align: center;
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            padding: 40px 18px;
            border: 1px dashed #dbe4f0;
            border-radius: 16px;
            background: linear-gradient(180deg, #fcfcff 0%, #f8fbff 100%);
        }

        .avsResultHead {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 16px;
        }

        .avsResultTitle {
            margin: 0;
            font-size: 24px;
            line-height: 1.2;
            color: #0f172a;
        }

        .avsCopyBtn {
            border: 1px solid #dbe4f0;
            background: #f8fafc;
            color: #0f172a;
            border-radius: 12px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 800;
            white-space: nowrap;
        }

        .avsPanels {
            display: grid;
            gap: 14px;
        }

        .avsPanel {
            border: 1px solid #e7ecf4;
            border-radius: 16px;
            padding: 16px;
            background: #ffffff;
        }

        .avsPanelTitle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .avsPanelTitle h2 {
            margin: 0;
            font-size: 17px;
            color: #0f172a;
        }

        .avsList {
            display: grid;
            gap: 10px;
        }

        .avsPill {
            border: 1px solid #e7ecf4;
            border-radius: 14px;
            padding: 12px 14px;
            background: #f8fafc;
            color: #0f172a;
            line-height: 1.55;
            white-space: pre-wrap;
        }

        .avsScriptBox {
            white-space: pre-wrap;
            color: #0f172a;
            line-height: 1.65;
            font-size: 14px;
        }

        .avsMeta {
            margin-top: 12px;
            display: grid;
            gap: 10px;
        }

        .avsSceneList {
            display: grid;
            gap: 12px;
        }

        .avsScene {
            border: 1px solid #e7ecf4;
            border-radius: 16px;
            padding: 14px;
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
        }

        .avsSceneTime {
            display: inline-block;
            margin-bottom: 10px;
            border-radius: 999px;
            padding: 6px 10px;
            background: rgba(79, 70, 229, 0.08);
            color: #4338ca;
            font-size: 12px;
            font-weight: 800;
        }

        .avsSceneLine {
            color: #334155;
            font-size: 14px;
            line-height: 1.6;
            margin-top: 6px;
        }

        .avsSceneLine strong {
            color: #0f172a;
        }
    </style>

    <div class="avsWrap">
        <div class="avsHero">
            <div class="avsBadge">AI Creator Workflow</div>
            <h1 class="avsTitle">{{ $tool['label'] ?? 'AI Video Script Generator for Creators' }}</h1>
            <p class="avsSub">
                Enter a topic and get a viral-ready creator package with hooks, captions, a complete voiceover script,
                scene breakdown, and trend-based suggestions for TikTok, YouTube, or Reels.
            </p>
        </div>

        <div class="avsGrid">
            <div class="avsCard">
                <h2 class="avsSectionTitle">Create Your Script Package</h2>
                <form id="avsForm" class="avsFormGrid" autocomplete="off">
                    <div>
                        <label class="avsFieldLabel" for="avsTopic">Topic</label>
                        <textarea id="avsTopic" name="topic" class="avsTextArea" placeholder="Example: Budget skincare routine for beginners, how to grow on YouTube Shorts, or 3 AI tools every creator should use" required></textarea>
                    </div>

                    <div class="avsRow2">
                        <div>
                            <label class="avsFieldLabel" for="avsPlatform">Platform</label>
                            <select id="avsPlatform" name="platform" class="avsField" required>
                                @foreach ($platformOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'tiktok')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="avsFieldLabel" for="avsTone">Tone</label>
                            <select id="avsTone" name="tone" class="avsField" required>
                                @foreach ($toneOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'viral')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="avsRow2">
                        <div>
                            <label class="avsFieldLabel" for="avsLanguage">Language</label>
                            <select id="avsLanguage" name="language" class="avsField" required>
                                @foreach ($languageOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'english')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="avsFieldLabel" for="avsDuration">Target Length</label>
                            <select id="avsDuration" name="duration" class="avsField" required>
                                @foreach ($durationOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === '30')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <button id="avsBtn" class="avsBtn" type="submit">Generate Viral Script Package</button>
                </form>

                <div class="avsHint">
                    Includes:
                    5 hooks, 3 caption options, a complete voiceover script, scene-by-scene breakdown, and trend-based content suggestions.
                </div>

                <div id="avsError" class="avsError"></div>
            </div>

            <div class="avsCard">
                <h2 class="avsSectionTitle">Results</h2>
                <div id="avsResults" class="avsEmpty">
                    Your creator package will appear here after generation.
                </div>
            </div>
        </div>
    </div>

    <script>
        const avsForm = document.getElementById("avsForm");
        const avsBtn = document.getElementById("avsBtn");
        const avsError = document.getElementById("avsError");
        const avsResults = document.getElementById("avsResults");

        function setLoading(isLoading) {
            avsBtn.disabled = isLoading;
            avsBtn.textContent = isLoading ? "Generating..." : "Generate Viral Script Package";
        }

        function showError(message) {
            avsError.textContent = message;
            avsError.style.display = "block";
        }

        function hideError() {
            avsError.textContent = "";
            avsError.style.display = "none";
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
            button.className = "avsCopyBtn";
            button.textContent = "Copy";
            button.addEventListener("click", () => copyText(text, button));
            return button;
        }

        function createPanel(title, contentNode, copyTextValue) {
            const panel = document.createElement("section");
            panel.className = "avsPanel";

            const head = document.createElement("div");
            head.className = "avsPanelTitle";

            const heading = document.createElement("h2");
            heading.textContent = title;

            head.appendChild(heading);
            if (copyTextValue) {
                head.appendChild(createCopyButton(copyTextValue));
            }

            panel.appendChild(head);
            panel.appendChild(contentNode);

            return panel;
        }

        function createList(items) {
            const list = document.createElement("div");
            list.className = "avsList";
            for (const item of items) {
                const row = document.createElement("div");
                row.className = "avsPill";
                row.textContent = String(item || "");
                list.appendChild(row);
            }
            return list;
        }

        function renderResults(result) {
            avsResults.className = "";
            avsResults.innerHTML = "";

            const wrapper = document.createElement("div");
            wrapper.className = "avsPanels";

            const head = document.createElement("div");
            head.className = "avsResultHead";

            const titleBox = document.createElement("div");
            const title = document.createElement("h2");
            title.className = "avsResultTitle";
            title.textContent = String(result.title || "Untitled Script");
            titleBox.appendChild(title);

            if (result.script && result.script.summary) {
                const summary = document.createElement("div");
                summary.className = "avsSceneLine";
                summary.style.marginTop = "8px";
                summary.textContent = String(result.script.summary || "");
                titleBox.appendChild(summary);
            }

            head.appendChild(titleBox);
            head.appendChild(createCopyButton(buildFullPackageText(result)));
            wrapper.appendChild(head);

            wrapper.appendChild(createPanel("Hooks", createList(result.hooks || []), (result.hooks || []).join("\n")));
            wrapper.appendChild(createPanel("Captions", createList(result.captions || []), (result.captions || []).join("\n\n")));
            wrapper.appendChild(createPanel("Trend Suggestions", createList(result.trend_suggestions || []), (result.trend_suggestions || []).join("\n")));

            const scriptBox = document.createElement("div");
            scriptBox.className = "avsMeta";

            const voiceover = document.createElement("div");
            voiceover.className = "avsScriptBox avsPill";
            voiceover.textContent = String(result.script?.voiceover || "");
            scriptBox.appendChild(voiceover);

            if (result.script?.cta) {
                const cta = document.createElement("div");
                cta.className = "avsPill";
                cta.textContent = "CTA: " + String(result.script.cta || "");
                scriptBox.appendChild(cta);
            }

            wrapper.appendChild(createPanel("Full Script", scriptBox, buildScriptText(result.script || {})));

            const scenes = document.createElement("div");
            scenes.className = "avsSceneList";

            for (const item of (result.script?.scene_breakdown || [])) {
                const scene = document.createElement("div");
                scene.className = "avsScene";

                const time = document.createElement("div");
                time.className = "avsSceneTime";
                time.textContent = String(item.timestamp || "");
                scene.appendChild(time);

                const visual = document.createElement("div");
                visual.className = "avsSceneLine";
                visual.innerHTML = "<strong>Visual:</strong> " + escapeHtml(String(item.visual || ""));
                scene.appendChild(visual);

                const voice = document.createElement("div");
                voice.className = "avsSceneLine";
                voice.innerHTML = "<strong>Voiceover:</strong> " + escapeHtml(String(item.voiceover || ""));
                scene.appendChild(voice);

                if (item.on_screen_text) {
                    const text = document.createElement("div");
                    text.className = "avsSceneLine";
                    text.innerHTML = "<strong>On-screen text:</strong> " + escapeHtml(String(item.on_screen_text || ""));
                    scene.appendChild(text);
                }

                scenes.appendChild(scene);
            }

            wrapper.appendChild(createPanel("Scene Breakdown", scenes, buildSceneText(result.script?.scene_breakdown || [])));

            avsResults.appendChild(wrapper);
        }

        function buildScriptText(script) {
            const parts = [];
            if (script.summary) parts.push("Summary: " + script.summary);
            if (script.voiceover) parts.push("Voiceover:\n" + script.voiceover);
            if (script.cta) parts.push("CTA: " + script.cta);
            return parts.join("\n\n");
        }

        function buildSceneText(items) {
            return (items || []).map((item, index) => {
                const lines = [
                    "Scene " + (index + 1) + " (" + String(item.timestamp || "") + ")",
                    "Visual: " + String(item.visual || ""),
                    "Voiceover: " + String(item.voiceover || ""),
                ];

                if (item.on_screen_text) {
                    lines.push("On-screen text: " + String(item.on_screen_text || ""));
                }

                return lines.join("\n");
            }).join("\n\n");
        }

        function buildFullPackageText(result) {
            return [
                "Title: " + String(result.title || ""),
                "",
                "Hooks:",
                ...(result.hooks || []).map((item, index) => (index + 1) + ". " + item),
                "",
                "Captions:",
                ...(result.captions || []).map((item, index) => (index + 1) + ". " + item),
                "",
                "Trend Suggestions:",
                ...(result.trend_suggestions || []).map((item, index) => (index + 1) + ". " + item),
                "",
                buildScriptText(result.script || {}),
                "",
                "Scene Breakdown:",
                buildSceneText(result.script?.scene_breakdown || []),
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

        avsForm.addEventListener("submit", async (event) => {
            event.preventDefault();
            hideError();

            const topic = document.getElementById("avsTopic").value.trim();
            const platform = document.getElementById("avsPlatform").value;
            const tone = document.getElementById("avsTone").value;
            const language = document.getElementById("avsLanguage").value;
            const duration = document.getElementById("avsDuration").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            if (!topic) {
                showError("Please enter a topic first.");
                return;
            }

            setLoading(true);
            try {
                const response = await fetch("/api/generator/ai-video-script-generator-for-creators", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({
                        topic,
                        platform,
                        tone,
                        language,
                        duration,
                    }),
                });

                const data = await response.json().catch(() => null);
                if (!response.ok || !data || !data.ok || !data.result) {
                    showError((data && data.message) || "Failed to generate the creator package.");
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
