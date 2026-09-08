@extends('layouts.app', ['title' => 'Twitter User ID Finder - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .tuidWrap { max-width: 760px; margin: 0 auto; }
        .tuidTitle { text-align: center; margin: 0; font-size: 34px; letter-spacing: -0.02em; }
        .tuidSub { text-align: center; margin: 10px auto 0 auto; max-width: 720px; color: #475569; font-size: 14px; line-height: 1.5; }
        .tuidCard { margin-top: 22px; background: #fff; border: 1px solid #eef2f7; border-radius: 14px; padding: 18px; box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05); }
        .tuidField { width: 100%; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 14px; font-size: 14px; outline: none; background: #fff; }
        .tuidBtn { width: 100%; border: 0; border-radius: 12px; padding: 14px 14px; background: #4f46e5; color: #fff; font-weight: 800; cursor: pointer; height: 54px; box-shadow: 0 14px 30px rgba(79, 70, 229, 0.18); font-size: 16px; margin-top: 12px; }
        .tuidBtn[disabled] { opacity: 0.65; cursor: not-allowed; }
        .tuidError { margin-top: 12px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.22); color: #991b1b; border-radius: 12px; padding: 10px 12px; font-size: 13px; display: none; }
        .tuidOut { margin-top: 16px; display: none; border: 1px solid #eef2f7; border-radius: 12px; padding: 12px; }
        .tuidRow { display: flex; gap: 12px; align-items: center; justify-content: space-between; flex-wrap: wrap; }
        .tuidLabel { color: #475569; font-size: 13px; }
        .tuidValue { font-weight: 900; color: #0f172a; }
        .tuidCopyBtn { border: 1px solid #e2e8f0; background: #f8fafc; border-radius: 10px; padding: 10px 12px; cursor: pointer; font-weight: 700; color: #0f172a; }
    </style>

    <div class="tuidWrap">
        <h1 class="tuidTitle">Twitter User ID Finder</h1>
        <p class="tuidSub">Enter a Twitter/X username to find the numeric user ID.</p>

        <div class="tuidCard">
            <form id="tuidForm" autocomplete="off">
                <input id="username" name="username" class="tuidField" type="text" placeholder="Enter username (e.g. @jack)" required>
                <button id="tuidBtn" class="tuidBtn" type="submit">Find ID</button>
            </form>

            <div id="tuidError" class="tuidError"></div>

            <div id="tuidOut" class="tuidOut">
                <div class="tuidRow">
                    <div>
                        <div class="tuidLabel">User ID</div>
                        <div id="tuidValue" class="tuidValue"></div>
                    </div>
                    <button id="tuidCopyBtn" type="button" class="tuidCopyBtn">Copy</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const tuidForm = document.getElementById("tuidForm");
        const tuidBtn = document.getElementById("tuidBtn");
        const tuidError = document.getElementById("tuidError");
        const tuidOut = document.getElementById("tuidOut");
        const tuidValue = document.getElementById("tuidValue");
        const tuidCopyBtn = document.getElementById("tuidCopyBtn");

        function setLoading(isLoading) {
            tuidBtn.disabled = isLoading;
            tuidBtn.textContent = isLoading ? "Finding..." : "Find ID";
        }

        function showError(message) {
            tuidError.textContent = message;
            tuidError.style.display = "block";
        }

        function hideError() {
            tuidError.textContent = "";
            tuidError.style.display = "none";
        }

        tuidCopyBtn.addEventListener("click", async () => {
            try {
                await navigator.clipboard.writeText(tuidValue.textContent || "");
                tuidCopyBtn.textContent = "Copied";
                setTimeout(() => (tuidCopyBtn.textContent = "Copy"), 900);
            } catch {
                showError("Copy failed. Please copy manually.");
            }
        });

        tuidForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            hideError();
            tuidOut.style.display = "none";
            tuidValue.textContent = "";

            const username = document.getElementById("username").value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

            setLoading(true);
            try {
                const res = await fetch("/api/twitter/user-id-finder", {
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
                    showError((data && data.message) || "Failed to fetch user ID.");
                    return;
                }

                tuidValue.textContent = String(data.id || "");
                tuidOut.style.display = "block";
            } catch {
                showError("Network error. Please try again.");
            } finally {
                setLoading(false);
            }
        });
    </script>
@endsection
