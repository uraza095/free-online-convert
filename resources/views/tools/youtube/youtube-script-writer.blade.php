@extends('layouts.app', ['title' => 'YouTube Script Writer - Free Online Tool', 'platforms' => $platforms])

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
        .yswWrap {
            max-width: 760px;
            margin: 0 auto;
        }

        .yswTitle {
            text-align: center;
            margin: 0;
            font-size: 34px;
            letter-spacing: -0.02em;
        }

        .yswSub {
            text-align: center;
            margin: 10px auto 0 auto;
            max-width: 720px;
            color: #475569;
            font-size: 14px;
            line-height: 1.5;
        }

        .yswCard {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .yswField {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
        }

        .yswField:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .yswTextArea {
            min-height: 160px;
            resize: vertical;
        }

        .yswGrid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .yswBtn {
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

        .yswBtn[disabled] {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .yswError {
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            display: none;
        }

        .yswOut {
            margin-top: 16px;
            display: none;
        }

        .yswOutHeader {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .yswOutTitle {
            font-weight: 800;
            margin: 0;
            font-size: 14px;
            color: #0f172a;
        }

        .yswCopyBtn {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 700;
            color: #0f172a;
        }
    </style>

    <div class="yswWrap">
        <h1 class="yswTitle">Youtube Script Writer</h1>
        <p class="yswSub">
            Create YouTube scripts in seconds. Enter your video topic, choose tone and language, and click generate to get a
            ready-to-copy script.
        </p>

        <div class="yswCard">
            <form id="yswForm" class="yswGrid" autocomplete="off">
                <textarea id="topic" name="topic" class="yswField yswTextArea" placeholder="Please enter your video topic..." required></textarea>

                <select id="tone" name="tone" class="yswField" required>
                    @foreach ($tones as $tone)
                        <option value="{{ $tone['value'] }}" @selected($tone['value'] === 'formal')>{{ $tone['label'] }}</option>
                    @endforeach
                </select>

                <select id="language" name="language" class="yswField" required>
                    @foreach ($languages as $lang)
                        <option value="{{ $lang['value'] }}" @selected($lang['value'] === 'english')>{{ $lang['label'] }}</option>
                    @endforeach
                </select>

                <button id="yswBtn" class="yswBtn" type="submit">✨ Generate</button>
            </form>

            <div id="yswError" class="yswError"></div>

            <div id="yswOut" class="yswOut">
                <div class="yswOutHeader">
                    <p class="yswOutTitle">Your Script</p>
                    <button id="yswCopyBtn" type="button" class="yswCopyBtn">Copy</button>
                </div>
                <textarea id="yswResult" class="yswField yswTextArea" readonly></textarea>
            </div>
        </div>
    </div>

    <script>
        const yswForm = document.getElementById("yswForm");
        const yswBtn = document.getElementById("yswBtn");
        const yswError = document.getElementById("yswError");
        const yswOut = document.getElementById("yswOut");
        const yswResult = document.getElementById("yswResult");
        const yswCopyBtn = document.getElementById("yswCopyBtn");

        function setLoading(isLoading) {
            yswBtn.disabled = isLoading;
            yswBtn.textContent = isLoading ? "Generating..." : "✨ Generate";
        }

        function showError(message) {
            yswError.textContent = message;
            yswError.style.display = "block";
        }

        function hideError() {
            yswError.textContent = "";
            yswError.style.display = "none";
        }

        function showOutput(text) {
            yswResult.value = text;
            yswOut.style.display = "block";
        }

        yswCopyBtn.addEventListener("click", async () => {
            try {
                await navigator.clipboard.writeText(yswResult.value || "");
                yswCopyBtn.textContent = "Copied";
                setTimeout(() => {
                    yswCopyBtn.textContent = "Copy";
                }, 900);
            } catch {
                showError("Copy failed. Please copy manually.");
            }
        });

        yswForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            hideError();
            yswOut.style.display = "none";
            yswResult.value = "";

            const topic = document.getElementById("topic").value;
            const tone = document.getElementById("tone").value;
            const language = document.getElementById("language").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            setLoading(true);
            try {
                const res = await fetch("/api/youtube/script-writer", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({ topic, tone, language }),
                });

                const data = await res.json().catch(() => null);
                if (!res.ok || !data || !data.ok) {
                    showError((data && data.message) || "Failed to generate script.");
                    return;
                }

                showOutput(String(data.script || ""));
            } catch {
                showError("Network error. Please try again.");
            } finally {
                setLoading(false);
            }
        });
    </script>
@endsection
