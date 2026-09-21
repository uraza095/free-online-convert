@extends('layouts.app', ['title' => 'Convert JPG to PNG - Transparent & Lossless Image Converter', 'platforms' => $platforms])

@section('content')
<div class="tool-page">
    <h1>Convert JPG to PNG</h1>

    <p class="tool-intro">
        Convert JPG images to PNG format to unlock lossless quality, transparent backgrounds, and crisp text/graphics. <strong>All conversion happens in your browser</strong> – your files never leave your device.
    </p>

    <ul class="tool-steps-list">
        <li>Click <strong>SELECT FILES</strong> to choose up to 20 .jpg or .jpeg images, or drag files to the drop area.</li>
        <li>Click <strong>CONVERT</strong> to start the conversion, then save results one by one or click <strong>SAVE ALL</strong> to get them all at once.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/png-to-jpg" class="tool-tab"><i class="fas fa-image"></i> PNG to JPG</a>
            <a href="/jpg-to-png" class="tool-tab active"><i class="fas fa-file-image"></i> JPG to PNG</a>
        </div>

        <div class="tool-converter-body">
            <!-- Upload Panel -->
            <div id="uploadPanel">
                <div class="tool-toolbar">
                    <button type="button" class="tool-btn tool-btn-select" id="selectFilesBtn">
                        <i class="fas fa-plus-circle"></i> SELECT FILES
                    </button>
                    <button type="button" class="tool-btn tool-btn-clear" id="clearInitBtn">
                        <i class="fas fa-times-circle"></i> CLEAR
                    </button>
                </div>

                <div class="tool-dropzone-wrap">
                    <span class="tool-arrow" id="prevArrow" title="Scroll left">‹</span>
                    <label class="tool-dropzone" id="dropzone">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 32px; color: var(--tool-blue); margin-bottom: 8px;"></i>
                        <span>Drop Your Files Here</span>
                        <span style="font-size: 12px; font-weight: 500; color: #94a3b8; margin-top: 4px;">or click to browse JPG/JPEG images</span>
                        <input type="file" id="fileInput" accept=".jpg,.jpeg" multiple style="display: none;">
                    </label>
                    <span class="tool-arrow" id="nextArrow" title="Scroll right">›</span>
                </div>

                <div class="tool-bottom-actions">
                    <button type="button" class="tool-btn tool-btn-convert" id="initConvertBtn" style="opacity: 0.6; cursor: not-allowed;" disabled>
                        <i class="fas fa-file-export"></i> CONVERT
                    </button>
                    <button type="button" class="tool-btn tool-btn-save" id="initSaveAllBtn" style="opacity: 0.6; cursor: not-allowed;" disabled>
                        <i class="fas fa-download"></i> SAVE ALL
                    </button>
                </div>
            </div>

            <!-- Queue Panel -->
            <div id="queuePanel" style="display: none;">
                <div class="tool-toolbar">
                    <button type="button" class="tool-btn tool-btn-select" id="addMoreBtn">
                        <i class="fas fa-plus-circle"></i> ADD MORE
                    </button>
                    <button type="button" class="tool-btn tool-btn-clear" id="clearQueueBtn">
                        <i class="fas fa-times-circle"></i> CLEAR
                    </button>
                </div>

                <div class="fileQueue" id="fileQueue" style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px; max-height: 280px; overflow-y: auto; padding: 4px;">
                    <!-- Dynamically populated files -->
                </div>

                <div class="tool-bottom-actions">
                    <button type="button" class="tool-btn tool-btn-convert" id="convertBtn">
                        <i class="fas fa-sync-alt"></i> CONVERT
                    </button>
                </div>
            </div>

            <!-- Success / Results Panel -->
            <div id="successPanel" style="display: none; text-align: center;">
                <div id="successTitle" style="font-size: 18px; font-weight: 700; color: var(--tool-text-dark); margin-bottom: 4px;"></div>
                <div id="successMeta" style="font-size: 13px; color: #64748b; margin-bottom: 20px;"></div>

                <div id="resultsGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 14px; margin-bottom: 24px; text-align: left;">
                    <!-- Converted images cards -->
                </div>

                <div class="tool-bottom-actions">
                    <button type="button" class="tool-btn tool-btn-save" id="downloadAllBtn">
                        <i class="fas fa-download"></i> SAVE ALL (ZIP)
                    </button>
                    <button type="button" class="tool-btn tool-btn-clear" id="resetBtn">
                        <i class="fas fa-redo"></i> CONVERT MORE
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Educational Content / Article Section -->
    <div class="tool-article">
        <h2>JPG to PNG: Complete Conversion Guide</h2>
        <p>While JPG is celebrated for compact photo compression, converting to PNG ensures lossless image editing, clean line rendering, and future-proof compatibility across digital workflows.</p>

        <div class="tool-callout tool-callout-blue">
            <strong>Key Benefit:</strong> PNG files utilize lossless LZ77 compression, preventing generational degradation when saving edits repeatedly.
        </div>

        <h2>Why Convert JPG to PNG?</h2>
        <p>There are several crucial scenarios where converting JPG files to PNG format is recommended:</p>

        <h3>Lossless Image Preservation</h3>
        <p>Every time you modify and re-save a JPG image, lossy compression discards subtle details. In contrast, saving as PNG stops further artifact accumulation, making it the preferred standard for master design files, illustrations, and assets intended for multiple revision rounds.</p>

        <h3>Preparing Graphics for Editing & Transparency</h3>
        <p>If you plan to remove backgrounds, create overlays, or cut out logos, PNG is the format that natively preserves alpha channel transparency. Converting to PNG is the essential first step before carrying out graphic design operations.</p>

        <div class="tool-callout tool-callout-green">
            <strong>Pro Tip:</strong> For screenshots, charts, diagrams, and digital artwork with sharp lines or embedded typography, PNG eliminates the muddy blur or halos typically found around JPG edges.
        </div>

        <h2>JPG vs PNG Comparison</h2>
        <table class="tool-table">
            <thead>
                <tr>
                    <th>Feature</th>
                    <th>JPG Format</th>
                    <th>PNG Format</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>Compression Type</td><td>Lossy (discards detail)</td><td>Lossless (preserves 100% data)</td></tr>
                <tr><td>Transparency Support</td><td>No (fills with solid color)</td><td>Yes (full alpha channel)</td></tr>
                <tr><td>Ideal Use Cases</td><td>Photographs, large galleries</td><td>Logos, screenshots, graphics</td></tr>
                <tr><td>File Size</td><td>Compact & small</td><td>Larger, premium quality</td></tr>
                <tr><td>Re-saving Quality</td><td>Degrades on every save</td><td>Never degrades</td></tr>
            </tbody>
        </table>

        <h2>How to Convert JPG to PNG Online</h2>
        <p>Converting your images with our local client-side tool takes only seconds:</p>
        <ol class="steps">
            <li><strong>Choose files</strong> — Click SELECT FILES or drop your JPG / JPEG images into the converter box</li>
            <li><strong>Execute Conversion</strong> — Click CONVERT to process the image stream directly in your browser</li>
            <li><strong>Download</strong> — Download individual PNG files or click SAVE ALL to retrieve the complete archive</li>
        </ol>

        <div class="tool-callout tool-callout-amber">
            <strong>Privacy Guarantee:</strong> All processing is done locally within your browser using HTML5 Canvas rendering. Your photographs and documents are never uploaded to any remote server.
        </div>
    </div>
