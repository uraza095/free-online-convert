@extends('layouts.app', ['title' => 'TikTok Script Writer - Free Online Tool', 'platforms' => $platforms])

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

        $lengths = [
            '30 to 60 seconds',
            '30 seconds',
            '60 seconds',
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
        .swWrap {
            max-width: 760px;
            margin: 0 auto;
        }

        .swTitle {
            text-align: center;
            margin: 0;
            font-size: 34px;
            letter-spacing: -0.02em;
        }

        .swSub {
            text-align: center;
            margin: 10px auto 0 auto;
            max-width: 680px;
            color: #475569;
            font-size: 14px;
            line-height: 1.5;
        }

        .swCard {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .swField {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
        }

        .swField:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .swTextArea {
            min-height: 160px;
            resize: vertical;
        }

        .swGrid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .swBtn {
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

        .swBtn[disabled] {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .swError {
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            display: none;
        }

        .swOut {
            margin-top: 16px;
            display: none;
        }

        .swOutHeader {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .swOutTitle {
            font-weight: 800;
            margin: 0;
            font-size: 14px;
            color: #0f172a;
        }

        .swCopyBtn {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 700;
            color: #0f172a;
        }
    </style>

    <div class="swWrap">
        <h1 class="swTitle">TikTok Script Writer</h1>
        <p class="swSub">
            Craft engaging and original TikTok scripts with ease. Write your idea, choose the tone, length, and language,
            then generate.
        </p>

        <div class="swCard">
            <form id="swForm" class="swGrid" autocomplete="off">
                <textarea id="topic" name="topic" class="swField swTextArea" placeholder="Please enter your post topic..." required></textarea>

                <select id="tone" name="tone" class="swField" required>
                    @foreach ($tones as $tone)
                        <option value="{{ $tone['value'] }}" @selected($tone['value'] === 'formal')>{{ $tone['label'] }}</option>
                    @endforeach
                </select>

                <select id="length" name="length" class="swField" required>
                    @foreach ($lengths as $len)
                        <option value="{{ $len }}" @selected($len === '30 to 60 seconds')>{{ $len }}</option>
                    @endforeach
                </select>

                <select id="language" name="language" class="swField" required>
                    @foreach ($languages as $lang)
                        <option value="{{ $lang['value'] }}" @selected($lang['value'] === 'english')>{{ $lang['label'] }}</option>
                    @endforeach
                </select>

                <button id="swBtn" class="swBtn" type="submit">Generate</button>
            </form>

            <div id="swError" class="swError"></div>

            <div id="swOut" class="swOut">
                <div class="swOutHeader">
                    <p class="swOutTitle">Your Script</p>
                    <button id="swCopyBtn" type="button" class="swCopyBtn">Copy</button>
                </div>
                <textarea id="swResult" class="swField swTextArea" readonly></textarea>
            </div>
        </div>
    </div>

    <script>
        const swForm = document.getElementById("swForm");
        const swBtn = document.getElementById("swBtn");
        const swError = document.getElementById("swError");
        const swOut = document.getElementById("swOut");
        const swResult = document.getElementById("swResult");
        const swCopyBtn = document.getElementById("swCopyBtn");

        function setLoading(isLoading) {
            swBtn.disabled = isLoading;
            swBtn.textContent = isLoading ? "Generating..." : "Generate";
        }

        function showError(message) {
            swError.textContent = message;
            swError.style.display = "block";
        }

        function hideError() {
            swError.textContent = "";
            swError.style.display = "none";
        }

        function showOutput(text) {
            swResult.value = text;
            swOut.style.display = "block";
        }

        swCopyBtn.addEventListener("click", async () => {
            try {
                await navigator.clipboard.writeText(swResult.value || "");
                swCopyBtn.textContent = "Copied";
                setTimeout(() => {
                    swCopyBtn.textContent = "Copy";
                }, 900);
            } catch {
                showError("Copy failed. Please copy manually.");
            }
        });

        swForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            hideError();
            swOut.style.display = "none";
            swResult.value = "";

            const topic = document.getElementById("topic").value;
            const tone = document.getElementById("tone").value;
            const length = document.getElementById("length").value;
            const language = document.getElementById("language").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            setLoading(true);
            try {
                const res = await fetch("/api/tiktok/script-writer", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({ topic, tone, length, language }),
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
