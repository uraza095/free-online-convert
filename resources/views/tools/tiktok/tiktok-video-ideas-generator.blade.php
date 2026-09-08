@extends('layouts.app', ['title' => 'TikTok Video Ideas Generator - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @php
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
        .viWrap {
            max-width: 760px;
            margin: 0 auto;
        }

        .viTitle {
            text-align: center;
            margin: 0;
            font-size: 34px;
            letter-spacing: -0.02em;
        }

        .viSub {
            text-align: center;
            margin: 10px auto 0 auto;
            max-width: 720px;
            color: #475569;
            font-size: 14px;
            line-height: 1.5;
        }

        .viCard {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .viField {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
        }

        .viField:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .viTextArea {
            min-height: 160px;
            resize: vertical;
        }

        .viGrid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .viBtn {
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

        .viBtn[disabled] {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .viError {
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            display: none;
        }

        .viResults {
            margin-top: 18px;
            display: grid;
            gap: 10px;
        }

        .viResultRow {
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

        .viIdea {
            font-weight: 700;
            color: #0f172a;
            line-height: 1.35;
        }

        .viCopyBtn {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 700;
            color: #0f172a;
        }
    </style>

    <div class="viWrap">
        <h1 class="viTitle">TikTok Video Ideas Generator</h1>
        <p class="viSub">
            Unleash a world of endless possibilities with our TikTok Video Ideas Generator. Say goodbye to creative blocks
            and hello to captivating content!
        </p>

        <div class="viCard">
            <form id="viForm" class="viGrid" autocomplete="off">
                <textarea id="topic" name="topic" class="viField viTextArea" placeholder="Please enter your post topic..." required></textarea>

                <select id="language" name="language" class="viField" required>
                    @foreach ($languages as $lang)
                        <option value="{{ $lang['value'] }}" @selected($lang['value'] === 'english')>{{ $lang['label'] }}</option>
                    @endforeach
                </select>

                <button id="viBtn" class="viBtn" type="submit">Generate</button>
            </form>

            <div id="viError" class="viError"></div>
            <div id="viResults" class="viResults"></div>
        </div>
    </div>

    <script>
        const viForm = document.getElementById("viForm");
        const viBtn = document.getElementById("viBtn");
        const viError = document.getElementById("viError");
        const viResults = document.getElementById("viResults");

        function setLoading(isLoading) {
            viBtn.disabled = isLoading;
            viBtn.textContent = isLoading ? "Generating..." : "Generate";
        }

        function showError(message) {
            viError.textContent = message;
            viError.style.display = "block";
        }

        function hideError() {
            viError.textContent = "";
            viError.style.display = "none";
        }

        function renderIdeas(ideas) {
            viResults.innerHTML = "";
            for (const idea of ideas) {
                const row = document.createElement("div");
                row.className = "viResultRow";
                row.innerHTML =
                    '<div class="viIdea">' +
                    String(idea) +
                    "</div>" +
                    '<button type="button" class="viCopyBtn">Copy</button>';

                row.querySelector(".viCopyBtn").addEventListener("click", async () => {
                    try {
                        await navigator.clipboard.writeText(String(idea));
                        row.querySelector(".viCopyBtn").textContent = "Copied";
                        setTimeout(() => {
                            row.querySelector(".viCopyBtn").textContent = "Copy";
                        }, 900);
                    } catch {
                        showError("Copy failed. Please copy manually.");
                    }
                });

                viResults.appendChild(row);
            }
        }

        viForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            hideError();
            viResults.innerHTML = "";

            const topic = document.getElementById("topic").value;
            const language = document.getElementById("language").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            setLoading(true);
            try {
                const res = await fetch("/api/tiktok/video-ideas-generator", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({ topic, language, count: 15 }),
                });

                const data = await res.json().catch(() => null);
                if (!res.ok || !data || !data.ok) {
                    showError((data && data.message) || "Failed to generate ideas.");
                    return;
                }

                renderIdeas(Array.isArray(data.ideas) ? data.ideas : []);
            } catch {
                showError("Network error. Please try again.");
            } finally {
                setLoading(false);
            }
        });
    </script>
@endsection
