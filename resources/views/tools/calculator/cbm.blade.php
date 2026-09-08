@extends('layouts.app', ['title' => ($tool['label'] ?? 'CBM Calculator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <div class="calcWrap">
        <div class="calcGrid">
            <div class="calcCard">
                <div class="calcDesc">Calculate the volume (CBM) of your cargo. Perfect for shipping and logistics.</div>

                <div class="calcInputs">
                    <div class="calcGroup" style="grid-column: span 2;">
                        <label class="calcLabel">Unit of measurement</label>
                        <div class="calcTabs">
                            <button type="button" class="calcTab active" data-unit="cm">cm</button>
                            <button type="button" class="calcTab" data-unit="in">in</button>
                            <button type="button" class="calcTab" data-unit="m">m</button>
                            <button type="button" class="calcTab" data-unit="ft">feet</button>
                        </div>
                    </div>

                    <div class="calcGroup">
                        <label class="calcLabel">Length</label>
                        <div class="inputWithUnit">
                            <input type="number" id="input-length" class="calcInput" placeholder="0" step="any">
                            <span class="unitLabel" id="label-l">cm</span>
                        </div>
                    </div>

                    <div class="calcGroup">
                        <label class="calcLabel">Width</label>
                        <div class="inputWithUnit">
                            <input type="number" id="input-width" class="calcInput" placeholder="0" step="any">
                            <span class="unitLabel" id="label-w">cm</span>
                        </div>
                    </div>

                    <div class="calcGroup">
                        <label class="calcLabel">Height</label>
                        <div class="inputWithUnit">
                            <input type="number" id="input-height" class="calcInput" placeholder="0" step="any">
                            <span class="unitLabel" id="label-h">cm</span>
                        </div>
                    </div>

                    <div class="calcGroup">
                        <label class="calcLabel">Quantity</label>
                        <input type="number" id="input-qty" class="calcInput" placeholder="1" value="1" min="1">
                    </div>

                    <div class="calcGroup" style="grid-column: span 2;">
                        <label class="calcLabel">Weight per unit (Gross) <span class="optional">(optional)</span></label>
                        <div class="calcRow">
                            <div class="calcCol" style="flex: 2;">
                                <input type="number" id="input-weight" class="calcInput" placeholder="0" step="any">
                            </div>
                            <div class="calcCol">
                                <div class="calcTabs mini">
                                    <button type="button" class="calcTab active" data-wunit="kg">kg</button>
                                    <button type="button" class="calcTab" data-wunit="lb">lb</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="calcBtnRow">
                    <button type="button" class="calcBtnPrimary" id="btnCalculate">Calculate Now</button>
                    <button type="button" class="calcBtnGhost" id="btnClear">Clear</button>
                </div>
            </div>

            <div class="calcResultCard">
                <div class="calcResultTop">
                    <div class="calcResultTitle">Total Volume</div>
                    <div class="calcStatus" id="calcStatus">Ready</div>
                </div>

                <div class="calcMainResult">
                    <div class="resVal" id="resVal">---</div>
                    <div class="resUnit">CBM (m³)</div>
                </div>

                <div class="calcBreakdown" id="calcBreakdown">
                    <div class="breakItem">
                        <span class="breakLabel">Total Cubic Feet</span>
                        <span class="breakVal" id="res-ft3">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Total Weight</span>
                        <span class="breakVal" id="res-weight">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Volumetric Weight</span>
                        <span class="breakVal" id="res-vweight">---</span>
                    </div>
                </div>

                <div class="calcFormulaBox">
                    <div class="formulaTitle">Info:</div>
                    <div class="formulaText">Volumetric weight is based on 1:6000 ratio (standard for air freight).</div>
                </div>

                <button type="button" class="calcShareBtn" id="btnShare">
                    <i class="fas fa-link"></i> Copy Tool Link
                </button>
            </div>
        </div>

        <div class="calcInfoSection">
            <h2 class="infoTitle">CBM Calculation Formula</h2>
            <div class="infoContent">
                <p>CBM stands for Cubic Meters. It is the unit of volume used for shipping and cargo. To calculate CBM:</p>
                <p><strong>CBM = (Length × Width × Height) × Quantity</strong></p>
                <p>If your measurements are in different units, they are first converted to meters before calculating the final volume. For example, to convert centimeters to meters, you divide by 100.</p>
                <p><strong>Volumetric Weight:</strong> Many carriers charge based on either the actual weight or the volumetric weight, whichever is higher. The standard formula for air freight is: (Length × Width × Height in cm) / 6000.</p>
            </div>
        </div>
    </div>

    <style>
        .calcWrap { max-width: 1100px; margin: 20px auto; padding: 0 20px; font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        .calcGrid { display: grid; grid-template-columns: 1fr 400px; gap: 30px; align-items: start; }
        @media (max-width: 992px) { .calcGrid { grid-template-columns: 1fr; } }

        .calcCard {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .calcDesc { color: #64748b; font-size: 15px; margin-bottom: 28px; line-height: 1.6; }

        .calcInputs { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

        .calcGroup { margin-bottom: 20px; }
        .calcLabel { display: block; font-weight: 700; color: #0f172a; margin-bottom: 10px; font-size: 14px; }
        .optional { font-weight: normal; color: #94a3b8; font-size: 12px; }

        .calcInput {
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
        .calcInput:focus { border-color: #6366f1; background: #fff; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); }

        .calcTabs {
            display: flex;
            background: #f1f5f9;
            padding: 6px;
            border-radius: 14px;
            gap: 4px;
        }
        .calcTab {
            flex: 1;
            border: none;
            background: transparent;
            padding: 10px;
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
            cursor: pointer;
            border-radius: 10px;
            transition: all 0.2s;
            white-space: nowrap;
        }
        .calcTab.active { background: #fff; color: #0f172a; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }

        .calcTabs.mini { border-radius: 10px; padding: 4px; }
        .calcTabs.mini .calcTab { padding: 8px; font-size: 12px; }

        .inputWithUnit { position: relative; }
        .unitLabel {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-weight: 700;
            font-size: 14px;
            pointer-events: none;
        }

        .calcRow { display: flex; gap: 12px; align-items: center; }
        .calcCol { flex: 1; }

        .calcBtnRow { display: flex; gap: 12px; margin-top: 20px; grid-column: span 2; }
        .calcBtnPrimary {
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
        .calcBtnPrimary:hover { background: #4f46e5; transform: translateY(-1px); }
        .calcBtnGhost {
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

        /* Result Card */
        .calcResultCard {
            background: #0f172a;
            border-radius: 24px;
            padding: 32px;
            color: #fff;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            display: flex;
            flex-direction: column;
        }
        .calcResultTop { display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; }
        .calcResultTitle { font-size: 20px; font-weight: 800; opacity: 0.9; }
        .calcStatus { font-size: 12px; text-transform: uppercase; letter-spacing: 0.1em; color: #6366f1; font-weight: 800; }

        .calcMainResult { margin-bottom: 40px; text-align: center; }
        .resVal { font-size: 64px; font-weight: 900; line-height: 1; margin-bottom: 8px; color: #fff; }
        .resUnit { font-size: 16px; font-weight: 700; color: #6366f1; text-transform: uppercase; letter-spacing: 0.05em; }

        .calcBreakdown { display: flex; flex-direction: column; gap: 16px; margin-bottom: 32px; }
        .breakItem {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .breakLabel { font-size: 14px; font-weight: 600; color: #94a3b8; }
        .breakVal { font-size: 16px; font-weight: 800; color: #e2e8f0; }

        .calcFormulaBox {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 32px;
        }
        .formulaTitle { font-size: 13px; font-weight: 700; color: #94a3b8; margin-bottom: 8px; }
        .formulaText { font-size: 13px; color: #e2e8f0; line-height: 1.5; }

        .calcShareBtn {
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

        /* Info Section */
        .calcInfoSection { margin-top: 60px; }
        .infoTitle { font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 24px; }
        .infoContent { color: #475569; line-height: 1.8; font-size: 16px; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let selectedUnit = 'cm';
            let weightUnit = 'kg';

            const btnCalculate = document.getElementById('btnCalculate');
            const btnClear = document.getElementById('btnClear');
            const btnShare = document.getElementById('btnShare');

            const inputL = document.getElementById('input-length');
            const inputW = document.getElementById('input-width');
            const inputH = document.getElementById('input-height');
            const inputQty = document.getElementById('input-qty');
            const inputWeight = document.getElementById('input-weight');

            const unitLabels = [document.getElementById('label-l'), document.getElementById('label-w'), document.getElementById('label-h')];

            const resVal = document.getElementById('resVal');
            const resFt3 = document.getElementById('res-ft3');
            const resWeight = document.getElementById('res-weight');
            const resVWeight = document.getElementById('res-vweight');
            const calcStatus = document.getElementById('calcStatus');

            const unitTabs = document.querySelectorAll('.calcTab[data-unit]');
            const weightTabs = document.querySelectorAll('.calcTab[data-wunit]');

            function calculate() {
                let l = parseFloat(inputL.value);
                let w = parseFloat(inputW.value);
                let h = parseFloat(inputH.value);
                let qty = parseFloat(inputQty.value) || 1;
                let weight = parseFloat(inputWeight.value) || 0;

                if (isNaN(l) || isNaN(w) || isNaN(h)) {
                    resetResult();
                    return;
                }

                // Convert all to meters
                let lm, wm, hm;
                if (selectedUnit === 'cm') { lm = l/100; wm = w/100; hm = h/100; }
                else if (selectedUnit === 'in') { lm = l*0.0254; wm = w*0.0254; hm = h*0.0254; }
                else if (selectedUnit === 'm') { lm = l; wm = w; hm = h; }
                else if (selectedUnit === 'ft') { lm = l*0.3048; wm = w*0.3048; hm = h*0.3048; }

                let cbm = lm * wm * hm * qty;
                let cubicFeet = cbm * 35.3147;

                // Volumetric Weight (cm / 6000 standard)
                let l_cm = lm * 100;
                let w_cm = wm * 100;
                let h_cm = hm * 100;
                let v_weight_kg = (l_cm * w_cm * h_cm * qty) / 6000;

                resVal.textContent = cbm.toFixed(4);
                resFt3.textContent = cubicFeet.toFixed(4) + ' ft³';
                
                if (weight > 0) {
                    resWeight.textContent = (weight * qty).toLocaleString() + ' ' + weightUnit;
                } else {
                    resWeight.textContent = '---';
                }

                if (weightUnit === 'kg') {
                    resVWeight.textContent = v_weight_kg.toFixed(2) + ' kg';
                } else {
                    resVWeight.textContent = (v_weight_kg * 2.20462).toFixed(2) + ' lb';
                }

                calcStatus.textContent = 'Calculated';
            }

            function resetResult() {
                resVal.textContent = '---';
                resFt3.textContent = '---';
                resWeight.textContent = '---';
                resVWeight.textContent = '---';
                calcStatus.textContent = 'Ready';
            }

            unitTabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    selectedUnit = tab.dataset.unit;
                    unitTabs.forEach(t => t.classList.toggle('active', t === tab));
                    unitLabels.forEach(l => l.textContent = selectedUnit);
                    calculate();
                });
            });

            weightTabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    weightUnit = tab.dataset.wunit;
                    weightTabs.forEach(t => t.classList.toggle('active', t === tab));
                    calculate();
                });
            });

            btnCalculate.addEventListener('click', calculate);
            btnClear.addEventListener('click', () => {
                [inputL, inputW, inputH, inputWeight].forEach(i => i.value = '');
                inputQty.value = '1';
                resetResult();
            });

            btnShare.addEventListener('click', () => {
                navigator.clipboard.writeText(window.location.href);
                const originalText = btnShare.innerHTML;
                btnShare.innerHTML = '<i class="fas fa-link"></i> Link Copied!';
                setTimeout(() => btnShare.innerHTML = originalText, 2000);
            });

            [inputL, inputW, inputH, inputQty, inputWeight].forEach(inp => {
                inp.addEventListener('input', calculate);
            });
        });
    </script>
@endsection
