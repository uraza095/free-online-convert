@extends('layouts.app', ['title' => 'Instagram Reel Script Writer - Free Online Tool', 'platforms' => $platforms])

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
        .irWrap {
            max-width: 760px;
            margin: 0 auto;
        }

        .irTitle {
            text-align: center;
            margin: 0;
            font-size: 34px;
            letter-spacing: -0.02em;
        }

        .irSub {
            text-align: center;
            margin: 10px auto 0 auto;
            max-width: 680px;
            color: #475569;
            font-size: 14px;
            line-height: 1.5;
        }

        .irCard {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .irField {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
            background: #fff;
        }

        .irField:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .irTextArea {
            min-height: 160px;
            resize: vertical;
        }

        .irGrid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .irBtn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: #fff;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
        }

        .irBtn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(79, 70, 229, 0.3);
        }

        .irBtn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .irError {
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            display: none;
        }

        .irOut {
            margin-top: 16px;
            display: none;
        }

        .irOutHeader {
            align-items: center;
            display: flex;
            gap: 10px;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .irOutTitle {
            color: #0f172a;
            font-size: 14px;
            font-weight: 900;
            margin: 0;
        }

        .irCopyBtn {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            color: #0f172a;
            cursor: pointer;
            font-weight: 800;
            padding: 10px 12px;
        }

        .irOutText {
            min-height: 240px;
            resize: vertical;
        }
    </style>

    <div class="irWrap">
        <h1 class="irTitle">Instagram Reel Script Writer</h1>
        <p class="irSub">
            Create catchy and unforgettable scripts that grab viewers’ attention and help your Instagram profile grow.
        </p>

        <div class="irCard">
            <form id="irForm" class="irGrid" autocomplete="off">
                <textarea id="topic" class="irField irTextArea" placeholder="Please enter your post topic..." required></textarea>

                <select id="tone" class="irField" required>
                    @foreach ($tones as $tone)
                        <option value="{{ $tone['value'] }}" @selected($tone['value'] === 'formal')>{{ $tone['label'] }}</option>
                    @endforeach
                </select>

                <select id="length" class="irField" required>
                    @foreach ($lengths as $len)
                        <option value="{{ $len }}" @selected($len === '30 to 60 seconds')>{{ $len }}</option>
                    @endforeach
                </select>

                <select id="language" class="irField" required>
                    @foreach ($languages as $lang)
                        <option value="{{ $lang['value'] }}" @selected($lang['value'] === 'english')>{{ $lang['label'] }}</option>
                    @endforeach
                </select>

                <button id="irBtn" class="irBtn" type="submit">Generate</button>
            </form>

            <div id="irError" class="irError"></div>

            <div id="irOut" class="irOut">
                <div class="irOutHeader">
                    <p class="irOutTitle">Your Script</p>
                    <button id="irCopyBtn" type="button" class="irCopyBtn">Copy</button>
                </div>
                <textarea id="irResult" class="irField irOutText" readonly></textarea>
            </div>
        </div>
    </div>

    <script>
        const irForm = document.getElementById("irForm");
        const irBtn = document.getElementById("irBtn");
        const irError = document.getElementById("irError");
        const irOut = document.getElementById("irOut");
        const irResult = document.getElementById("irResult");
        const irCopyBtn = document.getElementById("irCopyBtn");

        function setLoading(isLoading) {
            irBtn.disabled = isLoading;
            irBtn.textContent = isLoading ? "Generating..." : "Generate";
        }

        function showError(message) {
            irError.textContent = message;
            irError.style.display = "block";
        }

        function hideError() {
            irError.textContent = "";
            irError.style.display = "none";
        }

        irCopyBtn.addEventListener("click", async () => {
            try {
                await navigator.clipboard.writeText(irResult.value || "");
                irCopyBtn.textContent = "Copied";
                setTimeout(() => {
                    irCopyBtn.textContent = "Copy";
                }, 900);
            } catch {
                showError("Copy failed. Please copy manually.");
            }
        });

        irForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            hideError();
            irOut.style.display = "none";
            irResult.value = "";

            const topic = document.getElementById("topic").value;
            const tone = document.getElementById("tone").value;
            const length = document.getElementById("length").value;
            const language = document.getElementById("language").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            setLoading(true);
            try {
                const res = await fetch("/api/instagram/reel-script", {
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

                irResult.value = String(data.script || "");
                irOut.style.display = "block";
            } catch {
                showError("Network error. Please try again.");
            } finally {
                setLoading(false);
            }
        });
    </script>
@endsection
