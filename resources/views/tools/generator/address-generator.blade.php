@extends('layouts.app', ['title' => ($tool['label'] ?? 'Address Generator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .genWrap {
            max-width: 880px;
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
            max-width: 720px;
            color: #475569;
            font-size: 14px;
            line-height: 1.6;
        }

        .genCard {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .genFieldWrap {
            display: grid;
            gap: 8px;
        }

        .genLabel {
            font-size: 12px;
            font-weight: 900;
            color: #64748b;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .genField {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
            height: 52px;
        }

        .genField:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .genGrid {
            display: grid;
            gap: 12px;
        }

        .genActionRow {
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 12px;
            margin-top: 12px;
            align-items: center;
        }

        @media (max-width: 680px) {
            .genActionRow {
                grid-template-columns: 1fr;
            }
        }

        .genBtn {
            border: 0;
            border-radius: 12px;
            padding: 14px 18px;
            background: #4f46e5;
            color: #ffffff;
            font-weight: 800;
            cursor: pointer;
            height: 52px;
            box-shadow: 0 14px 30px rgba(79, 70, 229, 0.18);
            font-size: 16px;
        }

        .ghostBtn {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            background: #ffffff;
            color: #0f172a;
            font-weight: 800;
            cursor: pointer;
            height: 52px;
            font-size: 15px;
            white-space: nowrap;
        }

        .genBtn:disabled,
        .ghostBtn:disabled {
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

        .resultCard {
            margin-top: 18px;
            border: 1px solid #eef2f7;
            border-radius: 16px;
            background: #f8fafc;
            padding: 16px;
        }

        .resultTitle {
            margin: 0 0 12px 0;
            font-size: 15px;
            font-weight: 900;
            color: #0f172a;
        }

        .resultGrid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 720px) {
            .resultGrid {
                grid-template-columns: 1fr;
            }
        }

        .resultBox {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #ffffff;
            padding: 14px;
        }

        .resultBoxWide {
            grid-column: 1 / -1;
        }

        .resultLabel {
            margin: 0 0 6px 0;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 0.06em;
            color: #64748b;
            text-transform: uppercase;
        }

        .resultValue {
            margin: 0;
            font-size: 15px;
            line-height: 1.6;
            color: #0f172a;
            font-weight: 800;
            word-break: break-word;
        }

        .resultPlaceholder {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            text-align: center;
            padding: 20px 8px;
            font-weight: 700;
        }

        .resultNote {
            margin-top: 12px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }
    </style>

    <div class="genWrap">
        <h1 class="genTitle">{{ $tool['label'] ?? 'Address Generator' }}</h1>
        <p class="genSub">
            Select a country and generate a fictional but realistic sample address with city, state, country, address, and zipcode.
        </p>

        <div class="genCard">
            <div class="genGrid">
                <div class="genFieldWrap">
                    <label class="genLabel" for="adCountry">Country</label>
                    <select id="adCountry" class="genField">
                        <option value="United States" selected>United States</option>
                        <option value="United Kingdom">United Kingdom</option>
                        <option value="Pakistan">Pakistan</option>
                        <option value="India">India</option>
                        <option value="Canada">Canada</option>
                        <option value="Australia">Australia</option>
                        <option value="Germany">Germany</option>
                        <option value="France">France</option>
                        <option value="United Arab Emirates">United Arab Emirates</option>
                        <option value="Saudi Arabia">Saudi Arabia</option>
                    </select>
                </div>
            </div>

            <div class="genActionRow">
                <button id="adGenerate" class="genBtn" type="button">Generate Address</button>
                <button id="adCopy" class="ghostBtn" type="button" disabled>Copy</button>
                <button id="adReset" class="ghostBtn" type="button">Reset</button>
            </div>

            <div id="adError" class="genError"></div>

            <div class="resultCard">
                <h2 class="resultTitle">Generated Address</h2>
                <div id="adPlaceholder" class="resultPlaceholder">
                    Choose a country and click Generate Address to create a sample address.
                </div>
                <div id="adResult" class="resultGrid" hidden>
                    <div class="resultBox resultBoxWide">
                        <p class="resultLabel">Address</p>
                        <p id="adAddress" class="resultValue"></p>
                    </div>
                    <div class="resultBox">
                        <p class="resultLabel">City</p>
                        <p id="adCity" class="resultValue"></p>
                    </div>
                    <div class="resultBox">
                        <p class="resultLabel">State</p>
                        <p id="adState" class="resultValue"></p>
                    </div>
                    <div class="resultBox">
                        <p class="resultLabel">Country</p>
                        <p id="adCountryResult" class="resultValue"></p>
                    </div>
                    <div class="resultBox">
                        <p class="resultLabel">Zipcode</p>
                        <p id="adZipcode" class="resultValue"></p>
                    </div>
                </div>
                <div class="resultNote">Generated addresses are for mockups, demos, and testing only.</div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";
            const adCountry = document.getElementById("adCountry");
            const adErr = document.getElementById("adError");
            const adGenerate = document.getElementById("adGenerate");
            const adCopy = document.getElementById("adCopy");
            const adReset = document.getElementById("adReset");
            const adPlaceholder = document.getElementById("adPlaceholder");
            const adResult = document.getElementById("adResult");
            const adAddress = document.getElementById("adAddress");
            const adCity = document.getElementById("adCity");
            const adState = document.getElementById("adState");
            const adCountryResult = document.getElementById("adCountryResult");
            const adZipcode = document.getElementById("adZipcode");

            let lastCopyText = "";

            function show(el) {
                el.style.display = "block";
            }

            function hide(el) {
                el.style.display = "none";
            }

            function setError(message) {
                adErr.textContent = message || "";
                message ? show(adErr) : hide(adErr);
            }

            function setLoading(isLoading) {
                adGenerate.disabled = isLoading;
                adReset.disabled = isLoading;
                adGenerate.textContent = isLoading ? "Generating..." : "Generate Address";
            }

            function renderAddress(data) {
                adAddress.textContent = data.address;
                adCity.textContent = data.city;
                adState.textContent = data.state;
                adCountryResult.textContent = data.country;
                adZipcode.textContent = data.zipcode;

                adPlaceholder.hidden = true;
                adResult.hidden = false;
                adCopy.disabled = false;

                lastCopyText = [
                    data.address,
                    data.city,
                    data.state,
                    data.country,
                    data.zipcode
                ].join(", ");
            }

            async function copyText(text) {
                const value = String(text || "");
                if (!value) {
                    return;
                }

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(value);
                    return;
                }

                const area = document.createElement("textarea");
                area.value = value;
                area.style.position = "fixed";
                area.style.left = "-9999px";
                document.body.appendChild(area);
                area.focus();
                area.select();
                document.execCommand("copy");
                document.body.removeChild(area);
            }

            async function generate() {
                setError("");
                setLoading(true);

                try {
                    const response = await fetch("/api/generator/random-address", {
                        method: "POST",
                        headers: {
                            "Accept": "application/json",
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": csrfToken
                        },
                        body: JSON.stringify({
                            country: adCountry.value
                        })
                    });

                    const payload = await response.json().catch(function () {
                        return {};
                    });

                    if (!response.ok || !payload.ok || !payload.address) {
                        setError(payload.message || "Could not generate address.");
                        return;
                    }

                    renderAddress(payload.address);
                } catch (error) {
                    setError("Could not generate address.");
                } finally {
                    setLoading(false);
                }
            }

            adGenerate.addEventListener("click", function () {
                void generate();
            });

            adCopy.addEventListener("click", async function () {
                if (!lastCopyText) {
                    return;
                }

                await copyText(lastCopyText);
                adCopy.textContent = "Copied";
                window.setTimeout(function () {
                    adCopy.textContent = "Copy";
                }, 1200);
            });

            adReset.addEventListener("click", function () {
                adCountry.value = "United States";
                adPlaceholder.hidden = false;
                adResult.hidden = true;
                adCopy.disabled = true;
                lastCopyText = "";
                setError("");
            });
        })();
    </script>
@endsection
