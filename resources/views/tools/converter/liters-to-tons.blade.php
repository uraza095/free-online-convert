@extends('layouts.app', ['title' => ($tool['label'] ?? 'Liters to Tons Converter') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <div class="convWrap">
        <div class="convGrid">
            <div class="convCard">
                <div class="convTabs">
                    <button type="button" class="convTab active" data-cat="liquids">Liquids</button>
                    <button type="button" class="convTab" data-cat="materials">Materials</button>
                    <button type="button" class="convTab" data-cat="metals">Metals</button>
                </div>

                <div class="convInputs">
                    <div class="convGroup">
                        <label class="convLabel">Substance Preset</label>
                        <select id="input-preset" class="convInput">
                            <option value="1000">Water (Fresh)</option>
                            <option value="1025">Water (Sea)</option>
                            <option value="740">Gasoline (Petrol)</option>
                            <option value="850">Diesel</option>
                            <option value="920">Cooking Oil</option>
                            <option value="1030">Milk</option>
                            <option value="custom">Custom Density...</option>
                        </select>
                    </div>

                    <div id="custom-density-wrap" class="convGroup" style="display:none;">
                        <label class="convLabel">Density (kg/m³)</label>
                        <div class="inputWithUnit">
                            <input type="number" id="input-density" class="convInput" value="1000" step="any">
                            <span class="unitLabel">kg/m³</span>
                        </div>
                    </div>

                    <div class="convGroup">
                        <label class="convLabel">Convert from</label>
                        <div class="convTabs smallTabs">
                            <button type="button" class="smallTab {{ ($initialMode ?? 'l-to-t') === 'l-to-t' ? 'active' : '' }}" data-mode="l-to-t">Liters to Tons</button>
                            <button type="button" class="smallTab {{ ($initialMode ?? 'l-to-t') === 't-to-l' ? 'active' : '' }}" data-mode="t-to-l">Tons to Liters</button>
                        </div>
                    </div>

                    <div class="convGroup">
                        <label class="convLabel" id="label-input">{{ ($initialMode ?? 'l-to-t') === 'l-to-t' ? 'Volume (Liters)' : 'Weight (Tons)' }}</label>
                        <div class="inputWithUnit">
                            <input type="number" id="input-val" class="convInput" placeholder="0" step="any">
                            <span class="unitLabel" id="unit-input">{{ ($initialMode ?? 'l-to-t') === 'l-to-t' ? 'L' : 'tons' }}</span>
                        </div>
                    </div>

                    <div class="convGroup">
                        <label class="convLabel">Target Weight Unit</label>
                        <select id="input-unit" class="convInput">
                            <option value="metric">Metric Tons (t)</option>
                            <option value="us">US Short Tons (ton)</option>
                            <option value="uk">UK Long Tons (ton)</option>
                        </select>
                    </div>

                    <div class="convGroup" style="margin-top: 24px;">
                        <label class="convLabel">Round (decimal places)</label>
                        <div class="convRoundBtns">
                            <button type="button" class="roundBtn" data-round="1">1</button>
                            <button type="button" class="roundBtn" data-round="2">2</button>
                            <button type="button" class="roundBtn active" data-round="3">3</button>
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
                    <div class="convResultTitle">Result</div>
                    <div class="convStatus" id="convStatus">Ready</div>
                </div>

                <div class="convMainResult">
                    <div class="resVal" id="resVal">---</div>
                    <div class="resUnit" id="resUnit">metric tons</div>
                </div>

                <div class="convBreakdown" id="convBreakdown">
                    <div class="breakItem">
                        <span class="breakLabel">Total Kilograms</span>
                        <span class="breakVal" id="res-kg">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Total Pounds (lb)</span>
                        <span class="breakVal" id="res-lb">---</span>
                    </div>
                </div>

                <button type="button" class="convShareBtn" id="btnShare">
                    <i class="fas fa-link"></i> Copy Tool Link
                </button>
            </div>
        </div>

        <div class="convTableSection">
            <h2 class="tableTitle">Liters to Metric Tons Conversion (Water)</h2>
            <div class="tableResponsive">
                <table class="convTable">
                    <thead>
                        <tr>
                            <th>Liters (L)</th>
                            <th>Metric Tons (t)</th>
                            <th>US Short Tons (ton)</th>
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
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 24px; padding: 32px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .convTabs { display: flex; background: #f1f5f9; padding: 6px; border-radius: 16px; gap: 6px; margin-bottom: 32px; }
        .convTab {
            flex: 1; border: none; background: transparent; padding: 12px; font-size: 14px; font-weight: 700;
            color: #64748b; cursor: pointer; border-radius: 12px; transition: all 0.2s;
        }
        .convTab.active { background: #fff; color: #0f172a; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }

        .smallTabs { margin-bottom: 0; padding: 4px; border-radius: 12px; }
        .smallTab {
            flex: 1; border: none; background: transparent; padding: 8px; font-size: 12px; font-weight: 700;
            color: #64748b; cursor: pointer; border-radius: 10px; transition: all 0.2s;
        }
        .smallTab.active { background: #6366f1; color: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }

        .convGroup { margin-bottom: 24px; }
        .convLabel { display: block; font-weight: 700; color: #0f172a; margin-bottom: 12px; font-size: 14px; }

        .convInput {
            width: 100%; border: 2px solid #e2e8f0; border-radius: 14px; padding: 14px 18px;
            font-size: 16px; outline: none; background: #f8fafc; color: #0f172a; transition: all 0.2s;
        }
        .convInput:focus { border-color: #6366f1; background: #fff; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); }

        .inputWithUnit { position: relative; }
        .unitLabel { position: absolute; right: 18px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-weight: 700; font-size: 14px; }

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
        .convBtnGhost {
            flex: 1; height: 56px; background: #fff; color: #64748b; border: 2px solid #e2e8f0;
            border-radius: 14px; font-weight: 700; cursor: pointer; transition: all 0.2s;
        }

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

        .convTableSection { margin-top: 60px; }
        .tableTitle { font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 24px; }
        .tableResponsive { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; }
        .convTable { width: 100%; border-collapse: collapse; text-align: left; }
        .convTable th { background: #f8fafc; padding: 16px 24px; font-size: 14px; font-weight: 700; color: #475569; border-bottom: 1px solid #e2e8f0; }
        .convTable td { padding: 16px 24px; font-size: 15px; color: #1e293b; border-bottom: 1px solid #f1f5f9; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let activeCat = 'liquids';
            let activeMode = '{{ $initialMode ?? 'l-to-t' }}';
            let rounding = 3;

            const presets = {
                liquids: [
                    {n: 'Water (Fresh)', d: 1000}, {n: 'Water (Sea)', d: 1025}, 
                    {n: 'Gasoline', d: 740}, {n: 'Diesel', d: 850}, 
                    {n: 'Milk', d: 1030}, {n: 'Oil', d: 920}
                ],
                materials: [
                    {n: 'Concrete', d: 2400}, {n: 'Sand', d: 1600}, 
                    {n: 'Gravel', d: 1680}, {n: 'Soil', d: 1200}
                ],
                metals: [
                    {n: 'Steel', d: 7850}, {n: 'Aluminum', d: 2700}, 
                    {n: 'Copper', d: 8960}, {n: 'Iron', d: 7870}
                ]
            };

            const inputPreset = document.getElementById('input-preset');
            const inputDensity = document.getElementById('input-density');
            const customDensityWrap = document.getElementById('custom-density-wrap');
            const inputVal = document.getElementById('input-val');
            const inputUnit = document.getElementById('input-unit');
            const labelInput = document.getElementById('label-input');
            const unitInput = document.getElementById('unit-input');

            const resVal = document.getElementById('resVal');
            const resUnit = document.getElementById('resUnit');
            const resKg = document.getElementById('res-kg');
            const resLb = document.getElementById('res-lb');
            const calcStatus = document.getElementById('convStatus');

            function updatePresets() {
                inputPreset.innerHTML = '';
                presets[activeCat].forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.d;
                    opt.textContent = p.n;
                    inputPreset.appendChild(opt);
                });
                const optCustom = document.createElement('option');
                optCustom.value = 'custom';
                optCustom.textContent = 'Custom Density...';
                inputPreset.appendChild(optCustom);
                inputDensity.value = inputPreset.value;
                convert();
            }

            function convert() {
                let val = parseFloat(inputVal.value);
                let density = parseFloat(inputDensity.value);
                if (isNaN(val) || isNaN(density)) { resetResult(); return; }

                let totalKg = 0;
                let targetUnit = inputUnit.value;

                if (activeMode === 'l-to-t') {
                    // Liters to Kg: L * (kg/m3 / 1000)
                    totalKg = val * (density / 1000);
                    let result = 0;
                    if (targetUnit === 'metric') {
                        result = totalKg / 1000;
                        resUnit.textContent = 'metric tons';
                    } else if (targetUnit === 'us') {
                        result = totalKg / 907.185;
                        resUnit.textContent = 'US short tons';
                    } else {
                        result = totalKg / 1016.05;
                        resUnit.textContent = 'UK long tons';
                    }
                    resVal.textContent = result.toFixed(rounding);
                } else {
                    // Tons to Liters
                    let kg = 0;
                    if (targetUnit === 'metric') kg = val * 1000;
                    else if (targetUnit === 'us') kg = val * 907.185;
                    else kg = val * 1016.05;
                    
                    totalKg = kg;
                    let liters = kg / (density / 1000);
                    resVal.textContent = liters.toFixed(rounding);
                    resUnit.textContent = 'Liters';
                }

                resKg.textContent = totalKg.toFixed(rounding) + ' kg';
                resLb.textContent = (totalKg * 2.20462).toFixed(rounding) + ' lb';
                calcStatus.textContent = 'Converted';
            }

            function resetResult() {
                resVal.textContent = '---';
                resKg.textContent = '---';
                resLb.textContent = '---';
                calcStatus.textContent = 'Ready';
            }

            function generateTable() {
                const tbody = document.getElementById('table-body');
                tbody.innerHTML = '';
                const values = [100, 500, 1000, 2000, 5000, 10000];
                values.forEach(l => {
                    let mt = l / 1000;
                    let st = l / 907.185;
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${l} L</td>
                        <td>${mt.toFixed(3)} t</td>
                        <td>${st.toFixed(3)} ton</td>
                    `;
                    tbody.appendChild(tr);
                });
            }

            document.querySelectorAll('.convTab').forEach(tab => {
                tab.addEventListener('click', () => {
                    activeCat = tab.dataset.cat;
                    document.querySelectorAll('.convTab').forEach(t => t.classList.toggle('active', t === tab));
                    updatePresets();
                });
            });

            inputPreset.addEventListener('change', () => {
                if (inputPreset.value === 'custom') {
                    customDensityWrap.style.display = 'block';
                } else {
                    customDensityWrap.style.display = 'none';
                    inputDensity.value = inputPreset.value;
                    convert();
                }
            });

            document.querySelectorAll('.smallTab').forEach(tab => {
                tab.addEventListener('click', () => {
                    activeMode = tab.dataset.mode;
                    document.querySelectorAll('.smallTab').forEach(t => t.classList.toggle('active', t === tab));
                    labelInput.textContent = activeMode === 'l-to-t' ? 'Volume (Liters)' : 'Weight (Tons)';
                    unitInput.textContent = activeMode === 'l-to-t' ? 'L' : 'tons';
                    resetResult();
                    convert();
                });
            });

            document.querySelectorAll('.roundBtn').forEach(btn => {
                btn.addEventListener('click', () => {
                    rounding = parseInt(btn.dataset.round);
                    document.querySelectorAll('.roundBtn').forEach(b => b.classList.toggle('active', b === btn));
                    convert();
                });
            });

            inputDensity.addEventListener('input', convert);
            inputVal.addEventListener('input', convert);
            inputUnit.addEventListener('change', convert);

            document.getElementById('btnConvert').addEventListener('click', convert);
            document.getElementById('btnClear').addEventListener('click', () => {
                inputVal.value = '';
                resetResult();
            });

            generateTable();
            if (activeMode !== 'l-to-t') {
                convert();
            }
        });
    </script>
@endsection
