@extends('layouts.app', ['title' => ($tool['label'] ?? 'Cubic Yards Calculator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <div class="calcWrap">
        <div class="calcGrid">
            <div class="calcCard">
                <div class="calcDesc">Calculate the total cubic yards for your landscaping or construction project. Estimate material weight and cost.</div>

                <div class="calcInputs">
                    <div class="calcGroup" style="grid-column: span 2;">
                        <label class="calcLabel">Measurement choice</label>
                        <div class="calcTabs">
                            <button type="button" class="calcTab active" data-mode="dims">Length and width dimensions</button>
                            <button type="button" class="calcTab" data-mode="area">Area measurements</button>
                        </div>
                    </div>

                    <!-- Mode: Dimensions -->
                    <div id="section-dims" class="calcGroup" style="grid-column: span 2;">
                        <label class="calcLabel">Length and width units</label>
                        <div class="calcTabs mini" style="margin-bottom: 20px;">
                            <button type="button" class="calcTab active" data-lunit="ft">Feet</button>
                            <button type="button" class="calcTab" data-lunit="yd">Yards</button>
                            <button type="button" class="calcTab" data-lunit="m">Meters</button>
                        </div>

                        <div class="calcRow">
                            <div class="calcCol">
                                <label class="calcLabel">Length</label>
                                <div class="inputWithUnit">
                                    <input type="number" id="input-length" class="calcInput" placeholder="0">
                                    <span class="unitLabel" id="label-l">ft</span>
                                </div>
                            </div>
                            <div class="calcCol">
                                <label class="calcLabel">Width</label>
                                <div class="inputWithUnit">
                                    <input type="number" id="input-width" class="calcInput" placeholder="0">
                                    <span class="unitLabel" id="label-w">ft</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mode: Area -->
                    <div id="section-area" class="calcGroup" style="grid-column: span 2; display:none;">
                        <label class="calcLabel">Area</label>
                        <div class="calcRow">
                            <div class="calcCol" style="flex: 2;">
                                <input type="number" id="input-area" class="calcInput" placeholder="e.g. 100">
                            </div>
                            <div class="calcCol">
                                <select id="input-area-unit" class="calcInput">
                                    <option value="sqft">sq ft</option>
                                    <option value="sqyd">sq yd</option>
                                    <option value="sqm">sq m</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="calcGroup" style="grid-column: span 2;">
                        <label class="calcLabel">Depth / Thickness</label>
                        <div class="calcRow">
                            <div class="calcCol" style="flex: 2;">
                                <input type="number" id="input-depth" class="calcInput" placeholder="2" value="2">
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
                        <label class="calcLabel">Material type <span class="optional">(optional)</span></label>
                        <select id="input-material" class="calcInput">
                            <option value="0">Select material...</option>
                            <option value="2000">Soil (dry)</option>
                            <option value="2800">Soil (wet)</option>
                            <option value="2700">Gravel / Sand</option>
                            <option value="4000">Concrete</option>
                            <option value="800">Mulch</option>
                            <option value="2500">Asphalt</option>
                        </select>
                    </div>

                    <div class="calcGroup">
                        <label class="calcLabel">Price per unit <span class="optional">(optional)</span></label>
                        <div class="calcRow">
                            <div class="calcCol">
                                <div class="inputWithIcon">
                                    <span class="icon">$</span>
                                    <input type="number" id="input-price" class="calcInput withIcon" placeholder="0">
                                </div>
                            </div>
                            <div class="calcCol">
                                <select id="input-price-unit" class="calcInput">
                                    <option value="cuyd">cu yd</option>
                                    <option value="ton">ton</option>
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
                    <div class="calcResultTitle">Total Volume</div>
                    <div class="calcStatus" id="calcStatus">Ready</div>
                </div>

                <div class="calcMainResult">
                    <div class="resVal" id="resVal">---</div>
                    <div class="resUnit">Cubic Yards (yd³)</div>
                </div>

                <div class="calcBreakdown" id="calcBreakdown">
                    <div class="breakItem">
                        <span class="breakLabel">Total Cubic Feet</span>
                        <span class="breakVal" id="res-ft3">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Estimated Weight</span>
                        <span class="breakVal" id="res-weight">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Estimated Cost</span>
                        <span class="breakVal" id="res-cost">---</span>
                    </div>
                </div>

                <div class="calcNote" id="calcNote" style="display:none;">
                    * Weight estimates are based on average density and may vary.
                </div>

                <button type="button" class="calcShareBtn" id="btnShare">
                    <i class="fas fa-link"></i> Copy Tool Link
                </button>
            </div>
        </div>

        <div class="calcInfoSection">
            <h2 class="infoTitle">How to Calculate Cubic Yards</h2>
            <div class="infoContent">
                <p>Cubic yards are a common measurement for materials like mulch, soil, and gravel. One cubic yard is a cube that is 3 feet long, 3 feet wide, and 3 feet deep (27 cubic feet).</p>
                <p><strong>The Formula:</strong></p>
                <ol>
                    <li>Calculate the area in square feet (Length × Width).</li>
                    <li>Convert the depth from inches to feet (Depth ÷ 12).</li>
                    <li>Multiply Area (sq ft) × Depth (ft) to get Cubic Feet.</li>
                    <li>Divide the Cubic Feet by 27 to get **Cubic Yards**.</li>
                </ol>
                <p><strong>Example:</strong> A garden bed 10ft long, 5ft wide, and 3 inches deep.</p>
                <ul>
                    <li>Area = 10 × 5 = 50 sq ft</li>
                    <li>Depth = 3 ÷ 12 = 0.25 ft</li>
                    <li>Cubic Feet = 50 × 0.25 = 12.5 ft³</li>
                    <li>Cubic Yards = 12.5 ÷ 27 = **0.46 yd³**</li>
                </ul>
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

        .calcGroup { margin-bottom: 24px; }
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

        .calcNote { font-size: 12px; color: #64748b; font-style: italic; margin-bottom: 24px; }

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
            let activeMode = 'dims';
            let lengthUnit = 'ft';
            let depthUnit = 'in';

            const btnCalculate = document.getElementById('btnCalculate');
            const btnClear = document.getElementById('btnClear');
            const btnShare = document.getElementById('btnShare');

            const sectionDims = document.getElementById('section-dims');
            const sectionArea = document.getElementById('section-area');

            const inputL = document.getElementById('input-length');
            const inputW = document.getElementById('input-width');
            const inputArea = document.getElementById('input-area');
            const inputAreaUnit = document.getElementById('input-area-unit');
            const inputDepth = document.getElementById('input-depth');
            const inputMaterial = document.getElementById('input-material');
            const inputPrice = document.getElementById('input-price');
            const inputPriceUnit = document.getElementById('input-price-unit');

            const labelL = document.getElementById('label-l');
            const labelW = document.getElementById('label-w');

            const resVal = document.getElementById('resVal');
            const resFt3 = document.getElementById('res-ft3');
            const resWeight = document.getElementById('res-weight');
            const resCost = document.getElementById('res-cost');
            const calcStatus = document.getElementById('calcStatus');
            const calcNote = document.getElementById('calcNote');

            function calculate() {
                let cubicFeet = 0;

                if (activeMode === 'dims') {
                    let l = parseFloat(inputL.value);
                    let w = parseFloat(inputW.value);
                    if (isNaN(l) || isNaN(w)) { resetResult(); return; }

                    let areaSqFt;
                    if (lengthUnit === 'ft') areaSqFt = l * w;
                    else if (lengthUnit === 'yd') areaSqFt = (l * 3) * (w * 3);
                    else if (lengthUnit === 'm') areaSqFt = (l * 3.28084) * (w * 3.28084);

                    let d = parseFloat(inputDepth.value) || 0;
                    let dFt = (depthUnit === 'in') ? d / 12 : d / 30.48;
                    cubicFeet = areaSqFt * dFt;
                } else {
                    let area = parseFloat(inputArea.value);
                    if (isNaN(area)) { resetResult(); return; }

                    let areaSqFt;
                    if (inputAreaUnit.value === 'sqft') areaSqFt = area;
                    else if (inputAreaUnit.value === 'sqyd') areaSqFt = area * 9;
                    else if (inputAreaUnit.value === 'sqm') areaSqFt = area * 10.7639;

                    let d = parseFloat(inputDepth.value) || 0;
                    let dFt = (depthUnit === 'in') ? d / 12 : d / 30.48;
                    cubicFeet = areaSqFt * dFt;
                }

                let cubicYards = cubicFeet / 27;

                resVal.textContent = cubicYards.toFixed(2);
                resFt3.textContent = cubicFeet.toFixed(2) + ' ft³';

                // Weight Calculation
                let density = parseFloat(inputMaterial.value);
                if (density > 0) {
                    let totalLb = cubicYards * density;
                    if (totalLb >= 2000) {
                        resWeight.textContent = (totalLb / 2000).toFixed(2) + ' tons';
                    } else {
                        resWeight.textContent = Math.round(totalLb).toLocaleString() + ' lbs';
                    }
                    calcNote.style.display = 'block';
                } else {
                    resWeight.textContent = '---';
                    calcNote.style.display = 'none';
                }

                // Cost Calculation
                let price = parseFloat(inputPrice.value);
                if (price > 0) {
                    let totalCost;
                    if (inputPriceUnit.value === 'cuyd') {
                        totalCost = cubicYards * price;
                    } else {
                        // Per ton (requires material selected)
                        if (density > 0) {
                            totalCost = (cubicYards * density / 2000) * price;
                        } else {
                            totalCost = 0;
                        }
                    }
                    resCost.textContent = '$' + totalCost.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                } else {
                    resCost.textContent = '---';
                }

                calcStatus.textContent = 'Calculated';
            }

            function resetResult() {
                resVal.textContent = '---';
                resFt3.textContent = '---';
                resWeight.textContent = '---';
                resCost.textContent = '---';
                calcStatus.textContent = 'Ready';
                calcNote.style.display = 'none';
            }

            document.querySelectorAll('.calcTab[data-mode]').forEach(tab => {
                tab.addEventListener('click', () => {
                    activeMode = tab.dataset.mode;
                    document.querySelectorAll('.calcTab[data-mode]').forEach(t => t.classList.toggle('active', t === tab));
                    sectionDims.style.display = activeMode === 'dims' ? 'block' : 'none';
                    sectionArea.style.display = activeMode === 'area' ? 'block' : 'none';
                    calculate();
                });
            });

            document.querySelectorAll('.calcTab[data-lunit]').forEach(tab => {
                tab.addEventListener('click', () => {
                    lengthUnit = tab.dataset.lunit;
                    document.querySelectorAll('.calcTab[data-lunit]').forEach(t => t.classList.toggle('active', t === tab));
                    labelL.textContent = lengthUnit;
                    labelW.textContent = lengthUnit;
                    calculate();
                });
            });

            document.querySelectorAll('.calcTab[data-dunit]').forEach(tab => {
                tab.addEventListener('click', () => {
                    depthUnit = tab.dataset.dunit;
                    document.querySelectorAll('.calcTab[data-dunit]').forEach(t => t.classList.toggle('active', t === tab));
                    calculate();
                });
            });

            btnCalculate.addEventListener('click', calculate);
            btnClear.addEventListener('click', () => {
                [inputL, inputW, inputArea, inputPrice].forEach(i => i.value = '');
                inputDepth.value = '2';
                inputMaterial.selectedIndex = 0;
                resetResult();
            });

            btnShare.addEventListener('click', () => {
                navigator.clipboard.writeText(window.location.href);
                const originalText = btnShare.innerHTML;
                btnShare.innerHTML = '<i class="fas fa-link"></i> Link Copied!';
                setTimeout(() => btnShare.innerHTML = originalText, 2000);
            });

            [inputL, inputW, inputArea, inputDepth, inputMaterial, inputPrice, inputPriceUnit, inputAreaUnit].forEach(inp => {
                inp.addEventListener('input', calculate);
            });
        });
    </script>
@endsection
