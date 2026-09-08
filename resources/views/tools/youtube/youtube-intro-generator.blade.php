@extends('layouts.app', ['title' => 'YouTube Intro Generator - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @php
        $tones = [
            ['value' => 'formal', 'label' => '👔 Formal'],
            ['value' => 'friendly', 'label' => '🙂 Friendly'],
            ['value' => 'casual', 'label' => '😎 Casual'],
            ['value' => 'professional', 'label' => '💼 Professional'],
            ['value' => 'diplomatic', 'label' => '🤝 Diplomatic'],
            ['value' => 'confident', 'label' => '💪 Confident'],
            ['value' => 'middle school', 'label' => '📕 Middle school'],
            ['value' => 'high school', 'label' => '📗 High school'],
            ['value' => 'academic', 'label' => '🎓 Academic'],
            ['value' => 'simplified', 'label' => '📖 Simplified'],
            ['value' => 'bold', 'label' => '🦄 Bold'],
            ['value' => 'empathetic', 'label' => '🤗 Empathetic'],
            ['value' => 'luxury', 'label' => '💎 Luxury'],
            ['value' => 'engaging', 'label' => '👍 Engaging'],
            ['value' => 'direct', 'label' => '➡️ Direct'],
            ['value' => 'persuasive', 'label' => '🎯 Persuasive'],
        ];

        $languages = [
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
    @endphp

    <style>
        .yigWrap {
            max-width: 760px;
            margin: 0 auto;
        }

        .yigTitle {
            text-align: center;
            margin: 0;
            font-size: 34px;
            letter-spacing: -0.02em;
        }

        .yigSub {
            text-align: center;
            margin: 10px auto 0 auto;
            max-width: 720px;
            color: #475569;
            font-size: 14px;
            line-height: 1.5;
        }

        .yigCard {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .yigField {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
        }

        .yigField:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .yigTextArea {
            min-height: 160px;
            resize: vertical;
        }

        .yigGrid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .yigBtn {
            width: 100%;
            border: 0;
            border-radius: 12px;
            padding: 14px 14px;
            background: #4f46e5;
            color: #ffffff;
            font-weight: 800;
            cursor: pointer;
            height: 54px;
            box-shadow: 0 14px 30px rgba(79, 70, 229, 0.18);
            font-size: 16px;
            margin-top: 10px;
        }

        .yigBtn[disabled] {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .yigError {
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            display: none;
        }

        .yigResults {
            margin-top: 18px;
            display: grid;
            gap: 10px;
        }

        .yigResultRow {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 10px;
            align-items: start;
            padding: 12px 12px;
            border: 1px solid #eef2f7;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .yigIntro {
            font-weight: 700;
            color: #0f172a;
            line-height: 1.35;
            white-space: pre-wrap;
        }

        .yigCopyBtn {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 700;
            color: #0f172a;
        }
    </style>

    <div class="yigWrap">
        <h1 class="yigTitle">Youtube Intro Generator</h1>
        <p class="yigSub">
            Unleash your creativity with our YouTube Intro Generator. Enter your video topic, choose the tone and language,
            and generate compelling intros.
        </p>

        <div class="yigCard">
            <form id="yigForm" class="yigGrid" autocomplete="off">
                <textarea id="topic" name="topic" class="yigField yigTextArea" placeholder="Please enter your video topic..." required></textarea>

                <select id="tone" name="tone" class="yigField" required>
                    @foreach ($tones as $tone)
                        <option value="{{ $tone['value'] }}" @selected($tone['value'] === 'formal')>{{ $tone['label'] }}</option>
                    @endforeach
                </select>

                <select id="language" name="language" class="yigField" required>
                    @foreach ($languages as $lang)
                        <option value="{{ $lang['value'] }}" @selected($lang['value'] === 'english')>{{ $lang['label'] }}</option>
                    @endforeach
                </select>

                <button id="yigBtn" class="yigBtn" type="submit">✨ Generate</button>
            </form>

            <div id="yigError" class="yigError"></div>
            <div id="yigResults" class="yigResults"></div>
        </div>
    </div>

    <script>
        const yigForm = document.getElementById("yigForm");
        const yigBtn = document.getElementById("yigBtn");
        const yigError = document.getElementById("yigError");
        const yigResults = document.getElementById("yigResults");

        function setLoading(isLoading) {
            yigBtn.disabled = isLoading;
            yigBtn.textContent = isLoading ? "Generating..." : "✨ Generate";
        }

        function showError(message) {
            yigError.textContent = message;
            yigError.style.display = "block";
        }

        function hideError() {
            yigError.textContent = "";
            yigError.style.display = "none";
        }

        function renderIntros(intros) {
            yigResults.innerHTML = "";
            for (const intro of intros) {
                const row = document.createElement("div");
                row.className = "yigResultRow";
                row.innerHTML =
                    '<div class="yigIntro">' +
                    String(intro) +
                    "</div>" +
                    '<button type="button" class="yigCopyBtn">Copy</button>';

                row.querySelector(".yigCopyBtn").addEventListener("click", async () => {
                    try {
                        await navigator.clipboard.writeText(String(intro));
                        row.querySelector(".yigCopyBtn").textContent = "Copied";
                        setTimeout(() => {
                            row.querySelector(".yigCopyBtn").textContent = "Copy";
                        }, 900);
                    } catch {
                        showError("Copy failed. Please copy manually.");
                    }
                });

                yigResults.appendChild(row);
            }
        }

        yigForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            hideError();
            yigResults.innerHTML = "";

            const topic = document.getElementById("topic").value;
            const tone = document.getElementById("tone").value;
            const language = document.getElementById("language").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            setLoading(true);
            try {
                const res = await fetch("/api/youtube/intro-generator", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({ topic, tone, language, count: 12 }),
                });

                const data = await res.json().catch(() => null);
                if (!res.ok || !data || !data.ok) {
                    showError((data && data.message) || "Failed to generate intros.");
                    return;
                }

                renderIntros(Array.isArray(data.intros) ? data.intros : []);
            } catch {
                showError("Network error. Please try again.");
            } finally {
                setLoading(false);
            }
        });
    </script>
@endsection