</div>

<!-- Progress Overlay -->
<div id="progressOverlay" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: #ffffff; border-radius: 16px; padding: 32px; width: 90%; max-width: 420px; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,0.2);">
        <div style="width: 44px; height: 44px; border: 4px solid #f1f5f9; border-top: 4px solid var(--tool-blue); border-radius: 50%; margin: 0 auto 16px; animation: spin 1s linear infinite;"></div>
        <div style="font-size: 17px; font-weight: 700; color: #1e293b; margin-bottom: 6px;">Converting Images...</div>
        <div id="progressDetail" style="font-size: 13.5px; color: #64748b; margin-bottom: 16px;">Preparing image data...</div>
        <div style="height: 8px; background: #f1f5f9; border-radius: 4px; overflow: hidden;">
            <div id="progressBarFill" style="height: 100%; background: var(--tool-blue); width: 0%; transition: width 0.15s ease;"></div>
        </div>
    </div>
</div>

<style>
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let fileQueue = [];
    let convertedFiles = [];

    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('fileInput');
    const selectFilesBtn = document.getElementById('selectFilesBtn');
    const clearInitBtn = document.getElementById('clearInitBtn');
    const addMoreBtn = document.getElementById('addMoreBtn');
    const clearQueueBtn = document.getElementById('clearQueueBtn');
    const convertBtn = document.getElementById('convertBtn');
    const resetBtn = document.getElementById('resetBtn');
    const downloadAllBtn = document.getElementById('downloadAllBtn');

    const uploadPanel = document.getElementById('uploadPanel');
    const queuePanel = document.getElementById('queuePanel');
    const successPanel = document.getElementById('successPanel');
    const fileQueueDiv = document.getElementById('fileQueue');
    const resultsGrid = document.getElementById('resultsGrid');
    const successMeta = document.getElementById('successMeta');

    const progressOverlay = document.getElementById('progressOverlay');
    const progressBarFill = document.getElementById('progressBarFill');
    const progressDetail = document.getElementById('progressDetail');

    selectFilesBtn.onclick = () => fileInput.click();
    addMoreBtn.onclick = () => fileInput.click();
    clearInitBtn.onclick = () => { fileQueue = []; updateQueueUI(); };
    clearQueueBtn.onclick = () => { fileQueue = []; updateQueueUI(); };
    resetBtn.onclick = () => { fileQueue = []; convertedFiles = []; updateQueueUI(); };

    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) addFiles(e.target.files);
    });

    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('dragover');
    });

    dropzone.addEventListener('dragleave', () => {
        dropzone.classList.remove('dragover');
    });

    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('dragover');
        if (e.dataTransfer.files.length > 0) addFiles(e.dataTransfer.files);
    });

    function addFiles(files) {
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const name = file.name.toLowerCase();
            if (!name.endsWith('.jpg') && !name.endsWith('.jpeg')) {
                alert(`"${file.name}" is not a valid JPG image.`);
                continue;
            }
            if (fileQueue.some(f => f.name === file.name && f.size === file.size)) continue;
            fileQueue.push(file);
        }
        updateQueueUI();
    }

    function updateQueueUI() {
        if (fileQueue.length === 0) {
            uploadPanel.style.display = 'block';
            queuePanel.style.display = 'none';
            successPanel.style.display = 'none';
            return;
        }

        uploadPanel.style.display = 'none';
        queuePanel.style.display = 'block';
        successPanel.style.display = 'none';
        fileQueueDiv.innerHTML = '';

        fileQueue.forEach((file, index) => {
            const row = document.createElement('div');
            row.style.cssText = 'display: flex; align-items: center; justify-content: space-between; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px;';

            const left = document.createElement('div');
            left.style.cssText = 'display: flex; align-items: center; gap: 12px; min-width: 0;';

            const icon = document.createElement('i');
            icon.className = 'fas fa-file-image';
            icon.style.cssText = 'font-size: 20px; color: var(--tool-blue);';

            const info = document.createElement('div');
            info.style.cssText = 'min-width: 0;';

            const name = document.createElement('div');
            name.style.cssText = 'font-size: 13.5px; font-weight: 600; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 400px;';
            name.textContent = file.name;

            const sz = document.createElement('div');
            sz.style.cssText = 'font-size: 11.5px; color: #64748b;';
            sz.textContent = (file.size / (1024 * 1024)).toFixed(2) + ' MB';

            info.appendChild(name);
            info.appendChild(sz);
            left.appendChild(icon);
            left.appendChild(info);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.innerHTML = '<i class="fas fa-trash-alt"></i>';
            removeBtn.style.cssText = 'background: transparent; border: 0; color: #ef4444; cursor: pointer; padding: 6px; font-size: 14px;';
            removeBtn.onclick = () => {
                fileQueue.splice(index, 1);
                updateQueueUI();
            };

            row.appendChild(left);
            row.appendChild(removeBtn);
            fileQueueDiv.appendChild(row);
        });
    }

    convertBtn.addEventListener('click', async () => {
        if (fileQueue.length === 0) return;

        progressOverlay.style.display = 'flex';
        progressBarFill.style.width = '0%';
        convertedFiles = [];

        for (let i = 0; i < fileQueue.length; i++) {
            const file = fileQueue[i];
            const percent = Math.round(((i + 1) / fileQueue.length) * 100);
            progressBarFill.style.width = `${percent}%`;
            progressDetail.textContent = `Converting ${i + 1} of ${fileQueue.length}: ${file.name}`;

            try {
                const blob = await convertJpgToPng(file);
                const outName = file.name.replace(/\.(jpg|jpeg)$/i, '') + '.png';
                convertedFiles.push({
                    name: outName,
                    blob: blob,
                    url: URL.createObjectURL(blob),
                    size: blob.size
                });
            } catch (err) {
                console.error(err);
            }
        }

        setTimeout(() => {
            progressOverlay.style.display = 'none';
            showSuccessUI();
        }, 300);
    });

    function convertJpgToPng(file) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onload = (e) => {
                const img = new Image();
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    canvas.width = img.naturalWidth;
                    canvas.height = img.naturalHeight;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0);
                    canvas.toBlob(blob => blob ? resolve(blob) : reject(new Error('Conversion failed')), 'image/png');
                };
                img.onerror = reject;
                img.src = e.target.result;
            };
            reader.onerror = reject;
            reader.readAsDataURL(file);
        });
    }

    function showSuccessUI() {
        uploadPanel.style.display = 'none';
        queuePanel.style.display = 'none';
        successPanel.style.display = 'block';
        const _st = document.getElementById('successTitle'); if (_st && !_st.textContent) { _st.textContent = 'Conversion Complete!'; }

        successMeta.textContent = `Successfully converted ${convertedFiles.length} file${convertedFiles.length > 1 ? 's' : ''}`;
        resultsGrid.innerHTML = '';

        convertedFiles.forEach(f => {
            const card = document.createElement('div');
            card.style.cssText = 'background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; display: flex; flex-direction: column; gap: 8px;';

            const img = document.createElement('img');
            img.src = f.url;
            img.style.cssText = 'width: 100%; height: 110px; object-fit: cover; border-radius: 6px; background: #e2e8f0;';

            const name = document.createElement('div');
            name.textContent = f.name;
            name.style.cssText = 'font-size: 12.5px; font-weight: 600; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;';

            const dl = document.createElement('a');
            dl.href = f.url;
            dl.download = f.name;
            dl.className = 'tool-btn tool-btn-save';
            dl.style.cssText = 'justify-content: center; padding: 6px 12px; font-size: 12px;';
            dl.innerHTML = '<i class="fas fa-download"></i> Save';

            card.appendChild(img);
            card.appendChild(name);
            card.appendChild(dl);
            resultsGrid.appendChild(card);
        });
    }

    downloadAllBtn.addEventListener('click', async () => {
        if (convertedFiles.length === 0) return;
        const zip = new JSZip();
        convertedFiles.forEach(f => zip.file(f.name, f.blob));

        progressOverlay.style.display = 'flex';
        progressBarFill.style.width = '50%';
        progressDetail.textContent = 'Creating ZIP package...';

        const content = await zip.generateAsync({ type: 'blob' });
        progressBarFill.style.width = '100%';

        const zipUrl = URL.createObjectURL(content);
        const a = document.createElement('a');
        a.href = zipUrl;
        a.download = 'converted-png-images.zip';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);

        setTimeout(() => {
            progressOverlay.style.display = 'none';
        }, 300);
    });
});
</script>
@endsection
