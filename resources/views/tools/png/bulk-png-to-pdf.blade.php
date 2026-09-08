@extends('layouts.app', ['title' => 'Bulk PNG to PDF Converter - Convert & Merge PNGs into PDF Online', 'platforms' => $platforms])

@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<style>
    .bulkPdfWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bulkPdfHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bulkPdfBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.15) 100%);
        color: #dc2626;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .bulkPdfTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bulkPdfSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bulkPdfCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .bulkPdfDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .bulkPdfDropzone:hover, .bulkPdfDropzone.dragover {
        border-color: #dc2626;
        background: #fef2f2;
    }
    .bulkPdfDropIcon {
        width: 64px;
        height: 64px;
        background: #fee2e2;
        color: #dc2626;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Controls */
    .bulkPdfControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .controlGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
    }

    /* Table */
    .bulkTableWrap {
        display: none;
        overflow-x: auto;
        margin-bottom: 24px;
    }
    .bulkTable {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13px;
    }
    .bulkTable th {
        background: #f1f5f9;
        color: #334155;
        font-weight: 800;
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
    }
    .bulkTable th:first-child { border-top-left-radius: 10px; }
    .bulkTable th:last-child { border-top-right-radius: 10px; text-align: right; }
    .bulkTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        font-weight: 600;
        vertical-align: middle;
    }
    .bulkTable td:last-child { text-align: right; }
    .fileThumb {
        width: 36px;
        height: 36px;
        object-fit: contain;
        border-radius: 6px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        margin-right: 10px;
        vertical-align: middle;
    }
    .pdfBadge {
        background: #fee2e2;
        color: #dc2626;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11.5px;
    }
    .rowDlBtn {
        background: #dc2626;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .rowDlBtn:hover { background: #b91c1c; }

    /* Action Area */
    .bulkPdfActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
        gap: 12px;
        justify-content: center;
        flex-wrap: wrap;
    }
    .bulkPdfDlBtn {
        background: #dc2626;
        color: #ffffff;
        font-size: 15px;
        font-weight: 800;
        padding: 12px 28px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background 0.15s;
    }
    .bulkPdfDlBtn:hover {
        background: #b91c1c;
    }
    .secBtn {
        background: #f8fafc;
        color: #334155;
        border: 1px solid #cbd5e1;
    }
    .secBtn:hover {
        background: #f1f5f9;
    }

    .bulkPdfGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bulkPdfGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bulkPdfWrap">
    <div class="bulkPdfHeader">
        <div class="bulkPdfBadge"><i class="fas fa-file-pdf"></i> High-Speed Batch PDF Compiler</div>
        <h1 class="bulkPdfTitle">Bulk PNG to PDF Converter</h1>
        <p class="bulkPdfSub">Convert batches of PNG images into crisp PDF documents — merge all PNGs into a single multi-page PDF or download individual PDF pages in a single ZIP bundle.</p>
    </div>

    <div class="bulkPdfCard">
        <!-- Dropzone -->
        <div class="bulkPdfDropzone" id="bulkPdfDropzone">
            <input type="file" id="bulkPdfFileInput" accept="image/png,.png" multiple style="display: none;">
            <div class="bulkPdfDropIcon"><i class="fas fa-file-arrow-up"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop Batch PNG Files</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload multiple PNG images to convert or merge to PDF</p>
        </div>

        <!-- Controls -->
        <div class="bulkPdfControls" id="bulkPdfControls">
            <div class="controlGrid">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">PDF Page Size</label>
                    <select id="pageSizeSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="fit" selected>Auto-Fit (Match Image Aspect Ratio)</option>
                        <option value="a4">A4 Document (210 &times; 297 mm)</option>
                        <option value="letter">US Letter (8.5 &times; 11 in)</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Page Orientation</label>
                    <select id="orientationSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="auto" selected>Auto (Based on Image Shape)</option>
                        <option value="portrait">Portrait</option>
                        <option value="landscape">Landscape</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Page Margins</label>
                    <select id="marginSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="0" selected>No Margin (Edge-to-Edge)</option>
                        <option value="10">Small Margin (10mm)</option>
                        <option value="20">Normal Margin (20mm)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- File Results Table -->
        <div class="bulkTableWrap" id="bulkTableWrap">
            <table class="bulkTable">
                <thead>
                    <tr>
                        <th>File / Page</th>
                        <th>Original Dimensions</th>
                        <th>Format</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="bulkTableBody"></tbody>
            </table>
        </div>

        <!-- Action Area -->
        <div class="bulkPdfActionArea" id="bulkPdfActionArea">
            <button type="button" class="bulkPdfDlBtn" id="downloadCombinedPdfBtn">
                <i class="fas fa-file-lines"></i> Merge & Download 1 Combined PDF
            </button>
            <button type="button" class="bulkPdfDlBtn secBtn" id="downloadSeparateZipBtn">
                <i class="fas fa-file-zipper"></i> Download Separate PDFs (.ZIP)
            </button>
        </div>

        <!-- Guide Box -->
        <div class="bulkPdfGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-info" style="color: #dc2626;"></i> Bulk PNG to PDF Capabilities</h4>
            <ul class="bulkPdfGuideList">
                <li><strong>Multi-Page PDF Merging:</strong> Combine scanned receipts, document pages, or portfolio artwork into a single unified multi-page PDF document.</li>
                <li><strong>Auto-Fit Canvas:</strong> Automatically sizes each PDF page to match the exact resolution and orientation of each uploaded PNG image.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const { jsPDF } = window.jspdf;

    const dropzone = document.getElementById('bulkPdfDropzone');
    const fileInput = document.getElementById('bulkPdfFileInput');
    const controls = document.getElementById('bulkPdfControls');
    const bulkTableWrap = document.getElementById('bulkTableWrap');
    const bulkTableBody = document.getElementById('bulkTableBody');
    const actionArea = document.getElementById('bulkPdfActionArea');

    const pageSizeSelect = document.getElementById('pageSizeSelect');
    const orientationSelect = document.getElementById('orientationSelect');
    const marginSelect = document.getElementById('marginSelect');

    const downloadCombinedPdfBtn = document.getElementById('downloadCombinedPdfBtn');
    const downloadSeparateZipBtn = document.getElementById('downloadSeparateZipBtn');

    let loadedFiles = [];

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
            handleFiles(Array.from(e.dataTransfer.files));
        }
    });

    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            handleFiles(Array.from(this.files));
        }
    });

    function handleFiles(files) {
        const pngFiles = files.filter(f => f.type.startsWith('image/'));
        if (pngFiles.length === 0) return;

        controls.style.display = 'block';
        bulkTableWrap.style.display = 'block';
        actionArea.style.display = 'flex';

        bulkTableBody.innerHTML = '';
        loadedFiles = [];

        let pending = pngFiles.length;

        pngFiles.forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    const item = {
                        name: file.name,
                        w: img.naturalWidth,
                        h: img.naturalHeight,
                        img: img,
                        dataUrl: e.target.result
                    };
                    loadedFiles.push(item);
                    addTableRow(item, loadedFiles.length);

                    pending--;
                    if (pending === 0) {
                        downloadCombinedPdfBtn.innerHTML = `<i class="fas fa-file-lines"></i> Merge & Download Combined PDF (${loadedFiles.length} Pages)`;
                    }
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    function addTableRow(item, idx) {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <img src="${item.dataUrl}" class="fileThumb" alt="thumb">
                <span>Page ${idx}: ${item.name}</span>
            </td>
            <td>${item.w} \u00D7 ${item.h} px</td>
            <td><span class="pdfBadge">PDF</span></td>
            <td>
                <button type="button" class="rowDlBtn" onclick="downloadSinglePdf(${idx - 1})">
                    <i class="fas fa-download"></i> Save PDF
                </button>
            </td>
        `;
        bulkTableBody.appendChild(tr);
    }

    function generatePdfForImage(item) {
        const pageSize = pageSizeSelect.value;
        const orientMode = orientationSelect.value;
        const margin = parseInt(marginSelect.value) || 0;

        let orientation = orientMode === 'auto' ? (item.w > item.h ? 'landscape' : 'portrait') : orientMode;

        let doc;
        if (pageSize === 'fit') {
            doc = new jsPDF({
                orientation: orientation,
                unit: 'px',
                format: [item.w, item.h]
            });
            doc.addImage(item.img, 'PNG', 0, 0, item.w, item.h);
        } else {
            doc = new jsPDF({
                orientation: orientation,
                unit: 'mm',
                format: pageSize
            });
            const pageW = doc.internal.pageSize.getWidth();
            const pageH = doc.internal.pageSize.getHeight();
            const usableW = pageW - margin * 2;
            const usableH = pageH - margin * 2;

            const scale = Math.min(usableW / item.w, usableH / item.h);
            const drawW = item.w * scale;
            const drawH = item.h * scale;
            const x = margin + (usableW - drawW) / 2;
            const y = margin + (usableH - drawH) / 2;

            doc.addImage(item.img, 'PNG', x, y, drawW, drawH);
        }
        return doc;
    }

    window.downloadSinglePdf = function(idx) {
        const item = loadedFiles[idx];
        if (!item) return;
        const doc = generatePdfForImage(item);
        const baseName = item.name.replace(/\.[^/.]+$/, "");
        doc.save(`${baseName}.pdf`);
    };

    downloadCombinedPdfBtn.addEventListener('click', function() {
        if (loadedFiles.length === 0) return;

        const pageSize = pageSizeSelect.value;
        const orientMode = orientationSelect.value;
        const margin = parseInt(marginSelect.value) || 0;

        let firstItem = loadedFiles[0];
        let orientation = orientMode === 'auto' ? (firstItem.w > firstItem.h ? 'landscape' : 'portrait') : orientMode;

        let doc;
        if (pageSize === 'fit') {
            doc = new jsPDF({
                orientation: orientation,
                unit: 'px',
                format: [firstItem.w, firstItem.h]
            });
            doc.addImage(firstItem.img, 'PNG', 0, 0, firstItem.w, firstItem.h);
        } else {
            doc = new jsPDF({
                orientation: orientation,
                unit: 'mm',
                format: pageSize
            });
            const pageW = doc.internal.pageSize.getWidth();
            const pageH = doc.internal.pageSize.getHeight();
            const usableW = pageW - margin * 2;
            const usableH = pageH - margin * 2;
            const scale = Math.min(usableW / firstItem.w, usableH / firstItem.h);
            const drawW = firstItem.w * scale;
            const drawH = firstItem.h * scale;
            doc.addImage(firstItem.img, 'PNG', margin + (usableW - drawW) / 2, margin + (usableH - drawH) / 2, drawW, drawH);
        }

        for (let i = 1; i < loadedFiles.length; i++) {
            const item = loadedFiles[i];
            let pageOrient = orientMode === 'auto' ? (item.w > item.h ? 'landscape' : 'portrait') : orientMode;

            if (pageSize === 'fit') {
                doc.addPage([item.w, item.h], pageOrient);
                doc.addImage(item.img, 'PNG', 0, 0, item.w, item.h);
            } else {
                doc.addPage(pageSize, pageOrient);
                const pageW = doc.internal.pageSize.getWidth();
                const pageH = doc.internal.pageSize.getHeight();
                const usableW = pageW - margin * 2;
                const usableH = pageH - margin * 2;
                const scale = Math.min(usableW / item.w, usableH / item.h);
                const drawW = item.w * scale;
                const drawH = item.h * scale;
                doc.addImage(item.img, 'PNG', margin + (usableW - drawW) / 2, margin + (usableH - drawH) / 2, drawW, drawH);
            }
        }

        doc.save('combined-images.pdf');
    });

    downloadSeparateZipBtn.addEventListener('click', function() {
        if (loadedFiles.length === 0) return;

        const zip = new JSZip();
        downloadSeparateZipBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating PDFs...';

        loadedFiles.forEach(item => {
            const doc = generatePdfForImage(item);
            const pdfBlob = doc.output('blob');
            const baseName = item.name.replace(/\.[^/.]+$/, "");
            zip.file(`${baseName}.pdf`, pdfBlob);
        });

        zip.generateAsync({ type: 'blob' }).then(function(content) {
            const a = document.createElement('a');
            a.href = URL.createObjectURL(content);
            a.download = `pdf_documents.zip`;
            a.click();
            downloadSeparateZipBtn.innerHTML = '<i class="fas fa-file-zipper"></i> Download Separate PDFs (.ZIP)';
        });
    });
});
</script>
@endsection
