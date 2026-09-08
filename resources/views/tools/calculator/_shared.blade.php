<style>
        .calcWrap {
            /* max-width: 760px; */
            margin: 0 auto;
        }

        .calcTitle {
            text-align: center;
            margin: 0;
            font-size: 34px;
            letter-spacing: -0.02em;
        }

        .calcSub {
            text-align: center;
            margin: 10px auto 0 auto;
            max-width: 720px;
            color: #475569;
            font-size: 14px;
            line-height: 1.5;
        }

        .calcCard {
            margin-top: 22px;
            /* background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 18px; */
        }

        .calcField {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
        }

        .calcField:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .calcGrid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .calcRow2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 640px) {
            .calcRow2 {
                grid-template-columns: 1fr;
            }
        }

        .calcBtn {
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
            margin-top: 8px;
        }

        .calcBtn[disabled] {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .calcError {
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            display: none;
        }

        .calcOut {
            margin-top: 16px;
            display: none;
            border: 1px solid #eef2f7;
            border-radius: 12px;
            padding: 12px;
            background: #ffffff;
        }

        .calcOutTitle {
            font-weight: 900;
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #0f172a;
        }

        .calcKvs {
            display: grid;
            gap: 8px;
        }

        .calcKv {
            display: flex;
            gap: 10px;
            align-items: baseline;
            justify-content: space-between;
        }

        .calcKey {
            color: #475569;
            font-size: 13px;
        }

        .calcVal {
            color: #0f172a;
            font-weight: 900;
        }
    </style>

<script>
    const nf = new Intl.NumberFormat(undefined, { maximumFractionDigits: 2 });
    const nfMoney = new Intl.NumberFormat(undefined, { style: "currency", currency: "USD", maximumFractionDigits: 2 });

    function show(el) {
        el.style.display = "block";
    }

    function hide(el) {
        el.style.display = "none";
    }

    function setError(el, message) {
        el.textContent = message || "";
        if (message) {
            show(el);
        } else {
            hide(el);
        }
    }

    function toNumber(value) {
        const n = Number(value);
        return Number.isFinite(n) ? n : NaN;
    }

    function safeLog10(x) {
        if (!(x > 0)) return NaN;
        return Math.log10 ? Math.log10(x) : Math.log(x) / Math.log(10);
    }
</script>
