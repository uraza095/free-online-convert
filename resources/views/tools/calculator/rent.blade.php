@extends('layouts.app', ['title' => ($tool['label'] ?? 'Rent Calculator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <div class="calcWrap">
        <div class="calcGrid">
            <div class="calcCard">
                <div class="calcDesc">Determine your affordable monthly rent based on your pre-tax income and existing debts.</div>

                <div class="calcInputs">
                    <div class="calcGroup" style="grid-column: span 2;">
                        <label class="calcLabel">Your pre-tax income</label>
                        <div class="calcRow">
                            <div class="calcCol" style="flex: 2;">
                                <div class="inputWithIcon">
                                    <span class="icon">$</span>
                                    <input type="number" id="input-income" class="calcInput withIcon" placeholder="e.g. 80,000" value="80000">
                                </div>
                            </div>
                            <div class="calcCol">
                                <select id="input-freq" class="calcInput">
                                    <option value="year" selected>per year</option>
                                    <option value="month">per month</option>
                                    <option value="week">per week</option>
                                    <option value="hour">per hour</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="calcGroup" id="hours-group" style="display:none;">
                        <label class="calcLabel">Hours worked per week</label>
                        <input type="number" id="input-hours" class="calcInput" value="40">
                    </div>

                    <div class="calcGroup" style="grid-column: span 2;">
                        <label class="calcLabel">Your monthly debt payback</label>
                        <div class="inputWithIcon">
                            <span class="icon">$</span>
                            <input type="number" id="input-debt" class="calcInput withIcon" placeholder="e.g. 500" value="0">
                        </div>
                        <small class="calcHelp">Include car loans, student loans, credit cards, etc.</small>
                    </div>

                    <div class="calcGroup" style="grid-column: span 2;">
                        <label class="calcLabel">Spending Rule</label>
                        <div class="calcTabs">
                            <button type="button" class="calcTab active" data-rule="30">30% Rule</button>
                            <button type="button" class="calcTab" data-rule="25">Conservative (25%)</button>
                            <button type="button" class="calcTab" data-rule="40">Aggressive (40%)</button>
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
                    <div class="calcResultTitle">Affordable Rent</div>
                    <div class="calcStatus" id="calcStatus">Ready</div>
                </div>

                <div class="calcMainResult">
                    <div class="resVal" id="resVal">---</div>
                    <div class="resUnit">Per Month</div>
                </div>

                <div class="calcBreakdown" id="calcBreakdown">
                    <div class="breakItem">
                        <span class="breakLabel">Gross Monthly Income</span>
                        <span class="breakVal" id="monthly-income">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Debt-to-Income Ratio</span>
                        <span class="breakVal" id="dti-ratio">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Remaining After Debt & Rent</span>
                        <span class="breakVal" id="remaining-amt">---</span>
                    </div>
                </div>

                <div class="calcFormulaBox">
                    <div class="formulaTitle">Recommended Strategy:</div>
                    <div class="formulaText" id="strategyText">Keep total housing costs + debt below 36% of gross income.</div>
                </div>

                <button type="button" class="calcShareBtn" id="btnShare">
                    <i class="fas fa-link"></i> Copy Tool Link
                </button>
            </div>
        </div>

        <div class="calcInfoSection">
            <h2 class="infoTitle">Rent Affordability Guidelines</h2>
            <div class="infoContent">
                <p>The standard recommendation for rent is the **30% rule**, which suggests that your housing costs should not exceed 30% of your gross monthly income.</p>
                <p>However, if you have significant debt (like student loans or a car payment), financial experts often suggest looking at the **36% rule**. This means your total debt payments plus your rent should not exceed 36% of your pre-tax income.</p>
                <ul>
                    <li><strong>Conservative:</strong> 25% of gross income. Leaves plenty for savings and debt.</li>
                    <li><strong>Standard:</strong> 30% of gross income. The most common baseline.</li>
                    <li><strong>Aggressive:</strong> 40% of gross income. Only recommended in high-cost-of-living areas if other expenses are low.</li>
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
        .calcHelp { display: block; margin-top: 8px; color: #94a3b8; font-size: 12px; }

        .calcRow { display: flex; gap: 12px; }
        .calcCol { flex: 1; }

        .inputWithIcon { position: relative; }
        .inputWithIcon .icon { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #64748b; font-weight: 600; }
        .inputWithIcon input.withIcon { padding-left: 35px; }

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

        .calcBtnRow { display: flex; gap: 12px; margin-top: 32px; grid-column: span 2; }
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
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 32px;
        }
        .formulaTitle { font-size: 13px; font-weight: 700; color: #6366f1; margin-bottom: 8px; }
        .formulaText { font-size: 14px; color: #e2e8f0; line-height: 1.5; }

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
        .infoContent p { margin-bottom: 16px; }
        .infoContent ul { margin-bottom: 16px; padding-left: 20px; }
        .infoContent li { margin-bottom: 8px; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let selectedRule = 30;

            const btnCalculate = document.getElementById('btnCalculate');
            const btnClear = document.getElementById('btnClear');
            const btnShare = document.getElementById('btnShare');

            const inputIncome = document.getElementById('input-income');
            const inputFreq = document.getElementById('input-freq');
            const inputDebt = document.getElementById('input-debt');
            const inputHours = document.getElementById('input-hours');
            const hoursGroup = document.getElementById('hours-group');

            const resVal = document.getElementById('resVal');
            const monthlyIncomeVal = document.getElementById('monthly-income');
            const dtiRatioVal = document.getElementById('dti-ratio');
            const remainingAmtVal = document.getElementById('remaining-amt');
            const calcStatus = document.getElementById('calcStatus');
            const strategyText = document.getElementById('strategyText');

            const tabs = document.querySelectorAll('.calcTab');

            function updateFreq() {
                hoursGroup.style.display = inputFreq.value === 'hour' ? 'block' : 'none';
                calculate();
            }

            function calculate() {
                let income = parseFloat(inputIncome.value) || 0;
                let debt = parseFloat(inputDebt.value) || 0;
                let hours = parseFloat(inputHours.value) || 40;

                let monthlyIncome = 0;
                if (inputFreq.value === 'year') monthlyIncome = income / 12;
                else if (inputFreq.value === 'month') monthlyIncome = income;
                else if (inputFreq.value === 'week') monthlyIncome = income * 4.333;
                else if (inputFreq.value === 'hour') monthlyIncome = (income * hours) * 4.333;

                if (monthlyIncome <= 0) {
                    resetResult();
                    return;
                }

                // Rule-based Rent
                let affordableRent = monthlyIncome * (selectedRule / 100);
                
                // Debt check (Total DTI should ideally be < 36%)
                let maxTotalDTI = monthlyIncome * 0.36;
                let rentWithDebtCap = Math.max(0, maxTotalDTI - debt);

                // If rent+debt exceeds 36%, warn or suggest lower
                let finalRent = Math.min(affordableRent, rentWithDebtCap);
                if (finalRent < affordableRent) {
                    strategyText.textContent = "Your debt levels are high. We've adjusted your suggested rent to keep total payments below 36% of income.";
                } else {
                    strategyText.textContent = `Using the ${selectedRule}% rule. Aim to spend no more than $${Math.round(affordableRent).toLocaleString()} on rent.`;
                }

                resVal.textContent = '$' + Math.round(finalRent).toLocaleString();
                monthlyIncomeVal.textContent = '$' + Math.round(monthlyIncome).toLocaleString();
                
                let dti = ((debt + finalRent) / monthlyIncome) * 100;
                dtiRatioVal.textContent = dti.toFixed(1) + '%';
                
                remainingAmtVal.textContent = '$' + Math.round(monthlyIncome - debt - finalRent).toLocaleString();
                
                calcStatus.textContent = 'Calculated';
            }

            function resetResult() {
                resVal.textContent = '---';
                monthlyIncomeVal.textContent = '---';
                dtiRatioVal.textContent = '---';
                remainingAmtVal.textContent = '---';
                calcStatus.textContent = 'Ready';
            }

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    selectedRule = parseInt(tab.dataset.rule);
                    tabs.forEach(t => t.classList.toggle('active', t === tab));
                    calculate();
                });
            });

            inputFreq.addEventListener('change', updateFreq);
            btnCalculate.addEventListener('click', calculate);
            btnClear.addEventListener('click', () => {
                inputIncome.value = '80000';
                inputFreq.value = 'year';
                inputDebt.value = '0';
                inputHours.value = '40';
                selectedRule = 30;
                tabs.forEach(t => t.classList.toggle('active', t.dataset.rule == '30'));
                updateFreq();
            });

            btnShare.addEventListener('click', () => {
                navigator.clipboard.writeText(window.location.href);
                const originalText = btnShare.innerHTML;
                btnShare.innerHTML = '<i class="fas fa-check"></i> Link Copied!';
                setTimeout(() => btnShare.innerHTML = originalText, 2000);
            });

            [inputIncome, inputDebt, inputHours].forEach(inp => {
                inp.addEventListener('input', calculate);
            });

            calculate();
        });
    </script>
@endsection
