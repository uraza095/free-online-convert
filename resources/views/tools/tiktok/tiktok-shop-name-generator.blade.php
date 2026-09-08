@extends('layouts.app', ['title' => 'TikTok Shop Name Generator - Free Online Tool', 'platforms' => $platforms])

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
        .snWrap {
            max-width: 760px;
            margin: 0 auto;
        }

        .snTitle {
            text-align: center;
            margin: 0;
            font-size: 34px;
            letter-spacing: -0.02em;
        }

        .snSub {
            text-align: center;
            margin: 10px auto 0 auto;
            max-width: 680px;
            color: #475569;
            font-size: 14px;
            line-height: 1.5;
        }

        .snCard {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .snField {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
        }

        .snField:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .snTextArea {
            min-height: 160px;
            resize: vertical;
        }

        .snGrid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .snBtn {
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

        .snBtn[disabled] {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .snError {
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            display: none;
        }

        .snResults {
            margin-top: 18px;
            display: grid;
            gap: 10px;
        }

        .snResultRow {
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

        .snName {
            font-weight: 800;
            color: #0f172a;
        }

        .snCopyBtn {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 700;
            color: #0f172a;
        }
    </style>

    <div class="snWrap">
        <h1 class="snTitle">TikTok Shop Name Generator</h1>
        <p class="snSub">Find the best name for your TikTok shop. Quick, easy, and free!</p>

        <div class="snCard">
            <form id="snForm" class="snGrid" autocomplete="off">
                <textarea
                    id="description"
                    name="description"
                    class="snField snTextArea"
                    placeholder="What does your TikTok shop sell? ..."
                    required
                ></textarea>

                <select id="language" name="language" class="snField" required>
                    @foreach ($languages as $lang)
                        <option value="{{ $lang['value'] }}" @selected($lang['value'] === 'english')>{{ $lang['label'] }}</option>
                    @endforeach
                </select>

                <button id="snBtn" class="snBtn" type="submit">Generate</button>
            </form>

            <div id="snError" class="snError"></div>
            <div id="snResults" class="snResults"></div>
        </div>
    </div>

    <script>
        const snForm = document.getElementById("snForm");
        const snBtn = document.getElementById("snBtn");
        const snError = document.getElementById("snError");
        const snResults = document.getElementById("snResults");

        function setLoading(isLoading) {
            snBtn.disabled = isLoading;
            snBtn.textContent = isLoading ? "Generating..." : "Generate";
        }

        function showError(message) {
            snError.textContent = message;
            snError.style.display = "block";
        }

        function hideError() {
            snError.textContent = "";
            snError.style.display = "none";
        }

        function renderNames(names) {
            snResults.innerHTML = "";
            for (const name of names) {
                const row = document.createElement("div");
                row.className = "snResultRow";
                row.innerHTML =
                    '<div class="snName">' +
                    String(name) +
                    "</div>" +
                    '<button type="button" class="snCopyBtn">Copy</button>';

                row.querySelector(".snCopyBtn").addEventListener("click", async () => {
                    try {
                        await navigator.clipboard.writeText(String(name));
                        row.querySelector(".snCopyBtn").textContent = "Copied";
                        setTimeout(() => {
                            row.querySelector(".snCopyBtn").textContent = "Copy";
                        }, 900);
                    } catch {
                        showError("Copy failed. Please copy manually.");
                    }
                });

                snResults.appendChild(row);
            }
        }

        snForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            hideError();
            snResults.innerHTML = "";

            const description = document.getElementById("description").value;
            const language = document.getElementById("language").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            setLoading(true);
            try {
                const res = await fetch("/api/tiktok/shop-name-generator", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({ description, language, count: 20 }),
                });

                const data = await res.json().catch(() => null);
                if (!res.ok || !data || !data.ok) {
                    showError((data && data.message) || "Failed to generate shop names.");
                    return;
                }

                renderNames(Array.isArray(data.names) ? data.names : []);
            } catch {
                showError("Network error. Please try again.");
            } finally {
                setLoading(false);
            }
        });
    </script>
@endsection
