@extends('layouts.app', ['title' => 'Geometry Calculator - 2D & 3D Shapes Area, Volume & Perimeter', 'platforms' => $platforms])

@section('content')
<style>
    .geomCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .geomCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .geomCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .geomCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .geomCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .geomCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .geomTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .geomTabBtn {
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
    .geomTabBtn.active {
        background: #d1fae5;
        color: #059669;
    }

    /* Shape Selector */
    .geomSelectWrap {
        margin-bottom: 20px;
    }
    .geomSelect {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #cbd5e1;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 700;
        background: #f8fafc;
        color: #0f172a;
    }
    .geomSelect:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Form Grids */
    .geomFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .geomField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .geomField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .geomInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .geomInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .geomHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resGeomBig {
        font-size: 38px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .geomStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .geomStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .geomStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .geomStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .geomGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .geomGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="geomCalcWrap">
    <div class="geomCalcHeader">
        <div class="geomCalcBadge"><i class="fas fa-shapes"></i> 2D &amp; 3D Geometric Solid Engine</div>
        <h1 class="geomCalcTitle">Geometry Calculator</h1>
        <p class="geomCalcSub">Calculate area, perimeter, surface area, volume, diagonal lengths, and slant heights for standard 2D polygons and 3D Euclidean solids.</p>
    </div>

    <div class="geomCalcCard">
        <!-- Tabs -->
        <div class="geomTabs">
            <button type="button" class="geomTabBtn active" id="tabGeom2D"><i class="fas fa-draw-polygon"></i> 2D Plane Shapes</button>
            <button type="button" class="geomTabBtn" id="tabGeom3D"><i class="fas fa-cube"></i> 3D Solid Geometry</button>
        </div>

        <!-- Shape Dropdown -->
        <div class="geomSelectWrap">
            <label for="shapeSelect" style="font-size: 12.5px; font-weight: 800; color: #334155; display: block; margin-bottom: 6px;">Select Geometric Shape / Solid:</label>
            <select id="shapeSelect" class="geomSelect">
                <!-- Populated dynamically based on 2D / 3D mode -->
            </select>
        </div>

        <!-- Dynamic Inputs Container -->
        <div class="geomFormGrid" id="geomInputsContainer">
            <!-- Inputs populated dynamically -->
        </div>

        <!-- Hero Result Card -->
        <div class="geomHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroGeomLbl">Primary Geometric Metric</div>
            <div class="resGeomBig" id="resGeomBig">Area: 78.54</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resGeomSummary">Circle with Radius r = 5</div>
        </div>

        <!-- Metrics Grid -->
        <div class="geomStatsGrid" id="geomStatsGrid">
            <!-- Populated dynamically -->
        </div>

        <!-- Guide Box -->
        <div class="geomGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Fundamental Geometric Formulas</h4>
            <ul class="geomGuideList">
                <li><strong>Circle:</strong> $\text{Area} = \pi r^2$, $\text{Circumference} = 2\pi r$.</li>
                <li><strong>Sphere:</strong> $\text{Volume} = \frac{4}{3}\pi r^3$, $\text{Surface Area} = 4\pi r^2$.</li>
                <li><strong>Cylinder:</strong> $\text{Volume} = \pi r^2 h$, $\text{Total Surface Area} = 2\pi r(r + h)$.</li>
                <li><strong>Right Circular Cone:</strong> $\text{Volume} = \frac{1}{3}\pi r^2 h$, $\text{Slant Height } l = \sqrt{r^2 + h^2}$.</li>
                <li><strong>Heron's Formula for Triangles:</strong> $\text{Area} = \sqrt{s(s-a)(s-b)(s-c)}$ where $s = \frac{a+b+c}{2}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabGeom2D = document.getElementById('tabGeom2D');
    const tabGeom3D = document.getElementById('tabGeom3D');
    const shapeSelect = document.getElementById('shapeSelect');
    const geomInputsContainer = document.getElementById('geomInputsContainer');

    const heroGeomLbl = document.getElementById('heroGeomLbl');
    const resGeomBig = document.getElementById('resGeomBig');
    const resGeomSummary = document.getElementById('resGeomSummary');
    const geomStatsGrid = document.getElementById('geomStatsGrid');

    let dimension = '2d'; // '2d' or '3d'

    const shapes2D = [
        { id: 'circle', name: 'Circle' },
        { id: 'rectangle', name: 'Rectangle / Square' },
        { id: 'triangle', name: 'Triangle (Heron\'s 3-Sides)' },
        { id: 'trapezoid', name: 'Trapezoid' },
        { id: 'regular_polygon', name: 'Regular Polygon (n-gon)' }
    ];

    const shapes3D = [
        { id: 'sphere', name: 'Sphere' },
        { id: 'cylinder', name: 'Cylinder' },
        { id: 'cone', name: 'Cone' },
        { id: 'cuboid', name: 'Rectangular Prism / Cuboid' },
        { id: 'cube', name: 'Cube' }
    ];

    function updateShapeDropdown() {
        shapeSelect.innerHTML = '';
        const list = dimension === '2d' ? shapes2D : shapes3D;
        list.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = s.name;
            shapeSelect.appendChild(opt);
        });
        buildInputs();
    }

    tabGeom2D.onclick = () => {
        dimension = '2d';
        tabGeom2D.classList.add('active');
        tabGeom3D.classList.remove('active');
        updateShapeDropdown();
    };

    tabGeom3D.onclick = () => {
        dimension = '3d';
        tabGeom3D.classList.add('active');
        tabGeom2D.classList.remove('active');
        updateShapeDropdown();
    };

    function buildInputs() {
        geomInputsContainer.innerHTML = '';
        const shape = shapeSelect.value;

        if (shape === 'circle') {
            createField('gmRadius', 'Radius (r):', 5);
        } else if (shape === 'rectangle') {
            createField('gmLength', 'Length (l):', 8);
            createField('gmWidth', 'Width (w):', 5);
        } else if (shape === 'triangle') {
            createField('gmSideA', 'Side a:', 3);
            createField('gmSideB', 'Side b:', 4);
            createField('gmSideC', 'Side c:', 5);
        } else if (shape === 'trapezoid') {
            createField('gmBaseA', 'Base a:', 6);
            createField('gmBaseB', 'Base b:', 10);
            createField('gmHeight', 'Height (h):', 4);
        } else if (shape === 'regular_polygon') {
            createField('gmSidesN', 'Number of Sides (n):', 6, 3, 100, 1);
            createField('gmSideLen', 'Side Length (s):', 4);
        } else if (shape === 'sphere') {
            createField('gmSphRadius', 'Radius (r):', 5);
        } else if (shape === 'cylinder') {
            createField('gmCylRadius', 'Radius (r):', 4);
            createField('gmCylHeight', 'Height (h):', 10);
        } else if (shape === 'cone') {
            createField('gmConeRadius', 'Radius (r):', 3);
            createField('gmConeHeight', 'Height (h):', 7);
        } else if (shape === 'cuboid') {
            createField('gmPrismL', 'Length (l):', 6);
            createField('gmPrismW', 'Width (w):', 4);
            createField('gmPrismH', 'Height (h):', 5);
        } else if (shape === 'cube') {
            createField('gmCubeSide', 'Side Length (a):', 5);
        }

        calculate();
    }

    function createField(id, label, defaultVal, min = 0.01, max = 100000, step = 'any') {
        const div = document.createElement('div');
        div.className = 'geomField';
        div.innerHTML = `
            <label for="${id}">${label}</label>
            <input type="number" id="${id}" class="geomInput" value="${defaultVal}" min="${min}" max="${max}" step="${step}">
        `;
        geomInputsContainer.appendChild(div);
        div.querySelector('input').addEventListener('input', calculate);
    }

    function addStatBox(lbl, val, color = '#059669') {
        const div = document.createElement('div');
        div.className = 'geomStatBox';
        div.innerHTML = `
            <div class="geomStatLbl">${lbl}</div>
            <div class="geomStatVal" style="color: ${color};">${val}</div>
        `;
        geomStatsGrid.appendChild(div);
    }

    function calculate() {
        geomStatsGrid.innerHTML = '';
        const shape = shapeSelect.value;

        if (shape === 'circle') {
            const r = parseFloat(document.getElementById('gmRadius')?.value) || 0;
            const area = Math.PI * r * r;
            const circum = 2 * Math.PI * r;
            const diam = 2 * r;

            resGeomBig.textContent = `Area: ${area.toFixed(4)}`;
            resGeomSummary.textContent = `Circle \u2022 Circumference = ${circum.toFixed(4)} \u2022 Diameter = ${diam.toFixed(4)}`;

            addStatBox('Area (\u03C0r²)', area.toFixed(4), '#059669');
            addStatBox('Circumference (2\u03C0r)', circum.toFixed(4), '#0284c7');
            addStatBox('Diameter (2r)', diam.toFixed(4), '#ea580c');
            addStatBox('Exact Area', `${(r*r).toFixed(2)}\u03C0`, '#9333ea');
        } else if (shape === 'rectangle') {
            const l = parseFloat(document.getElementById('gmLength')?.value) || 0;
            const w = parseFloat(document.getElementById('gmWidth')?.value) || 0;
            const area = l * w;
            const perim = 2 * (l + w);
            const diag = Math.sqrt(l * l + w * w);

            resGeomBig.textContent = `Area: ${area.toFixed(4)}`;
            resGeomSummary.textContent = `Rectangle (${l} \u00D7 ${w}) \u2022 Perimeter = ${perim.toFixed(4)}`;

            addStatBox('Area (l \u00D7 w)', area.toFixed(4), '#059669');
            addStatBox('Perimeter 2(l+w)', perim.toFixed(4), '#0284c7');
            addStatBox('Diagonal (\u221A(l²+w²))', diag.toFixed(4), '#ea580c');
            addStatBox('Aspect Ratio', `${(l/w).toFixed(2)} : 1`, '#9333ea');
        } else if (shape === 'triangle') {
            const a = parseFloat(document.getElementById('gmSideA')?.value) || 0;
            const b = parseFloat(document.getElementById('gmSideB')?.value) || 0;
            const c = parseFloat(document.getElementById('gmSideC')?.value) || 0;

            if (a + b <= c || a + c <= b || b + c <= a) {
                resGeomBig.textContent = 'Invalid Triangle';
                resGeomSummary.textContent = 'Triangle inequality violated: sum of any 2 sides must exceed 3rd side.';
                return;
            }

            const perim = a + b + c;
            const s = perim / 2;
            const area = Math.sqrt(s * (s - a) * (s - b) * (s - c));

            resGeomBig.textContent = `Area: ${area.toFixed(4)}`;
            resGeomSummary.textContent = `Triangle (Sides: ${a}, ${b}, ${c}) \u2022 Perimeter = ${perim.toFixed(4)}`;

            addStatBox("Heron's Area", area.toFixed(4), '#059669');
            addStatBox('Perimeter (a+b+c)', perim.toFixed(4), '#0284c7');
            addStatBox('Semi-Perimeter (s)', s.toFixed(4), '#ea580c');
            addStatBox('Inradius (Area/s)', (area / s).toFixed(4), '#9333ea');
        } else if (shape === 'trapezoid') {
            const a = parseFloat(document.getElementById('gmBaseA')?.value) || 0;
            const b = parseFloat(document.getElementById('gmBaseB')?.value) || 0;
            const h = parseFloat(document.getElementById('gmHeight')?.value) || 0;
            const area = ((a + b) / 2) * h;

            resGeomBig.textContent = `Area: ${area.toFixed(4)}`;
            resGeomSummary.textContent = `Trapezoid (Bases: ${a}, ${b}, Height: ${h})`;

            addStatBox('Area ((a+b)/2 \u00D7 h)', area.toFixed(4), '#059669');
            addStatBox('Median Line ((a+b)/2)', ((a + b) / 2).toFixed(4), '#0284c7');
        } else if (shape === 'regular_polygon') {
            const n = parseInt(document.getElementById('gmSidesN')?.value) || 3;
            const s = parseFloat(document.getElementById('gmSideLen')?.value) || 0;
            const perim = n * s;
            const apothem = s / (2 * Math.tan(Math.PI / n));
            const area = (n * s * apothem) / 2;

            resGeomBig.textContent = `Area: ${area.toFixed(4)}`;
            resGeomSummary.textContent = `Regular ${n}-gon with Side s = ${s}`;

            addStatBox('Area (½ \u00D7 P \u00D7 a)', area.toFixed(4), '#059669');
            addStatBox('Perimeter (n \u00D7 s)', perim.toFixed(4), '#0284c7');
            addStatBox('Apothem (Inradius)', apothem.toFixed(4), '#ea580c');
            addStatBox('Interior Angle', `${(((n - 2) * 180) / n).toFixed(1)}°`, '#9333ea');
        } else if (shape === 'sphere') {
            const r = parseFloat(document.getElementById('gmSphRadius')?.value) || 0;
            const vol = (4 / 3) * Math.PI * Math.pow(r, 3);
            const sa = 4 * Math.PI * r * r;

            resGeomBig.textContent = `Volume: ${vol.toFixed(4)}`;
            resGeomSummary.textContent = `Sphere with Radius r = ${r} \u2022 Surface Area = ${sa.toFixed(4)}`;

            addStatBox('Volume (4/3 \u03C0r³)', vol.toFixed(4), '#059669');
            addStatBox('Surface Area (4\u03C0r²)', sa.toFixed(4), '#0284c7');
            addStatBox('Exact Volume', `${((4/3) * r * r * r).toFixed(2)}\u03C0`, '#ea580c');
            addStatBox('Exact Surface Area', `${(4 * r * r).toFixed(2)}\u03C0`, '#9333ea');
        } else if (shape === 'cylinder') {
            const r = parseFloat(document.getElementById('gmCylRadius')?.value) || 0;
            const h = parseFloat(document.getElementById('gmCylHeight')?.value) || 0;
            const vol = Math.PI * r * r * h;
            const lateralSa = 2 * Math.PI * r * h;
            const totalSa = 2 * Math.PI * r * (r + h);

            resGeomBig.textContent = `Volume: ${vol.toFixed(4)}`;
            resGeomSummary.textContent = `Cylinder (r = ${r}, h = ${h}) \u2022 Total Surface Area = ${totalSa.toFixed(4)}`;

            addStatBox('Volume (\u03C0r²h)', vol.toFixed(4), '#059669');
            addStatBox('Total Surface Area', totalSa.toFixed(4), '#0284c7');
            addStatBox('Lateral Area (2\u03C0rh)', lateralSa.toFixed(4), '#ea580c');
            addStatBox('Base Area (\u03C0r²)', (Math.PI * r * r).toFixed(4), '#9333ea');
        } else if (shape === 'cone') {
            const r = parseFloat(document.getElementById('gmConeRadius')?.value) || 0;
            const h = parseFloat(document.getElementById('gmConeHeight')?.value) || 0;
            const slantL = Math.sqrt(r * r + h * h);
            const vol = (1 / 3) * Math.PI * r * r * h;
            const totalSa = Math.PI * r * (r + slantL);

            resGeomBig.textContent = `Volume: ${vol.toFixed(4)}`;
            resGeomSummary.textContent = `Cone (r = ${r}, h = ${h}) \u2022 Slant Height = ${slantL.toFixed(4)}`;

            addStatBox('Volume (⅓\u03C0r²h)', vol.toFixed(4), '#059669');
            addStatBox('Total Surface Area', totalSa.toFixed(4), '#0284c7');
            addStatBox('Slant Height (\u221A(r²+h²))', slantL.toFixed(4), '#ea580c');
            addStatBox('Lateral Area (\u03C0rl)', (Math.PI * r * slantL).toFixed(4), '#9333ea');
        } else if (shape === 'cuboid') {
            const l = parseFloat(document.getElementById('gmPrismL')?.value) || 0;
            const w = parseFloat(document.getElementById('gmPrismW')?.value) || 0;
            const h = parseFloat(document.getElementById('gmPrismH')?.value) || 0;
            const vol = l * w * h;
            const sa = 2 * (l * w + l * h + w * h);
            const diag = Math.sqrt(l * l + w * w + h * h);

            resGeomBig.textContent = `Volume: ${vol.toFixed(4)}`;
            resGeomSummary.textContent = `Cuboid (${l} \u00D7 ${w} \u00D7 ${h}) \u2022 Surface Area = ${sa.toFixed(4)}`;

            addStatBox('Volume (l \u00D7 w \u00D7 h)', vol.toFixed(4), '#059669');
            addStatBox('Surface Area', sa.toFixed(4), '#0284c7');
            addStatBox('Space Diagonal', diag.toFixed(4), '#ea580c');
        } else if (shape === 'cube') {
            const a = parseFloat(document.getElementById('gmCubeSide')?.value) || 0;
            const vol = Math.pow(a, 3);
            const sa = 6 * a * a;
            const diag = Math.sqrt(3) * a;

            resGeomBig.textContent = `Volume: ${vol.toFixed(4)}`;
            resGeomSummary.textContent = `Cube with Side a = ${a} \u2022 Surface Area = ${sa.toFixed(4)}`;

            addStatBox('Volume (a³)', vol.toFixed(4), '#059669');
            addStatBox('Surface Area (6a²)', sa.toFixed(4), '#0284c7');
            addStatBox('Space Diagonal (a\u221A3)', diag.toFixed(4), '#ea580c');
        }
    }

    shapeSelect.addEventListener('change', buildInputs);

    updateShapeDropdown();
});
</script>
@endsection
