@extends('layouts.app', ['title' => 'Waist-to-Hip Ratio Calculator (WHR) - WHO Cardiovascular Risk Assessment', 'platforms' => $platforms])

@section('content')
<style>
    .whrCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .whrCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .whrCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(244, 63, 94, 0.15) 0%, rgba(225, 29, 72, 0.15) 100%);
        color: #e11d48;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .whrCalcTitle {
        font-size: 34px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .whrCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .whrCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .whrTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .whrTabBtn {
        background: none;
        border: none;
        padding: 8px 18px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .whrTabBtn:hover {
        color: #0f172a;
        background: #f1f5f9;
    }
    .whrTabBtn.active {
        background: #e11d48;
        color: #ffffff;
    }

    /* Form Grid */
    .whrGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .whrField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .whrField label {
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .whrInput {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14.5px;
        color: #0f172a;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        background: #ffffff;
        box-sizing: border-box;
    }
    .whrInput:focus {
        border-color: #e11d48;
        box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.15);
    }

    /* Banner Output */
    .whrResBanner {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
        text-align: center;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .whrResTag {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #94a3b8;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .whrResValue {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        letter-spacing: -0.02em;
        margin-bottom: 6px;
    }
    .whrResNote {
        font-size: 14px;
        color: #cbd5e1;
    }

    /* Stats Grid */
    .whrStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .whrStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .whrStatTitle {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .whrStatVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Standards Table */
    .whrTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
    }
    .whrTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .whrTable th {
        background: #f8fafc;
        padding: 12px 14px;
        font-weight: 700;
        color: #334155;
        border-bottom: 2px solid #e2e8f0;
    }
    .whrTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
</style>

<div class="whrCalcWrap">
    <div class="whrCalcHeader">
        <div class="whrCalcBadge"><i class="fas fa-heart-pulse"></i> WHO Central Adiposity &amp; Cardiovascular Health Tool</div>
        <h1 class="whrCalcTitle">Waist-to-Hip Ratio Calculator</h1>
        <p class="whrCalcSub">Calculate your Waist-to-Hip Ratio (WHR) and evaluate visceral body fat distribution and cardiovascular health risks.</p>
    </div>

    <div class="whrCalcCard">
        <!-- Tabs -->
        <div class="whrTabs">
            <button type="button" class="whrTabBtn active" id="tabWhrMetric"><i class="fas fa-ruler"></i> Metric (cm)</button>
            <button type="button" class="whrTabBtn" id="tabWhrImperial"><i class="fas fa-tape"></i> US Customary (inches)</button>
        </div>

        <!-- Form Inputs -->
        <div class="whrGrid">
            <div class="whrField">
                <label for="whrSex"><i class="fas fa-venus-mars" style="color: #6366f1;"></i> Biological Sex:</label>
                <select id="whrSex" class="whrInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <!-- Metric -->
            <div class="whrField" id="boxWhrMetricWaist">
                <label for="whrWaistCm"><i class="fas fa-arrows-left-right" style="color: #e11d48;"></i> Waist Circumference (cm):</label>
                <input type="number" id="whrWaistCm" class="whrInput" value="84" min="30" max="250" step="0.5">
            </div>

            <div class="whrField" id="boxWhrMetricHip">
                <label for="whrHipCm"><i class="fas fa-circle-notch" style="color: #4f46e5;"></i> Hip Circumference (cm):</label>
                <input type="number" id="whrHipCm" class="whrInput" value="98" min="30" max="250" step="0.5">
            </div>

            <!-- Imperial -->
            <div class="whrField" id="boxWhrImpWaist" style="display: none;">
                <label for="whrWaistIn"><i class="fas fa-arrows-left-right" style="color: #e11d48;"></i> Waist Circumference (inches):</label>
                <input type="number" id="whrWaistIn" class="whrInput" value="33" min="12" max="100" step="0.25">
            </div>

            <div class="whrField" id="boxWhrImpHip" style="display: none;">
                <label for="whrHipIn"><i class="fas fa-circle-notch" style="color: #4f46e5;"></i> Hip Circumference (inches):</label>
                <input type="number" id="whrHipIn" class="whrInput" value="38.5" min="12" max="100" step="0.25">
            </div>
        </div>

        <!-- Banner Result -->
        <div class="whrResBanner">
            <div class="whrResTag">Your Waist-to-Hip Ratio (WHR)</div>
            <div class="whrResValue" id="whrResVal">0.86</div>
            <div class="whrResNote" id="whrResStatus">Normal / Low Health Risk (WHO guidelines)</div>
        </div>

        <!-- Stats Grid -->
        <div class="whrStatsGrid">
            <div class="whrStatCard">
                <div class="whrStatTitle"><i class="fas fa-heart"></i> Cardiovascular Risk</div>
                <div class="whrStatVal" id="whrStatRisk" style="color: #10b981;">Low Risk</div>
            </div>
            <div class="whrStatCard">
                <div class="whrStatTitle"><i class="fas fa-shapes"></i> Body Shape Type</div>
                <div class="whrStatVal" id="whrStatShape" style="color: #4f46e5;">Pear / Normal</div>
            </div>
            <div class="whrStatCard">
                <div class="whrStatTitle"><i class="fas fa-bullseye"></i> Ideal Target Ratio</div>
                <div class="whrStatVal" id="whrStatTarget">&lt; 0.90</div>
            </div>
            <div class="whrStatCard">
                <div class="whrStatTitle"><i class="fas fa-shield-heart"></i> Metabolic Health</div>
                <div class="whrStatVal" id="whrStatMetabolic" style="color: #10b981;">Optimal</div>
            </div>
        </div>

        <!-- Standards Table -->
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 24px 0 12px 0;"><i class="fas fa-clipboard-list" style="color: #e11d48;"></i> World Health Organization (WHO) WHR Classifications</h3>
        <div class="whrTableWrap">
            <table class="whrTable">
                <thead>
                    <tr>
                        <th>Risk Category</th>
                        <th>Men (WHR)</th>
                        <th>Women (WHR)</th>
                        <th>Body Shape Association</th>
                        <th>Metabolic Disease Risk</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong style="color: #10b981;">Low Risk</strong></td>
                        <td>&le; 0.90</td>
                        <td>&le; 0.80</td>
                        <td>Pear Shape (Peripheral fat)</td>
                        <td>Optimal cardiovascular and diabetes risk profile</td>
                    </tr>
                    <tr>
                        <td><strong style="color: #f59e0b;">Moderate Risk</strong></td>
                        <td>0.91 – 0.99</td>
                        <td>0.81 – 0.84</td>
                        <td>Intermediate distribution</td>
                        <td>Moderate visceral adiposity, check lipid profile</td>
                    </tr>
                    <tr>
                        <td><strong style="color: #e11d48;">High Risk</strong></td>
                        <td>&ge; 1.00</td>
                        <td>&ge; 0.85</td>
                        <td>Apple Shape (Central / Android)</td>
                        <td>High risk for hypertension, type 2 diabetes, stroke</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabWhrMetric = document.getElementById('tabWhrMetric');
    const tabWhrImperial = document.getElementById('tabWhrImperial');

    const boxWhrMetricWaist = document.getElementById('boxWhrMetricWaist');
    const boxWhrMetricHip = document.getElementById('boxWhrMetricHip');
    const boxWhrImpWaist = document.getElementById('boxWhrImpWaist');
    const boxWhrImpHip = document.getElementById('boxWhrImpHip');

    const whrSex = document.getElementById('whrSex');
    const whrWaistCm = document.getElementById('whrWaistCm');
    const whrHipCm = document.getElementById('whrHipCm');
    const whrWaistIn = document.getElementById('whrWaistIn');
    const whrHipIn = document.getElementById('whrHipIn');

    const whrResVal = document.getElementById('whrResVal');
    const whrResStatus = document.getElementById('whrResStatus');
    const whrStatRisk = document.getElementById('whrStatRisk');
    const whrStatShape = document.getElementById('whrStatShape');
    const whrStatTarget = document.getElementById('whrStatTarget');
    const whrStatMetabolic = document.getElementById('whrStatMetabolic');

    let unit = 'metric';

    tabWhrMetric.onclick = () => {
        unit = 'metric';
        tabWhrMetric.classList.add('active');
        tabWhrImperial.classList.remove('active');
        boxWhrMetricWaist.style.display = 'flex';
        boxWhrMetricHip.style.display = 'flex';
        boxWhrImpWaist.style.display = 'none';
        boxWhrImpHip.style.display = 'none';
        calculate();
    };

    tabWhrImperial.onclick = () => {
        unit = 'imperial';
        tabWhrImperial.classList.add('active');
        tabWhrMetric.classList.remove('active');
        boxWhrMetricWaist.style.display = 'none';
        boxWhrMetricHip.style.display = 'none';
        boxWhrImpWaist.style.display = 'flex';
        boxWhrImpHip.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let waist = 84;
        let hip = 98;

        if (unit === 'metric') {
            waist = parseFloat(whrWaistCm.value) || 84;
            hip = parseFloat(whrHipCm.value) || 98;
        } else {
            waist = parseFloat(whrWaistIn.value) || 33;
            hip = parseFloat(whrHipIn.value) || 38.5;
        }

        const sex = whrSex.value;
        const ratio = hip > 0 ? waist / hip : 0;

        whrResVal.textContent = ratio.toFixed(2);
        whrStatTarget.textContent = sex === 'male' ? '< 0.90' : '< 0.85';

        let riskText = 'Low Risk';
        let riskColor = '#34d399';
        let shapeText = 'Pear / Lower Body';
        let statusMsg = 'Optimal body fat distribution according to World Health Organization (WHO) standards.';
        let metabolic = 'Optimal';

        if (sex === 'male') {
            if (ratio <= 0.90) {
                riskText = 'Low Risk';
                riskColor = '#10b981';
                shapeText = 'Normal / Lean';
                metabolic = 'Optimal';
            } else if (ratio <= 0.99) {
                riskText = 'Moderate Risk';
                riskColor = '#f59e0b';
                shapeText = 'Intermediate';
                statusMsg = 'Mild abdominal visceral adiposity. Regular cardio and clean nutrition recommended.';
                metabolic = 'Moderate Alert';
            } else {
                riskText = 'High Risk';
                riskColor = '#ef4444';
                shapeText = 'Apple (Android)';
                statusMsg = 'Substantial central abdominal fat. Elevated cardiovascular and metabolic risk.';
                metabolic = 'High Risk';
            }
        } else {
            if (ratio <= 0.80) {
                riskText = 'Low Risk';
                riskColor = '#10b981';
                shapeText = 'Pear (Gynoid)';
                metabolic = 'Optimal';
            } else if (ratio <= 0.84) {
                riskText = 'Moderate Risk';
                riskColor = '#f59e0b';
                shapeText = 'Intermediate';
                statusMsg = 'Moderate waist circumference relative to hips. Regular activity recommended.';
                metabolic = 'Moderate Alert';
            } else {
                riskText = 'High Risk';
                riskColor = '#ef4444';
                shapeText = 'Apple (Android)';
                statusMsg = 'High visceral fat accumulation. Elevated risk of heart disease and metabolic syndrome.';
                metabolic = 'High Risk';
            }
        }

        whrResValue = document.getElementById('whrResVal');
        whrResValue.style.color = riskColor === '#10b981' ? '#34d399' : riskColor;
        whrResStatus.textContent = statusMsg;

        whrStatRisk.textContent = riskText;
        whrStatRisk.style.color = riskColor;
        whrStatShape.textContent = shapeText;
        whrStatMetabolic.textContent = metabolic;
        whrStatMetabolic.style.color = riskColor;
    }

    [whrSex, whrWaistCm, whrHipCm, whrWaistIn, whrHipIn].forEach(el => el.addEventListener('input', calculate));
    calculate();
});
</script>
@endsection
