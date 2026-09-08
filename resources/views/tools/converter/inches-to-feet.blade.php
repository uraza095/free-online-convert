@extends('layouts.app', ['title' => ($tool['label'] ?? 'Inches to Feet and Inches Converter') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <div class="convWrap">
        <div class="convGrid">
            <div class="convCard">
                <div class="convDesc">Convert total inches to feet and inches. Supports fractional inputs for precision (e.g., 64 1/2 inches).</div>

                <div class="convInputs">
                    <div class="convGroup">
                        <label class="convLabel">Inches to convert:</label>
                        <div class="convRow">
                            <div class="convCol" style="flex: 2;">
                                <input type="number" id="input-in" class="convInput" placeholder="Whole" step="1">
                            </div>
                            <div class="convCol">
                                <input type="number" id="input-in-num" class="convInput" placeholder="Num" step="1">
                            </div>
                            <div class="convSlash">/</div>
                            <div class="convCol">
                                <input type="number" id="input-in-den" class="convInput" placeholder="Den" step="1">
                            </div>
                        </div>
                        <small class="convHelp">Enter whole inches and optionally a fraction.</small>
                    </div>

                    <div class="convGroup">
                        <label class="convLabel">Round (decimal places):</label>
                        <div class="convRoundBtns">
                            <button type="button" class="roundBtn" data-round="1">1</button>
                            <button type="button" class="roundBtn" data-round="2">2</button>
                            <button type="button" class="roundBtn" data-round="3">3</button>
                            <button type="button" class="roundBtn active" data-round="4">4</button>
                            <button type="button" class="roundBtn" data-round="5">5</button>
                        </div>
                    </div>
                </div>

                <div class="convBtnRow">
                    <button type="button" class="convBtnPrimary" id="btnConvert">Convert Now</button>
                    <button type="button" class="convBtnGhost" id="btnClear">Clear</button>
                </div>
            </div>

            <div class="convResultCard">
                <div class="convResultTop">
                    <div class="convResultTitle">Result</div>
                    <div class="convStatus" id="convStatus">Ready</div>
                </div>

                <div class="convMainResult">
                    <div class="resVal" id="resVal">---</div>
                    <div class="resUnit" id="resUnit">---</div>
                </div>

                <div class="convFormulaBox">
                    <div class="formulaTitle">Formula:</div>
                    <div class="formulaText" id="formulaText">Feet = Inches / 12</div>
                </div>

                <div class="convDetails" id="convDetails">
                    <!-- Breakdown -->
                </div>

                <button type="button" class="convShareBtn" id="btnShare">
                    <i class="fas fa-link"></i> Copy Tool Link
                </button>
            </div>
        </div>

        <div class="convTableSection">
            <h2 class="tableTitle">Common Inches to Feet and Inches Conversions</h2>
            <div class="tableGrid">
                <table class="convTable">
                    <thead>
                        <tr>
                            <th>Inches</th>
                            <th>Feet + Inches</th>
                        </tr>
                    </thead>
                    <tbody id="table-in-ft">
                        <!-- Dynamic rows -->
                    </tbody>
                </table>
                <table class="convTable">
                    <thead>
                        <tr>
                            <th>Fractional Inches</th>
                            <th>Feet + Inches</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>6 in</td><td>0 ft 6 in</td></tr>
                        <tr><td>12 in</td><td>1 ft 0 in</td></tr>
                        <tr><td>18 in</td><td>1 ft 6 in</td></tr>
                        <tr><td>24 in</td><td>2 ft 0 in</td></tr>
                        <tr><td>30 in</td><td>2 ft 6 in</td></tr>
                        <tr><td>36 in</td><td>3 ft 0 in</td></tr>
                        <tr><td>42 in</td><td>3 ft 6 in</td></tr>
                        <tr><td>48 in</td><td>4 ft 0 in</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .convWrap { max-width: 1100px; margin: 20px auto; padding: 0 20px; font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        .convGrid { display: grid; grid-template-columns: 1fr 400px; gap: 30px; align-items: start; }
        @media (max-width: 992px) { .convGrid { grid-template-columns: 1fr; } }

        .convCard {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .convDesc { color: #64748b; font-size: 15px; margin-bottom: 28px; line-height: 1.6; }

        .convGroup { margin-bottom: 24px; }
        .convLabel { display: block; font-weight: 700; color: #0f172a; margin-bottom: 10px; font-size: 14px; }
        .convInput {
            width: 100%;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px 18px;
            font-size: 16px;
            outline: none;
            background: #f8fafc;
            color: #0f172a;
            transition: all 0.2s;
        }
        .convInput:focus { border-color: #6366f1; background: #fff; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); }
        .convHelp { display: block; margin-top: 8px; color: #94a3b8; font-size: 12px; }

        .convRow { display: flex; gap: 12px; align-items: center; }
        .convCol { flex: 1; }
        .convSlash { font-size: 20px; font-weight: 700; color: #64748b; }

        .convRoundBtns { display: flex; gap: 8px; }
        .roundBtn {
            flex: 1;
            aspect-ratio: 1;
            max-width: 50px;
            border: 2px solid #e2e8f0;
            background: #fff;
            border-radius: 10px;
            font-weight: 700;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s;
        }
        .roundBtn.active { background: #6366f1; border-color: #6366f1; color: #fff; }
        .roundBtn:hover:not(.active) { border-color: #cbd5e1; color: #0f172a; }

        .convBtnRow { display: flex; gap: 12px; margin-top: 32px; }
        .convBtnPrimary {
            flex: 2;
            height: 56px;
            background: #6366f1;
            color: #fff;
            border: none;
            border-radius: 14px;
            font-weight: 800;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
        }
        .convBtnPrimary:hover { background: #4f46e5; transform: translateY(-1px); }
        .convBtnGhost {
            flex: 1;
            height: 56px;
            background: #fff;
            color: #64748b;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }
        .convBtnGhost:hover { border-color: #cbd5e1; color: #0f172a; }

        /* Result Card */
        .convResultCard {
            background: #0f172a;
            border-radius: 24px;
            padding: 32px;
            color: #fff;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            display: flex;
            flex-direction: column;
            min-height: 400px;
        }
        .convResultTop { display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; }
        .convResultTitle { font-size: 20px; font-weight: 800; opacity: 0.9; }
        .convStatus { font-size: 12px; text-transform: uppercase; letter-spacing: 0.1em; color: #6366f1; font-weight: 800; }

        .convMainResult { margin-bottom: 32px; text-align: center; }
        .resVal { font-size: 52px; font-weight: 900; line-height: 1; margin-bottom: 8px; color: #fff; word-break: break-all; }
        .resUnit { font-size: 18px; font-weight: 700; color: #6366f1; }

        .convFormulaBox {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 24px;
        }
        .formulaTitle { font-size: 13px; font-weight: 700; color: #94a3b8; margin-bottom: 8px; }
        .formulaText { font-family: 'JetBrains Mono', monospace; font-size: 14px; color: #e2e8f0; }

        .convDetails { flex: 1; font-size: 14px; color: #94a3b8; line-height: 1.6; }

        .convShareBtn {
            height: 52px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .convShareBtn:hover { background: rgba(255, 255, 255, 0.15); }

        /* Table Section */
        .convTableSection { margin-top: 60px; }
        .tableTitle { font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 30px; letter-spacing: -0.02em; }
        .tableGrid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        @media (max-width: 768px) { .tableGrid { grid-template-columns: 1fr; } }

        .convTable { width: 100%; border-collapse: collapse; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
        .convTable th { background: #f8fafc; padding: 16px; text-align: left; font-size: 14px; font-weight: 800; color: #475569; border-bottom: 2px solid #f1f5f9; }
        .convTable td { padding: 14px 16px; font-size: 14px; color: #0f172a; border-bottom: 1px solid #f1f5f9; }
        .convTable tr:last-child td { border-bottom: none; }
        .convTable tr:hover td { background: #f1f5f9; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let rounding = 4;

            const roundBtns = document.querySelectorAll('.roundBtn');
            const btnConvert = document.getElementById('btnConvert');
            const btnClear = document.getElementById('btnClear');
            const btnShare = document.getElementById('btnShare');

            const inputIn = document.getElementById('input-in');
            const inputInNum = document.getElementById('input-in-num');
            const inputInDen = document.getElementById('input-in-den');

            const resVal = document.getElementById('resVal');
            const resUnit = document.getElementById('resUnit');
            const convStatus = document.getElementById('convStatus');
            const convDetails = document.getElementById('convDetails');

            const tableInFt = document.getElementById('table-in-ft');

            function convert() {
                const whole = parseFloat(inputIn.value) || 0;
                const num = parseFloat(inputInNum.value) || 0;
                const den = parseFloat(inputInDen.value) || 1;
                
                const totalInches = whole + (num / den);
                if (totalInches === 0 && !inputIn.value && !inputInNum.value) {
                    resetResult();
                    return;
                }

                const ft = Math.floor(totalInches / 12);
                const inchesRem = totalInches % 12;

                resVal.textContent = `${ft} ft ${inchesRem.toFixed(rounding)} in`;
                resUnit.textContent = `Total Feet: ${(totalInches / 12).toFixed(rounding)} ft`;
                convStatus.textContent = 'Converted';
                
                let fracStr = num > 0 ? ` ${num}/${den}` : '';
                convDetails.textContent = `${whole}${fracStr} inches is equivalent to ${ft} feet and ${inchesRem.toFixed(rounding)} inches.`;
            }

            function resetResult() {
                resVal.textContent = '---';
                resUnit.textContent = '---';
                convStatus.textContent = 'Ready';
                convDetails.textContent = '';
            }

            roundBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    rounding = parseInt(btn.dataset.round);
                    roundBtns.forEach(b => b.classList.toggle('active', b === btn));
                    convert();
                });
            });

            btnConvert.addEventListener('click', convert);

            btnClear.addEventListener('click', () => {
                [inputIn, inputInNum, inputInDen].forEach(i => i.value = '');
                resetResult();
            });

            btnShare.addEventListener('click', () => {
                navigator.clipboard.writeText(window.location.href);
                const originalText = btnShare.innerHTML;
                btnShare.innerHTML = '<i class="fas fa-link"></i> Link Copied!';
                setTimeout(() => btnShare.innerHTML = originalText, 2000);
            });

            [inputIn, inputInNum, inputInDen].forEach(inp => {
                inp.addEventListener('input', convert);
            });

            function initTables() {
                const inValues = [1, 6, 12, 18, 24, 36, 48, 60, 72, 84, 96, 100];
                tableInFt.innerHTML = inValues.map(v => {
                    const ft = Math.floor(v / 12);
                    const rem = v % 12;
                    return `
                        <tr>
                            <td>${v} in</td>
                            <td>${ft} ft ${rem} in</td>
                        </tr>
                    `;
                }).join('');
            }

            initTables();
        });
    </script>
@endsection
