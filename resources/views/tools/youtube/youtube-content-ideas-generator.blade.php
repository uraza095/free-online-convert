@extends('layouts.app', ['title' => 'YouTube Content Ideas Generator - Free Online Tool', 'platforms' => $platforms])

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
        .ycgWrap {
            max-width: 760px;
            margin: 0 auto;
        }

        .ycgTitle {
            text-align: center;
            margin: 0;
            font-size: 34px;
            letter-spacing: -0.02em;
        }

        .ycgSub {
            text-align: center;
            margin: 10px auto 0 auto;
            max-width: 720px;
            color: #475569;
            font-size: 14px;
            line-height: 1.5;
        }

        .ycgCard {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .ycgField {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
        }

        .ycgField:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .ycgTextArea {
            min-height: 160px;
            resize: vertical;
        }

        .ycgGrid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .ycgBtn {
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

        .ycgBtn[disabled] {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .ycgError {
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            display: none;
        }

        .ycgResults {
            margin-top: 18px;
            display: grid;
            gap: 10px;
        }

        .ycgResultRow {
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

        .ycgIdea {
            font-weight: 700;
            color: #0f172a;
            line-height: 1.35;
        }

        .ycgCopyBtn {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 700;
            color: #0f172a;
        }
    </style>

    <div class="ycgWrap">
        <h1 class="ycgTitle">YouTube Content Ideas Generator</h1>
        <p class="ycgSub">
            Enter a topic, choose a language, and generate practical YouTube content ideas you can use right away.
        </p>

        <div class="ycgCard">
            <form id="ycgForm" class="ycgGrid" autocomplete="off">
                <textarea id="topic" name="topic" class="ycgField ycgTextArea" placeholder="Please enter your video topic..." required></textarea>

                <select id="language" name="language" class="ycgField" required>
                    @foreach ($languages as $lang)
                        <option value="{{ $lang['value'] }}" @selected($lang['value'] === 'english')>{{ $lang['label'] }}</option>
                    @endforeach
                </select>

                <button id="ycgBtn" class="ycgBtn" type="submit">✨ Generate</button>
            </form>

            <div id="ycgError" class="ycgError"></div>
            <div id="ycgResults" class="ycgResults"></div>
        </div>
    </div>

    <script>
        const ycgForm = document.getElementById("ycgForm");
        const ycgBtn = document.getElementById("ycgBtn");
        const ycgError = document.getElementById("ycgError");
        const ycgResults = document.getElementById("ycgResults");

        function setLoading(isLoading) {
            ycgBtn.disabled = isLoading;
            ycgBtn.textContent = isLoading ? "Generating..." : "✨ Generate";
        }

        function showError(message) {
            ycgError.textContent = message;
            ycgError.style.display = "block";
        }

        function hideError() {
            ycgError.textContent = "";
            ycgError.style.display = "none";
        }

        function renderIdeas(ideas) {
            ycgResults.innerHTML = "";
            for (const idea of ideas) {
                const row = document.createElement("div");
                row.className = "ycgResultRow";
                row.innerHTML =
                    '<div class="ycgIdea">' +
                    String(idea) +
                    "</div>" +
                    '<button type="button" class="ycgCopyBtn">Copy</button>';

                row.querySelector(".ycgCopyBtn").addEventListener("click", async () => {
                    try {
                        await navigator.clipboard.writeText(String(idea));
                        row.querySelector(".ycgCopyBtn").textContent = "Copied";
                        setTimeout(() => {
                            row.querySelector(".ycgCopyBtn").textContent = "Copy";
                        }, 900);
                    } catch {
                        showError("Copy failed. Please copy manually.");
                    }
                });

                ycgResults.appendChild(row);
            }
        }

        ycgForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            hideError();
            ycgResults.innerHTML = "";

            const topic = document.getElementById("topic").value;
            const language = document.getElementById("language").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            setLoading(true);
            try {
                const res = await fetch("/api/youtube/content-ideas-generator", {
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
