@extends('layouts.app', ['title' => ($tool['label'] ?? 'Mulch Calculator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <div class="calcWrap">
        <div class="calcGrid">
            <div class="calcCard">
                <div class="calcDesc">Estimate the amount of mulch required for your garden. Calculate by area or dimensions.</div>

                <div class="calcInputs">
                    <div class="calcGroup" style="grid-column: span 2;">
                        <label class="calcLabel">Measurement choice</label>
                        <div class="calcTabs">
                            <button type="button" class="calcTab active" data-mode="area">Area measurements</button>
                            <button type="button" class="calcTab" data-mode="dims">Length and width dimensions</button>
                        </div>
                    </div>

                    <!-- Mode: Area -->
                    <div id="section-area" class="calcGroup" style="grid-column: span 2;">
                        <label class="calcLabel">Area measurements</label>
                        <div class="calcTabs mini" style="margin-bottom: 20px;">
                            <button type="button" class="calcTab active" data-aunit="sqft">Square feet</button>
                            <button type="button" class="calcTab" data-aunit="sqyd">Square yards</button>
                            <button type="button" class="calcTab" data-aunit="sqm">Square metres</button>
                        </div>
                        <div class="inputRow">
                            <input type="number" id="input-area" class="calcInput" placeholder="0">
                        </div>
                    </div>

                    <!-- Mode: Dimensions -->
                    <div id="section-dims" class="calcGroup" style="grid-column: span 2; display:none;">
                        <label class="calcLabel">Length and width units</label>
                        <div class="calcTabs mini" style="margin-bottom: 20px;">
                            <button type="button" class="calcTab active" data-lunit="ft">Feet</button>
                            <button type="button" class="calcTab" data-lunit="yd">Yards</button>
                            <button type="button" class="calcTab" data-lunit="m">Meters</button>
                        </div>
                        <div class="calcRow">
                            <div class="calcCol">
                                <label class="calcLabel">Length</label>
                                <input type="number" id="input-length" class="calcInput" placeholder="0">
                            </div>
                            <div class="calcCol">
                                <label class="calcLabel">Width</label>
                                <input type="number" id="input-width" class="calcInput" placeholder="0">
                            </div>
                        </div>
                    </div>

                    <div class="calcGroup" style="grid-column: span 2;">
                        <label class="calcLabel">Depth of mulch</label>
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
                        <label class="calcLabel">Bag size <span class="optional">(optional)</span></label>
                        <select id="input-bag-size" class="calcInput">
                            <option value="2">2 Cubic Feet</option>
                            <option value="3">3 Cubic Feet</option>
                            <option value="1.5">1.5 Cubic Feet</option>
                            <option value="0.75">0.75 Cubic Feet</option>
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
                                    <option value="bag">per bag</option>
                                    <option value="cuyd">per cubic yard</option>
                                    <option value="cuft">per cubic foot</option>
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
                    <div class="calcResultTitle">Amount Needed</div>
                    <div class="calcStatus" id="calcStatus">Ready</div>
                </div>

                <div class="calcMainResult">
                    <div class="resVal" id="resVal">---</div>
                    <div class="resUnit">Cubic Yards (Bulk)</div>
                </div>

                <div class="calcBreakdown" id="calcBreakdown">
                    <div class="breakItem">
                        <span class="breakLabel">Total Cubic Feet</span>
                        <span class="breakVal" id="res-ft3">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Bags Required</span>
                        <span class="breakVal" id="res-bags">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Estimated Cost</span>
                        <span class="breakVal" id="res-cost">---</span>
                    </div>
                </div>

                <div class="calcFormulaBox">
                    <div class="formulaTitle">Bag Estimate:</div>
                    <div class="formulaText" id="bag-info">Based on standard 2.0 cu ft bags.</div>
                </div>

                <button type="button" class="calcShareBtn" id="btnShare">
                    <i class="fas fa-link"></i> Copy Tool Link
                </button>
            </div>
        </div>

        <div class="calcInfoSection">
            <h2 class="infoTitle">Mulch Calculation Guide</h2>
            <div class="infoContent">
                <p>Mulch is typically sold in two ways: **Bulk** (by the cubic yard) or **Bags** (usually 2 or 3 cubic feet each).</p>
                <p><strong>Common Depths:</strong></p>
                <ul>
                    <li><strong>Annual beds:</strong> 2-3 inches</li>
                    <li><strong>Perennial beds:</strong> 3-4 inches</li>
                    <li><strong>Around trees:</strong> 2-4 inches (avoid "mulch volcanoes" touching the trunk)</li>
                </ul>
                <p><strong>The Math:</strong></p>
                <p>1 Cubic Yard = 27 Cubic Feet. If you are using 2.0 cu ft bags, you will need 13.5 bags to equal one cubic yard.</p>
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
            let activeMode = 'area';
            let areaUnit = 'sqft';
            let lengthUnit = 'ft';
            let depthUnit = 'in';

            const btnCalculate = document.getElementById('btnCalculate');
            const btnClear = document.getElementById('btnClear');
            const btnShare = document.getElementById('btnShare');

            const sectionArea = document.getElementById('section-area');
            const sectionDims = document.getElementById('section-dims');

            const inputArea = document.getElementById('input-area');
            const inputL = document.getElementById('input-length');
            const inputW = document.getElementById('input-width');
            const inputDepth = document.getElementById('input-depth');
            const inputBagSize = document.getElementById('input-bag-size');
            const inputPrice = document.getElementById('input-price');
            const inputPriceUnit = document.getElementById('input-price-unit');

            const resVal = document.getElementById('resVal');
            const resFt3 = document.getElementById('res-ft3');
            const resBags = document.getElementById('res-bags');
            const resCost = document.getElementById('res-cost');
            const calcStatus = document.getElementById('calcStatus');
            const bagInfo = document.getElementById('bag-info');

            function calculate() {
                let cubicFeet = 0;

                if (activeMode === 'area') {
                    let area = parseFloat(inputArea.value);
                    if (isNaN(area)) { resetResult(); return; }

                    let areaSqFt;
                    if (areaUnit === 'sqft') areaSqFt = area;
                    else if (areaUnit === 'sqyd') areaSqFt = area * 9;
                    else if (areaUnit === 'sqm') areaSqFt = area * 10.7639;

                    let d = parseFloat(inputDepth.value) || 0;
                    let dFt = (depthUnit === 'in') ? d / 12 : d / 30.48;
                    cubicFeet = areaSqFt * dFt;
                } else {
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
                }

                let cubicYards = cubicFeet / 27;
                let bagSize = parseFloat(inputBagSize.value);
                let bags = Math.ceil(cubicFeet / bagSize);

                resVal.textContent = cubicYards.toFixed(2);
                resFt3.textContent = cubicFeet.toFixed(2) + ' ft³';
                resBags.textContent = bags.toLocaleString();
                bagInfo.textContent = `Based on standard ${bagSize} cu ft bags.`;

                // Cost Calculation
                let price = parseFloat(inputPrice.value);
                if (price > 0) {
                    let totalCost;
                    if (inputPriceUnit.value === 'bag') totalCost = bags * price;
                    else if (inputPriceUnit.value === 'cuyd') totalCost = cubicYards * price;
                    else if (inputPriceUnit.value === 'cuft') totalCost = cubicFeet * price;
                    
                    resCost.textContent = '$' + totalCost.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                } else {
                    resCost.textContent = '---';
                }

                calcStatus.textContent = 'Calculated';
            }

            function resetResult() {
                resVal.textContent = '---';
                resFt3.textContent = '---';
                resBags.textContent = '---';
                resCost.textContent = '---';
                calcStatus.textContent = 'Ready';
            }

            document.querySelectorAll('.calcTab[data-mode]').forEach(tab => {
                tab.addEventListener('click', () => {
                    activeMode = tab.dataset.mode;
                    document.querySelectorAll('.calcTab[data-mode]').forEach(t => t.classList.toggle('active', t === tab));
                    sectionArea.style.display = activeMode === 'area' ? 'block' : 'none';
                    sectionDims.style.display = activeMode === 'dims' ? 'block' : 'none';
                    calculate();
                });
            });

            document.querySelectorAll('.calcTab[data-aunit]').forEach(tab => {
                tab.addEventListener('click', () => {
                    areaUnit = tab.dataset.aunit;
                    document.querySelectorAll('.calcTab[data-aunit]').forEach(t => t.classList.toggle('active', t === tab));
                    calculate();
                });
            });

            document.querySelectorAll('.calcTab[data-lunit]').forEach(tab => {
                tab.addEventListener('click', () => {
                    lengthUnit = tab.dataset.lunit;
                    document.querySelectorAll('.calcTab[data-lunit]').forEach(t => t.classList.toggle('active', t === tab));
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
                [inputArea, inputL, inputW, inputPrice].forEach(i => i.value = '');
                inputDepth.value = '3';
                resetResult();
            });

            btnShare.addEventListener('click', () => {
                navigator.clipboard.writeText(window.location.href);
                const originalText = btnShare.innerHTML;
                btnShare.innerHTML = '<i class="fas fa-link"></i> Link Copied!';
                setTimeout(() => btnShare.innerHTML = originalText, 2000);
            });

            [inputArea, inputL, inputW, inputDepth, inputBagSize, inputPrice, inputPriceUnit].forEach(inp => {
                inp.addEventListener('input', calculate);
            });
        });
    </script>
@endsection
