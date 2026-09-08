@extends('layouts.app', ['title' => 'PNG to PDF Converter - Convert PNG Images to PDF Online Free', 'platforms' => $platforms])

@section('content')
<style>
    .pngPdfWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngPdfHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngPdfBadge {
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
    .pngPdfTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngPdfSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngPdfCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngPdfDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngPdfDropzone:hover, .pngPdfDropzone.dragover {
        border-color: #dc2626;
        background: #fef2f2;
    }
    .pngPdfDropIcon {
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

    /* Options Panel */
    .pngPdfControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pngPdfControlGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
    }

    /* Image Queue */
    .pngPdfQueueSection {
        display: none;
        margin-bottom: 24px;
    }
    .pngPdfQueueTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .pngPdfQueueList {
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-height: 340px;
        overflow-y: auto;
        padding-right: 4px;
    }
    .pngPdfQueueItem {
        display: flex;
        align-items: center;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 14px;
        gap: 14px;
    }
    .pngPdfItemThumb {
        width: 48px;
        height: 48px;
        background: #f1f5f9;
        border-radius: 8px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .pngPdfItemThumb img {
        max-width: 100%;
        max-height: 100%;
        object-fit: cover;
    }
    .pngPdfItemDetails {
        flex-grow: 1;
        min-width: 0;
    }
    .pngPdfItemName {
        font-size: 13.5px;
        font-weight: 700;
        color: #1e293b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .pngPdfItemMeta {
        font-size: 12px;
        color: #64748b;
    }
    .pngPdfItemOrder {
        display: flex;
        gap: 6px;
    }
    .pngPdfOrderBtn {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #475569;
        font-size: 12px;
    }
    .pngPdfOrderBtn:hover {
        background: #e2e8f0;
    }
    .pngPdfRemoveBtn {
        background: transparent;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        font-size: 15px;
        padding: 4px;
    }
    .pngPdfRemoveBtn:hover {
        color: #ef4444;
    }

    /* Action Area */
    .pngPdfActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngPdfDlBtn {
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
    .pngPdfDlBtn:hover {
        background: #b91c1c;
    }

    .pngPdfGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngPdfGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngPdfWrap">
    <div class="pngPdfHeader">
        <div class="pngPdfBadge"><i class="fas fa-file-pdf"></i> High-Speed Multi-Page PDF Document Engine</div>
        <h1 class="pngPdfTitle">PNG to PDF Converter</h1>
        <p class="pngPdfSub">Convert and merge single or multiple PNG images into a clean, formatted multi-page PDF document with customizable page sizes, orientations, and margins.</p>
    </div>

    <div class="pngPdfCard">
        <!-- Dropzone -->
        <div class="pngPdfDropzone" id="pngPdfDropzone">
            <input type="file" id="pngPdfFileInput" accept="image/png,image/jpeg,image/webp" multiple style="display: none;">
            <div class="pngPdfDropIcon"><i class="fas fa-file-pdf"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG Images</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload multiple images to combine into a multi-page PDF document</p>
        </div>

        <!-- Controls -->
        <div class="pngPdfControls" id="pngPdfControls">
            <div class="pngPdfControlGrid">
                <div>
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">Page Size</label>
                    <select id="pageSizeSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="a4" selected>A4 (Standard Document)</option>
                        <option value="letter">US Letter (8.5 &times; 11 in)</option>
                        <option value="fit">Fit to Image Dimensions</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">Page Orientation</label>
                    <select id="orientationSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="auto" selected>Auto (Matches Image Aspect)</option>
                        <option value="portrait">Portrait (Vertical)</option>
                        <option value="landscape">Landscape (Horizontal)</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">Page Margins</label>
                    <select id="marginSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="0">No Margins (Full Bleed)</option>
                        <option value="10" selected>Standard Margins (10mm)</option>
                        <option value="20">Wide Margins (20mm)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Queue Section -->
        <div class="pngPdfQueueSection" id="pngPdfQueueSection">
            <div class="pngPdfQueueTitle">
                <span id="queueCountLabel">Pages in PDF (0)</span>
                <button type="button" class="btn btn-sm btn-outline-danger" id="clearQueueBtn" style="border-radius: 6px; font-size: 12px; font-weight: 700;">
                    Clear All
                </button>
            </div>
            <div class="pngPdfQueueList" id="pngPdfQueueList"></div>
        </div>

        <!-- Action Area -->
        <div class="pngPdfActionArea" id="pngPdfActionArea">
            <button type="button" class="pngPdfDlBtn" id="pdfDlBtn">
                <i class="fas fa-file-pdf"></i> Generate & Download PDF Document
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngPdfGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-check-circle" style="color: #dc2626;"></i> Why Convert PNG to PDF?</h4>
            <ul class="pngPdfGuideList">
                <li><strong>Unified Multi-Page Document:</strong> Easily combine receipts, scanned documents, drawings, or screenshots into one cohesive PDF file.</li>
                <li><strong>Universal Portability:</strong> PDF files render identically across any computer, smartphone, or printer without layout distortion.</li>
            </ul>
        </div>
    </div>
</div>

<!-- jsPDF Library for robust client-side PDF document compilation -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngPdfDropzone');
    const fileInput = document.getElementById('pngPdfFileInput');
    const controls = document.getElementById('pngPdfControls');
    const queueSection = document.getElementById('pngPdfQueueSection');
    const queueList = document.getElementById('pngPdfQueueList');
    const queueCountLabel = document.getElementById('queueCountLabel');
    const clearQueueBtn = document.getElementById('clearQueueBtn');
    const actionArea = document.getElementById('pngPdfActionArea');

    const pageSizeSelect = document.getElementById('pageSizeSelect');
    const orientationSelect = document.getElementById('orientationSelect');
    const marginSelect = document.getElementById('marginSelect');
    const pdfDlBtn = document.getElementById('pdfDlBtn');

    let imageList = []; // { file, img, name, size }

    function formatBytes(bytes, decimals = 1) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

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
        const imageFiles = files.filter(f => f.type.startsWith('image/'));
        if (imageFiles.length === 0) {
            alert('Please select valid image files.');
            return;
        }

        imageFiles.forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    imageList.push({
                        file: file,
                        img: img,
                        dataUrl: e.target.result,
                        name: file.name,
                        size: file.size,
                        w: img.naturalWidth,
                        h: img.naturalHeight
                    });
                    renderQueue();
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    function renderQueue() {
        if (imageList.length === 0) {
            controls.style.display = 'none';
            queueSection.style.display = 'none';
            actionArea.style.display = 'none';
            return;
        }

        controls.style.display = 'block';
        queueSection.style.display = 'block';
        actionArea.style.display = 'block';
        queueCountLabel.textContent = `Pages in PDF (${imageList.length})`;

        queueList.innerHTML = '';
        imageList.forEach((item, index) => {
            const row = document.createElement('div');
            row.className = 'pngPdfQueueItem';
            row.innerHTML = `
                <div class="pngPdfItemThumb">
                    <img src="${item.dataUrl}" alt="Page ${index + 1}">
                </div>
                <div class="pngPdfItemDetails">
                    <div class="pngPdfItemName">Page ${index + 1}: ${item.name}</div>
                    <div class="pngPdfItemMeta">${item.w} &times; ${item.h} px &bull; ${formatBytes(item.size)}</div>
                </div>
                <div class="pngPdfItemOrder">
                    <button type="button" class="pngPdfOrderBtn moveUp" ${index === 0 ? 'disabled' : ''}><i class="fas fa-arrow-up"></i></button>
                    <button type="button" class="pngPdfOrderBtn moveDown" ${index === imageList.length - 1 ? 'disabled' : ''}><i class="fas fa-arrow-down"></i></button>
                </div>
                <button type="button" class="pngPdfRemoveBtn removeBtn"><i class="fas fa-trash"></i></button>
            `;

            row.querySelector('.moveUp').addEventListener('click', () => {
                if (index > 0) {
                    const temp = imageList[index];
                    imageList[index] = imageList[index - 1];
                    imageList[index - 1] = temp;
                    renderQueue();
                }
            });

            row.querySelector('.moveDown').addEventListener('click', () => {
                if (index < imageList.length - 1) {
                    const temp = imageList[index];
                    imageList[index] = imageList[index + 1];
                    imageList[index + 1] = temp;
                    renderQueue();
                }
            });

            row.querySelector('.removeBtn').addEventListener('click', () => {
                imageList.splice(index, 1);
                renderQueue();
            });

            queueList.appendChild(row);
        });
    }

    clearQueueBtn.addEventListener('click', () => {
        imageList = [];
        fileInput.value = '';
        renderQueue();
    });

    pdfDlBtn.addEventListener('click', function() {
        if (imageList.length === 0) return;

        const { jsPDF } = window.jspdf;
        const pageSize = pageSizeSelect.value;
        const orientPref = orientationSelect.value;
        const margin = parseInt(marginSelect.value) || 0;

        let doc = null;

        imageList.forEach((item, index) => {
            let orientation = 'portrait';
            if (orientPref === 'auto') {
                orientation = item.w > item.h ? 'landscape' : 'portrait';
            } else {
                orientation = orientPref;
            }

            if (index === 0) {
                if (pageSize === 'fit') {
                    // Fit to exact pixel dimensions in pt
                    doc = new jsPDF({
                        orientation: orientation,
                        unit: 'px',
                        format: [item.w, item.h]
                    });
                } else {
                    doc = new jsPDF({
                        orientation: orientation,
                        unit: 'mm',
                        format: pageSize
                    });
                }
            } else {
                if (pageSize === 'fit') {
                    doc.addPage([item.w, item.h], orientation);
                } else {
                    doc.addPage(pageSize, orientation);
                }
            }

            const pageW = doc.internal.pageSize.getWidth();
            const pageH = doc.internal.pageSize.getHeight();

            const availableW = pageW - (margin * 2);
            const availableH = pageH - (margin * 2);

            const imgRatio = item.w / item.h;
            const pageRatio = availableW / availableH;

            let renderW, renderH, x, y;

            if (imgRatio > pageRatio) {
                renderW = availableW;
                renderH = availableW / imgRatio;
                x = margin;
                y = margin + ((availableH - renderH) / 2);
            } else {
                renderH = availableH;
                renderW = availableH * imgRatio;
                x = margin + ((availableW - renderW) / 2);
                y = margin;
            }

            doc.addImage(item.dataUrl, 'PNG', x, y, renderW, renderH);
        });

        const docName = imageList.length === 1 ? imageList[0].name.replace(/\.[^/.]+$/, "") : 'converted-documents';
        doc.save(`${docName}.pdf`);
    });
});
</script>
@endsection
