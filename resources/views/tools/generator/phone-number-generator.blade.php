@extends('layouts.app', ['title' => ($tool['label'] ?? 'Phone Number Generator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .genWrap {
            max-width: 980px;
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

        .rpn-label {
            font-size: 12px;
            font-weight: 900;
            color: #64748b;
            letter-spacing: 0.06em;
        }

        .rpn-select,
        .rpn-field {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
        }

        .rpn-select:focus,
        .rpn-field:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .rpnTopGrid {
            display: grid;
            grid-template-columns: 1.1fr 1.3fr 0.8fr;
            gap: 16px;
            align-items: end;
        }

        @media (max-width: 960px) {
            .rpnTopGrid {
                grid-template-columns: 1fr;
            }
        }

        .rpnBlock {
            display: grid;
            gap: 8px;
        }

        .rpn-seg {
            display: inline-flex;
            gap: 6px;
            flex-wrap: wrap;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            padding: 6px;
        }

        .rpn-seg input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .rpn-seg label {
            user-select: none;
            cursor: pointer;
            border-radius: 999px;
            padding: 8px 12px;
            font-weight: 900;
            font-size: 13px;
            color: #0f172a;
            border: 1px solid transparent;
            background: transparent;
        }

        .rpn-seg input:checked + label {
            background: rgba(16, 185, 129, 0.12);
            border-color: rgba(16, 185, 129, 0.35);
            color: #065f46;
        }

        .rpnRow {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .rpnCount {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 12px;
            background: #ffffff;
            width: 100%;
            justify-content: space-between;
        }

        .rpnCountBtn {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-weight: 900;
            cursor: pointer;
            color: #0f172a;
        }

        .rpnCountVal {
            font-weight: 900;
            color: #0f172a;
            min-width: 26px;
            text-align: center;
        }

        .rpnMainActions {
            margin-top: 16px;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
            align-items: center;
        }

        @media (max-width: 640px) {
            .rpnMainActions {
                grid-template-columns: 1fr;
            }
        }

        .rpnPrimaryBtn {
            width: 100%;
            border: 0;
            border-radius: 12px;
            padding: 14px 14px;
            background: #047857;
            color: #ffffff;
            font-weight: 800;
            cursor: pointer;
            height: 54px;
            box-shadow: 0 14px 30px rgba(4, 120, 87, 0.18);
            font-size: 16px;
        }

        .rpnSecondaryBtn {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            border-radius: 12px;
            padding: 14px 14px;
            cursor: pointer;
            font-weight: 900;
            color: #0f172a;
            height: 54px;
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

        .rpnStream {
            margin-top: 14px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 14px;
            padding: 16px;
            min-height: 130px;
            display: grid;
            align-content: start;
            gap: 10px;
        }

        .rpnPlaceholder {
            color: #64748b;
            text-align: center;
            padding: 30px 0;
            font-weight: 700;
            font-size: 14px;
        }

        .rpnTicket {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 10px;
            align-items: center;
            padding: 12px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .rpnNumber {
            font-weight: 900;
            color: #0f172a;
            word-break: break-word;
        }

        .copyBtn {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
        }

        .rpnBottom {
            margin-top: 14px;
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 12px;
            align-items: start;
        }

        @media (max-width: 720px) {
            .rpnBottom {
                grid-template-columns: 1fr;
            }
        }

        .rpnNotes {
            margin-top: 16px;
            border-top: 1px solid #eef2f7;
            padding-top: 16px;
        }

        .rpnDetails {
            border: 1px solid #eef2f7;
            background: #ffffff;
            border-radius: 12px;
            padding: 12px;
        }

        .rpnDetails summary {
            cursor: pointer;
            font-weight: 900;
            color: #0f172a;
        }

        .rpnDetails p {
            margin: 10px 0 0 0;
            color: #334155;
            font-size: 13px;
            line-height: 1.6;
        }
    </style>

    <div class="genWrap">
        <h1 class="genTitle">{{ $tool['label'] ?? 'Phone Number Generator' }}</h1>
        <p class="genSub">
            Shape believable dial strings for demos, forms, load tests, screenshots. Pick a region, line type, batch size, then copy one
            ticket or the whole stack.
        </p>

        <div class="genCard">
            <div class="rpnTopGrid">
                <div class="rpnBlock">
                    <div class="rpn-label">REGION</div>
                    <select class="rpn-select" id="countrySelect" name="country" aria-describedby="rpn-country-hint">
                        <option value="us" selected>United States (+1)</option>
                        <option value="uk">United Kingdom (+44)</option>
                        <option value="pk">Pakistan (+92)</option>
                        <option value="ca">Canada (+1)</option>
                        <option value="au">Australia (+61)</option>
                        <option value="de">Germany (+49)</option>
                        <option value="fr">France (+33)</option>
                        <option value="in">India (+91)</option>
                        <option value="jp">Japan (+81)</option>
                        <option value="br">Brazil (+55)</option>
                        <option value="mx">Mexico (+52)</option>
                        <option value="cn">China (+86)</option>
                        <option value="ru">Russia (+7)</option>
                        <option value="it">Italy (+39)</option>
                        <option value="es">Spain (+34)</option>
                        <option value="kr">South Korea (+82)</option>
                        <option value="tr">Turkey (+90)</option>
                        <option value="nl">Netherlands (+31)</option>
                        <option value="sa">Saudi Arabia (+966)</option>
                        <option value="ae">UAE (+971)</option>
                    </select>
                    <div id="rpn-country-hint" style="color:#64748b; font-size:12px;">
                        Chooses country code plus spacing style.
                    </div>
                </div>

                <div class="rpnBlock">
                    <div class="rpn-label">LINE TYPE</div>
                    <div class="rpn-seg" role="radiogroup" aria-labelledby="rpn-type-legend">
                        <input type="radio" name="rpn-phone-type" id="rpn-pt-mobile" value="mobile" checked>
                        <label for="rpn-pt-mobile">Mobile</label>
                        <input type="radio" name="rpn-phone-type" id="rpn-pt-land" value="landline">
                        <label for="rpn-pt-land">Landline</label>
                        <input type="radio" name="rpn-phone-type" id="rpn-pt-toll" value="tollfree">
                        <label for="rpn-pt-toll">Toll-free</label>
                        <input type="radio" name="rpn-phone-type" id="rpn-pt-any" value="any">
                        <label for="rpn-pt-any">Mix</label>
                    </div>
                </div>

                <div class="rpnBlock">
                    <div class="rpn-label">BATCH SIZE</div>
                    <div class="rpnCount">
                        <button id="batchMinus" class="rpnCountBtn" type="button" aria-label="Decrease batch size">−</button>
                        <div id="batchVal" class="rpnCountVal" aria-live="polite">5</div>
                        <button id="batchPlus" class="rpnCountBtn" type="button" aria-label="Increase batch size">+</button>
                    </div>
                </div>
            </div>

            <div class="rpnMainActions">
                <button id="generateBatch" class="rpnPrimaryBtn" type="button">Generate batch</button>
                <button id="resetList" class="rpnSecondaryBtn" type="button">Reset list</button>
            </div>

            <div id="phError" class="genError"></div>

            <div style="margin-top: 18px;">
                <div class="rpn-label">OUTPUT STREAM</div>
                <div id="stream" class="rpnStream">
                    <div id="placeholder" class="rpnPlaceholder">Tap Generate batch to add numbers here.</div>
                </div>
            </div>

            <div class="rpnBottom">
                <button id="copyAll" class="copyBtn" type="button">Copy all lines</button>
                <div></div>
            </div>

            <div class="rpnNotes">
                <details class="rpnDetails">
                    <summary>Session notes</summary>
                    <p>
                        Strings here follow common spacing templates plus random digits. No carrier lookup, no SMS route, no guarantee a row
                        maps to a free block in the real numbering plan. Treat every value as fiction and block outbound calls to generated
                        lists during automated tests. Generation runs inside your browser tab.
                    </p>
                </details>
            </div>
        </div>
    </div>

    <script>
        const phErr = document.getElementById("phError");
        const countrySelect = document.getElementById("countrySelect");
        const stream = document.getElementById("stream");
        const placeholder = document.getElementById("placeholder");
        const batchVal = document.getElementById("batchVal");
        const batchMinus = document.getElementById("batchMinus");
        const batchPlus = document.getElementById("batchPlus");
        const generateBatchBtn = document.getElementById("generateBatch");
        const resetListBtn = document.getElementById("resetList");
        const copyAllBtn = document.getElementById("copyAll");

        const state = {
            batchSize: 5,
            items: [],
        };

        function show(el) {
            el.style.display = "block";
        }

        function hide(el) {
            el.style.display = "none";
        }

        function setError(el, message) {
            el.textContent = message || "";
            message ? show(el) : hide(el);
        }

        function getRandomInt(maxExclusive) {
            if (maxExclusive <= 0) return 0;
            const cryptoObj = window.crypto || window.msCrypto;
            if (cryptoObj && cryptoObj.getRandomValues) {
                const buf = new Uint32Array(1);
                const limit = Math.floor(0xffffffff / maxExclusive) * maxExclusive;
                while (true) {
                    cryptoObj.getRandomValues(buf);
                    const x = buf[0];
                    if (x < limit) return x % maxExclusive;
                }
            }
            return Math.floor(Math.random() * maxExclusive);
        }

        function digit() {
            return String(getRandomInt(10));
        }

        function digits(n) {
            let out = "";
            for (let i = 0; i < n; i += 1) out += digit();
            return out;
        }

        function pick(arr) {
            return arr[getRandomInt(arr.length)];
        }

        function applyMask(mask) {
            let out = "";
            for (let i = 0; i < mask.length; i += 1) {
                const ch = mask[i];
                out += ch === "X" ? digit() : ch;
            }
            return out;
        }

        const nanpAreaPool = [
            "212", "213", "305", "312", "347", "415", "503", "602", "617", "702", "713", "718", "801", "818", "905", "416", "647",
        ];

        const nanpTollPool = ["800", "833", "844", "855", "866", "877", "888"];

        function nanp(type) {
            const area = type === "tollfree" ? pick(nanpTollPool) : pick(nanpAreaPool);
            const exchange = String(200 + getRandomInt(800));
            const line = digits(4);
            const mask = pick(["+1 " + area + "-555-XXXX", "+1 (" + area + ") " + exchange + "-XXXX", "+1 " + area + " " + exchange + " XXXX"]);
            return mask.replace(/XXXX/g, line);
        }

        const masks = {
            uk: {
                mobile: ["+44 7XXX XXXXXX", "+44 7XXX XXX XXX"],
                landline: ["+44 1XXX XXXXXX", "+44 2X XXXX XXXX"],
                tollfree: ["+44 800 XXX XXXX", "+44 800X XXXXXX"],
            },
            pk: {
                mobile: ["+92 3XX XXX XXXX", "+92 3XX-XXX-XXXX"],
                landline: ["+92 21 XXXXXXXX", "+92 42 XXXXXXXX"],
                tollfree: ["+92 800 XXXXX", "+92 800 XXX XXX"],
            },
            au: {
                mobile: ["+61 4XX XXX XXX"],
                landline: ["+61 2 XXXX XXXX", "+61 3 XXXX XXXX", "+61 7 XXXX XXXX"],
                tollfree: ["+61 1800 XXX XXX", "+61 1300 XXX XXX"],
            },
            de: {
                mobile: ["+49 1XX XXXXXXXX", "+49 1XX XXXXXXX"],
                landline: ["+49 30 XXXXXXXX", "+49 40 XXXXXXXX", "+49 89 XXXXXXXX"],
                tollfree: ["+49 800 XXXXXXX", "+49 800 XXXXXXXX"],
            },
            fr: {
                mobile: ["+33 6 XX XX XX XX", "+33 7 XX XX XX XX"],
                landline: ["+33 1 XX XX XX XX", "+33 4 XX XX XX XX"],
                tollfree: ["+33 800 XXX XXX", "+33 805 XXX XXX"],
            },
            in: {
                mobile: ["+91 XXXXX XXXXX", "+91 XXXX XXX XXX"],
                landline: ["+91 11 XXXXXXXX", "+91 22 XXXXXXXX", "+91 80 XXXXXXXX"],
                tollfree: ["+91 1800 XXX XXXX", "+91 1860 XXX XXXX"],
            },
            jp: {
                mobile: ["+81 90-XXXX-XXXX", "+81 80-XXXX-XXXX"],
                landline: ["+81 3-XXXX-XXXX", "+81 6-XXXX-XXXX"],
                tollfree: ["+81 0120-XXX-XXX", "+81 0800-XXX-XXX"],
            },
            br: {
                mobile: ["+55 (11) 9XXXX-XXXX", "+55 (21) 9XXXX-XXXX"],
                landline: ["+55 (11) XXXX-XXXX", "+55 (21) XXXX-XXXX"],
                tollfree: ["+55 0800-XXX-XXXX"],
            },
            mx: {
                mobile: ["+52 1 55 XXXX XXXX", "+52 1 81 XXXX XXXX"],
                landline: ["+52 55 XXXX XXXX", "+52 81 XXXX XXXX"],
                tollfree: ["+52 800 XXX XXXX"],
            },
            cn: {
                mobile: ["+86 1XX XXXX XXXX", "+86 1XX-XXXX-XXXX"],
                landline: ["+86 10 XXXX XXXX", "+86 21 XXXX XXXX"],
                tollfree: ["+86 400 XXX XXXX", "+86 800 XXX XXXX"],
            },
            ru: {
                mobile: ["+7 9XX XXX-XX-XX"],
                landline: ["+7 495 XXX-XX-XX", "+7 812 XXX-XX-XX"],
                tollfree: ["+7 800 XXX-XX-XX"],
            },
            it: {
                mobile: ["+39 3XX XXX XXXX"],
                landline: ["+39 06 XXXX XXXX", "+39 02 XXXX XXXX"],
                tollfree: ["+39 800 XXX XXX"],
            },
            es: {
                mobile: ["+34 6XX XXX XXX", "+34 7XX XXX XXX"],
                landline: ["+34 9XX XXX XXX"],
                tollfree: ["+34 900 XXX XXX", "+34 800 XXX XXX"],
            },
            kr: {
                mobile: ["+82 10-XXXX-XXXX"],
                landline: ["+82 2-XXXX-XXXX", "+82 51-XXX-XXXX"],
                tollfree: ["+82 080-XXX-XXXX"],
            },
            tr: {
                mobile: ["+90 5XX XXX XX XX"],
                landline: ["+90 212 XXX XX XX", "+90 216 XXX XX XX"],
                tollfree: ["+90 800 XXX XX XX"],
            },
            nl: {
                mobile: ["+31 6 XXXXXXXX", "+31 6 XXXX XXXX"],
                landline: ["+31 20 XXXXXXX", "+31 10 XXXXXXX"],
                tollfree: ["+31 800 XXXXXXX"],
            },
            sa: {
                mobile: ["+966 5X XXX XXXX"],
                landline: ["+966 11 XXX XXXX", "+966 12 XXX XXXX"],
                tollfree: ["+966 800 XXX XXXX"],
            },
            ae: {
                mobile: ["+971 5X XXX XXXX"],
                landline: ["+971 2 XXX XXXX", "+971 4 XXX XXXX"],
                tollfree: ["+971 800 XXX", "+971 800 XXX XXX"],
            },
        };

        function getLineType() {
            const checked = document.querySelector('input[name="rpn-phone-type"]:checked');
            return checked ? checked.value : "mobile";
        }

        function formatNumber(countryKey, lineType) {
            const type = lineType === "any" ? pick(["mobile", "landline", "tollfree"]) : lineType;
            if (countryKey === "us" || countryKey === "ca") return nanp(type);
            const byCountry = masks[countryKey];
            if (!byCountry) return digits(10);
            const list = byCountry[type] || byCountry.mobile || [];
            if (list.length === 0) return digits(10);
            return applyMask(pick(list));
        }

        async function copyText(text) {
            const v = String(text || "");
            if (!v) return;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                await navigator.clipboard.writeText(v);
                return;
            }
            const t = document.createElement("textarea");
            t.value = v;
            t.style.position = "fixed";
            t.style.left = "-9999px";
            document.body.appendChild(t);
            t.focus();
            t.select();
            document.execCommand("copy");
            document.body.removeChild(t);
        }

        function render() {
            stream.innerHTML = "";
            if (state.items.length === 0) {
                stream.appendChild(placeholder);
                show(placeholder);
                return;
            }
            hide(placeholder);
            for (const p of state.items) {
                const row = document.createElement("div");
                row.className = "rpnTicket";

                const label = document.createElement("div");
                label.className = "rpnNumber";
                label.textContent = p;

                const btn = document.createElement("button");
                btn.type = "button";
                btn.className = "copyBtn";
                btn.textContent = "Copy";
                btn.addEventListener("click", async () => {
                    setError(phErr, "");
                    try {
                        await copyText(p);
                    } catch {
                        setError(phErr, "Could not copy to clipboard.");
                    }
                });

                row.appendChild(label);
                row.appendChild(btn);
                stream.appendChild(row);
            }
        }

        function setBatchSize(next) {
            const v = Math.max(1, Math.min(50, Number(next)));
            state.batchSize = v;
            batchVal.textContent = String(v);
        }

        function generateBatch() {
            setError(phErr, "");
            const country = String(countrySelect.value || "us");
            const type = getLineType();
            const batch = state.batchSize;
            const out = [];
            for (let i = 0; i < batch; i += 1) out.push(formatNumber(country, type));
            state.items = state.items.concat(out);
            render();
        }

        batchMinus.addEventListener("click", () => setBatchSize(state.batchSize - 1));
        batchPlus.addEventListener("click", () => setBatchSize(state.batchSize + 1));
        generateBatchBtn.addEventListener("click", generateBatch);
        resetListBtn.addEventListener("click", () => {
            setError(phErr, "");
            state.items = [];
            render();
        });
        copyAllBtn.addEventListener("click", async () => {
            setError(phErr, "");
            if (state.items.length === 0) return;
            try {
                await copyText(state.items.join("\n"));
            } catch {
                setError(phErr, "Could not copy to clipboard.");
            }
        });

        render();
    </script>
@endsection
