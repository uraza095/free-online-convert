@extends('layouts.app', ['title' => 'Statistics Calculator - Mean, Median, Mode, SD & Five-Number Summary', 'platforms' => $platforms])

@section('content')
<style>
    .statCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .statCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .statCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(79, 70, 229, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .statCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .statCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .statCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .statFormGrid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .statField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .statField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .statTextarea {
        padding: 12px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14.5px;
        font-weight: 600;
        background: #ffffff;
        color: #0f172a;
        font-family: monospace;
        resize: vertical;
        min-height: 80px;
    }
    .statTextarea:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    /* Hero Banner */
    .statHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resStatBig {
        font-size: 36px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .statStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .statStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .statStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .statStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Five Number Summary Box */
    .fiveNumGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 24px;
    }
    .fiveNumBox {
        text-align: center;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 12px 8px;
    }
    .fiveNumLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .fiveNumVal {
        font-size: 16px;
        font-weight: 800;
        color: #4f46e5;
        font-family: monospace;
    }

    .statGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .statGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="statCalcWrap">
    <div class="statCalcHeader">
        <div class="statCalcBadge"><i class="fas fa-chart-simple"></i> Descriptive Statistics &amp; Five-Number Summary</div>
        <h1 class="statCalcTitle">Statistics Calculator</h1>
        <p class="statCalcSub">Calculate complete descriptive statistics: mean, median, mode, sample and population standard deviation, variance, quartiles ($Q_1, Q_3$), IQR, and outlier detection.</p>
    </div>

    <div class="statCalcCard">
        <!-- Form Inputs -->
        <div class="statFormGrid">
            <div class="statField">
                <label for="stRawData">Enter Dataset (numbers separated by commas, spaces, or newlines):</label>
                <textarea id="stRawData" class="statTextarea" rows="3">12, 15, 18, 20, 22, 22, 25, 28, 30, 35, 42</textarea>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_bae32fd3" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Statistics
            </button>
            <button type="button" id="btnResetTool_bae32fd3" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="statHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Primary Central Tendency</div>
            <div class="resStatBig" id="resStatBig">Mean: 24.45 &bull; Median: 22.00</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resStatSummary">Sample Size n = 11 &bull; Sum (&Sigma;x) = 269 &bull; Mode = 22</div>
        </div>

        <!-- Five Number Summary -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-box-plot" style="color: #4f46e5;"></i> Five-Number Summary &amp; Boxplot Elements:</div>
        <div class="fiveNumGrid">
            <div class="fiveNumBox">
                <div class="fiveNumLbl">Minimum (Min)</div>
                <div class="fiveNumVal" id="fnMin">12</div>
            </div>
            <div class="fiveNumBox">
                <div class="fiveNumLbl">1st Quartile (Q₁)</div>
                <div class="fiveNumVal" id="fnQ1">18</div>
            </div>
            <div class="fiveNumBox">
                <div class="fiveNumLbl">Median (Q₂)</div>
                <div class="fiveNumVal" id="fnMedian">22</div>
            </div>
            <div class="fiveNumBox">
                <div class="fiveNumLbl">3rd Quartile (Q₃)</div>
                <div class="fiveNumVal" id="fnQ3">30</div>
            </div>
            <div class="fiveNumBox">
                <div class="fiveNumLbl">Maximum (Max)</div>
                <div class="fiveNumVal" id="fnMax">42</div>
            </div>
            <div class="fiveNumBox">
                <div class="fiveNumLbl">IQR (Q₃ - Q₁)</div>
                <div class="fiveNumVal" id="fnIqr">12</div>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-chart-line" style="color: #4f46e5;"></i> Dispersion &amp; Shape Metrics:</div>
        <div class="statStatsGrid">
            <div class="statStatBox">
                <div class="statStatLbl">Sample Std Dev (s)</div>
                <div class="statStatVal" id="stSampleSd" style="color: #4f46e5;">8.583</div>
            </div>
            <div class="statStatBox">
                <div class="statStatLbl">Population Std Dev (&sigma;)</div>
                <div class="statStatVal" id="stPopSd" style="color: #0284c7;">8.184</div>
            </div>
            <div class="statStatBox">
                <div class="statStatLbl">Sample Variance (s²)</div>
                <div class="statStatVal" id="stSampleVar" style="color: #ea580c;">73.673</div>
            </div>
            <div class="statStatBox">
                <div class="statStatLbl">Population Variance (&sigma;²)</div>
                <div class="statStatVal" id="stPopVar" style="color: #9333ea;">66.975</div>
            </div>
            <div class="statStatBox">
                <div class="statStatLbl">Range (Max - Min)</div>
                <div class="statStatVal" id="stRange" style="color: #059669;">30</div>
            </div>
            <div class="statStatBox">
                <div class="statStatLbl">Coeff. of Variation (CV)</div>
                <div class="statStatVal" id="stCv" style="color: #db2777;">35.10%</div>
            </div>
            <div class="statStatBox">
                <div class="statStatLbl">Geometric Mean</div>
                <div class="statStatVal" id="stGeoMean" style="color: #0d9488;">23.08</div>
            </div>
            <div class="statStatBox">
                <div class="statStatLbl">Detected Outliers</div>
                <div class="statStatVal" id="stOutliers" style="color: #10b981;">None</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="statGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> Descriptive Statistics Definitions &amp; Formulas</h4>
            <ul class="statGuideList">
                <li><strong>Sample vs Population Standard Deviation:</strong> Sample SD uses Bessel's correction with $n-1$ degrees of freedom in the denominator ($s = \sqrt{\frac{\sum (x_i - \bar{x})^2}{n-1}}$), whereas Population SD uses $N$ ($\sigma = \sqrt{\frac{\sum (x_i - \mu)^2}{N}}$).</li>
                <li><strong>Interquartile Range (IQR) &amp; Outliers:</strong> $\text{IQR} = Q_3 - Q_1$. Outliers are values falling below the lower fence ($Q_1 - 1.5 \times \text{IQR}$) or above the upper fence ($Q_3 + 1.5 \times \text{IQR}$).</li>
                <li><strong>Coefficient of Variation (CV):</strong> $\text{CV} = \frac{s}{\bar{x}} \times 100\%$, measuring relative dispersion across datasets with different units or scales.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const stRawData = document.getElementById('stRawData');

    const resStatBig = document.getElementById('resStatBig');
    const resStatSummary = document.getElementById('resStatSummary');

    const fnMin = document.getElementById('fnMin');
    const fnQ1 = document.getElementById('fnQ1');
    const fnMedian = document.getElementById('fnMedian');
    const fnQ3 = document.getElementById('fnQ3');
    const fnMax = document.getElementById('fnMax');
    const fnIqr = document.getElementById('fnIqr');

    const stSampleSd = document.getElementById('stSampleSd');
    const stPopSd = document.getElementById('stPopSd');
    const stSampleVar = document.getElementById('stSampleVar');
    const stPopVar = document.getElementById('stPopVar');
    const stRange = document.getElementById('stRange');
    const stCv = document.getElementById('stCv');
    const stGeoMean = document.getElementById('stGeoMean');
    const stOutliers = document.getElementById('stOutliers');

    function getQuantile(sorted, q) {
        const pos = (sorted.length - 1) * q;
        const base = Math.floor(pos);
        const rest = pos - base;
        if (sorted[base + 1] !== undefined) {
            return sorted[base] + rest * (sorted[base + 1] - sorted[base]);
        } else {
            return sorted[base];
        }
    }

    function calculate() {
        const raw = stRawData.value;
        const nums = raw.split(/[\s,]+/).map(x => parseFloat(x)).filter(x => !isNaN(x)).sort((a, b) => a - b);

        const n = nums.length;
        if (n < 2) {
            resStatBig.textContent = 'Please enter at least 2 numbers';
            resStatSummary.textContent = 'Example: 12, 15, 18, 20, 22, 25';
            return;
        }

        const sum = nums.reduce((acc, val) => acc + val, 0);
        const mean = sum / n;

        // Median
        const median = getQuantile(nums, 0.5);
        const q1 = getQuantile(nums, 0.25);
        const q3 = getQuantile(nums, 0.75);
        const iqr = q3 - q1;
        const min = nums[0];
        const max = nums[n - 1];

        // Mode
        const counts = {};
        nums.forEach(x => counts[x] = (counts[x] || 0) + 1);
        let maxCount = 0;
        let modes = [];
        for (const [val, count] of Object.entries(counts)) {
            if (count > maxCount) {
                maxCount = count;
                modes = [val];
            } else if (count === maxCount) {
                modes.push(val);
            }
        }
        const modeStr = maxCount === 1 ? 'No Mode' : modes.slice(0, 3).join(', ') + (modes.length > 3 ? '...' : '');

        // Variance & SD
        const sqDiffs = nums.map(x => Math.pow(x - mean, 2)).reduce((a, b) => a + b, 0);
        const sampleVar = sqDiffs / (n - 1);
        const popVar = sqDiffs / n;
        const sampleSd = Math.sqrt(sampleVar);
        const popSd = Math.sqrt(popVar);

        // CV
        const cv = mean !== 0 ? ((sampleSd / Math.abs(mean)) * 100).toFixed(2) + '%' : 'N/A';

        // Geometric Mean
        let geoMean = 'N/A';
        if (nums.every(x => x > 0)) {
            const logSum = nums.reduce((acc, val) => acc + Math.log(val), 0);
            geoMean = Math.exp(logSum / n).toFixed(4);
        }

        // Outliers
        const lowerFence = q1 - 1.5 * iqr;
        const upperFence = q3 + 1.5 * iqr;
        const outliers = nums.filter(x => x < lowerFence || x > upperFence);
        const outlierStr = outliers.length > 0 ? outliers.join(', ') : 'None';

        // Display
        resStatBig.textContent = `Mean: ${mean.toFixed(2)} \u2022 Median: ${median.toFixed(2)}`;
        resStatSummary.textContent = `Sample Size n = ${n} \u2022 Sum (\u03A3x) = ${sum.toFixed(2)} \u2022 Mode = ${modeStr}`;

        fnMin.textContent = min;
        fnQ1.textContent = q1.toFixed(2);
        fnMedian.textContent = median.toFixed(2);
        fnQ3.textContent = q3.toFixed(2);
        fnMax.textContent = max;
        fnIqr.textContent = iqr.toFixed(2);

        stSampleSd.textContent = sampleSd.toFixed(3);
        stPopSd.textContent = popSd.toFixed(3);
        stSampleVar.textContent = sampleVar.toFixed(3);
        stPopVar.textContent = popVar.toFixed(3);
        stRange.textContent = (max - min).toFixed(2);
        stCv.textContent = cv;
        stGeoMean.textContent = geoMean;
        stOutliers.textContent = outlierStr;
    }

    stRawData.addEventListener('input', calculate);

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_bae32fd3');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_bae32fd3');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculate();
        });
    }
});
</script>
@endsection
