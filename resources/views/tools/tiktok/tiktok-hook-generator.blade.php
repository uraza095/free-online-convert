@extends('layouts.app', ['title' => 'TikTok Hook Generator - Free Online Tool', 'platforms' => $platforms])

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
        .hgWrap {
            max-width: 760px;
            margin: 0 auto;
        }

        .hgTitle {
            text-align: center;
            margin: 0;
            font-size: 34px;
            letter-spacing: -0.02em;
        }

        .hgSub {
            text-align: center;
            margin: 10px auto 0 auto;
            max-width: 680px;
            color: #475569;
            font-size: 14px;
            line-height: 1.5;
        }

        .hgCard {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .hgField {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
        }

        .hgField:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .hgTextArea {
            min-height: 160px;
            resize: vertical;
        }

        .hgGrid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .hgBtn {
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

        .hgBtn[disabled] {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .hgError {
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            display: none;
        }

        .hgResults {
            margin-top: 18px;
            display: grid;
            gap: 10px;
        }

        .hgResultRow {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 10px;
            align-items: center;
            padding: 12px 12px;
            border: 1px solid #eef2f7;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .hgHook {
            font-weight: 700;
            color: #0f172a;
            line-height: 1.35;
        }

        .hgCopyBtn {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 700;
            color: #0f172a;
        }
    </style>

    <div class="hgWrap">
        <h1 class="hgTitle">TikTok Hook Generator</h1>
        <p class="hgSub">
            Unleash your creativity with our TikTok Hook Generator. Enter your topic, choose tone and language, and
            generate hooks that grab attention fast.
        </p>

        <div class="hgCard">
            <form id="hgForm" class="hgGrid" autocomplete="off">
                <textarea id="topic" name="topic" class="hgField hgTextArea" placeholder="Please enter your post topic..." required></textarea>

                <select id="tone" name="tone" class="hgField" required>
                    @foreach ($tones as $tone)
                        <option value="{{ $tone['value'] }}" @selected($tone['value'] === 'formal')>{{ $tone['label'] }}</option>
                    @endforeach
                </select>

                <select id="language" name="language" class="hgField" required>
                    @foreach ($languages as $lang)
                        <option value="{{ $lang['value'] }}" @selected($lang['value'] === 'english')>{{ $lang['label'] }}</option>
                    @endforeach
                </select>

                <button id="hgBtn" class="hgBtn" type="submit">Generate</button>
            </form>

            <div id="hgError" class="hgError"></div>
            <div id="hgResults" class="hgResults"></div>
        </div>
    </div>

    <script>
        const hgForm = document.getElementById("hgForm");
        const hgBtn = document.getElementById("hgBtn");
        const hgError = document.getElementById("hgError");
        const hgResults = document.getElementById("hgResults");

        function setLoading(isLoading) {
            hgBtn.disabled = isLoading;
            hgBtn.textContent = isLoading ? "Generating..." : "Generate";
        }

        function showError(message) {
            hgError.textContent = message;
            hgError.style.display = "block";
        }

        function hideError() {
            hgError.textContent = "";
            hgError.style.display = "none";
        }

        function renderHooks(hooks) {
            hgResults.innerHTML = "";
            for (const hook of hooks) {
                const row = document.createElement("div");
                row.className = "hgResultRow";
                row.innerHTML =
                    '<div class="hgHook">' +
                    String(hook) +
                    "</div>" +
                    '<button type="button" class="hgCopyBtn">Copy</button>';

                row.querySelector(".hgCopyBtn").addEventListener("click", async () => {
                    try {
                        await navigator.clipboard.writeText(String(hook));
                        row.querySelector(".hgCopyBtn").textContent = "Copied";
                        setTimeout(() => {
                            row.querySelector(".hgCopyBtn").textContent = "Copy";
                        }, 900);
                    } catch {
                        showError("Copy failed. Please copy manually.");
                    }
                });

                hgResults.appendChild(row);
            }
        }

        hgForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            hideError();
            hgResults.innerHTML = "";

            const topic = document.getElementById("topic").value;
            const tone = document.getElementById("tone").value;
            const language = document.getElementById("language").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            setLoading(true);
            try {
                const res = await fetch("/api/tiktok/hook-generator", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({ topic, tone, language, count: 15 }),
                });

                const data = await res.json().catch(() => null);
                if (!res.ok || !data || !data.ok) {
                    showError((data && data.message) || "Failed to generate hooks.");
                    return;
                }

                renderHooks(Array.isArray(data.hooks) ? data.hooks : []);
            } catch {
                showError("Network error. Please try again.");
            } finally {
                setLoading(false);
            }
        });
    </script>
@endsection
