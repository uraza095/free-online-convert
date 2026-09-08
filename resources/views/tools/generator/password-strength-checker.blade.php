@extends('layouts.app', ['title' => ($tool['label'] ?? 'Password Strength Checker') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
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

        .genGrid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .genRow2 {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 10px;
            align-items: center;
        }

        .copyBtn {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 800;
            color: #0f172a;
            white-space: nowrap;
        }

        .meter {
            margin-top: 10px;
            border-radius: 999px;
            background: #f1f5f9;
            height: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .meterFill {
            height: 100%;
            width: 0%;
            background: #ef4444;
            transition: width 150ms ease;
        }

        .scoreRow {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 12px;
        }

        .scoreLabel {
            font-weight: 900;
            color: #0f172a;
        }

        .scoreValue {
            font-weight: 900;
            color: #4f46e5;
        }

        .tips {
            margin-top: 14px;
            border: 1px solid #eef2f7;
            border-radius: 12px;
            padding: 12px;
            background: #ffffff;
        }

        .tipTitle {
            margin: 0;
            font-weight: 900;
            color: #0f172a;
            font-size: 14px;
        }

        .tipList {
            margin: 10px 0 0 0;
            padding: 0;
            list-style: none;
            display: grid;
            gap: 8px;
            color: #334155;
            font-size: 13px;
        }

        .tipItem {
            display: grid;
            grid-template-columns: 14px 1fr;
            gap: 10px;
            align-items: start;
        }

        .dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            margin-top: 4px;
            background: #cbd5e1;
        }
    </style>

    <div class="genWrap">
        <h1 class="genTitle">{{ $tool['label'] ?? 'Password Strength Checker' }}</h1>
        <p class="genSub">Check password strength locally in your browser. No password data is sent anywhere.</p>

        <div class="genCard">
            <div class="genGrid">
                <div class="genRow2">
                    <input id="psw" class="genField" type="password" placeholder="Type a password to check">
                    <button id="pswToggle" class="copyBtn" type="button">Show</button>
                </div>

                <div class="meter">
                    <div id="pswMeter" class="meterFill"></div>
                </div>

                <div class="scoreRow">
                    <div class="scoreLabel">Strength</div>
                    <div id="pswScore" class="scoreValue">0 / 100</div>
                </div>

                <div class="tips">
                    <p class="tipTitle">Suggestions</p>
                    <div id="pswTips" class="tipList"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const psw = document.getElementById("psw");
        const pswToggle = document.getElementById("pswToggle");
        const pswMeter = document.getElementById("pswMeter");
        const pswScore = document.getElementById("pswScore");
        const pswTips = document.getElementById("pswTips");

        function makeTip(text, ok) {
            const row = document.createElement("div");
            row.className = "tipItem";
            const dot = document.createElement("div");
            dot.className = "dot";
            dot.style.background = ok ? "#22c55e" : "#ef4444";
            const t = document.createElement("div");
            t.textContent = text;
            row.appendChild(dot);
            row.appendChild(t);
            return row;
        }

        function countClasses(s) {
            const hasLower = /[a-z]/.test(s);
            const hasUpper = /[A-Z]/.test(s);
            const hasNum = /[0-9]/.test(s);
            const hasSym = /[^A-Za-z0-9]/.test(s);
            return { hasLower, hasUpper, hasNum, hasSym, count: [hasLower, hasUpper, hasNum, hasSym].filter(Boolean).length };
        }

        function hasRepeats(s) {
            return /(.)\1\1/.test(s);
        }

        function hasSequence(s) {
            const lower = s.toLowerCase();
            const seqs = ["0123456789", "abcdefghijklmnopqrstuvwxyz"];
            for (const seq of seqs) {
                for (let i = 0; i < seq.length - 3; i += 1) {
                    const sub = seq.slice(i, i + 4);
                    if (lower.includes(sub)) return true;
                    const rev = sub.split("").reverse().join("");
                    if (lower.includes(rev)) return true;
                }
            }
            return false;
        }

        function isCommon(s) {
            const v = s.toLowerCase().trim();
            const common = ["password", "123456", "qwerty", "admin", "letmein", "welcome", "iloveyou", "monkey", "dragon"];
            if (common.includes(v)) return true;
            if (/^password[0-9]{0,4}$/.test(v)) return true;
            if (/^[0-9]{6,}$/.test(v)) return true;
            return false;
        }

        function scorePassword(s) {
            const tips = [];
            const len = s.length;
            const cls = countClasses(s);

            let score = 0;
            score += Math.min(40, len * 3);
            score += cls.count * 12;
            if (len >= 12) score += 10;
            if (len >= 16) score += 10;

            if (hasRepeats(s)) score -= 10;
            if (hasSequence(s)) score -= 12;
            if (isCommon(s)) score -= 30;

            score = Math.max(0, Math.min(100, score));

            tips.push({ text: "Use 12+ characters", ok: len >= 12 });
            tips.push({ text: "Add uppercase letters", ok: cls.hasUpper });
            tips.push({ text: "Add lowercase letters", ok: cls.hasLower });
            tips.push({ text: "Add numbers", ok: cls.hasNum });
            tips.push({ text: "Add symbols", ok: cls.hasSym });
            tips.push({ text: "Avoid repeated characters (aaa)", ok: !hasRepeats(s) });
            tips.push({ text: "Avoid sequences (abcd, 1234)", ok: !hasSequence(s) });
            tips.push({ text: "Avoid common passwords", ok: !isCommon(s) });

            return { score, tips };
        }

        function colorForScore(score) {
            if (score >= 80) return "#22c55e";
            if (score >= 60) return "#84cc16";
            if (score >= 40) return "#f59e0b";
            return "#ef4444";
        }

        function update() {
            const v = String(psw.value || "");
            const { score, tips } = scorePassword(v);
            pswScore.textContent = score + " / 100";
            pswMeter.style.width = score + "%";
            pswMeter.style.background = colorForScore(score);

            pswTips.innerHTML = "";
            for (const t of tips) pswTips.appendChild(makeTip(t.text, t.ok));
        }

        psw.addEventListener("input", update);
        pswToggle.addEventListener("click", () => {
            const isPassword = psw.getAttribute("type") === "password";
            psw.setAttribute("type", isPassword ? "text" : "password");
            pswToggle.textContent = isPassword ? "Hide" : "Show";
        });

        update();
    </script>
@endsection

