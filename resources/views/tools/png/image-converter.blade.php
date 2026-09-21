@extends('layouts.app', ['title' => 'Online Image Converter - Convert PNG, JPG, WEBP, SVG & AVIF', 'platforms' => $platforms])

@section('content')
<div class="tool-page">
    <h1>Online Image Converter</h1>

    <p class="tool-intro">
        Convert images across PNG, JPG, WEBP, SVG, GIF, BMP, and AVIF formats with optimal quality and speed. <strong>All conversion happens in your browser</strong> – your files never leave your device.
    </p>

    <ul class="tool-steps-list">
        <li>Click <strong>SELECT FILES</strong> or drag and drop any image formats (PNG, JPG, WEBP, SVG, HEIC, GIF, AVIF).</li>
        <li>Select your target format, click <strong>CONVERT</strong>, then save results individually or click <strong>SAVE ALL</strong> as a ZIP.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/image-converter" class="tool-tab active"><i class="fas fa-sync-alt"></i> All-in-One Converter</a>
            <a href="/png-to-jpg" class="tool-tab"><i class="fas fa-image"></i> PNG to JPG</a>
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
                        <i class="fas fa-images" style="font-size: 32px; color: var(--tool-blue); margin-bottom: 8px;"></i>
                        <span>Drop Your Images Here</span>
                        <span style="font-size: 12px; font-weight: 500; color: #94a3b8; margin-top: 4px;">PNG, JPG, WEBP, SVG, HEIC, AVIF, GIF, BMP</span>
                        <input type="file" id="fileInput" accept=".jpg,.jpeg,.png,.webp,.gif,.bmp,.heic,.heif,.svg,.avif" multiple style="display: none;">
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

                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                    <label for="targetFormat" style="font-size: 13.5px; font-weight: 700; color: #1e293b;">Convert all files to:</label>
                    <select id="targetFormat" style="padding: 8px 14px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; font-weight: 600; color: #1e293b; background: #ffffff;">
                        <option value="png">PNG (Lossless / Transparent)</option>
                        <option value="jpg" selected>JPG (Compressed Photo)</option>
                        <option value="webp">WEBP (Next-Gen Web)</option>
                        <option value="avif">AVIF (Ultra High Efficiency)</option>
                        <option value="gif">GIF (Animation / Graphic)</option>
                        <option value="svg">SVG (Vector Wrapper)</option>
                    </select>
                </div>

                <div class="tool-bottom-actions">
                    <button type="button" class="tool-btn tool-btn-convert" id="convertBtn">
                        <i class="fas fa-sync-alt"></i> CONVERT IMAGES
                    </button>
                </div>
            </div>

            <!-- Success / Results Panel -->
            <div id="successPanel" style="display: none; text-align: center;">
                <div id="successTitle" style="font-size: 18px; font-weight: 700; color: var(--tool-text-dark); margin-bottom: 4px;"></div>
                <div id="successMeta" style="font-size: 13px; color: #64748b; margin-bottom: 20px;"></div>

                <div id="resultsGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 14px; margin-bottom: 24px; text-align: left;">
                    <!-- Converted outputs -->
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
        <h2>Universal Image Conversion Guide</h2>
        <p>Choosing the right image format is essential for maximizing website speed, reducing bandwidth consumption, and maintaining visual fidelity across screens and print mediums.</p>

        <div class="tool-callout tool-callout-blue">
            <strong>Modern Web Recommendation:</strong> WEBP and AVIF provide 25-35% better compression than traditional JPG and PNG formats while retaining crisp quality and full transparency support.
        </div>

        <h2>Comprehensive Image Format Comparison</h2>
        <table class="tool-table">
            <thead>
                <tr>
                    <th>Format</th>
                    <th>Transparency</th>
                    <th>Compression</th>
                    <th>Best For</th>
                </tr>
            </thead>
            <tbody>
                <tr><td><strong>PNG</strong></td><td>Yes (Alpha)</td><td>Lossless</td><td>Logos, UI icons, screenshots, graphics with text</td></tr>
                <tr><td><strong>JPG</strong></td><td>No</td><td>Lossy</td><td>Photographs, social media uploads, email attachments</td></tr>
                <tr><td><strong>WEBP</strong></td><td>Yes</td><td>Lossless & Lossy</td><td>Modern websites, responsive mobile apps, ecommerce</td></tr>
                <tr><td><strong>AVIF</strong></td><td>Yes</td><td>Next-Gen Lossy</td><td>Maximum bandwidth reduction with HDR support</td></tr>
                <tr><td><strong>SVG</strong></td><td>Yes</td><td>Vector Code</td><td>Scalable icons, brand marks, geometric shapes</td></tr>
            </tbody>
        </table>

        <h2>How to Convert Any Image Online</h2>
        <ol class="steps">
            <li><strong>Select images</strong> — Drop or choose photos in PNG, JPG, WEBP, HEIC, AVIF, or GIF formats</li>
            <li><strong>Choose output format</strong> — Select your target extension from the dropdown</li>
            <li><strong>Convert & Download</strong> — Process instantly and download single files or a zipped package</li>
        </ol>

        <div class="tool-callout tool-callout-green">
            <strong>Security & Privacy:</strong> All file transformations happen in your local browser sandbox. No image data is ever transferred to external cloud storage.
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/heic2any/0.0.4/heic2any.min.js"></script>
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
    const targetFormatSelect = document.getElementById('targetFormat');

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

        const targetFormat = targetFormatSelect.value;
        progressOverlay.style.display = 'flex';
        progressBarFill.style.width = '0%';
        convertedFiles = [];

        for (let i = 0; i < fileQueue.length; i++) {
            const file = fileQueue[i];
            const percent = Math.round(((i + 1) / fileQueue.length) * 100);
            progressBarFill.style.width = `${percent}%`;
            progressDetail.textContent = `Converting ${i + 1} of ${fileQueue.length}: ${file.name}`;

            try {
                const result = await convertImage(file, targetFormat);
                const outName = file.name.substring(0, file.name.lastIndexOf('.')) + '.' + targetFormat;
                convertedFiles.push({
                    name: outName,
                    blob: result.blob,
                    url: URL.createObjectURL(result.blob),
                    thumb: result.thumb,
                    size: result.blob.size
                });
            } catch (err) {
                console.error('Failed to convert file:', file.name, err);
            }
        }

        setTimeout(() => {
            progressOverlay.style.display = 'none';
            showSuccessUI();
        }, 300);
    });

    async function convertImage(file, format) {
        let standardBlob = file;
        const lowerName = file.name.toLowerCase();

        if (lowerName.endsWith('.heic') || lowerName.endsWith('.heif')) {
            if (typeof heic2any !== 'undefined') {
                const converted = await heic2any({ blob: file, toType: 'image/png' });
                standardBlob = Array.isArray(converted) ? converted[0] : converted;
            }
        }

        if (format === 'svg') {
            const base64Data = await readAsDataURL(standardBlob);
            const imgSize = await getImageDimensions(base64Data);
            const svgString = `<` + `?xml version="1.0" encoding="utf-8"?>
<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="${imgSize.width}px" height="${imgSize.height}px" viewBox="0 0 ${imgSize.width} ${imgSize.height}">
    <image width="${imgSize.width}" height="${imgSize.height}" href="${base64Data}"/>
</svg>`;
            return {
                blob: new Blob([svgString], { type: 'image/svg+xml' }),
                thumb: base64Data
            };
        }

        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onload = (e) => {
                const img = new Image();
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    canvas.width = img.naturalWidth;
                    canvas.height = img.naturalHeight;
                    const ctx = canvas.getContext('2d');

                    if (format === 'jpg' || format === 'jpeg') {
                        ctx.fillStyle = '#FFFFFF';
                        ctx.fillRect(0, 0, canvas.width, canvas.height);
                    }

                    ctx.drawImage(img, 0, 0);

                    let thumb = '';
                    try {
                        thumb = canvas.toDataURL('image/png');
                    } catch (e) {
                        thumb = e.target.result;
                    }

                    const mimeType = format === 'jpg' ? 'image/jpeg' : (format === 'webp' ? 'image/webp' : (format === 'avif' ? 'image/avif' : (format === 'gif' ? 'image/gif' : 'image/png')));
                    const quality = (format === 'jpg' || format === 'webp' || format === 'avif') ? 0.92 : undefined;

                    canvas.toBlob((blob) => {
                        if (blob) {
                            resolve({ blob: blob, thumb: thumb });
                        } else {
                            // Fallback to standard png blob if target format is unsupported by browser canvas
                            canvas.toBlob((fallbackBlob) => {
                                if (fallbackBlob) {
                                    resolve({ blob: fallbackBlob, thumb: thumb });
                                } else {
                                    reject(new Error('Canvas rasterization failed'));
                                }
                            }, 'image/png');
                        }
                    }, mimeType, quality);
                };
                img.onerror = () => reject(new Error('Failed to load image'));
                img.src = e.target.result;
            };
            reader.onerror = () => reject(new Error('Failed to read file'));
            reader.readAsDataURL(standardBlob);
        });
    }

    function readAsDataURL(blob) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onload = (e) => resolve(e.target.result);
            reader.onerror = reject;
            reader.readAsDataURL(blob);
        });
    }

    function getImageDimensions(dataUrl) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.onload = () => resolve({ width: img.naturalWidth, height: img.naturalHeight });
            img.onerror = reject;
            img.src = dataUrl;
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
            img.src = f.thumb || f.url;
            img.alt = f.name;
            img.onerror = function() {
                if (f.thumb && this.src !== f.thumb) {
                    this.src = f.thumb;
                }
            };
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
        progressDetail.textContent = 'Generating ZIP archive...';

        const content = await zip.generateAsync({ type: 'blob' });
        progressBarFill.style.width = '100%';

        const zipUrl = URL.createObjectURL(content);
        const a = document.createElement('a');
        a.href = zipUrl;
        a.download = `converted-${targetFormatSelect.value}-images.zip`;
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
