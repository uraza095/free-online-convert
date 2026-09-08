@extends('layouts.app', ['title' => 'Twitter Username Checker - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .tucWrap {
            max-width: 760px;
            margin: 0 auto;
        }

        .tucTitle {
            text-align: center;
            margin: 0;
            font-size: 34px;
            letter-spacing: -0.02em;
        }

        .tucSub {
            text-align: center;
            margin: 10px auto 0 auto;
            max-width: 720px;
            color: #475569;
            font-size: 14px;
            line-height: 1.5;
        }

        .tucCard {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .tucField {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
        }

        .tucField:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .tucBtn {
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

        .tucBtn[disabled] {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .tucError {
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            display: none;
        }

        .tucResult {
            margin-top: 16px;
            display: none;
            border-radius: 12px;
            padding: 12px 14px;
            font-weight: 900;
        }

        .tucOk {
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.25);
            color: #14532d;
        }

        .tucBad {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.25);
            color: #7f1d1d;
        }
    </style>

    <div class="tucWrap">
        <h1 class="tucTitle">Twitter Username Checker</h1>
        <p class="tucSub">Enter a username to check if it exists on Twitter/X.</p>

        <div class="tucCard">
            <form id="tucForm" autocomplete="off">
                <input id="username" name="username" class="tucField" type="text" placeholder="Enter username (e.g. @jack)" required>
                <button id="tucBtn" class="tucBtn" type="submit">Check</button>
            </form>

            <div id="tucError" class="tucError"></div>
            <div id="tucResult" class="tucResult"></div>
        </div>
    </div>

    <script>
        const tucForm = document.getElementById("tucForm");
        const tucBtn = document.getElementById("tucBtn");
        const tucError = document.getElementById("tucError");
        const tucResult = document.getElementById("tucResult");

        function setLoading(isLoading) {
            tucBtn.disabled = isLoading;
            tucBtn.textContent = isLoading ? "Checking..." : "Check";
        }

        function showError(message) {
            tucError.textContent = message;
            tucError.style.display = "block";
        }

        function hideError() {
            tucError.textContent = "";
            tucError.style.display = "none";
        }

        function showResult(exists, username) {
            tucResult.className = "tucResult " + (exists ? "tucOk" : "tucBad");
            tucResult.textContent = exists ? "Username exists: @" + username : "Username not found: @" + username;
            tucResult.style.display = "block";
        }

        tucForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            hideError();
            tucResult.style.display = "none";

            const username = document.getElementById("username").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            setLoading(true);
            try {
                const res = await fetch("/api/twitter/username-checker", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json",
                        accept: "application/json",
                        "x-requested-with": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    body: JSON.stringify({ username }),
                });

                const data = await res.json().catch(() => null);
                if (!res.ok || !data || !data.ok) {
                    showError((data && data.message) || "Failed to check username.");
                    return;
                }

                showResult(!!data.exists, data.username || "");
            } catch {
                showError("Network error. Please try again.");
            } finally {
                setLoading(false);
            }
        });
    </script>
@endsection
