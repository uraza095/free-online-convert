@extends('layouts.app', ['title' => ($tool['label'] ?? 'Cubic Feet Calculator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <div class="calcWrap">
        <div class="calcGrid">
            <div class="calcCard">
                <div class="calcDesc">Calculate the volume in cubic feet or other units. Support for various input units and dimensions.</div>

                <div class="calcInputs">
                    <div class="calcGroup" style="grid-column: span 2;">
                        <label class="calcLabel">Unit choice</label>
                        <div class="calcTabs">
                            <button type="button" class="calcTab active" data-unit="feet">feet</button>
                            <button type="button" class="calcTab" data-unit="sqft">sq ft</button>
                            <button type="button" class="calcTab" data-unit="in">in</button>
                            <button type="button" class="calcTab" data-unit="yd">yd</button>
                            <button type="button" class="calcTab" data-unit="m">m</button>
                            <button type="button" class="calcTab" data-unit="cm">cm</button>
                        </div>
                    </div>

                    <!-- Mode: Standard (Feet, In, Yd, M, Cm) -->
                    <div id="mode-standard" class="calcGroup" style="grid-column: span 2;">
                        <div class="inputRow">
                            <label class="calcLabel">Width</label>
                            <div class="calcRow" id="width-ft-in">
                                <div class="calcCol">
                                    <div class="inputWithUnit">
                                        <input type="number" id="input-w-ft" class="calcInput" placeholder="0">
                                        <span class="unitLabel" id="label-w-1">feet</span>
                                    </div>
                                </div>
                                <div class="calcCol" id="width-in-col">
                                    <div class="inputWithUnit">
                                        <input type="number" id="input-w-in" class="calcInput" placeholder="0">
                                        <span class="unitLabel">in</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="inputRow" style="margin-top: 20px;">
                            <label class="calcLabel">Length</label>
                            <div class="calcRow" id="length-ft-in">
                                <div class="calcCol">
                                    <div class="inputWithUnit">
                                        <input type="number" id="input-l-ft" class="calcInput" placeholder="0">
                                        <span class="unitLabel" id="label-l-1">feet</span>
                                    </div>
                                </div>
                                <div class="calcCol" id="length-in-col">
                                    <div class="inputWithUnit">
                                        <input type="number" id="input-l-in" class="calcInput" placeholder="0">
                                        <span class="unitLabel">in</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="inputRow" style="margin-top: 20px;">
                            <label class="calcLabel">Height</label>
                            <div class="calcRow" id="height-ft-in">
                                <div class="calcCol">
                                    <div class="inputWithUnit">
                                        <input type="number" id="input-h-ft" class="calcInput" placeholder="0">
                                        <span class="unitLabel" id="label-h-1">feet</span>
                                    </div>
                                </div>
                                <div class="calcCol" id="height-in-col">
                                    <div class="inputWithUnit">
                                        <input type="number" id="input-h-in" class="calcInput" placeholder="0">
                                        <span class="unitLabel">in</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mode: Sq Ft -->
                    <div id="mode-sqft" class="calcGroup" style="grid-column: span 2; display:none;">
                        <div class="inputRow">
                            <label class="calcLabel">Area (sq ft)</label>
                            <input type="number" id="input-area" class="calcInput" placeholder="e.g. 100">
                        </div>
                        <div class="inputRow" style="margin-top: 20px;">
                            <label class="calcLabel">Height / Depth</label>
                            <div class="calcRow">
                                <div class="calcCol">
                                    <div class="inputWithUnit">
                                        <input type="number" id="input-area-h-ft" class="calcInput" placeholder="0">
                                        <span class="unitLabel">feet</span>
                                    </div>
                                </div>
                                <div class="calcCol">
                                    <div class="inputWithUnit">
                                        <input type="number" id="input-area-h-in" class="calcInput" placeholder="0">
                                        <span class="unitLabel">in</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="calcGroup" style="grid-column: span 2;">
                        <label class="calcLabel">Round (decimal places)</label>
                        <div class="calcRoundBtns">
                            <button type="button" class="roundBtn" data-round="1">1</button>
                            <button type="button" class="roundBtn" data-round="2">2</button>
                            <button type="button" class="roundBtn" data-round="3">3</button>
                            <button type="button" class="roundBtn active" data-round="4">4</button>
                            <button type="button" class="roundBtn" data-round="5">5</button>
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
                    <div class="resUnit">Cubic Feet (ft³)</div>
                </div>

                <div class="calcBreakdown" id="calcBreakdown">
                    <div class="breakItem">
                        <span class="breakLabel">Cubic Yards</span>
                        <span class="breakVal" id="res-yd3">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Cubic Meters</span>
                        <span class="breakVal" id="res-m3">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Cubic Inches</span>
                        <span class="breakVal" id="res-in3">---</span>
                    </div>
                </div>

                <button type="button" class="calcShareBtn" id="btnShare">
                    <i class="fas fa-link"></i> Copy Tool Link
                </button>
            </div>
        </div>

        <div class="calcInfoSection">
            <h2 class="infoTitle">Cubic Feet Calculation</h2>
            <div class="infoContent">
                <p>Cubic feet is a unit of volume. To calculate the cubic footage of a space, you multiply the length, width, and height (or depth) together.</p>
                <p><strong>Standard Formula:</strong> Length (ft) × Width (ft) × Height (ft) = Cubic Feet (ft³)</p>
                <p>If you are measuring in inches, you can either convert each dimension to feet first (divide by 12) or multiply the dimensions in inches and divide the result by 1728 (the number of cubic inches in a cubic foot).</p>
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

        .calcGroup { margin-bottom: 24px; }
        .calcLabel { display: block; font-weight: 700; color: #0f172a; margin-bottom: 10px; font-size: 14px; }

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

        .calcRow { display: flex; gap: 12px; }
        .calcCol { flex: 1; }

        .calcRoundBtns { display: flex; gap: 8px; }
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

        .calcBtnRow { display: flex; gap: 12px; margin-top: 32px; }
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
            let selectedUnit = 'feet';
            let rounding = 4;

            const btnCalculate = document.getElementById('btnCalculate');
            const btnClear = document.getElementById('btnClear');
            const btnShare = document.getElementById('btnShare');

            const modeStandard = document.getElementById('mode-standard');
            const modeSqft = document.getElementById('mode-sqft');

            const widthInCol = document.getElementById('width-in-col');
            const lengthInCol = document.getElementById('length-in-col');
            const heightInCol = document.getElementById('height-in-col');

            const labelW1 = document.getElementById('label-w-1');
            const labelL1 = document.getElementById('label-l-1');
            const labelH1 = document.getElementById('label-h-1');

            const inputWFt = document.getElementById('input-w-ft');
            const inputWIn = document.getElementById('input-w-in');
            const inputLFt = document.getElementById('input-l-ft');
            const inputLIn = document.getElementById('input-l-in');
            const inputHFt = document.getElementById('input-h-ft');
            const inputHIn = document.getElementById('input-h-in');

            const inputArea = document.getElementById('input-area');
            const inputAreaHFt = document.getElementById('input-area-h-ft');
            const inputAreaHIn = document.getElementById('input-area-h-in');

            const resVal = document.getElementById('resVal');
            const resYd3 = document.getElementById('res-yd3');
            const resM3 = document.getElementById('res-m3');
            const resIn3 = document.getElementById('res-in3');
            const calcStatus = document.getElementById('calcStatus');

            const unitTabs = document.querySelectorAll('.calcTab');
            const roundBtns = document.querySelectorAll('.roundBtn');

            function updateUnit(unit) {
                selectedUnit = unit;
                unitTabs.forEach(t => t.classList.toggle('active', t.dataset.unit === unit));

                if (unit === 'sqft') {
                    modeStandard.style.display = 'none';
                    modeSqft.style.display = 'block';
                } else {
                    modeStandard.style.display = 'block';
                    modeSqft.style.display = 'none';
                    
                    // Show/hide inch columns and update labels
                    const showInches = unit === 'feet';
                    [widthInCol, lengthInCol, heightInCol].forEach(c => c.style.display = showInches ? 'block' : 'none');
                    [labelW1, labelL1, labelH1].forEach(l => l.textContent = unit);
                }
                calculate();
            }

            function calculate() {
                let cubicFeet = 0;

                if (selectedUnit === 'sqft') {
                    let area = parseFloat(inputArea.value) || 0;
                    let hFt = parseFloat(inputAreaHFt.value) || 0;
                    let hIn = parseFloat(inputAreaHIn.value) || 0;
                    if (!inputArea.value) { resetResult(); return; }
                    
                    let totalHFt = hFt + (hIn / 12);
                    cubicFeet = area * totalHFt;
                } else {
                    let wFt = parseFloat(inputWFt.value) || 0;
                    let wIn = parseFloat(inputWIn.value) || 0;
                    let lFt = parseFloat(inputLFt.value) || 0;
                    let lIn = parseFloat(inputLIn.value) || 0;
                    let hFt = parseFloat(inputHFt.value) || 0;
                    let hIn = parseFloat(inputHIn.value) || 0;

                    if (!inputWFt.value && !inputLFt.value && !inputHFt.value) {
                        resetResult();
                        return;
                    }

                    let w, l, h;
                    if (selectedUnit === 'feet') {
                        w = wFt + (wIn / 12);
                        l = lFt + (lIn / 12);
                        h = hFt + (hIn / 12);
                    } else if (selectedUnit === 'in') {
                        w = wFt / 12; l = lFt / 12; h = hFt / 12;
                    } else if (selectedUnit === 'yd') {
                        w = wFt * 3; l = lFt * 3; h = hFt * 3;
                    } else if (selectedUnit === 'm') {
                        w = wFt * 3.28084; l = lFt * 3.28084; h = hFt * 3.28084;
                    } else if (selectedUnit === 'cm') {
                        w = wFt * 0.0328084; l = lFt * 0.0328084; h = hFt * 0.0328084;
                    }

                    cubicFeet = w * l * h;
                }

                resVal.textContent = cubicFeet.toFixed(rounding);
                resYd3.textContent = (cubicFeet / 27).toFixed(rounding) + ' yd³';
                resM3.textContent = (cubicFeet / 35.3147).toFixed(rounding) + ' m³';
                resIn3.textContent = (cubicFeet * 1728).toFixed(rounding) + ' in³';
                calcStatus.textContent = 'Calculated';
            }

            function resetResult() {
                resVal.textContent = '---';
                resYd3.textContent = '---';
                resM3.textContent = '---';
                resIn3.textContent = '---';
                calcStatus.textContent = 'Ready';
            }

            unitTabs.forEach(tab => tab.addEventListener('click', () => updateUnit(tab.dataset.unit)));
            roundBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    rounding = parseInt(btn.dataset.round);
                    roundBtns.forEach(b => b.classList.toggle('active', b === btn));
                    calculate();
                });
            });

            btnCalculate.addEventListener('click', calculate);
            btnClear.addEventListener('click', () => {
                [inputWFt, inputWIn, inputLFt, inputLIn, inputHFt, inputHIn, inputArea, inputAreaHFt, inputAreaHIn].forEach(i => i.value = '');
                resetResult();
            });

            btnShare.addEventListener('click', () => {
                navigator.clipboard.writeText(window.location.href);
                const originalText = btnShare.innerHTML;
                btnShare.innerHTML = '<i class="fas fa-check"></i> Link Copied!';
                setTimeout(() => btnShare.innerHTML = originalText, 2000);
            });

            [inputWFt, inputWIn, inputLFt, inputLIn, inputHFt, inputHIn, inputArea, inputAreaHFt, inputAreaHIn].forEach(inp => {
                inp.addEventListener('input', calculate);
            });
        });
    </script>
@endsection
