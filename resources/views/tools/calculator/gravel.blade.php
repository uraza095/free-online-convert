@extends('layouts.app', ['title' => ($tool['label'] ?? 'Gravel Calculator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <div class="calcWrap">
        <div class="calcGrid">
            <div class="calcCard">
                <div class="calcDesc">Estimate the amount of gravel required for your project. Calculate by dimensions or area.</div>

                <div class="calcInputs">
                    <div class="calcGroup" style="grid-column: span 2;">
                        <label class="calcLabel">Unit choice</label>
                        <div class="calcTabs">
                            <button type="button" class="calcTab active" data-unit="ft">ft</button>
                            <button type="button" class="calcTab" data-unit="yd">yd</button>
                            <button type="button" class="calcTab" data-unit="m">m</button>
                            <button type="button" class="calcTab" data-unit="ft2">ft²</button>
                            <button type="button" class="calcTab" data-unit="yd3">yd³</button>
                        </div>
                    </div>

                    <!-- Dimensions Mode -->
                    <div id="section-dims" class="calcGroup" style="grid-column: span 2;">
                        <div class="inputRow">
                            <label class="calcLabel">Width</label>
                            <div class="calcRow">
                                <div class="calcCol">
                                    <div class="inputWithUnit">
                                        <input type="number" id="input-w-ft" class="calcInput" placeholder="0">
                                        <span class="unitLabel" id="label-w">ft</span>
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
                            <div class="calcRow">
                                <div class="calcCol">
                                    <div class="inputWithUnit">
                                        <input type="number" id="input-l-ft" class="calcInput" placeholder="0">
                                        <span class="unitLabel" id="label-l">ft</span>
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
                    </div>

                    <!-- Area Mode -->
                    <div id="section-area" class="calcGroup" style="grid-column: span 2; display:none;">
                        <label class="calcLabel" id="label-area">Area (sq ft)</label>
                        <input type="number" id="input-area" class="calcInput" placeholder="e.g. 100">
                    </div>

                    <div class="calcGroup" style="grid-column: span 2;">
                        <label class="calcLabel">Depth of gravel</label>
                        <div class="calcRow">
                            <div class="calcCol" style="flex: 2;">
                                <input type="number" id="input-depth" class="calcInput" placeholder="3" value="3">
                            </div>
                            <div class="calcCol">
                                <div class="calcTabs mini">
                                    <button type="button" class="calcTab active" data-dunit="in">inches</button>
                                    <button type="button" class="calcTab" data-dunit="cm">cm</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="calcDivider" style="grid-column: span 2; border-top: 1px solid #e2e8f0; margin: 10px 0 20px;"></div>

                    <div class="calcGroup">
                        <label class="calcLabel">Material</label>
                        <select id="input-material" class="calcInput">
                            <option value="1.35">Gravel (1/4" - 2")</option>
                            <option value="1.4">Crushed Stone</option>
                            <option value="1.3">River Rock</option>
                            <option value="1.25">Pea Gravel</option>
                            <option value="1.5">Quarry Run</option>
                            <option value="1.45">Crushed Concrete</option>
                        </select>
                    </div>

                    <div class="calcGroup">
                        <label class="calcLabel">Price <span class="optional">(optional)</span></label>
                        <div class="calcRow">
                            <div class="calcCol">
                                <div class="inputWithIcon">
                                    <span class="icon">$</span>
                                    <input type="number" id="input-price" class="calcInput withIcon" placeholder="0">
                                </div>
                            </div>
                            <div class="calcCol">
                                <select id="input-price-unit" class="calcInput">
                                    <option value="ton">per US ton</option>
                                    <option value="cuyd">per cubic yard</option>
                                </select>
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
                    <div class="calcResultTitle">Weight Required</div>
                    <div class="calcStatus" id="calcStatus">Ready</div>
                </div>

                <div class="calcMainResult">
                    <div class="resVal" id="resVal">---</div>
                    <div class="resUnit">US Tons</div>
                </div>

                <div class="calcBreakdown" id="calcBreakdown">
                    <div class="breakItem">
                        <span class="breakLabel">Total Cubic Yards</span>
                        <span class="breakVal" id="res-yd3">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Total Cubic Feet</span>
                        <span class="breakVal" id="res-ft3">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Estimated Cost</span>
                        <span class="breakVal" id="res-cost">---</span>
                    </div>
                </div>

                <div class="calcFormulaBox">
                    <div class="formulaTitle">Note:</div>
                    <div class="formulaText">Gravel is typically sold by the ton. Densities vary by material type.</div>
                </div>

                <button type="button" class="calcShareBtn" id="btnShare">
                    <i class="fas fa-link"></i> Copy Tool Link
                </button>
            </div>
        </div>

        <div class="calcInfoSection">
            <h2 class="infoTitle">How to Calculate Gravel</h2>
            <div class="infoContent">
                <p>Gravel is often used for driveways, paths, and drainage. It is usually sold by weight (tons) or volume (cubic yards).</p>
                <p><strong>Steps to calculate:</strong></p>
                <ol>
                    <li>Calculate the area of your project (Length × Width).</li>
                    <li>Determine the required depth (usually 2-4 inches for driveways).</li>
                    <li>Calculate the volume in Cubic Yards.</li>
                    <li>Multiply the volume by the material's density to get the **Total Tons**.</li>
                </ol>
                <p>Standard gravel has a density of roughly **1.35 tons per cubic yard**. This means one cubic yard of gravel weighs about 2,700 pounds.</p>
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

        .inputWithIcon { position: relative; }
        .inputWithIcon .icon { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #64748b; font-weight: 600; }
        .inputWithIcon input.withIcon { padding-left: 35px; }

        .calcRow { display: flex; gap: 12px; }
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
            let selectedUnit = 'ft';
            let depthUnit = 'in';

            const btnCalculate = document.getElementById('btnCalculate');
            const btnClear = document.getElementById('btnClear');
            const btnShare = document.getElementById('btnShare');

            const sectionDims = document.getElementById('section-dims');
            const sectionArea = document.getElementById('section-area');

            const widthInCol = document.getElementById('width-in-col');
            const lengthInCol = document.getElementById('length-in-col');

            const inputWFt = document.getElementById('input-w-ft');
            const inputWIn = document.getElementById('input-w-in');
            const inputLFt = document.getElementById('input-l-ft');
            const inputLIn = document.getElementById('input-l-in');
            const inputArea = document.getElementById('input-area');
            const inputDepth = document.getElementById('input-depth');
            const inputMaterial = document.getElementById('input-material');
            const inputPrice = document.getElementById('input-price');
            const inputPriceUnit = document.getElementById('input-price-unit');

            const labelW = document.getElementById('label-w');
            const labelL = document.getElementById('label-l');
            const labelArea = document.getElementById('label-area');

            const resVal = document.getElementById('resVal');
            const resYd3 = document.getElementById('res-yd3');
            const resFt3 = document.getElementById('res-ft3');
            const resCost = document.getElementById('res-cost');
            const calcStatus = document.getElementById('calcStatus');

            function updateUnit(unit) {
                selectedUnit = unit;
                document.querySelectorAll('.calcTab[data-unit]').forEach(t => t.classList.toggle('active', t.dataset.unit === unit));

                if (unit === 'ft' || unit === 'yd' || unit === 'm') {
                    sectionDims.style.display = 'block';
                    sectionArea.style.display = 'none';
                    labelW.textContent = unit;
                    labelL.textContent = unit;
                    
                    const isFeet = unit === 'ft';
                    widthInCol.style.display = isFeet ? 'block' : 'none';
                    lengthInCol.style.display = isFeet ? 'block' : 'none';
                } else if (unit === 'ft2') {
                    sectionDims.style.display = 'none';
                    sectionArea.style.display = 'block';
                    labelArea.textContent = 'Area (sq ft)';
                } else if (unit === 'yd3') {
                    sectionDims.style.display = 'none';
                    sectionArea.style.display = 'block';
                    labelArea.textContent = 'Volume (cu yd)';
                }
                calculate();
            }

            function calculate() {
                let cubicFeet = 0;

                if (selectedUnit === 'ft' || selectedUnit === 'yd' || selectedUnit === 'm') {
                    let wFt = parseFloat(inputWFt.value) || 0;
                    let wIn = parseFloat(inputWIn.value) || 0;
                    let lFt = parseFloat(inputLFt.value) || 0;
                    let lIn = parseFloat(inputLIn.value) || 0;

                    if (!inputWFt.value && !inputLFt.value) { resetResult(); return; }

                    let w, l;
                    if (selectedUnit === 'ft') {
                        w = wFt + (wIn / 12);
                        l = lFt + (lIn / 12);
                    } else if (selectedUnit === 'yd') {
                        w = wFt * 3; l = lFt * 3;
                    } else if (selectedUnit === 'm') {
                        w = wFt * 3.28084; l = lFt * 3.28084;
                    }

                    let d = parseFloat(inputDepth.value) || 0;
                    let dFt = (depthUnit === 'in') ? d / 12 : d / 30.48;
                    cubicFeet = w * l * dFt;
                } else if (selectedUnit === 'ft2') {
                    let area = parseFloat(inputArea.value) || 0;
                    if (!inputArea.value) { resetResult(); return; }
                    let d = parseFloat(inputDepth.value) || 0;
                    let dFt = (depthUnit === 'in') ? d / 12 : d / 30.48;
                    cubicFeet = area * dFt;
                } else if (selectedUnit === 'yd3') {
                    let volYd = parseFloat(inputArea.value) || 0;
                    if (!inputArea.value) { resetResult(); return; }
                    cubicFeet = volYd * 27;
                }

                let cubicYards = cubicFeet / 27;
                let density = parseFloat(inputMaterial.value);
                let tons = cubicYards * density;

                resVal.textContent = tons.toFixed(2);
                resYd3.textContent = cubicYards.toFixed(2) + ' yd³';
                resFt3.textContent = cubicFeet.toFixed(2) + ' ft³';

                // Cost Calculation
                let price = parseFloat(inputPrice.value);
                if (price > 0) {
                    let totalCost;
                    if (inputPriceUnit.value === 'ton') totalCost = tons * price;
                    else if (inputPriceUnit.value === 'cuyd') totalCost = cubicYards * price;
                    
                    resCost.textContent = '$' + totalCost.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                } else {
                    resCost.textContent = '---';
                }

                calcStatus.textContent = 'Calculated';
            }

            function resetResult() {
                resVal.textContent = '---';
                resYd3.textContent = '---';
                resFt3.textContent = '---';
                resCost.textContent = '---';
                calcStatus.textContent = 'Ready';
            }

            document.querySelectorAll('.calcTab[data-unit]').forEach(tab => tab.addEventListener('click', () => updateUnit(tab.dataset.unit)));
            document.querySelectorAll('.calcTab[data-dunit]').forEach(tab => {
                tab.addEventListener('click', () => {
                    depthUnit = tab.dataset.dunit;
                    document.querySelectorAll('.calcTab[data-dunit]').forEach(t => t.classList.toggle('active', t === tab));
                    calculate();
                });
            });

            btnCalculate.addEventListener('click', calculate);
            btnClear.addEventListener('click', () => {
                [inputWFt, inputWIn, inputLFt, inputLIn, inputArea, inputPrice].forEach(i => i.value = '');
                inputDepth.value = '3';
                resetResult();
            });

            btnShare.addEventListener('click', () => {
                navigator.clipboard.writeText(window.location.href);
                const originalText = btnShare.innerHTML;
                btnShare.innerHTML = '<i class="fas fa-link"></i> Link Copied!';
                setTimeout(() => btnShare.innerHTML = originalText, 2000);
            });

            [inputWFt, inputWIn, inputLFt, inputLIn, inputArea, inputDepth, inputMaterial, inputPrice, inputPriceUnit].forEach(inp => {
                inp.addEventListener('input', calculate);
            });
        });
    </script>
@endsection
