@extends('layouts.app', ['title' => 'TikTok Username Generator - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @php
        $categories = [
            'Education',
            'Nonprofit',
            'Banking',
            'Retail',
            'Interior Design',
            'Real Estate',
            'Architecture',
            'Wellness',
            'Health',
            'Coaching',
            'Insurance',
            'Clothing',
            'Preschool',
            'Jewelry',
            'Hair Salon',
            'Nail Salon',
            'Grocery',
            'Furniture',
            'Home Goods',
            'Ceramics',
            'Pet Grooming',
            'Clinic',
            'Bookstore',
            'Lighting',
            'Fabric Store',
            'Beauty',
            'Fitness',
            'Foodie',
            'Lifestyle',
            'Gaming',
            'Daily Vlog',
            'Family Vlog',
            'Travel Vlog',
            'Comedy',
            'Artist',
            'Musician',
            'Reviews',
            'Finance',
            'Fashion',
            'Sports',
        ];

        $languages = [
            'English',
            'Spanish',
            'French',
            'German',
            'Italian',
            'Portuguese',
            'Dutch',
            'Turkish',
            'Arabic',
            'Hindi',
            'Indonesian',
            'Japanese',
            'Korean',
        ];
    @endphp

    <style>
        .genWrap {
            max-width: 760px;
            margin: 0 auto;
        }

        .genTitle {
            text-align: center;
            margin: 0;
            font-size: 34px;
            letter-spacing: -0.02em;
        }

        .genSub {
            text-align: center;
            margin: 10px auto 0 auto;
            max-width: 680px;
            color: #475569;
            font-size: 14px;
            line-height: 1.5;
        }

        .genCard {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .genField {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
        }

        .genField:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .genTextArea {
            min-height: 140px;
            resize: vertical;
        }

        .genGrid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .genBtn {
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

        .genBtn[disabled] {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .genError {
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            display: none;
        }

        .genResults {
            margin-top: 18px;
            display: grid;
            gap: 10px;
        }

        .genResultRow {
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

        .genHandle {
            font-weight: 800;
            color: #0f172a;
        }

        .copyBtn {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 700;
            color: #0f172a;
        }
    </style>

    <div class="genWrap">
        <h1 class="genTitle">TikTok Username Generator</h1>
        <p class="genSub">
            Create a cool TikTok username that shows off your style. Choose your account type and category, write a short
            description, pick a language, and generate ideas.
        </p>

        <div class="genCard">
            <form id="genForm" class="genGrid" autocomplete="off">
                <select id="accounttype" name="accounttype" class="genField" required>
                    <option value="" selected disabled>Account type...</option>
                    <option value="Personal">Personal</option>
                    <option value="Business">Business</option>
                </select>

                <select id="accountcategory" name="accountcategory" class="genField" required>
                    <option value="" selected disabled>Account category...</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c }}">{{ $c }}</option>
                    @endforeach
                </select>

                <textarea
                    id="description"
                    name="description"
                    class="genField genTextArea"
                    placeholder="Please enter a short description about your account..."
                    required
                ></textarea>

                <select id="language" name="language" class="genField" required>
                    @foreach ($languages as $lang)
                        <option value="{{ $lang }}" @selected($lang === 'English')>{{ $lang }}</option>
                    @endforeach
                </select>

                <button id="genBtn" class="genBtn" type="submit">Generate</button>
            </form>

            <div id="genError" class="genError"></div>

            <div id="genResults" class="genResults"></div>
        </div>
    </div>

    <script>
        const form = document.getElementById("genForm");
        const btn = document.getElementById("genBtn");
        const errorBox = document.getElementById("genError");
        const results = document.getElementById("genResults");

        function setLoading(isLoading) {
            btn.disabled = isLoading;
            btn.textContent = isLoading ? "Generating..." : "Generate";
        }

        function showError(message) {
            errorBox.textContent = message;
            errorBox.style.display = "block";
        }

        function hideError() {
            errorBox.textContent = "";
            errorBox.style.display = "none";
        }

        function renderResults(usernames) {
            results.innerHTML = "";
            for (const name of usernames) {
                const row = document.createElement("div");
                row.className = "genResultRow";
                row.innerHTML =
                    '<div class="genHandle">@' +
                    String(name) +
                    "</div>" +
                    '<button type="button" class="copyBtn">Copy</button>';

                row.querySelector(".copyBtn").addEventListener("click", async () => {
                    try {
                        await navigator.clipboard.writeText("@" + String(name));
                        row.querySelector(".copyBtn").textContent = "Copied";
                        setTimeout(() => {
                            row.querySelector(".copyBtn").textContent = "Copy";
                        }, 900);
                    } catch {
                        showError("Copy failed. Please copy manually.");
                    }
                });

                results.appendChild(row);
            }
        }

        form.addEventListener("submit", async (e) => {
            e.preventDefault();
            hideError();
            results.innerHTML = "";

            const accountType = document.getElementById("accounttype").value;
            const category = document.getElementById("accountcategory").value;
            const description = document.getElementById("description").value;
            const language = document.getElementById("language").value;

            setLoading(true);
            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";
                const res = await fetch("/api/tiktok/username-generator", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({
                        account_type: accountType,
                        account_category: category,
                        description,
                        language,
                        count: 20,
                    }),
                });

                const data = await res.json().catch(() => null);
                if (!res.ok || !data || !data.ok) {
                    showError((data && data.message) || "Failed to generate usernames.");
                    return;
                }

                renderResults(Array.isArray(data.usernames) ? data.usernames : []);
            } catch {
                showError("Network error. Please try again.");
            } finally {
                setLoading(false);
            }
        });
    </script>
@endsection
