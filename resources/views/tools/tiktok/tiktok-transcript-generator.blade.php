@extends('layouts.app', ['title' => 'TikTok Video Transcription - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .trWrap {
            max-width: 760px;
            margin: 0 auto;
        }

        .trTitle {
            text-align: center;
            margin: 0;
            font-size: 34px;
            letter-spacing: -0.02em;
        }

        .trSub {
            text-align: center;
            margin: 10px auto 0 auto;
            max-width: 720px;
            color: #475569;
            font-size: 14px;
            line-height: 1.5;
        }

        .trCard {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .trField {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
        }

        .trField:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .trBtn {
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
            margin-top: 12px;
        }

        .trBtn[disabled] {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .trError {
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            display: none;
        }

        .trOut {
            margin-top: 16px;
            display: none;
        }

        .trOutHeader {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .trOutTitle {
            font-weight: 800;
            margin: 0;
            font-size: 14px;
            color: #0f172a;
        }

        .trCopyBtn {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 700;
            color: #0f172a;
        }

        .trTextArea {
            min-height: 200px;
            resize: vertical;
        }
    </style>

    <div class="trWrap">
        <h1 class="trTitle">TikTok Video Transcription</h1>
        <p class="trSub">
            Turn your TikTok videos into text. Paste the video URL and get a clear transcript in seconds. Perfect for
            captions, accessibility, or repurposing content.
        </p>

        <div class="trCard">
            <form id="trForm" autocomplete="off">
                <input id="videoUrl" name="videoUrl" class="trField" type="url" placeholder="Please enter a TikTok video URL..." required>
                <button id="trBtn" class="trBtn" type="submit">Transcribe</button>
            </form>

            <div id="trError" class="trError"></div>

            <div id="trOut" class="trOut">
                <div class="trOutHeader">
                    <p class="trOutTitle">Transcript</p>
                    <button id="trCopyBtn" type="button" class="trCopyBtn">Copy</button>
                </div>
                <textarea id="trResult" class="trField trTextArea" readonly></textarea>
            </div>
        </div>
    </div>

    <script>
        const trForm = document.getElementById("trForm");
        const trBtn = document.getElementById("trBtn");
        const trError = document.getElementById("trError");
        const trOut = document.getElementById("trOut");
        const trResult = document.getElementById("trResult");
        const trCopyBtn = document.getElementById("trCopyBtn");

        function setLoading(isLoading) {
            trBtn.disabled = isLoading;
            trBtn.textContent = isLoading ? "Transcribing..." : "Transcribe";
        }

        function showError(message) {
            trError.textContent = message;
            trError.style.display = "block";
        }

        function hideError() {
            trError.textContent = "";
            trError.style.display = "none";
        }

        trCopyBtn.addEventListener("click", async () => {
            try {
                await navigator.clipboard.writeText(trResult.value || "");
                trCopyBtn.textContent = "Copied";
                setTimeout(() => {
                    trCopyBtn.textContent = "Copy";
                }, 900);
            } catch {
                showError("Copy failed. Please copy manually.");
            }
        });

        trForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            hideError();
            trOut.style.display = "none";
            trResult.value = "";

            const url = document.getElementById("videoUrl").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            setLoading(true);
            try {
                const res = await fetch("/api/tiktok/transcribe", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({ url }),
                });

                const data = await res.json().catch(() => null);
                if (!res.ok || !data || !data.ok) {
                    showError((data && data.message) || "Failed to transcribe.");
                    return;
                }

                trResult.value = String(data.transcript || "");
                trOut.style.display = "block";
            } catch {
                showError("Network error. Please try again.");
            } finally {
                setLoading(false);
            }
        });
    </script>
@endsection
