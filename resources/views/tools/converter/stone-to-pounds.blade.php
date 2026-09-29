@extends('layouts.app', ['title' => ($tool['label'] ?? 'Stone to Pounds Converter') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <div class="convWrap">
        <div class="convGrid">
            <div class="convCard">
                <div class="convTabs">
                    <button type="button" class="convTab active" data-mode="stone-to-lb">Stone to Pounds</button>
                    <button type="button" class="convTab" data-mode="lb-to-stone">Pounds to Stone</button>
                </div>

                <div class="convInputs">
                    <!-- Mode: Stone to Lb -->
                    <div id="section-stone-to-lb" class="convGroup">
                        <label class="convLabel">Weight to convert</label>
                        <div class="convRow">
                            <div class="convCol">
                                <div class="inputWithUnit">
                                    <input type="number" id="input-st" class="convInput" placeholder="0">
                                    <span class="unitLabel">stone</span>
                                </div>
                            </div>
                            <div class="convCol">
                                <div class="inputWithUnit">
                                    <input type="number" id="input-st-lb" class="convInput" placeholder="0">
                                    <span class="unitLabel">lb</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mode: Lb to Stone -->
                    <div id="section-lb-to-stone" class="convGroup" style="display:none;">
                        <label class="convLabel">Weight in Pounds (lb)</label>
                        <div class="inputWithUnit">
                            <input type="number" id="input-total-lb" class="convInput" placeholder="0">
                            <span class="unitLabel">lb</span>
                        </div>
                    </div>

                    <div class="convGroup" style="margin-top: 24px;">
                        <label class="convLabel">Round (decimal places)</label>
                        <div class="convRoundBtns">
                            <button type="button" class="roundBtn" data-round="1">1</button>
                            <button type="button" class="roundBtn active" data-round="2">2</button>
                            <button type="button" class="roundBtn" data-round="3">3</button>
                            <button type="button" class="roundBtn" data-round="4">4</button>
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
                    <div class="convResultTitle">Converted Weight</div>
                    <div class="convStatus" id="convStatus">Ready</div>
                </div>

                <div class="convMainResult">
                    <div class="resVal" id="resVal">---</div>
                    <div class="resUnit" id="resUnit">lbs</div>
                </div>

                <div class="convBreakdown" id="convBreakdown">
                    <div class="breakItem">
                        <span class="breakLabel" id="label-break-1">Stone & Pounds</span>
                        <span class="breakVal" id="res-detail">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Metric Weight</span>
                        <span class="breakVal" id="res-kg">---</span>
                    </div>
                </div>

                <button type="button" class="convShareBtn" id="btnShare">
                    <i class="fas fa-link"></i> Copy Tool Link
                </button>
            </div>
        </div>

        <div class="convTableSection">
            <h2 class="tableTitle">Stone to Pounds Conversion Table</h2>
            <div class="tableResponsive">
                <table class="convTable">
                    <thead>
                        <tr>
                            <th>Stone (st)</th>
                            <th>Pounds (lb)</th>
                            <th>Kilograms (kg)</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        <tr><td>1 st</td><td>14 lb</td><td>6.35 kg</td></tr>
                        <tr><td>2 st</td><td>28 lb</td><td>12.70 kg</td></tr>
                        <tr><td>3 st</td><td>42 lb</td><td>19.05 kg</td></tr>
                        <tr><td>4 st</td><td>56 lb</td><td>25.40 kg</td></tr>
                        <tr><td>5 st</td><td>70 lb</td><td>31.75 kg</td></tr>
                        <tr><td>6 st</td><td>84 lb</td><td>38.10 kg</td></tr>
                        <tr><td>7 st</td><td>98 lb</td><td>44.45 kg</td></tr>
                        <tr><td>8 st</td><td>112 lb</td><td>50.80 kg</td></tr>
                        <tr><td>9 st</td><td>126 lb</td><td>57.15 kg</td></tr>
                        <tr><td>10 st</td><td>140 lb</td><td>63.50 kg</td></tr>
                        <tr><td>11 st</td><td>154 lb</td><td>69.85 kg</td></tr>
                        <tr><td>12 st</td><td>168 lb</td><td>76.20 kg</td></tr>
                        <tr><td>13 st</td><td>182 lb</td><td>82.55 kg</td></tr>
                        <tr><td>14 st</td><td>196 lb</td><td>88.90 kg</td></tr>
                        <tr><td>15 st</td><td>210 lb</td><td>95.25 kg</td></tr>
                        <tr><td>16 st</td><td>224 lb</td><td>101.60 kg</td></tr>
                        <tr><td>17 st</td><td>238 lb</td><td>107.95 kg</td></tr>
                        <tr><td>18 st</td><td>252 lb</td><td>114.30 kg</td></tr>
                        <tr><td>19 st</td><td>266 lb</td><td>120.65 kg</td></tr>
                        <tr><td>20 st</td><td>280 lb</td><td>127.01 kg</td></tr>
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

        .convTabs { display: flex; background: #f1f5f9; padding: 6px; border-radius: 16px; gap: 6px; margin-bottom: 32px; }
        .convTab {
            flex: 1; border: none; background: transparent; padding: 12px; font-size: 14px; font-weight: 700;
            color: #64748b; cursor: pointer; border-radius: 12px; transition: all 0.2s;
        }
        .convTab.active { background: #fff; color: #0f172a; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }

        .convGroup { margin-bottom: 24px; }
        .convLabel { display: block; font-weight: 700; color: #0f172a; margin-bottom: 12px; font-size: 14px; }
        .convInput {
            width: 100%; border: 2px solid #e2e8f0; border-radius: 14px; padding: 14px 18px;
            font-size: 16px; outline: none; background: #f8fafc; color: #0f172a; transition: all 0.2s;
        }
        .convInput:focus { border-color: #6366f1; background: #fff; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); }

        .inputWithUnit { position: relative; }
        .unitLabel { position: absolute; right: 18px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-weight: 700; font-size: 14px; }

        .convRow { display: flex; gap: 12px; }
        .convCol { flex: 1; }

        .convRoundBtns { display: flex; gap: 8px; }
        .roundBtn {
            flex: 1; height: 40px; border: 2px solid #e2e8f0; background: #fff; border-radius: 10px;
            font-weight: 700; color: #64748b; cursor: pointer; transition: all 0.2s;
        }
        .roundBtn.active { background: #6366f1; border-color: #6366f1; color: #fff; }

        .convBtnRow { display: flex; gap: 12px; margin-top: 32px; }
        .convBtnPrimary {
            flex: 2; height: 56px; background: #6366f1; color: #fff; border: none; border-radius: 14px;
            font-weight: 800; font-size: 16px; cursor: pointer; transition: all 0.2s;
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
        }
        .convBtnPrimary:hover { background: #4f46e5; transform: translateY(-1px); }
        .convBtnGhost {
            flex: 1; height: 56px; background: #fff; color: #64748b; border: 2px solid #e2e8f0;
            border-radius: 14px; font-weight: 700; cursor: pointer; transition: all 0.2s;
        }

        /* Result Card */
        .convResultCard {
            background: #0f172a; border-radius: 24px; padding: 32px; color: #fff;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .convResultTop { display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; }
        .convResultTitle { font-size: 18px; font-weight: 800; opacity: 0.8; }
        .convStatus { font-size: 12px; text-transform: uppercase; letter-spacing: 0.1em; color: #6366f1; font-weight: 800; }

        .convMainResult { margin-bottom: 40px; text-align: center; }
        .resVal { font-size: 64px; font-weight: 900; line-height: 1; margin-bottom: 8px; }
        .resUnit { font-size: 16px; font-weight: 700; color: #6366f1; text-transform: uppercase; letter-spacing: 0.1em; }

        .convBreakdown { display: flex; flex-direction: column; gap: 16px; margin-bottom: 32px; }
        .breakItem {
            display: flex; justify-content: space-between; align-items: center; padding: 16px;
            background: rgba(255, 255, 255, 0.05); border-radius: 16px; border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .breakLabel { font-size: 13px; font-weight: 600; color: #94a3b8; }
        .breakVal { font-size: 15px; font-weight: 800; color: #e2e8f0; }

        .convShareBtn {
            width: 100%; height: 52px; background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff; border-radius: 14px; font-size: 14px; font-weight: 700; cursor: pointer;
            transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 10px;
        }

        /* Table Section */
        .convTableSection { margin-top: 60px; }
        .tableTitle { font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 24px; }
        .tableResponsive { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; }
        .convTable { width: 100%; border-collapse: collapse; text-align: left; }
        .convTable th { background: #f8fafc; padding: 16px 24px; font-size: 14px; font-weight: 700; color: #475569; border-bottom: 1px solid #e2e8f0; }
        .convTable td { padding: 16px 24px; font-size: 15px; color: #1e293b; border-bottom: 1px solid #f1f5f9; }
        .convTable tr:last-child td { border-bottom: none; }
        .convTable tr:hover td { background: #f8fafc; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let activeMode = 'stone-to-lb';
            let rounding = 2;

            const btnConvert = document.getElementById('btnConvert');
            const btnClear = document.getElementById('btnClear');
            const btnShare = document.getElementById('btnShare');

            const sectionStToLb = document.getElementById('section-stone-to-lb');
            const sectionLbToSt = document.getElementById('section-lb-to-stone');

            const inputSt = document.getElementById('input-st');
            const inputStLb = document.getElementById('input-st-lb');
            const inputTotalLb = document.getElementById('input-total-lb');

            const resVal = document.getElementById('resVal');
            const resUnit = document.getElementById('resUnit');
            const resDetail = document.getElementById('res-detail');
            const resKg = document.getElementById('res-kg');
            const calcStatus = document.getElementById('calcStatus');

            const labelBreak1 = document.getElementById('label-break-1');

            const tabs = document.querySelectorAll('.convTab');
            const roundBtns = document.querySelectorAll('.roundBtn');

            function convert() {
                if (activeMode === 'stone-to-lb') {
                    let st = parseFloat(inputSt.value) || 0;
                    let lb = parseFloat(inputStLb.value) || 0;
                    if (!inputSt.value && !inputStLb.value) { resetResult(); return; }

                    let totalLb = (st * 14) + lb;
                    let kg = totalLb * 0.45359237;

                    resVal.textContent = totalLb.toFixed(rounding);
                    resUnit.textContent = 'lbs';
                    resDetail.textContent = `${st} st ${lb} lb`;
                    resKg.textContent = kg.toFixed(rounding) + ' kg';
                    
                    labelBreak1.textContent = 'Stone & Pounds';
                } else {
                    let totalLb = parseFloat(inputTotalLb.value);
                    if (isNaN(totalLb)) { resetResult(); return; }

                    let stPart = Math.floor(totalLb / 14);
                    let lbPart = totalLb % 14;
                    let kg = totalLb * 0.45359237;

                    resVal.textContent = `${stPart} st ${lbPart.toFixed(rounding)} lb`;
                    resUnit.textContent = 'Stone & Lbs';
                    resDetail.textContent = totalLb.toFixed(rounding) + ' lbs';
                    resKg.textContent = kg.toFixed(rounding) + ' kg';

                    labelBreak1.textContent = 'Total Pounds';
                }
                calcStatus.textContent = 'Converted';
            }

            function resetResult() {
                resVal.textContent = '---';
                resDetail.textContent = '---';
                resKg.textContent = '---';
                calcStatus.textContent = 'Ready';
            }

            function generateTable() {
                const tbody = document.getElementById('table-body');
                tbody.innerHTML = '';
                const stones = [1, 5, 8, 10, 11, 12, 13, 14, 15, 20];
                stones.forEach(st => {
                    let lb = st * 14;
                    let kg = lb * 0.45359237;
                    
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${st} st</td>
                        <td>${lb} lb</td>
                        <td>${kg.toFixed(2)} kg</td>
                    `;
                    tbody.appendChild(tr);
                });
            }

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    activeMode = tab.dataset.mode;
                    tabs.forEach(t => t.classList.toggle('active', t === tab));
                    sectionStToLb.style.display = activeMode === 'stone-to-lb' ? 'block' : 'none';
                    sectionLbToSt.style.display = activeMode === 'lb-to-stone' ? 'block' : 'none';
                    resetResult();
                    convert();
                });
            });

            roundBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    rounding = parseInt(btn.dataset.round);
                    roundBtns.forEach(b => b.classList.toggle('active', b === btn));
                    convert();
                });
            });

            btnConvert.addEventListener('click', convert);
            btnClear.addEventListener('click', () => {
                [inputSt, inputStLb, inputTotalLb].forEach(i => i.value = '');
                resetResult();
            });

            [inputSt, inputStLb, inputTotalLb].forEach(inp => inp.addEventListener('input', convert));

            generateTable();
        });
    </script>
@endsection
