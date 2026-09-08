@extends('layouts.app', ['title' => 'PNG Image Analyzer - Deep Pixel, Color Histogram & Technical Analysis', 'platforms' => $platforms])

@section('content')
<style>
    .imgAnalyzerWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .imgAnalyzerHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .imgAnalyzerBadge {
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
    .imgAnalyzerTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .imgAnalyzerSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .imgAnalyzerCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .analyzerDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .analyzerDropzone:hover, .analyzerDropzone.dragover {
        border-color: #6366f1;
        background: #eef2ff;
    }
    .analyzerDropIcon {
        width: 64px;
        height: 64px;
        background: #e0e7ff;
        color: #6366f1;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Workspace */
    .analyzerWorkspace {
        display: none;
    }

    .analysisGrid {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .analysisGrid { grid-template-columns: 1fr; }
    }

    /* Preview Canvas Area */
    .previewBox {
        background: repeating-conic-gradient(#f1f5f9 0% 25%, #ffffff 0% 50%) 50% / 16px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 280px;
        padding: 14px;
        position: relative;
        overflow: hidden;
    }
    .previewImg {
        max-width: 100%;
        max-height: 260px;
        border-radius: 8px;
        object-fit: contain;
    }

    /* Histogram Canvas */
    .histCanvas {
        width: 100%;
        height: 140px;
        background: #0f172a;
        border-radius: 10px;
        margin-top: 10px;
    }

    /* Metrics */
    .metricMiniGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 10px;
        margin-bottom: 18px;
    }
    .metricMiniCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px;
        text-align: center;
    }
    .metricMiniVal {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }
    .metricMiniLbl {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
    }

    .exportJsonBtn {
        background: #6366f1;
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .exportJsonBtn:hover { background: #4f46e5; }

    .imgAnalyzerGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .imgAnalyzerGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="imgAnalyzerWrap">
    <div class="imgAnalyzerHeader">
        <div class="imgAnalyzerBadge"><i class="fas fa-microscope"></i> Deep Forensic Image & Channel Diagnostics</div>
        <h1 class="imgAnalyzerTitle">PNG Image Analyzer</h1>
        <p class="imgAnalyzerSub">Comprehensive multi-dimensional analysis: RGBA luminance histograms, unique color quantization counts, transparency ratios, and performance metrics.</p>
    </div>

    <div class="imgAnalyzerCard">
        <!-- Dropzone -->
        <div class="analyzerDropzone" id="analyzerDropzone">
            <input type="file" id="analyzerFileInput" accept="image/png,.png" style="display: none;">
            <div class="analyzerDropIcon"><i class="fas fa-chart-pie"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Dissect pixel payloads, RGBA histograms, and memory metrics</p>
        </div>

        <!-- Workspace -->
        <div class="analyzerWorkspace" id="analyzerWorkspace">
            <div class="analysisGrid">
                <!-- Preview & Quick Specs -->
                <div>
                    <div class="previewBox">
                        <img id="previewImg" class="previewImg" src="" alt="Analyzed PNG">
                    </div>
                    <div style="margin-top: 14px; text-align: center;">
                        <button type="button" class="exportJsonBtn" id="exportJsonBtn"><i class="fas fa-download"></i> Export Full Analysis (JSON)</button>
                    </div>
                </div>

                <!-- Analysis Details -->
                <div>
                    <!-- Mini Metrics -->
                    <div class="metricMiniGrid">
                        <div class="metricMiniCard">
                            <div class="metricMiniVal" id="mDimensions">0 &times; 0</div>
                            <div class="metricMiniLbl">Dimensions</div>
                        </div>
                        <div class="metricMiniCard">
                            <div class="metricMiniVal" id="mFileSize">0 KB</div>
                            <div class="metricMiniLbl">File Size</div>
                        </div>
                        <div class="metricMiniCard">
                            <div class="metricMiniVal" id="mUniqueColors">0</div>
                            <div class="metricMiniLbl">Unique Colors</div>
                        </div>
                        <div class="metricMiniCard">
                            <div class="metricMiniVal" id="mTransparentPct">0%</div>
                            <div class="metricMiniLbl">Alpha / Transparency</div>
                        </div>
                    </div>

                    <!-- Histogram Card -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; margin-bottom: 16px;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 13px; font-weight: 800; color: #0f172a;"><i class="fas fa-chart-line" style="color: #6366f1;"></i> RGBA Luminance Histogram (256 Bins)</span>
                            <div style="font-size: 11px; font-weight: 700; color: #64748b;">
                                <span style="color: #ef4444;">&#9632; R</span>
                                <span style="color: #10b981; margin-left: 4px;">&#9632; G</span>
                                <span style="color: #3b82f6; margin-left: 4px;">&#9632; B</span>
                                <span style="color: #94a3b8; margin-left: 4px;">&#9632; Luma</span>
                            </div>
                        </div>
                        <canvas id="histCanvas" class="histCanvas" width="500" height="140"></canvas>
                    </div>

                    <!-- Color & Luminance Metrics -->
                    <div class="metricMiniGrid">
                        <div class="metricMiniCard">
                            <div class="metricMiniVal" id="mAvgBrightness">0 / 255</div>
                            <div class="metricMiniLbl">Avg Luminance</div>
                        </div>
                        <div class="metricMiniCard">
                            <div class="metricMiniVal" id="mDynamicRange">0 - 255</div>
                            <div class="metricMiniLbl">Dynamic Range</div>
                        </div>
                        <div class="metricMiniCard">
                            <div class="metricMiniVal" id="mAspectRatio">1:1</div>
                            <div class="metricMiniLbl">Aspect Ratio</div>
                        </div>
                        <div class="metricMiniCard">
                            <div class="metricMiniVal" id="mWebRating">A+</div>
                            <div class="metricMiniLbl">Web Asset Score</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="imgAnalyzerGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #6366f1;"></i> Image Analysis Diagnostic Points</h4>
            <ul class="imgAnalyzerGuideList">
                <li><strong>RGBA Histogram:</strong> Depicts the intensity distribution across all 256 tonal levels for Red, Green, Blue, and overall perceived luminance.</li>
                <li><strong>Unique Color Count:</strong> Distinguishes whether the image is candidate for PNG-8 paletted quantization ($\le 256$ colors) or requires Truecolor 24/32-bit storage.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('analyzerDropzone');
    const fileInput = document.getElementById('analyzerFileInput');
    const workspace = document.getElementById('analyzerWorkspace');

    const previewImg = document.getElementById('previewImg');
    const histCanvas = document.getElementById('histCanvas');
    const exportJsonBtn = document.getElementById('exportJsonBtn');

    const mDimensions = document.getElementById('mDimensions');
    const mFileSize = document.getElementById('mFileSize');
    const mUniqueColors = document.getElementById('mUniqueColors');
    const mTransparentPct = document.getElementById('mTransparentPct');
    const mAvgBrightness = document.getElementById('mAvgBrightness');
    const mDynamicRange = document.getElementById('mDynamicRange');
    const mAspectRatio = document.getElementById('mAspectRatio');
    const mWebRating = document.getElementById('mWebRating');

    let currentReport = null;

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

    function gcd(a, b) { return b === 0 ? a : gcd(b, a % b); }

    function handleFile(file) {
        if (!file.type.startsWith('image/') && !file.name.toLowerCase().endsWith('.png')) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                previewImg.src = e.target.result;

                const w = img.naturalWidth;
                const h = img.naturalHeight;
                const totalPixels = w * h;

                // Sample image into canvas
                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0);

                const imgData = ctx.getImageData(0, 0, w, h);
                const data = imgData.data;

                // Histogram bins
                const rHist = new Uint32Array(256);
                const gHist = new Uint32Array(256);
                const bHist = new Uint32Array(256);
                const lHist = new Uint32Array(256);

                let transparentCount = 0;
                let totalLum = 0;
                let minLum = 255, maxLum = 0;
                const colorSet = new Set();
                const sampleStep = totalPixels > 250000 ? Math.ceil(totalPixels / 250000) : 1;

                for (let i = 0; i < data.length; i += 4 * sampleStep) {
                    const r = data[i];
                    const g = data[i + 1];
                    const b = data[i + 2];
                    const a = data[i + 3];

                    if (a < 250) transparentCount += sampleStep;

                    rHist[r]++;
                    gHist[g]++;
                    bHist[b]++;

                    // Perceived luminance formula
                    const lum = Math.round(0.299 * r + 0.587 * g + 0.114 * b);
                    lHist[lum]++;
                    totalLum += lum;
                    if (lum < minLum) minLum = lum;
                    if (lum > maxLum) maxLum = lum;

                    if (colorSet.size < 5000) {
                        colorSet.add((r << 24) | (g << 16) | (b << 8) | a);
                    }
                }

                const sampledCount = Math.floor(data.length / (4 * sampleStep));
                const avgLum = Math.round(totalLum / sampledCount);
                const transPct = ((transparentCount / totalPixels) * 100).toFixed(1);

                // Aspect Ratio
                const divisor = gcd(w, h);
                const aspect = `${w / divisor}:${h / divisor}`;

                // Web Rating
                let rating = 'A+';
                if (file.size > 2 * 1024 * 1024) rating = 'B-';
                else if (file.size > 800 * 1024) rating = 'A-';

                mDimensions.textContent = `${w} \u00D7 ${h}`;
                mFileSize.textContent = `${(file.size / 1024).toFixed(1)} KB`;
                mUniqueColors.textContent = colorSet.size >= 5000 ? '5,000+ (Truecolor)' : `${colorSet.size.toLocaleString()}`;
                mTransparentPct.textContent = `${transPct}%`;
                mAvgBrightness.textContent = `${avgLum} / 255`;
                mDynamicRange.textContent = `${minLum} - ${maxLum}`;
                mAspectRatio.textContent = aspect;
                mWebRating.textContent = rating;

                drawHistogram(rHist, gHist, bHist, lHist);

                currentReport = {
                    fileName: file.name,
                    fileSize: file.size,
                    dimensions: { width: w, height: h, aspectRatio: aspect },
                    colorMetrics: {
                        uniqueColorsSampled: colorSet.size,
                        transparentPixelPercentage: parseFloat(transPct),
                        averageLuminance: avgLum,
                        dynamicRange: { min: minLum, max: maxLum }
                    },
                    webRating: rating,
                    analyzedAt: new Date().toISOString()
                };

                workspace.style.display = 'block';
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    function drawHistogram(r, g, b, l) {
        const ctx = histCanvas.getContext('2d');
        const W = histCanvas.width;
        const H = histCanvas.height;

        ctx.clearRect(0, 0, W, H);

        let maxVal = 0;
        for (let i = 0; i < 256; i++) {
            if (r[i] > maxVal) maxVal = r[i];
            if (g[i] > maxVal) maxVal = g[i];
            if (b[i] > maxVal) maxVal = b[i];
            if (l[i] > maxVal) maxVal = l[i];
        }
        if (maxVal === 0) maxVal = 1;

        function plot(array, color) {
            ctx.beginPath();
            ctx.strokeStyle = color;
            ctx.lineWidth = 1.5;
            for (let i = 0; i < 256; i++) {
                const x = (i / 255) * W;
                const y = H - (array[i] / maxVal) * (H - 10);
                if (i === 0) ctx.moveTo(x, y);
                else ctx.lineTo(x, y);
            }
            ctx.stroke();
        }

        plot(r, 'rgba(239, 68, 68, 0.7)');
        plot(g, 'rgba(16, 185, 129, 0.7)');
        plot(b, 'rgba(59, 130, 246, 0.7)');
        plot(l, 'rgba(248, 250, 252, 0.9)');
    }

    exportJsonBtn.addEventListener('click', function() {
        if (!currentReport) return;
        const blob = new Blob([JSON.stringify(currentReport, null, 2)], { type: 'application/json' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = `${currentReport.fileName.replace(/\.[^/.]+$/, "")}_analysis.json`;
        a.click();
    });
});
</script>
@endsection
