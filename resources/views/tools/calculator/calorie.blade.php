@extends('layouts.app', ['title' => ($tool['label'] ?? 'Calorie Calculator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <div class="calcWrap">
        <div class="calcGrid">
            <div class="calcCard">
                <div class="calcDesc">Estimate your daily calorie needs based on your physical characteristics and activity level. Uses the Mifflin-St Jeor Equation.</div>

                <div class="calcInputs">
                    <div class="calcGroup">
                        <label class="calcLabel">Age (15 - 80)</label>
                        <input type="number" id="input-age" class="calcInput" placeholder="e.g. 25" min="15" max="80" value="25">
                    </div>

                    <div class="calcGroup">
                        <label class="calcLabel">Gender</label>
                        <div class="calcRadioGroup">
                            <label class="radioLabel">
                                <input type="radio" name="gender" value="male" checked>
                                <span class="radioCustom"></span>
                                Male
                            </label>
                            <label class="radioLabel">
                                <input type="radio" name="gender" value="female">
                                <span class="radioCustom"></span>
                                Female
                            </label>
                        </div>
                    </div>

                    <div class="calcGroup">
                        <label class="calcLabel">Height (cm)</label>
                        <input type="number" id="input-height" class="calcInput" placeholder="e.g. 180" value="180">
                    </div>

                    <div class="calcGroup">
                        <label class="calcLabel">Weight (kg)</label>
                        <input type="number" id="input-weight" class="calcInput" placeholder="e.g. 70" value="70">
                    </div>

                    <div class="calcGroup">
                        <label class="calcLabel">Activity Level</label>
                        <select id="input-activity" class="calcInput">
                            <option value="1.2">Basal Metabolic Rate (BMR)</option>
                            <option value="1.2">Sedentary: little or no exercise</option>
                            <option value="1.375">Light: exercise 1-3 times/week</option>
                            <option value="1.465">Moderate: exercise 4-5 times/week</option>
                            <option value="1.55">Active: daily exercise or intense exercise 3-4 times/week</option>
                            <option value="1.725">Very Active: intense exercise 6-7 times/week</option>
                            <option value="1.9">Extra Active: very intense exercise daily, or physical job</option>
                        </select>
                    </div>
                </div>

                <div class="calcBtnRow">
                    <button type="button" class="calcBtnPrimary" id="btnCalculate">Calculate Now</button>
                    <button type="button" class="calcBtnGhost" id="btnClear">Clear</button>
                </div>
            </div>

            <div class="calcResultCard">
                <div class="calcResultTop">
                    <div class="calcResultTitle">Result</div>
                    <div class="calcStatus" id="calcStatus">Ready</div>
                </div>

                <div class="calcMainResult">
                    <div class="resVal" id="resVal">---</div>
                    <div class="resUnit">Calories/day</div>
                </div>

                <div class="calcBreakdown" id="calcBreakdown">
                    <div class="breakItem">
                        <span class="breakLabel">Maintain Weight</span>
                        <span class="breakVal" id="maintain-cal">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Mild Weight Loss (0.25kg/week)</span>
                        <span class="breakVal" id="mild-loss-cal">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Weight Loss (0.5kg/week)</span>
                        <span class="breakVal" id="loss-cal">---</span>
                    </div>
                    <div class="breakItem">
                        <span class="breakLabel">Extreme Weight Loss (1kg/week)</span>
                        <span class="breakVal" id="extreme-loss-cal">---</span>
                    </div>
                </div>

                <div class="calcNote">
                    Note: For healthy weight loss, it is generally recommended to lose no more than 0.5-1 kg per week.
                </div>

                <button type="button" class="calcShareBtn" id="btnShare">
                    <i class="fas fa-link"></i> Copy Tool Link
                </button>
            </div>
        </div>

        <div class="calcInfoSection">
            <h2 class="infoTitle">How the Calorie Calculator Works</h2>
            <div class="infoContent">
                <p>This calculator uses the **Mifflin-St Jeor Equation**, which is considered one of the most accurate formulas for estimating Basal Metabolic Rate (BMR).</p>
                <ul>
                    <li><strong>BMR (Male):</strong> 10 × weight (kg) + 6.25 × height (cm) - 5 × age (y) + 5</li>
                    <li><strong>BMR (Female):</strong> 10 × weight (kg) + 6.25 × height (cm) - 5 × age (y) - 161</li>
                </ul>
                <p>Your Total Daily Energy Expenditure (TDEE) is then calculated by multiplying your BMR by your Activity Factor.</p>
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
        @media (max-width: 600px) { .calcInputs { grid-template-columns: 1fr; } }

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

        .calcRadioGroup { display: flex; gap: 20px; padding: 14px 0; }
        .radioLabel { display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 16px; font-weight: 600; color: #475569; }
        .radioLabel input { display: none; }
        .radioCustom {
            width: 20px;
            height: 20px;
            border: 2px solid #e2e8f0;
            border-radius: 50%;
            position: relative;
            transition: all 0.2s;
        }
        .radioLabel input:checked + .radioCustom { border-color: #6366f1; }
        .radioLabel input:checked + .radioCustom::after {
            content: '';
            position: absolute;
            width: 10px;
            height: 10px;
            background: #6366f1;
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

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

        .calcNote { font-size: 13px; color: #64748b; line-height: 1.5; margin-bottom: 32px; }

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
            const btnCalculate = document.getElementById('btnCalculate');
            const btnClear = document.getElementById('btnClear');
            const btnShare = document.getElementById('btnShare');

            const inputAge = document.getElementById('input-age');
            const inputHeight = document.getElementById('input-height');
            const inputWeight = document.getElementById('input-weight');
            const inputActivity = document.getElementById('input-activity');

            const resVal = document.getElementById('resVal');
            const maintainCal = document.getElementById('maintain-cal');
            const mildLossCal = document.getElementById('mild-loss-cal');
            const lossCal = document.getElementById('loss-cal');
            const extremeLossCal = document.getElementById('extreme-loss-cal');
            const calcStatus = document.getElementById('calcStatus');

            function calculate() {
                const age = parseFloat(inputAge.value);
                const height = parseFloat(inputHeight.value);
                const weight = parseFloat(inputWeight.value);
                const activity = parseFloat(inputActivity.value);
                const gender = document.querySelector('input[name="gender"]:checked').value;

                if (isNaN(age) || isNaN(height) || isNaN(weight)) {
                    resetResult();
                    return;
                }

                // Mifflin-St Jeor Equation
                let bmr;
                if (gender === 'male') {
                    bmr = (10 * weight) + (6.25 * height) - (5 * age) + 5;
                } else {
                    bmr = (10 * weight) + (6.25 * height) - (5 * age) - 161;
                }

                const tdee = Math.round(bmr * activity);

                resVal.textContent = tdee.toLocaleString();
                maintainCal.textContent = tdee.toLocaleString() + ' cal';
                mildLossCal.textContent = Math.round(tdee - 250).toLocaleString() + ' cal';
                lossCal.textContent = Math.round(tdee - 500).toLocaleString() + ' cal';
                extremeLossCal.textContent = Math.round(tdee - 1000).toLocaleString() + ' cal';

                calcStatus.textContent = 'Calculated';
            }

            function resetResult() {
                resVal.textContent = '---';
                maintainCal.textContent = '---';
                mildLossCal.textContent = '---';
                lossCal.textContent = '---';
                extremeLossCal.textContent = '---';
                calcStatus.textContent = 'Ready';
            }

            btnCalculate.addEventListener('click', calculate);
            btnClear.addEventListener('click', () => {
                inputAge.value = '25';
                inputHeight.value = '180';
                inputWeight.value = '70';
                inputActivity.selectedIndex = 3;
                resetResult();
            });

            btnShare.addEventListener('click', () => {
                navigator.clipboard.writeText(window.location.href);
                const originalText = btnShare.innerHTML;
                btnShare.innerHTML = '<i class="fas fa-check"></i> Link Copied!';
                setTimeout(() => btnShare.innerHTML = originalText, 2000);
            });

            [inputAge, inputHeight, inputWeight, inputActivity].forEach(inp => {
                inp.addEventListener('input', calculate);
            });

            document.querySelectorAll('input[name="gender"]').forEach(rad => {
                rad.addEventListener('change', calculate);
            });

            calculate();
        });
    </script>
@endsection
