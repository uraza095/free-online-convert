@extends('layouts.app', ['title' => 'Convert PNG to JPG - Fast & Free Online Image Converter', 'platforms' => $platforms])

@section('content')
<div class="tool-page">
    <h1>Convert PNG to JPG</h1>

    <p class="tool-intro">
        Convert PNG to JPG to significantly reduce file size while keeping good image quality. Perfect for sharing photos online, via email, or uploading to websites. <strong>All conversion happens in your browser</strong> – your files never leave your device.
    </p>

    <ul class="tool-steps-list">
        <li>Click <strong>SELECT FILES</strong> to choose up to 20 .png images, or drag files to the drop area.</li>
        <li>Click <strong>CONVERT</strong> to start the conversion, then save results one by one or click <strong>SAVE ALL</strong> to get them all at once.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/png-to-jpg" class="tool-tab active"><i class="fas fa-image"></i> PNG to JPG</a>
            <a href="/jpg-to-png" class="tool-tab"><i class="fas fa-file-image"></i> JPG to PNG</a>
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
                        <span style="font-size: 12px; font-weight: 500; color: #94a3b8; margin-top: 4px;">or click to browse from device</span>
                        <input type="file" id="fileInput" accept=".png" multiple style="display: none;">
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
        <h2>PNG to JPG: Complete Conversion Guide</h2>
        <p>PNG and JPG are two of the most common image formats, but they serve very different purposes. Understanding when to convert from PNG to JPG can help you save storage space, improve website performance, and ensure your images work everywhere.</p>

        <div class="tool-callout tool-callout-blue">
            <strong>Key Difference:</strong> PNG files are lossless and support transparency, while JPG files use compression to create much smaller files—often 5-10x smaller for photos.
        </div>

        <h2>Why Convert PNG to JPG?</h2>
        <p>There are several compelling reasons to convert your PNG files to JPG format:</p>

        <h3>Dramatically Smaller File Sizes</h3>
        <p>The most significant advantage of JPG is file size. A photograph saved as PNG might be 5-10 MB, while the same image as JPG could be just 500 KB—a 10-20x reduction. This makes a huge difference when:</p>
        <ul>
            <li>Sending images via email (many services limit attachment sizes)</li>
            <li>Uploading photos to social media</li>
            <li>Adding images to websites (faster loading = better SEO)</li>
            <li>Storing large photo collections</li>
        </ul>

        <h3>Universal Compatibility</h3>
        <p>JPG is the most universally supported image format. While PNG is widely supported too, some older systems, applications, and websites handle JPG more reliably. Converting ensures your images work everywhere.</p>

        <h3>Removing Transparency</h3>
        <p>PNG supports transparent backgrounds, but sometimes you need a solid background instead. Converting to JPG automatically fills transparent areas with white, giving you a predictable result for printing or specific use cases.</p>

        <div class="tool-callout tool-callout-green">
            <strong>Pro Tip:</strong> If your PNG is a screenshot or graphic with text, the JPG version may show compression artifacts around sharp edges. For such images, consider keeping the PNG format.
        </div>

        <h2>PNG vs JPG: Which Format to Use?</h2>
        <table class="tool-table">
            <thead>
                <tr>
                    <th>Use PNG When...</th>
                    <th>Use JPG When...</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>You need transparent backgrounds</td><td>Storing or sharing photographs</td></tr>
                <tr><td>Image has text or sharp edges</td><td>File size matters (email, web)</td></tr>
                <tr><td>Screenshots and UI elements</td><td>Printing photos</td></tr>
                <tr><td>Logos and graphics</td><td>Social media uploads</td></tr>
                <tr><td>Images need further editing</td><td>Large photo collections</td></tr>
            </tbody>
        </table>

        <h2>How to Convert PNG to JPG</h2>
        <p>Our browser-based converter makes the process simple and secure:</p>
        <ol class="steps">
            <li><strong>Select files</strong> — Click the SELECT FILES button or drag and drop up to 20 PNG images into the conversion area</li>
            <li><strong>Convert</strong> — Click CONVERT to start the conversion. Processing happens instantly in your browser</li>
            <li><strong>Save</strong> — Save individual files or click SAVE ALL to get everything at once</li>
        </ol>

        <div class="tool-callout tool-callout-blue">
            <strong>Batch Processing:</strong> Need to convert more than 20 files? Just click CLEAR after saving and repeat the process. There's no limit to how many batches you can run.
        </div>

        <h2>Understanding JPG Quality</h2>
        <p>JPG uses lossy compression, which means some image data is permanently discarded to reduce file size. Our converter uses an optimized quality setting that balances file size with visual quality.</p>

        <h3>What Gets Lost?</h3>
        <p>JPG compression removes subtle details that the human eye typically doesn't notice in photographs. For most photos, a well-compressed JPG is visually indistinguishable from the original at normal viewing distances.</p>

        <div class="tool-callout tool-callout-amber">
            <strong>Important:</strong> Each time you save a JPG, it's compressed again, potentially reducing quality further. If you need to edit an image multiple times, keep the PNG original and only export to JPG as the final step.
        </div>

        <h2>Privacy and Security</h2>
        <p>Your privacy is our priority. This converter works entirely in your browser:</p>
        <ul>
            <li><strong>No upload</strong> — Your files never leave your device</li>
            <li><strong>No server processing</strong> — Everything happens locally using high-performance client-side rendering</li>
            <li><strong>No data collection</strong> — We can't see or access your images</li>
            <li><strong>Original files untouched</strong> — Your source PNGs remain exactly as they were</li>
        </ul>
        <p>This browser-based approach means your sensitive images stay completely private. There's no risk of interception, storage, or unauthorized access.</p>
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
            if (file.type !== 'image/png' && !file.name.toLowerCase().endsWith('.png')) {
                alert(`"${file.name}" is not a valid PNG image.`);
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
                const blob = await convertPngToJpg(file);
                const outName = file.name.replace(/\.png$/i, '') + '.jpg';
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

    function convertPngToJpg(file) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onload = (e) => {
                const img = new Image();
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    canvas.width = img.naturalWidth;
                    canvas.height = img.naturalHeight;
                    const ctx = canvas.getContext('2d');
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);
                    ctx.drawImage(img, 0, 0);
                    canvas.toBlob(blob => blob ? resolve(blob) : reject(new Error('Conversion failed')), 'image/jpeg', 0.92);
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
        a.download = 'converted-jpg-images.zip';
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
