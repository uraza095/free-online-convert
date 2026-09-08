@extends('layouts.app', ['title' => ($tool['label'] ?? 'Feet to Meters Converter') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <div class="convWrap">
        <div class="convGrid">
            <div class="convCard">
                <div class="convTabs">
                    <button type="button" class="convTab {{ ($initialMode ?? 'ft-to-m') === 'ft-to-m' ? 'active' : '' }}" data-mode="ft-to-m">Feet to Meters</button>
                    <button type="button" class="convTab {{ ($initialMode ?? 'ft-to-m') === 'm-to-ft' ? 'active' : '' }}" data-mode="m-to-ft">Meters to Feet</button>
                </div>

                <div class="convInputs">
                    <!-- Mode: Feet to Meters -->
                    <div id="section-ft-to-m" class="convGroup" style="display: {{ ($initialMode ?? 'ft-to-m') === 'ft-to-m' ? 'block' : 'none' }};">
                        <label class="convLabel">Height / Length in Feet & Inches</label>
                        <div class="convRow">
                            <div class="convCol">
                                <div class="inputWithUnit">
                                    <input type="number" id="input-ft" class="convInput" placeholder="0">
                                    <span class="unitLabel">feet</span>
                                </div>
                            </div>
                            <div class="convCol">
                                <div class="inputWithUnit">
                                    <input type="number" id="input-in" class="convInput" placeholder="0">
                                    <span class="unitLabel">in</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mode: Meters to Feet -->
                    <div id="section-m-to-ft" class="convGroup" style="display: {{ ($initialMode ?? 'ft-to-m') === 'm-to-ft' ? 'block' : 'none' }};">
                        <label class="convLabel">Height / Length in Meters (m)</label>
                        <div class="inputWithUnit">
                            <input type="number" id="input-m" class="convInput" placeholder="0" step="any">
                            <span class="unitLabel">m</span>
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
                    <div class="convResultTitle">Converted Height</div>
                    <div class="convStatus" id="convStatus">Ready</div>
                </div>

                <div class="convMainResult">
                    <div class="resVal" id="resVal">---</div>
                    <div class="resUnit" id="resUnit">meters</div>
                </div>

                <div class="convBreakdown" id="convBreakdown">
                    <div class="breakItem">
                        <span class="breakLabel" id="label-break-1">Centimeters</span>
                        <span class="breakVal" id="res-detail">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel" id="label-break-2">Total Inches</span>
                        <span class="breakVal" id="res-total-in">---</span>
                    </div>
                </div>

                <button type="button" class="convShareBtn" id="btnShare">
                    <i class="fas fa-link"></i> Copy Tool Link
                </button>
            </div>
        </div>

        <div class="convTableSection">
            <h2 class="tableTitle">Feet to Meters Conversion Table</h2>
            <div class="tableResponsive">
                <table class="convTable">
                    <thead>
                        <tr>
                            <th>Feet & Inches (ft & in)</th>
                            <th>Meters (m)</th>
                            <th>Centimeters (cm)</th>
                        </tr>
                    </thead>
                    <tbody id="table-body">
                        <!-- Generated by JS -->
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
            let activeMode = '{{ $initialMode ?? 'ft-to-m' }}';
            let rounding = 2;

            const btnConvert = document.getElementById('btnConvert');
            const btnClear = document.getElementById('btnClear');
            const btnShare = document.getElementById('btnShare');

            const sectionFtToM = document.getElementById('section-ft-to-m');
            const sectionMToFt = document.getElementById('section-m-to-ft');

            const inputFt = document.getElementById('input-ft');
            const inputIn = document.getElementById('input-in');
            const inputM = document.getElementById('input-m');

            const resVal = document.getElementById('resVal');
            const resUnit = document.getElementById('resUnit');
            const resDetail = document.getElementById('res-detail');
            const resTotalIn = document.getElementById('res-total-in');
            const calcStatus = document.getElementById('calcStatus');

            const labelBreak1 = document.getElementById('label-break-1');
            const labelBreak2 = document.getElementById('label-break-2');

            const tabs = document.querySelectorAll('.convTab');
            const roundBtns = document.querySelectorAll('.roundBtn');

            function convert() {
                if (activeMode === 'ft-to-m') {
                    let ft = parseFloat(inputFt.value) || 0;
                    let inch = parseFloat(inputIn.value) || 0;
                    if (!inputFt.value && !inputIn.value) { resetResult(); return; }

                    let totalIn = (ft * 12) + inch;
                    let meters = totalIn * 0.0254;

                    resVal.textContent = meters.toFixed(rounding);
                    resUnit.textContent = 'meters';
                    resDetail.textContent = (meters * 100).toFixed(rounding) + ' cm';
                    resTotalIn.textContent = totalIn.toFixed(rounding) + ' in';
                    
                    labelBreak1.textContent = 'Centimeters';
                    labelBreak2.textContent = 'Total Inches';
                } else {
                    let m = parseFloat(inputM.value);
                    if (isNaN(m)) { resetResult(); return; }

                    let totalIn = m / 0.0254;
                    let ftPart = Math.floor(totalIn / 12);
                    let inPart = totalIn % 12;

                    resVal.textContent = `${ftPart} ft ${inPart.toFixed(rounding)} in`;
                    resUnit.textContent = 'Feet & Inches';
                    resDetail.textContent = (m * 100).toFixed(rounding) + ' cm';
                    resTotalIn.textContent = totalIn.toFixed(rounding) + ' in';

                    labelBreak1.textContent = 'Centimeters';
                    labelBreak2.textContent = 'Total Inches';
                }
                calcStatus.textContent = 'Converted';
            }

            function resetResult() {
                resVal.textContent = '---';
                resDetail.textContent = '---';
                resTotalIn.textContent = '---';
                calcStatus.textContent = 'Ready';
            }

            function generateTable() {
                const tbody = document.getElementById('table-body');
                tbody.innerHTML = '';
                const heights = [
                    {f:4, i:0}, {f:4, i:6}, {f:5, i:0}, {f:5, i:2}, {f:5, i:4}, 
                    {f:5, i:6}, {f:5, i:8}, {f:5, i:10}, {f:6, i:0}, {f:6, i:6}
                ];
                heights.forEach(h => {
                    let totalIn = (h.f * 12) + h.i;
                    let m = totalIn * 0.0254;
                    let cm = m * 100;
                    
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${h.f}ft ${h.i}in</td>
                        <td>${m.toFixed(3)} m</td>
                        <td>${cm.toFixed(1)} cm</td>
                    `;
                    tbody.appendChild(tr);
                });
            }

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    activeMode = tab.dataset.mode;
                    tabs.forEach(t => t.classList.toggle('active', t === tab));
                    sectionFtToM.style.display = activeMode === 'ft-to-m' ? 'block' : 'none';
                    sectionMToFt.style.display = activeMode === 'm-to-ft' ? 'block' : 'none';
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
                [inputFt, inputIn, inputM].forEach(i => i.value = '');
                resetResult();
            });

            [inputFt, inputIn, inputM].forEach(inp => inp.addEventListener('input', convert));

            generateTable();
            if (activeMode !== 'ft-to-m') {
                convert();
            }
        });
    </script>
@endsection
