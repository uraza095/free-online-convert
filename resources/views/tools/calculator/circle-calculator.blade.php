@extends('layouts.app', ['title' => 'Circle Calculator - Radius, Diameter, Area, Circumference & Sector', 'platforms' => $platforms])

@section('content')
<style>
    .cirCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cirCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cirCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.15) 0%, rgba(8, 145, 178, 0.15) 100%);
        color: #0891b2;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cirCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cirCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cirCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .cirTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .cirTabBtn {
        background: none;
        border: none;
        font-size: 13.5px;
        font-weight: 800;
        color: #64748b;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .cirTabBtn.active {
        background: #cffafe;
        color: #0891b2;
    }

    /* Form Grids */
    .cirFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .cirField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .cirField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .cirInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .cirInput:focus {
        outline: none;
        border-color: #0891b2;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
    }
    .cirSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .cirHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resCirBig {
        font-size: 38px;
        font-weight: 900;
        color: #22d3ee;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .cirStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .cirStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .cirStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .cirStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .cirGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cirGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cirCalcWrap">
    <div class="cirCalcHeader">
        <div class="cirCalcBadge"><i class="fas fa-circle-notch"></i> Radius, Diameter, Circumference &amp; Sector Solver</div>
        <h1 class="cirCalcTitle">Circle Calculator</h1>
        <p class="cirCalcSub">Calculate radius, diameter, area, circumference, arc length, chord length, and circular sector/segment areas from any known input parameter.</p>
    </div>

    <div class="cirCalcCard">
        <!-- Tabs -->
        <div class="cirTabs">
            <button type="button" class="cirTabBtn active" id="tabCirStandard"><i class="fas fa-circle"></i> Standard Circle (r, d, C, A)</button>
            <button type="button" class="cirTabBtn" id="tabCirSector"><i class="fas fa-chart-pie"></i> Sector &amp; Arc Length</button>
        </div>

        <!-- Mode 1: Standard Circle -->
        <div class="cirFormGrid" id="gridCirStandard">
            <div class="cirField">
                <label for="cirInputType">Given Known Dimension:</label>
                <select id="cirInputType" class="cirSelect">
                    <option value="radius">Radius (r)</option>
                    <option value="diameter">Diameter (d)</option>
                    <option value="circumference">Circumference (C)</option>
                    <option value="area">Area (A)</option>
                </select>
            </div>
            <div class="cirField">
                <label for="cirInputVal" id="lblCirInputVal">Enter Radius (r):</label>
                <input type="number" id="cirInputVal" class="cirInput" value="6" min="0.0001" step="any">
            </div>
        </div>

        <!-- Mode 2: Sector & Arc -->
        <div class="cirFormGrid" id="gridCirSector" style="display: none;">
            <div class="cirField">
                <label for="secRadius">Circle Radius (r):</label>
                <input type="number" id="secRadius" class="cirInput" value="6" min="0.0001" step="any">
            </div>
            <div class="cirField">
                <label for="secAngle">Central Angle &theta; (Degrees):</label>
                <input type="number" id="secAngle" class="cirInput" value="60" min="0.01" max="360" step="any">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="cirHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroCirLbl">Circle Summary</div>
            <div class="resCirBig" id="resCirBig">Area: 113.10 &bull; C: 37.70</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resCirSummary">Radius r = 6.00 &bull; Diameter d = 12.00 &bull; Exact Area = 36&pi;</div>
        </div>

        <!-- Metrics Grid -->
        <div class="cirStatsGrid" id="cirStatsGrid">
            <div class="cirStatBox">
                <div class="cirStatLbl" id="stLbl1">Radius (r)</div>
                <div class="cirStatVal" id="stVal1" style="color: #0891b2;">6.0000</div>
            </div>
            <div class="cirStatBox">
                <div class="cirStatLbl" id="stLbl2">Diameter (d)</div>
                <div class="cirStatVal" id="stVal2" style="color: #0284c7;">12.0000</div>
            </div>
            <div class="cirStatBox">
                <div class="cirStatLbl" id="stLbl3">Circumference (C)</div>
                <div class="cirStatVal" id="stVal3" style="color: #059669;">37.6991</div>
            </div>
            <div class="cirStatBox">
                <div class="cirStatLbl" id="stLbl4">Area (A)</div>
                <div class="cirStatVal" id="stVal4" style="color: #9333ea;">113.0973</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="cirGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0891b2;"></i> Circle Geometry Equations</h4>
            <ul class="cirGuideList">
                <li><strong>Diameter:</strong> $d = 2r$.</li>
                <li><strong>Circumference:</strong> $C = 2\pi r = \pi d$.</li>
                <li><strong>Area:</strong> $A = \pi r^2 = \frac{\pi d^2}{4} = \frac{C^2}{4\pi}$.</li>
                <li><strong>Arc Length ($s$):</strong> $s = r \cdot \theta_{\text{rad}} = 2\pi r \left(\frac{\theta^\circ}{360^\circ}\right)$.</li>
                <li><strong>Sector Area:</strong> $A_{\text{sector}} = \frac{1}{2} r^2 \theta_{\text{rad}} = \pi r^2 \left(\frac{\theta^\circ}{360^\circ}\right)$.</li>
                <li><strong>Segment Area:</strong> $A_{\text{segment}} = \frac{1}{2} r^2 (\theta_{\text{rad}} - \sin\theta_{\text{rad}})$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabCirStandard = document.getElementById('tabCirStandard');
    const tabCirSector = document.getElementById('tabCirSector');

    const gridCirStandard = document.getElementById('gridCirStandard');
    const gridCirSector = document.getElementById('gridCirSector');

    const cirInputType = document.getElementById('cirInputType');
    const cirInputVal = document.getElementById('cirInputVal');
    const lblCirInputVal = document.getElementById('lblCirInputVal');

    const secRadius = document.getElementById('secRadius');
    const secAngle = document.getElementById('secAngle');

    const heroCirLbl = document.getElementById('heroCirLbl');
    const resCirBig = document.getElementById('resCirBig');
    const resCirSummary = document.getElementById('resCirSummary');

    const stLbl1 = document.getElementById('stLbl1');
    const stVal1 = document.getElementById('stVal1');
    const stLbl2 = document.getElementById('stLbl2');
    const stVal2 = document.getElementById('stVal2');
    const stLbl3 = document.getElementById('stLbl3');
    const stVal3 = document.getElementById('stVal3');
    const stLbl4 = document.getElementById('stLbl4');
    const stVal4 = document.getElementById('stVal4');

    let mode = 'standard'; // 'standard' or 'sector'

    cirInputType.onchange = () => {
        const t = cirInputType.value;
        if (t === 'radius') lblCirInputVal.textContent = 'Enter Radius (r):';
        else if (t === 'diameter') lblCirInputVal.textContent = 'Enter Diameter (d):';
        else if (t === 'circumference') lblCirInputVal.textContent = 'Enter Circumference (C):';
        else if (t === 'area') lblCirInputVal.textContent = 'Enter Area (A):';
        calculate();
    };

    tabCirStandard.onclick = () => {
        mode = 'standard';
        tabCirStandard.classList.add('active');
        tabCirSector.classList.remove('active');
        gridCirStandard.style.display = 'grid';
        gridCirSector.style.display = 'none';
        calculate();
    };

    tabCirSector.onclick = () => {
        mode = 'sector';
        tabCirSector.classList.add('active');
        tabCirStandard.classList.remove('active');
        gridCirStandard.style.display = 'none';
        gridCirSector.style.display = 'grid';
        calculate();
    };

    function calculate() {
        if (mode === 'standard') {
            const t = cirInputType.value;
            const v = Math.max(0.00001, parseFloat(cirInputVal.value) || 0);

            let r = 0;
            if (t === 'radius') r = v;
            else if (t === 'diameter') r = v / 2;
            else if (t === 'circumference') r = v / (2 * Math.PI);
            else if (t === 'area') r = Math.sqrt(v / Math.PI);

            const d = 2 * r;
            const c = 2 * Math.PI * r;
            const a = Math.PI * r * r;

            resCirBig.textContent = `Area: ${a.toFixed(4)} \u2022 C: ${c.toFixed(4)}`;
            resCirSummary.textContent = `Radius r = ${r.toFixed(4)} \u2022 Diameter d = ${d.toFixed(4)} \u2022 Exact Area = ${(r * r).toFixed(4)}\u03C0`;

            stLbl1.textContent = "Radius (r)";
            stVal1.textContent = r.toFixed(4);

            stLbl2.textContent = "Diameter (d)";
            stVal2.textContent = d.toFixed(4);

            stLbl3.textContent = "Circumference (C)";
            stVal3.textContent = c.toFixed(4);

            stLbl4.textContent = "Area (A)";
            stVal4.textContent = a.toFixed(4);
        } else if (mode === 'sector') {
            const r = Math.max(0.00001, parseFloat(secRadius.value) || 0);
            const deg = Math.min(360, Math.max(0.01, parseFloat(secAngle.value) || 0));

            const rad = deg * (Math.PI / 180);
            const arcLen = r * rad;
            const secArea = 0.5 * r * r * rad;
            const chordLen = 2 * r * Math.sin(rad / 2);
            const segArea = 0.5 * r * r * (rad - Math.sin(rad));

            resCirBig.textContent = `Sector Area: ${secArea.toFixed(4)}`;
            resCirSummary.textContent = `Arc Length = ${arcLen.toFixed(4)} \u2022 Chord Length = ${chordLen.toFixed(4)} \u2022 Segment Area = ${segArea.toFixed(4)}`;

            stLbl1.textContent = "Arc Length (s)";
            stVal1.textContent = arcLen.toFixed(4);

            stLbl2.textContent = "Sector Area";
            stVal2.textContent = secArea.toFixed(4);

            stLbl3.textContent = "Chord Length (c)";
            stVal3.textContent = chordLen.toFixed(4);

            stLbl4.textContent = "Segment Area";
            stVal4.textContent = segArea.toFixed(4);
        }
    }

    [cirInputVal, secRadius, secAngle].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
