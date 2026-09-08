@extends('layouts.app', ['title' => 'Tweet Generator - Free Online Tool', 'platforms' => $platforms])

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
        .twgWrap { max-width: 760px; margin: 0 auto; }
        .twgTitle { text-align: center; margin: 0; font-size: 34px; letter-spacing: -0.02em; }
        .twgSub { text-align: center; margin: 10px auto 0 auto; max-width: 720px; color: #475569; font-size: 14px; line-height: 1.5; }
        .twgCard { margin-top: 22px; background: #fff; border: 1px solid #eef2f7; border-radius: 14px; padding: 18px; box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05); }
        .twgField { width: 100%; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 14px; font-size: 14px; outline: none; background: #fff; }
        .twgField:focus { border-color: rgba(79, 70, 229, 0.35); box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12); }
        .twgTextArea { min-height: 160px; resize: vertical; }
        .twgGrid { display: grid; grid-template-columns: 1fr; gap: 12px; }
        .twgBtn { width: 100%; border: 0; border-radius: 12px; padding: 14px 14px; background: #4f46e5; color: #fff; font-weight: 800; cursor: pointer; height: 54px; box-shadow: 0 14px 30px rgba(79, 70, 229, 0.18); font-size: 16px; margin-top: 10px; }
        .twgBtn[disabled] { opacity: 0.65; cursor: not-allowed; }
        .twgError { margin-top: 12px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.22); color: #991b1b; border-radius: 12px; padding: 10px 12px; font-size: 13px; display: none; }
        .twgResults { margin-top: 18px; display: grid; gap: 10px; }
        .twgRow { display: grid; grid-template-columns: 1fr auto; gap: 10px; align-items: center; padding: 12px 12px; border: 1px solid #eef2f7; border-radius: 12px; }
        .twgText { font-weight: 700; color: #0f172a; line-height: 1.35; white-space: pre-wrap; }
        .twgCopyBtn { border: 1px solid #e2e8f0; background: #f8fafc; border-radius: 10px; padding: 10px 12px; cursor: pointer; font-weight: 700; color: #0f172a; }
    </style>

    <div class="twgWrap">
        <h1 class="twgTitle">Tweet Generator</h1>
        <p class="twgSub">Enter a topic, choose tone and language, then generate tweets.</p>

        <div class="twgCard">
            <form id="twgForm" class="twgGrid" autocomplete="off">
                <textarea id="topic" name="topic" class="twgField twgTextArea" placeholder="Enter your tweet topic..." required></textarea>

                <select id="tone" name="tone" class="twgField" required>
                    @foreach ($tones as $tone)
                        <option value="{{ $tone['value'] }}" @selected($tone['value'] === 'casual')>{{ $tone['label'] }}</option>
                    @endforeach
                </select>

                <select id="language" name="language" class="twgField" required>
                    @foreach ($languages as $lang)
                        <option value="{{ $lang['value'] }}" @selected($lang['value'] === 'english')>{{ $lang['label'] }}</option>
                    @endforeach
                </select>

                <button id="twgBtn" class="twgBtn" type="submit">✨ Generate</button>
            </form>

            <div id="twgError" class="twgError"></div>
            <div id="twgResults" class="twgResults"></div>
        </div>
    </div>

    <script>
        const twgForm = document.getElementById("twgForm");
        const twgBtn = document.getElementById("twgBtn");
        const twgError = document.getElementById("twgError");
        const twgResults = document.getElementById("twgResults");

        function setLoading(isLoading) {
            twgBtn.disabled = isLoading;
            twgBtn.textContent = isLoading ? "Generating..." : "✨ Generate";
        }

        function showError(message) {
            twgError.textContent = message;
            twgError.style.display = "block";
        }

        function hideError() {
            twgError.textContent = "";
            twgError.style.display = "none";
        }

        function renderTweets(tweets) {
            twgResults.innerHTML = "";
            for (const tweet of tweets) {
                const row = document.createElement("div");
                row.className = "twgRow";
                row.innerHTML =
                    '<div class="twgText">' +
                    String(tweet) +
                    "</div>" +
                    '<button type="button" class="twgCopyBtn">Copy</button>';

                row.querySelector(".twgCopyBtn").addEventListener("click", async () => {
                    try {
                        await navigator.clipboard.writeText(String(tweet));
                        row.querySelector(".twgCopyBtn").textContent = "Copied";
                        setTimeout(() => (row.querySelector(".twgCopyBtn").textContent = "Copy"), 900);
                    } catch {
                        showError("Copy failed. Please copy manually.");
                    }
                });

                twgResults.appendChild(row);
            }
        }

        twgForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            hideError();
            twgResults.innerHTML = "";

            const topic = document.getElementById("topic").value;
            const tone = document.getElementById("tone").value;
            const language = document.getElementById("language").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            setLoading(true);
            try {
                const res = await fetch("/api/twitter/tweet-generator", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({ topic, tone, language, count: 10 }),
                });

                const data = await res.json().catch(() => null);
                if (!res.ok || !data || !data.ok) {
                    showError((data && data.message) || "Failed to generate tweets.");
                    return;
                }

                renderTweets(Array.isArray(data.tweets) ? data.tweets : []);
            } catch {
                showError("Network error. Please try again.");
            } finally {
                setLoading(false);
            }
        });
    </script>
@endsection
