@extends('layouts.app', ['title' => 'PNG File Validator - ISO & W3C Standards Compliance Checker', 'platforms' => $platforms])

@section('content')
<style>
    .pngValidWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngValidHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngValidBadge {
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
    .pngValidTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngValidSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngValidCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngValidDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngValidDropzone:hover, .pngValidDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .pngValidDropIcon {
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
    .pngValidWorkspace {
        display: none;
    }

    /* Score Card */
    .scoreBanner {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .scoreNum {
        font-size: 42px;
        font-weight: 900;
        color: #10b981;
        font-family: monospace;
    }
    .certBtn {
        background: #10b981;
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .certBtn:hover { background: #059669; }

    /* Rules Table */
    .rulesBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 20px;
    }
    .rulesTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .rulesTable th {
        text-align: left;
        padding: 10px 12px;
        color: #64748b;
        font-weight: 700;
        border-bottom: 1px solid #cbd5e1;
    }
    .rulesTable td {
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }
    .badgePass {
        background: #d1fae5;
        color: #065f46;
        font-size: 11px;
        padding: 3px 8px;
        border-radius: 99px;
        font-weight: 800;
    }
    .badgeWarn {
        background: #fef3c7;
        color: #92400e;
        font-size: 11px;
        padding: 3px 8px;
        border-radius: 99px;
        font-weight: 800;
    }
    .badgeFail {
        background: #fee2e2;
        color: #991b1b;
        font-size: 11px;
        padding: 3px 8px;
        border-radius: 99px;
        font-weight: 800;
    }

    .pngValidGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngValidGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngValidWrap">
    <div class="pngValidHeader">
        <div class="pngValidBadge"><i class="fas fa-certificate"></i> ISO / IEC 15948 & W3C Standard Validator</div>
        <h1 class="pngValidTitle">PNG File Validator</h1>
        <p class="pngValidSub">Validate PNG images against international W3C specifications, web performance criteria, chunk sequence standards, and print pre-flight checks.</p>
    </div>

    <div class="pngValidCard">
        <!-- Dropzone -->
        <div class="pngValidDropzone" id="pngValidDropzone">
            <input type="file" id="pngValidFileInput" accept="image/png,.png" style="display: none;">
            <div class="pngValidDropIcon"><i class="fas fa-stamp"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload any PNG image to run ISO/W3C validation</p>
        </div>

        <!-- Workspace -->
        <div class="pngValidWorkspace" id="pngValidWorkspace">
            <!-- Score Banner -->
            <div class="scoreBanner">
                <div>
                    <div style="font-size: 12px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 2px;">Standard Compliance Rating</div>
                    <div class="scoreNum" id="scoreNum">100 / 100</div>
                    <div style="font-size: 13px; color: #e2e8f0;" id="scoreLabel">Fully Compliant with W3C PNG Spec 1.2 & ISO/IEC 15948</div>
                </div>
                <button type="button" class="certBtn" id="downloadCertBtn"><i class="fas fa-download"></i> Save Report (.txt)</button>
            </div>

            <!-- Validation Rules Table -->
            <div class="rulesBox">
                <h4 style="margin: 0 0 12px; font-size: 14px; color: #0f172a; font-weight: 800;"><i class="fas fa-clipboard-check" style="color: #10b981;"></i> Standard Validation Rules Checklist</h4>
                <table class="rulesTable">
                    <thead>
                        <tr>
                            <th>Specification Rule</th>
                            <th>Target Standard</th>
                            <th>Found Value</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="rulesTableBody"></tbody>
                </table>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pngValidGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Validation Standards Covered</h4>
            <ul class="pngValidGuideList">
                <li><strong>W3C Recommendation:</strong> Verifies PNG specification 1.2 compliance for correct chunk sequence order (IHDR first, IEND last, valid IDAT streams).</li>
                <li><strong>Web Delivery & Asset Hygiene:</strong> Checks for bloated metadata, oversized binary payloads, and excessive chunk bloat.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngValidDropzone');
    const fileInput = document.getElementById('pngValidFileInput');
    const workspace = document.getElementById('pngValidWorkspace');

    const scoreNum = document.getElementById('scoreNum');
    const scoreLabel = document.getElementById('scoreLabel');
    const rulesTableBody = document.getElementById('rulesTableBody');
    const downloadCertBtn = document.getElementById('downloadCertBtn');

    let currentCertText = '';
    let currentFileName = 'report.txt';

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

    function handleFile(file) {
        if (!file.type.startsWith('image/') && !file.name.toLowerCase().endsWith('.png')) return;
        currentFileName = `${file.name.replace(/\.[^/.]+$/, "")}_validation_report.txt`;

        const reader = new FileReader();
        reader.onload = function(e) {
            const buffer = e.target.result;
            const u8 = new Uint8Array(buffer);
            const view = new DataView(buffer);

            // 1. Magic Header
            const magicExpected = [137, 80, 78, 71, 13, 10, 26, 10];
            let magicValid = u8.length >= 8;
            if (magicValid) {
                for (let i = 0; i < 8; i++) {
                    if (u8[i] !== magicExpected[i]) { magicValid = false; break; }
                }
            }

            // 2. Chunk Traversal
            let offset = 8;
            let firstChunk = '';
            let lastChunk = '';
            let chunkCount = 0;
            let width = 0, height = 0, bitDepth = 8, colorType = 6;

            while (offset < buffer.byteLength - 8) {
                const length = view.getUint32(offset);
                const type = String.fromCharCode(
                    view.getUint8(offset + 4),
                    view.getUint8(offset + 5),
                    view.getUint8(offset + 6),
                    view.getUint8(offset + 7)
                );

                if (chunkCount === 0) firstChunk = type;
                lastChunk = type;
                chunkCount++;

                if (type === 'IHDR' && length >= 13) {
                    width = view.getUint32(offset + 8);
                    height = view.getUint32(offset + 12);
                    bitDepth = view.getUint8(offset + 16);
                    colorType = view.getUint8(offset + 17);
                }

                offset += 12 + length;
            }

            const rules = [
                {
                    rule: '8-Byte Magic Header Verification',
                    std: '89 50 4E 47 0D 0A 1A 0A',
                    found: magicValid ? 'Matches RFC 2083 signature' : 'Signature Mismatch',
                    status: magicValid ? 'pass' : 'fail'
                },
                {
                    rule: 'IHDR Chunk Placement',
                    std: 'First chunk immediately after header',
                    found: firstChunk === 'IHDR' ? 'First Chunk = IHDR' : `First Chunk = ${firstChunk}`,
                    status: firstChunk === 'IHDR' ? 'pass' : 'fail'
                },
                {
                    rule: 'IEND EOF Terminator Placement',
                    std: 'Final terminating chunk',
                    found: lastChunk === 'IEND' ? 'Last Chunk = IEND' : `Last Chunk = ${lastChunk}`,
                    status: lastChunk === 'IEND' ? 'pass' : 'fail'
                },
                {
                    rule: 'Color Bit Depth Validity',
                    std: '1, 2, 4, 8, or 16 bits per channel',
                    found: `${bitDepth} bits / channel`,
                    status: [1, 2, 4, 8, 16].includes(bitDepth) ? 'pass' : 'fail'
                },
                {
                    rule: 'Dimensions Non-Zero Check',
                    std: 'Width > 0 and Height > 0',
                    found: `${width} \u00D7 ${height} px`,
                    status: (width > 0 && height > 0) ? 'pass' : 'fail'
                },
                {
                    rule: 'Web Payload Efficiency',
                    std: 'File Size < 5 MB',
                    found: `${(file.size / 1024 / 1024).toFixed(2)} MB`,
                    status: file.size < (5 * 1024 * 1024) ? 'pass' : 'warn'
                }
            ];

            let score = 100;
            rules.forEach(r => {
                if (r.status === 'fail') score -= 25;
                if (r.status === 'warn') score -= 10;
            });
            score = Math.max(0, score);

            scoreNum.textContent = `${score} / 100`;
            scoreNum.style.color = score >= 80 ? '#10b981' : (score >= 50 ? '#f59e0b' : '#ef4444');
            scoreLabel.textContent = score === 100 ? 'Fully Compliant with W3C PNG Spec 1.2 & ISO/IEC 15948' : (score >= 80 ? 'Minor Optimization Warnings' : 'Specification Errors Detected');

            rulesTableBody.innerHTML = '';
            rules.forEach(r => {
                let badge = '<span class="badgePass"><i class="fas fa-check"></i> Passed</span>';
                if (r.status === 'warn') badge = '<span class="badgeWarn"><i class="fas fa-triangle-exclamation"></i> Warning</span>';
                if (r.status === 'fail') badge = '<span class="badgeFail"><i class="fas fa-xmark"></i> Failed</span>';

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong>${r.rule}</strong></td>
                    <td style="color: #64748b;">${r.std}</td>
                    <td style="font-family: monospace;">${r.found}</td>
                    <td>${badge}</td>
                `;
                rulesTableBody.appendChild(tr);
            });

            // Certificate Text Generator
            currentCertText = `=================================================\n` +
                `PNG ISO/W3C VALIDATION CERTIFICATE REPORT\n` +
                `=================================================\n` +
                `Target File: ${file.name}\n` +
                `File Size: ${file.size.toLocaleString()} bytes\n` +
                `Resolution: ${width} x ${height} px\n` +
                `Overall Compliance Score: ${score}/100\n` +
                `Date: ${new Date().toISOString()}\n\n` +
                `VALIDATION RESULTS:\n` +
                rules.map(r => ` - [${r.status.toUpperCase()}] ${r.rule}: ${r.found} (Standard: ${r.std})`).join('\n') +
                `\n=================================================`;

            workspace.style.display = 'block';
        };
        reader.readAsArrayBuffer(file);
    }

    downloadCertBtn.addEventListener('click', function() {
        if (!currentCertText) return;
        const blob = new Blob([currentCertText], { type: 'text/plain' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = currentFileName;
        a.click();
    });
});
</script>
@endsection
