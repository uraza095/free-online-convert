@extends('layouts.app', ['title' => 'YouTube Video Outline Generator - Free Online Tool', 'platforms' => $platforms])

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
        .voWrap {
            max-width: 760px;
            margin: 0 auto;
        }

        .voTitle {
            text-align: center;
            margin: 0;
            font-size: 34px;
            letter-spacing: -0.02em;
        }

        .voSub {
            text-align: center;
            margin: 10px auto 0 auto;
            max-width: 680px;
            color: #475569;
            font-size: 14px;
            line-height: 1.5;
        }

        .voCard {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .voField {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
        }

        .voField:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .voTextArea {
            min-height: 160px;
            resize: vertical;
        }

        .voGrid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .voBtn {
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

        .voBtn[disabled] {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .voError {
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            display: none;
        }

        .voOut {
            margin-top: 16px;
            display: none;
        }

        .voOutHeader {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .voOutTitle {
            font-weight: 800;
            margin: 0;
            font-size: 14px;
            color: #0f172a;
        }

        .voCopyBtn {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 700;
            color: #0f172a;
        }
    </style>

    <div class="voWrap">
        <h1 class="voTitle">YouTube Video Outline Generator</h1>
        <p class="voSub">
            Elevate your YouTube content with an AI-driven outline. Enter your video title, pick a language, and generate a
            structured outline with timestamps and visuals.
        </p>

        <div class="voCard">
            <form id="voForm" class="voGrid" autocomplete="off">
                <textarea id="title" name="title" class="voField voTextArea" placeholder="Please enter your video title..." required></textarea>

                <select id="language" name="language" class="voField" required>
                    @foreach ($languages as $lang)
                        <option value="{{ $lang['value'] }}" @selected($lang['value'] === 'english')>{{ $lang['label'] }}</option>
                    @endforeach
                </select>

                <button id="voBtn" class="voBtn" type="submit">Generate</button>
            </form>

            <div id="voError" class="voError"></div>

            <div id="voOut" class="voOut">
                <div class="voOutHeader">
                    <p class="voOutTitle">Your Outline</p>
                    <button id="voCopyBtn" type="button" class="voCopyBtn">Copy</button>
                </div>
                <textarea id="voResult" class="voField voTextArea" readonly></textarea>
            </div>
        </div>
    </div>

    <script>
        const voForm = document.getElementById("voForm");
        const voBtn = document.getElementById("voBtn");
        const voError = document.getElementById("voError");
        const voOut = document.getElementById("voOut");
        const voResult = document.getElementById("voResult");
        const voCopyBtn = document.getElementById("voCopyBtn");

        function setLoading(isLoading) {
            voBtn.disabled = isLoading;
            voBtn.textContent = isLoading ? "Generating..." : "Generate";
        }

        function showError(message) {
            voError.textContent = message;
            voError.style.display = "block";
        }

        function hideError() {
            voError.textContent = "";
            voError.style.display = "none";
        }

        function showOutput(text) {
            voResult.value = text;
            voOut.style.display = "block";
        }

        voCopyBtn.addEventListener("click", async () => {
            try {
                await navigator.clipboard.writeText(voResult.value || "");
                voCopyBtn.textContent = "Copied";
                setTimeout(() => {
                    voCopyBtn.textContent = "Copy";
                }, 900);
            } catch {
                showError("Copy failed. Please copy manually.");
            }
        });

        voForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            hideError();
            voOut.style.display = "none";
            voResult.value = "";

            const title = document.getElementById("title").value;
            const language = document.getElementById("language").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            setLoading(true);
            try {
                const res = await fetch("/api/youtube/video-outline-generator", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({ title, language }),
                });

                const data = await res.json().catch(() => null);
                if (!res.ok || !data || !data.ok) {
                    showError((data && data.message) || "Failed to generate outline.");
                    return;
                }

                showOutput(String(data.outline || ""));
            } catch {
                showError("Network error. Please try again.");
            } finally {
                setLoading(false);
            }
        });
    </script>
@endsection
