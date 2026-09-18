@extends('layouts.app', ['title' => 'PNG Dimensions Checker - Check Image Resolution, Aspect Ratio & Print Sizes', 'platforms' => $platforms])

@section('content')
<style>
    .pngDimWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngDimHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngDimBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.15) 0%, rgba(14, 165, 233, 0.15) 100%);
        color: #0891b2;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngDimTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngDimSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngDimCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngDimDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngDimDropzone:hover, .pngDimDropzone.dragover {
        border-color: #0891b2;
        background: #ecfeff;
    }
    .pngDimDropIcon {
        width: 64px;
        height: 64px;
        background: #cffafe;
        color: #0891b2;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Workspace */
    .pngDimWorkspace {
        display: none;
    }

    /* Metric Cards */
    .metricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .metricItem {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .metricVal {
        font-size: 20px;
        font-weight: 900;
        color: #0891b2;
        font-family: monospace;
        margin-bottom: 2px;
    }
    .metricLabel {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
    }

    /* Print & Social Tables */
    .tableBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 20px;
    }
    .tableTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .dataTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .dataTable th {
        text-align: left;
        padding: 8px 12px;
        color: #64748b;
        font-weight: 700;
        border-bottom: 1px solid #cbd5e1;
    }
    .dataTable td {
        padding: 8px 12px;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
        font-weight: 600;
    }

    .badgeMatch {
        background: #dcfce7;
        color: #15803d;
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 99px;
        font-weight: 800;
    }

    .pngDimGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngDimGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngDimWrap">
    <div class="pngDimHeader">
        <div class="pngDimBadge"><i class="fas fa-ruler-combined"></i> Image Geometry & DPI Analyzer</div>
        <h1 class="pngDimTitle">PNG Dimensions Checker</h1>
        <p class="pngDimSub">Instantly inspect exact pixel width, height, aspect ratio, megapixels, physical print sizes at various DPI levels, and social media platform suitability.</p>
    </div>

    <div class="pngDimCard">
        <!-- Dropzone -->
        <div class="pngDimDropzone" id="pngDimDropzone">
            <input type="file" id="pngDimFileInput" accept="image/png,.png,image/*" style="display: none;">
            <div class="pngDimDropIcon"><i class="fas fa-expand"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px;">Upload any PNG image to check its dimensions and resolution</p>
            <button type="button" class="btn btn-primary" onclick="event.stopPropagation(); document.getElementById('pngDimFileInput').click();" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: #0891b2; color: #fff; font-size: 14px; font-weight: 700; border: none; border-radius: 10px; cursor: pointer; box-shadow: 0 4px 12px rgba(8, 145, 178, 0.25);">
                <i class="fas fa-file-arrow-up"></i> Choose PNG File
            </button>
        </div>

        <!-- Workspace -->
        <div class="pngDimWorkspace" id="pngDimWorkspace">
            <!-- Metrics -->
            <div class="metricsGrid">
                <div class="metricItem">
                    <div class="metricVal" id="metricWidth">0 px</div>
                    <div class="metricLabel">Width</div>
                </div>
                <div class="metricItem">
                    <div class="metricVal" id="metricHeight">0 px</div>
                    <div class="metricLabel">Height</div>
                </div>
                <div class="metricItem">
                    <div class="metricVal" id="metricRatio">1:1</div>
                    <div class="metricLabel">Aspect Ratio</div>
                </div>
                <div class="metricItem">
                    <div class="metricVal" id="metricMp">0 MP</div>
                    <div class="metricLabel">Megapixels</div>
                </div>
                <div class="metricItem">
                    <div class="metricVal" id="metricSize">0 KB</div>
                    <div class="metricLabel">File Size</div>
                </div>
            </div>

            <!-- Print Dimensions Table -->
            <div class="tableBox">
                <div class="tableTitle"><i class="fas fa-print" style="color: #0891b2;"></i> Physical Print Dimensions at Standard DPI</div>
                <table class="dataTable">
                    <thead>
                        <tr>
                            <th>Resolution (DPI)</th>
                            <th>Inches</th>
                            <th>Centimeters (cm)</th>
                            <th>Use Case</th>
                        </tr>
                    </thead>
                    <tbody id="printTableBody"></tbody>
                </table>
            </div>

            <!-- Social Media Compatibility -->
            <div class="tableBox">
                <div class="tableTitle"><i class="fas fa-share-nodes" style="color: #6366f1;"></i> Social Media Compatibility & Formats</div>
                <table class="dataTable">
                    <thead>
                        <tr>
                            <th>Platform & Format</th>
                            <th>Recommended Size</th>
                            <th>Aspect Ratio</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="socialTableBody"></tbody>
                </table>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pngDimGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0891b2;"></i> Dimension & Ratio Explanations</h4>
            <ul class="pngDimGuideList">
                <li><strong>Aspect Ratio Calculation:</strong> Reduced using greatest common divisor (GCD) to show standard ratios (e.g. 16:9 for YouTube, 1:1 for Instagram).</li>
                <li><strong>300 DPI High-Quality Print:</strong> The industry benchmark for crisp magazine, brochure, and photo printing without visible pixelation.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngDimDropzone');
    const fileInput = document.getElementById('pngDimFileInput');
    const workspace = document.getElementById('pngDimWorkspace');

    const metricWidth = document.getElementById('metricWidth');
    const metricHeight = document.getElementById('metricHeight');
    const metricRatio = document.getElementById('metricRatio');
    const metricMp = document.getElementById('metricMp');
    const metricSize = document.getElementById('metricSize');

    const printTableBody = document.getElementById('printTableBody');
    const socialTableBody = document.getElementById('socialTableBody');

    dropzone.addEventListener('click', () => fileInput.click());

    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('dragover');
    });

    dropzone.addEventListener('dragleave', () => dropzone.classList.remove('dragover'));

    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('dragover');
        if (e.dataTransfer.files.length > 0) {
            handleFile(e.dataTransfer.files[0]);
        }
    });

    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            handleFile(this.files[0]);
        }
    });

    function formatBytes(bytes, decimals = 1) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

    function gcd(a, b) {
        return b ? gcd(b, a % b) : a;
    }

    function handleFile(file) {
        if (!file.type.startsWith('image/')) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                const w = img.naturalWidth;
                const h = img.naturalHeight;

                metricWidth.textContent = `${w.toLocaleString()} px`;
                metricHeight.textContent = `${h.toLocaleString()} px`;

                const divisor = gcd(w, h);
                const rW = w / divisor;
                const rH = h / divisor;
                metricRatio.textContent = (rW > 50 || rH > 50) ? `${(w / h).toFixed(2)}:1` : `${rW}:${rH}`;

                const mp = ((w * h) / 1000000).toFixed(2);
                metricMp.textContent = `${mp} MP`;
                metricSize.textContent = formatBytes(file.size);

                renderPrintSizes(w, h);
                renderSocialPresets(w, h);

                workspace.style.display = 'block';
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    function renderPrintSizes(w, h) {
        const dpis = [
            { dpi: 72, label: 'Screen / Web (72 DPI)' },
            { dpi: 150, label: 'Standard Office Print (150 DPI)' },
            { dpi: 300, label: 'High-Res Photo & Press (300 DPI)' }
        ];

        printTableBody.innerHTML = '';
        dpis.forEach(d => {
            const inW = (w / d.dpi).toFixed(2);
            const inH = (h / d.dpi).toFixed(2);
            const cmW = (inW * 2.54).toFixed(1);
            const cmH = (inH * 2.54).toFixed(1);

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${d.dpi} DPI</strong></td>
                <td>${inW} \u00D7 ${inH} in</td>
                <td>${cmW} \u00D7 ${cmH} cm</td>
                <td style="color: #64748b;">${d.label}</td>
            `;
            printTableBody.appendChild(tr);
        });
    }

    function renderSocialPresets(w, h) {
        const presets = [
            { name: 'Instagram Square Post', req: '1080 \u00D7 1080', ratio: '1:1', check: w >= 1080 && h >= 1080 && Math.abs(w - h) < 5 },
            { name: 'Instagram Story / Reel', req: '1080 \u00D7 1920', ratio: '9:16', check: w >= 1080 && Math.abs((w/h) - (9/16)) < 0.05 },
            { name: 'YouTube Video Thumbnail', req: '1280 \u00D7 720', ratio: '16:9', check: w >= 1280 && Math.abs((w/h) - (16/9)) < 0.05 },
            { name: 'Twitter / X In-Feed Image', req: '1200 \u00D7 675', ratio: '16:9', check: w >= 1200 },
            { name: 'Facebook Shared Post', req: '1200 \u00D7 630', ratio: '1.91:1', check: w >= 1200 }
        ];

        socialTableBody.innerHTML = '';
        presets.forEach(p => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${p.name}</strong></td>
                <td>${p.req} px</td>
                <td>${p.ratio}</td>
                <td>${p.check ? '<span class="badgeMatch"><i class="fas fa-check"></i> Compatible</span>' : '<span style="color: #94a3b8; font-size: 11px;">Different Aspect</span>'}</td>
            `;
            socialTableBody.appendChild(tr);
        });
    }
});
</script>
@endsection
