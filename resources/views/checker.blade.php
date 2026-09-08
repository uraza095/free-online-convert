<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>TikTok Username Checker</title>
        <meta name="google-site-verification" content="zmTmV8yprLwDg2o_UBUpHJqqgoPD7EE3eLcw8e27xJ0" />
        <style>
            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
                background: #ffffff;
                color: #0f172a;
            }

            .container {
                max-width: 860px;
                padding: 36px 18px;
                margin: 0 auto;
            }

            h1 {
                font-size: 34px;
                margin: 0 0 8px 0;
                letter-spacing: -0.02em;
            }

            .sub {
                margin: 0 0 18px 0;
                color: #475569;
                line-height: 1.5;
            }

            .row {
                display: grid;
                grid-template-columns: 1fr auto;
                gap: 10px;
                align-items: end;
            }

            .label {
                grid-column: 1 / -1;
                color: #334155;
                font-size: 14px;
            }

            .inputWrap {
                display: flex;
                align-items: center;
                gap: 10px;
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                padding: 12px 12px;
                box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
            }

            .at {
                color: #64748b;
                font-weight: 700;
            }

            input {
                width: 100%;
                border: 0;
                outline: none;
                background: transparent;
                color: #0f172a;
                font-size: 16px;
            }

            button {
                border: 0;
                border-radius: 12px;
                padding: 12px 14px;
                background: #4f46e5;
                color: #ffffff;
                font-weight: 800;
                cursor: pointer;
                height: 46px;
                box-shadow: 0 14px 30px rgba(79, 70, 229, 0.18);
            }

            button[disabled] {
                opacity: 0.65;
                cursor: not-allowed;
            }

            .result {
                margin-top: 14px;
                display: grid;
                gap: 10px;
            }

            .pill {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: fit-content;
                padding: 8px 10px;
                border-radius: 999px;
                font-weight: 800;
                font-size: 13px;
                border: 1px solid transparent;
            }

            .pill.available {
                background: rgba(34, 197, 94, 0.12);
                border-color: rgba(34, 197, 94, 0.24);
                color: #166534;
            }

            .pill.taken {
                background: rgba(239, 68, 68, 0.1);
                border-color: rgba(239, 68, 68, 0.22);
                color: #991b1b;
            }

            .pill.unknown {
                background: rgba(234, 179, 8, 0.12);
                border-color: rgba(234, 179, 8, 0.24);
                color: #92400e;
            }

            .details {
                color: #475569;
                font-size: 14px;
            }

            .hidden {
                display: none;
            }
        </style>
    </head>
    <body>
        <main class="container">
            <h1>TikTok Username Checker</h1>
            <p class="sub">Enter a username and click Check to see if it looks available.</p>

            <form id="checkForm" class="row" autocomplete="off">
                <label class="label" for="username">Username</label>
                <div class="inputWrap">
                    <span class="at">@</span>
                    <input
                        id="username"
                        name="username"
                        inputmode="text"
                        placeholder="example_username"
                        spellcheck="false"
                        autocapitalize="none"
                        autocomplete="off"
                    />
                </div>
                <button id="checkBtn" type="submit">Check</button>
            </form>

            <section class="result" aria-live="polite" aria-busy="false">
                <div id="statusPill" class="pill hidden"></div>
                <div id="details" class="details hidden"></div>
            </section>
        </main>

        <script>
            const form = document.getElementById("checkForm");
            const input = document.getElementById("username");
            const btn = document.getElementById("checkBtn");
            const statusPill = document.getElementById("statusPill");
            const details = document.getElementById("details");
            const resultSection = document.querySelector(".result");

            function setLoading(isLoading) {
                btn.disabled = isLoading;
                resultSection.setAttribute("aria-busy", String(isLoading));
                btn.textContent = isLoading ? "Checking..." : "Check";
            }

            function showResult(kind, title, extra) {
                statusPill.className = `pill ${kind}`;
                statusPill.textContent = title;
                statusPill.classList.remove("hidden");

                if (extra) {
                    details.textContent = extra;
                    details.classList.remove("hidden");
                } else {
                    details.textContent = "";
                    details.classList.add("hidden");
                }
            }

            function hideResult() {
                statusPill.classList.add("hidden");
                details.classList.add("hidden");
            }

            function normalizeUsername(value) {
                return String(value || "").trim().replace(/^@+/, "");
            }

            form.addEventListener("submit", async (e) => {
                e.preventDefault();
                const username = normalizeUsername(input.value);
                if (!username) {
                    hideResult();
                    return;
                }

                setLoading(true);
                try {
                    const url = `/api/check?username=${encodeURIComponent(username)}`;
                    const res = await fetch(url, { headers: { accept: "application/json" } });
                    const data = await res.json().catch(() => null);

                    if (!res.ok) {
                        const message = data && data.message ? data.message : "Request failed";
                        showResult("unknown", "Invalid", message);
                        return;
                    }

                    if (!data || !data.ok) {
                        showResult("unknown", "Unknown", "Unexpected response");
                        return;
                    }

                    if (data.status === "available") {
                        showResult("available", "Available", `@${data.username} looks available`);
                        return;
                    }

                    if (data.status === "taken") {
                        showResult("taken", "Taken", `@${data.username} looks taken`);
                        return;
                    }

                    showResult("unknown", "Unknown", "Could not confirm availability");
                } catch {
                    showResult("unknown", "Error", "Network error");
                } finally {
                    setLoading(false);
                }
            });

            input.addEventListener("input", () => {
                if (!input.value.trim()) hideResult();
            });
        </script>
    </body>
</html>

