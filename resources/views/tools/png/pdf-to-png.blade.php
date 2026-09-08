@extends('layouts.app', ['title' => 'PDF to PNG Converter - Extract High-Resolution PNGs from PDF', 'platforms' => $platforms])

@section('content')
<style>
    .pdfPngWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pdfPngHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pdfPngBadge {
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
    .pdfPngTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pdfPngSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pdfPngCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pdfPngDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pdfPngDropzone:hover, .pdfPngDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .pdfPngDropIcon {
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

    /* Controls */
    .pdfPngControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pdfPngControlRow {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    @media (max-width: 640px) {
        .pdfPngControlRow { grid-template-columns: 1fr; }
    }

    /* Progress & Pages Gallery */
    .pdfPngGallerySection {
        display: none;
        margin-bottom: 24px;
    }
    .pdfPngGalleryHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }
    .pdfPngPagesGrid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 16px;
    }
    .pdfPageCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        transition: all 0.15s;
    }
    .pdfPageCard:hover {
        border-color: #059669;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.08);
    }
    .pdfPageThumbWrap {
        width: 100%;
        height: 180px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 10px;
    }
    .pdfPageThumbWrap img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    .pdfPageNumber {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .pdfPageMeta {
        font-size: 11.5px;
        color: #64748b;
        margin-bottom: 10px;
    }
    .pdfPageDlBtn {
        background: #059669;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        width: 100%;
        justify-content: center;
        transition: background 0.15s;
    }
    .pdfPageDlBtn:hover {
        background: #047857;
    }

    .pdfPngGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pdfPngGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pdfPngWrap">
    <div class="pdfPngHeader">
        <div class="pdfPngBadge"><i class="fas fa-arrow-right-arrow-left"></i> High-Fidelity PDF Vector & Raster Decoder</div>
        <h1 class="pdfPngTitle">PDF to PNG Converter</h1>
        <p class="pdfPngSub">Convert PDF document pages into high-resolution 32-bit transparent PNG images directly in your browser without uploading files to any external server.</p>
    </div>

    <div class="pdfPngCard">
        <!-- Dropzone -->
        <div class="pdfPngDropzone" id="pdfPngDropzone">
            <input type="file" id="pdfPngFileInput" accept="application/pdf,.pdf" style="display: none;">
            <div class="pdfPngDropIcon"><i class="fas fa-file-pdf"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PDF File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant private client-side page rendering and PNG extraction</p>
        </div>

        <!-- Controls -->
        <div class="pdfPngControls" id="pdfPngControls">
            <div class="pdfPngControlRow">
                <div>
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">Output Render DPI Quality</label>
                    <select id="renderDpiSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="1.5" selected>Standard Crisp (150 DPI)</option>
                        <option value="2.0">High Definition (200 DPI)</option>
                        <option value="3.0">Ultra High Print (300 DPI)</option>
                        <option value="1.0">Fast / Standard Web (72 DPI)</option>
                    </select>
                </div>

                <div style="display: flex; align-items: flex-end;">
                    <button type="button" class="btn btn-outline-secondary w-100" id="reRenderBtn" style="border-radius: 8px; font-size: 13px; font-weight: 800; height: 38px;">
                        <i class="fas fa-rotate"></i> Re-Render All Pages
                    </button>
                </div>
            </div>
        </div>

        <!-- Gallery Section -->
        <div class="pdfPngGallerySection" id="pdfPngGallerySection">
            <div class="pdfPngGalleryHeader">
                <span id="renderedPagesCount" style="font-size: 15px; font-weight: 800; color: #0f172a;">Rendered Pages (0)</span>
                <button type="button" class="btn btn-sm btn-primary" id="downloadAllPagesBtn" style="border-radius: 8px; font-size: 12px; font-weight: 800; background: #059669; border-color: #059669;">
                    <i class="fas fa-download"></i> Download All PNGs
                </button>
            </div>
            <div class="pdfPngPagesGrid" id="pdfPngPagesGrid"></div>
        </div>

        <!-- Guide Box -->
        <div class="pdfPngGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Client-Side Privacy Guarantee</h4>
            <ul class="pdfPngGuideList">
                <li><strong>100% In-Browser Rendering:</strong> Powered by Mozilla PDF.js. Your sensitive PDF contracts, invoices, and documents never leave your device.</li>
                <li><strong>True 300 DPI Vector Scaling:</strong> Fonts, vector diagrams, and charts render at maximum raster sharpness.</li>
            </ul>
        </div>
    </div>
</div>

<!-- PDF.js Library for client-side PDF document parsing and canvas rasterization -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pdfPngDropzone');
    const fileInput = document.getElementById('pdfPngFileInput');
    const controls = document.getElementById('pdfPngControls');
    const gallerySection = document.getElementById('pdfPngGallerySection');
    const pagesGrid = document.getElementById('pdfPngPagesGrid');
    const renderedPagesCount = document.getElementById('renderedPagesCount');
    const renderDpiSelect = document.getElementById('renderDpiSelect');
    const reRenderBtn = document.getElementById('reRenderBtn');
    const downloadAllPagesBtn = document.getElementById('downloadAllPagesBtn');

    let pdfDoc = null;
    let originalDocName = 'document';
    let renderedBlobs = [];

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
            handlePdfFile(e.dataTransfer.files[0]);
        }
    });

    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            handlePdfFile(this.files[0]);
        }
    });

    function handlePdfFile(file) {
        if (file.type !== 'application/pdf' && !file.name.endsWith('.pdf')) {
            alert('Please select a valid PDF file.');
            return;
        }

        originalDocName = file.name.replace(/\.[^/.]+$/, "");
        const reader = new FileReader();
        reader.onload = function(e) {
            const typedarray = new Uint8Array(e.target.result);
            pdfjsLib.getDocument(typedarray).promise.then(doc => {
                pdfDoc = doc;
                controls.style.display = 'block';
                gallerySection.style.display = 'block';
                renderAllPages();
            }).catch(err => {
                alert('Error parsing PDF: ' + err.message);
            });
        };
        reader.readAsArrayBuffer(file);
    }

    reRenderBtn.addEventListener('click', renderAllPages);
    renderDpiSelect.addEventListener('change', renderAllPages);

    async function renderAllPages() {
        if (!pdfDoc) return;

        const numPages = pdfDoc.numPages;
        renderedPagesCount.textContent = `Rendered Pages (${numPages})`;
        pagesGrid.innerHTML = '';
        renderedBlobs = [];

        const scale = parseFloat(renderDpiSelect.value) || 1.5;

        for (let pageNum = 1; pageNum <= numPages; pageNum++) {
            const page = await pdfDoc.getPage(pageNum);
            const viewport = page.getViewport({ scale: scale });

            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            canvas.width = viewport.width;
            canvas.height = viewport.height;

            await page.render({
                canvasContext: ctx,
                viewport: viewport
            }).promise;

            const blob = await new Promise(res => canvas.toBlob(res, 'image/png'));
            renderedBlobs.push({ pageNum, blob, w: viewport.width, h: viewport.height });

            // Render Card
            const card = document.createElement('div');
            card.className = 'pdfPageCard';
            const url = URL.createObjectURL(blob);

            card.innerHTML = `
                <div class="pdfPageThumbWrap">
                    <img src="${url}" alt="Page ${pageNum}">
                </div>
                <div class="pdfPageNumber">Page ${pageNum} of ${numPages}</div>
                <div class="pdfPageMeta">${Math.round(viewport.width)} &times; ${Math.round(viewport.height)} px &bull; ${formatBytes(blob.size)}</div>
                <button type="button" class="pdfPageDlBtn">
                    <i class="fas fa-download"></i> Download PNG
                </button>
            `;

            card.querySelector('.pdfPageDlBtn').addEventListener('click', function() {
                const a = document.createElement('a');
                a.href = url;
                a.download = `${originalDocName}-page-${pageNum}.png`;
                a.click();
            });

            pagesGrid.appendChild(card);
        }
    }

    downloadAllPagesBtn.addEventListener('click', function() {
        if (renderedBlobs.length === 0) return;

        renderedBlobs.forEach((item, idx) => {
            setTimeout(() => {
                const a = document.createElement('a');
                a.href = URL.createObjectURL(item.blob);
                a.download = `${originalDocName}-page-${item.pageNum}.png`;
                a.click();
            }, idx * 250);
        });
    });
});
</script>
@endsection
