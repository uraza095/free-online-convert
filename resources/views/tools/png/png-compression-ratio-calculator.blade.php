@extends('layouts.app', ['title' => 'PNG Compression Ratio Calculator - Calculate Compression Efficiency & Space Savings', 'platforms' => $platforms])

@section('content')
<style>
    .ratioCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ratioCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ratioCalcBadge {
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
    .ratioCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ratioCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ratioCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .ratioCalcDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .ratioCalcDropzone:hover, .ratioCalcDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .ratioCalcDropIcon {
        width: 64px;
        height: 64px;
        background: #d1fae5;
        color: #059669;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Workspace */
    .ratioCalcWorkspace {
        display: none;
    }

    /* Hero Efficiency Banner */
    .ratioHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .ratioValLarge {
        font-size: 42px;
        font-weight: 900;
        color: #10b981;
        font-family: monospace;
        letter-spacing: -0.02em;
    }
    .gradeBadge {
        background: #10b981;
        color: #ffffff;
        font-size: 16px;
        font-weight: 900;
        padding: 8px 18px;
        border-radius: 10px;
    }

    /* Metrics Grid */
    .metricGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .metricItem {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .metricNum {
        font-size: 18px;
        font-weight: 900;
        color: #0f172a;
        font-family: monospace;
        margin-bottom: 2px;
    }
    .metricLbl {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
    }

    /* Comparison Table */
    .tableBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 20px;
    }
    .compTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .compTable th {
        text-align: left;
        padding: 8px 12px;
        color: #64748b;
        font-weight: 700;
        border-bottom: 1px solid #cbd5e1;
    }
    .compTable td {
        padding: 8px 12px;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
        font-weight: 600;
    }

    .ratioCalcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ratioCalcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ratioCalcWrap">
    <div class="ratioCalcHeader">
        <div class="ratioCalcBadge"><i class="fas fa-percent"></i> Deflate Compression & BPP Efficiency Analyzer</div>
        <h1 class="ratioCalcTitle">PNG Compression Ratio Calculator</h1>
        <p class="ratioCalcSub">Evaluate how efficiently your PNG image is compressed compared to its uncompressed bitmap memory size and alternative web image formats.</p>
    </div>

    <div class="ratioCalcCard">
        <!-- Dropzone -->
        <div class="ratioCalcDropzone" id="ratioCalcDropzone">
            <input type="file" id="ratioCalcFileInput" accept="image/png,.png" style="display: none;">
            <div class="ratioCalcDropIcon"><i class="fas fa-file-contract"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px;">Upload any PNG image to calculate compression ratios and efficiency</p>
            <button type="button" class="btn btn-primary" onclick="event.stopPropagation(); document.getElementById('ratioCalcFileInput').click();" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: #059669; color: #fff; font-size: 14px; font-weight: 700; border: none; border-radius: 10px; cursor: pointer; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);">
                <i class="fas fa-file-arrow-up"></i> Choose PNG File
            </button>
        </div>

        <!-- Workspace -->
        <div class="ratioCalcWorkspace" id="ratioCalcWorkspace">
            <!-- Hero Card -->
            <div class="ratioHeroCard">
                <div>
                    <div style="font-size: 12px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 2px;">Compression Ratio</div>
                    <div class="ratioValLarge" id="ratioValLarge">5.2 : 1</div>
                    <div style="font-size: 13px; color: #e2e8f0;" id="ratioSavingsLabel">Space Saved: 80.8% over raw bitmap</div>
                </div>
                <div style="text-align: right;">
                    <div class="gradeBadge" id="gradeBadge">Grade A</div>
                    <div style="font-size: 11px; color: #94a3b8; margin-top: 4px; font-weight: 700;">Efficiency Rating</div>
                </div>
            </div>

            <!-- Metrics Grid -->
            <div class="metricGrid">
                <div class="metricItem">
                    <div class="metricNum" id="numRawSize">0 MB</div>
                    <div class="metricLbl">Raw Uncompressed Bitmap</div>
                </div>
                <div class="metricItem">
                    <div class="metricNum" id="numPngSize" style="color: #059669;">0 KB</div>
                    <div class="metricLbl">Compressed PNG File</div>
                </div>
                <div class="metricItem">
                    <div class="metricNum" id="numIdatSize">0 KB</div>
                    <div class="metricLbl">IDAT Pixel Payload</div>
                </div>
                <div class="metricItem">
                    <div class="metricNum" id="numBpp">0 BPP</div>
                    <div class="metricLbl">Bits Per Pixel (BPP)</div>
                </div>
            </div>

            <!-- Format Comparison Table -->
            <div class="tableBox">
                <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 12px;"><i class="fas fa-arrows-split-up-and-left" style="color: #059669;"></i> Format Efficiency Benchmark Comparison</div>
                <table class="compTable">
                    <thead>
                        <tr>
                            <th>Format & Compression Type</th>
                            <th>Estimated Size</th>
                            <th>Space vs Raw Bitmap</th>
                            <th>Lossless Quality</th>
                        </tr>
                    </thead>
                    <tbody id="compTableBody"></tbody>
                </table>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="ratioCalcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Understanding Compression Ratios</h4>
            <ul class="ratioCalcGuideList">
                <li><strong>Compression Ratio ($\text{CR}$):</strong> Calculated as $\text{Raw Bitmap Size} / \text{Compressed File Size}$. A ratio of $5:1$ means the compressed file occupies only $20\%$ of raw memory.</li>
                <li><strong>Bits Per Pixel ($\text{BPP}$):</strong> Measures information density per pixel point. Uncompressed 32-bit RGBA is $32\text{ BPP}$; well-compressed PNGs achieve $2-6\text{ BPP}$ losslessly.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('ratioCalcDropzone');
    const fileInput = document.getElementById('ratioCalcFileInput');
    const workspace = document.getElementById('ratioCalcWorkspace');

    const ratioValLarge = document.getElementById('ratioValLarge');
    const ratioSavingsLabel = document.getElementById('ratioSavingsLabel');
    const gradeBadge = document.getElementById('gradeBadge');

    const numRawSize = document.getElementById('numRawSize');
    const numPngSize = document.getElementById('numPngSize');
    const numIdatSize = document.getElementById('numIdatSize');
    const numBpp = document.getElementById('numBpp');
    const compTableBody = document.getElementById('compTableBody');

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

    function formatBytes(bytes, decimals = 2) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

    function handleFile(file) {
        if (!file.type.startsWith('image/') && !file.name.toLowerCase().endsWith('.png')) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            const buffer = e.target.result;
            const view = new DataView(buffer);

            let idatBytes = 0;
            let offset = 8;
            while (offset < buffer.byteLength - 8) {
                const length = view.getUint32(offset);
                const type = String.fromCharCode(
                    view.getUint8(offset + 4),
                    view.getUint8(offset + 5),
                    view.getUint8(offset + 6),
                    view.getUint8(offset + 7)
                );
                if (type === 'IDAT') idatBytes += length;
                offset += 12 + length;
            }

            const img = new Image();
            img.onload = function() {
                const w = img.naturalWidth;
                const h = img.naturalHeight;
                const totalPixels = w * h;
                const rawBytes = totalPixels * 4; // 32-bit RGBA
                const fileBytes = file.size;

                const ratio = (rawBytes / fileBytes).toFixed(1);
                const savedPct = (((rawBytes - fileBytes) / rawBytes) * 100).toFixed(1);
                const bpp = ((fileBytes * 8) / totalPixels).toFixed(2);

                ratioValLarge.textContent = `${ratio} : 1`;
                ratioSavingsLabel.textContent = `Space Saved: ${savedPct}% over raw bitmap`;

                let grade = 'Grade B';
                let gradeColor = '#3b82f6';
                if (parseFloat(ratio) >= 10) { grade = 'Grade A+ (Elite)'; gradeColor = '#059669'; }
                else if (parseFloat(ratio) >= 5) { grade = 'Grade A (High)'; gradeColor = '#10b981'; }
                else if (parseFloat(ratio) >= 2) { grade = 'Grade B (Moderate)'; gradeColor = '#3b82f6'; }
                else { grade = 'Grade C (Heavy)'; gradeColor = '#f59e0b'; }

                gradeBadge.textContent = grade;
                gradeBadge.style.backgroundColor = gradeColor;

                numRawSize.textContent = formatBytes(rawBytes);
                numPngSize.textContent = formatBytes(fileBytes);
                numIdatSize.textContent = formatBytes(idatBytes);
                numBpp.textContent = `${bpp} bpp`;

                // Format Comparison
                const formats = [
                    { name: 'Current PNG (Deflate Lossless)', size: fileBytes, pct: savedPct, lossless: '100% Bit-Exact' },
                    { name: 'WebP Lossless', size: Math.round(fileBytes * 0.74), pct: (((rawBytes - (fileBytes * 0.74)) / rawBytes) * 100).toFixed(1), lossless: '100% Bit-Exact' },
                    { name: 'AVIF Lossless', size: Math.round(fileBytes * 0.65), pct: (((rawBytes - (fileBytes * 0.65)) / rawBytes) * 100).toFixed(1), lossless: '100% Bit-Exact' },
                    { name: 'PNG-8 (Quantized 256 Colors)', size: Math.round(fileBytes * 0.35), pct: (((rawBytes - (fileBytes * 0.35)) / rawBytes) * 100).toFixed(1), lossless: 'Paletted (~Lossy)' }
                ];

                compTableBody.innerHTML = '';
                formats.forEach(f => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td><strong>${f.name}</strong></td>
                        <td style="font-family: monospace;">${formatBytes(f.size)}</td>
                        <td style="color: #059669; font-weight: 800;">${f.pct}%</td>
                        <td style="color: #64748b;">${f.lossless}</td>
                    `;
                    compTableBody.appendChild(tr);
                });

                workspace.style.display = 'block';
            };
            img.src = URL.createObjectURL(file);
        };
        reader.readAsArrayBuffer(file);
    }
});
</script>
@endsection
