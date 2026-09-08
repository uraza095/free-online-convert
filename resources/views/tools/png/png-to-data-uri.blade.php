@extends('layouts.app', ['title' => 'PNG to Data URI Converter - Embed PNG Directly in HTML/CSS', 'platforms' => $platforms])

@section('content')
<style>
    .pngUriWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngUriHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngUriBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(2, 132, 199, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngUriTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngUriSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngUriCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngUriDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngUriDropzone:hover, .pngUriDropzone.dragover {
        border-color: #0284c7;
        background: #f0f9ff;
    }
    .pngUriDropIcon {
        width: 64px;
        height: 64px;
        background: #e0f2fe;
        color: #0284c7;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Results Workspace */
    .pngUriWorkspace {
        display: none;
        margin-bottom: 24px;
    }
    .pngUriMetaRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 20px;
        font-size: 13px;
    }
    .pngUriMetaRow strong {
        color: #0f172a;
    }

    /* Format Tabs */
    .pngUriTabs {
        display: flex;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        margin-bottom: 16px;
        overflow-x: auto;
        padding-bottom: 2px;
    }
    .pngUriTabBtn {
        background: transparent;
        border: none;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        border-radius: 8px 8px 0 0;
        position: relative;
        white-space: nowrap;
        transition: all 0.15s;
    }
    .pngUriTabBtn.active {
        color: #0284c7;
        font-weight: 800;
    }
    .pngUriTabBtn.active::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        right: 0;
        height: 2px;
        background: #0284c7;
    }

    .pngUriCodeBox {
        position: relative;
        background: #0f172a;
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 16px;
    }
    .pngUriTextarea {
        width: 100%;
        height: 140px;
        background: transparent;
        border: none;
        color: #38bdf8;
        font-family: 'Fira Code', monospace;
        font-size: 12px;
        line-height: 1.6;
        resize: vertical;
        outline: none;
        word-break: break-all;
    }
    .pngUriCopyBtn {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        backdrop-filter: blur(4px);
        transition: background 0.15s;
    }
    .pngUriCopyBtn:hover {
        background: #0284c7;
    }

    .pngUriActionRow {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }
    .pngUriSaveBtn {
        background: #0284c7;
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-size: 13.5px;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background 0.15s;
    }
    .pngUriSaveBtn:hover {
        background: #0369a1;
    }

    .pngUriGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngUriGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngUriWrap">
    <div class="pngUriHeader">
        <div class="pngUriBadge"><i class="fas fa-code"></i> RFC 2397 Data URI Protocol Encoder</div>
        <h1 class="pngUriTitle">PNG to Data URI Converter</h1>
        <p class="pngUriSub">Convert PNG images into RFC 2397 compliant Data URIs for inline embedding inside HTML, CSS, SVG, JavaScript, Markdown, and JSON files without HTTP requests.</p>
    </div>

    <div class="pngUriCard">
        <!-- Dropzone -->
        <div class="pngUriDropzone" id="pngUriDropzone">
            <input type="file" id="pngUriFileInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            <div class="pngUriDropIcon"><i class="fas fa-file-code"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side base64 Data URI generation</p>
        </div>

        <!-- Workspace -->
        <div class="pngUriWorkspace" id="pngUriWorkspace">
            <!-- Metadata summary -->
            <div class="pngUriMetaRow">
                <div>
                    <strong>File:</strong> <span id="metaFileName">-</span> &bull; 
                    <strong>Dimensions:</strong> <span id="metaDimensions">0 &times; 0 px</span>
                </div>
                <div>
                    <strong>Original Size:</strong> <span id="metaOrigSize">0 KB</span> &bull; 
                    <strong>Data URI Size:</strong> <span id="metaUriSize" style="color: #0284c7;">0 KB (+33%)</span>
                </div>
            </div>

            <!-- Tabs -->
            <div class="pngUriTabs">
                <button type="button" class="pngUriTabBtn active" data-tab="datauri">Raw Data URI</button>
                <button type="button" class="pngUriTabBtn" data-tab="html">HTML &lt;img&gt;</button>
                <button type="button" class="pngUriTabBtn" data-tab="css">CSS Background</button>
                <button type="button" class="pngUriTabBtn" data-tab="js">JavaScript</button>
                <button type="button" class="pngUriTabBtn" data-tab="md">Markdown</button>
                <button type="button" class="pngUriTabBtn" data-tab="json">JSON</button>
            </div>

            <!-- Code Editor Box -->
            <div class="pngUriCodeBox">
                <textarea id="pngUriTextarea" class="pngUriTextarea" readonly></textarea>
                <button type="button" class="pngUriCopyBtn" id="copyCodeBtn">
                    <i class="fas fa-copy"></i> Copy Code
                </button>
            </div>

            <!-- Action buttons -->
            <div class="pngUriActionRow">
                <button type="button" class="pngUriSaveBtn" id="downloadTxtBtn">
                    <i class="fas fa-file-lines"></i> Download Data URI (.txt)
                </button>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pngUriGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Benefits of Inline Data URIs</h4>
            <ul class="pngUriGuideList">
                <li><strong>Zero Network Round-Trips:</strong> Eliminates separate HTTP GET requests by bundling images directly inside HTML, CSS stylesheets, or JSON payloads.</li>
                <li><strong>Single-File Distribution:</strong> Perfect for HTML email templates, offline documentation, component libraries, and self-contained widgets.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngUriDropzone');
    const fileInput = document.getElementById('pngUriFileInput');
    const workspace = document.getElementById('pngUriWorkspace');

    const metaFileName = document.getElementById('metaFileName');
    const metaDimensions = document.getElementById('metaDimensions');
    const metaOrigSize = document.getElementById('metaOrigSize');
    const metaUriSize = document.getElementById('metaUriSize');

    const tabBtns = document.querySelectorAll('.pngUriTabBtn');
    const textarea = document.getElementById('pngUriTextarea');
    const copyCodeBtn = document.getElementById('copyCodeBtn');
    const downloadTxtBtn = document.getElementById('downloadTxtBtn');

    let currentFile = null;
    let base64DataUri = '';
    let activeTab = 'datauri';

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
            handleFile(e.dataTransfer.files[0]);
        }
    });

    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            handleFile(this.files[0]);
        }
    });

    function handleFile(file) {
        if (!file.type.startsWith('image/')) {
            alert('Please select a valid image file.');
            return;
        }

        currentFile = file;
        metaFileName.textContent = file.name;
        metaOrigSize.textContent = formatBytes(file.size);

        const reader = new FileReader();
        reader.onload = function(e) {
            base64DataUri = e.target.result;
            metaUriSize.textContent = formatBytes(base64DataUri.length);

            const img = new Image();
            img.onload = function() {
                metaDimensions.textContent = `${img.naturalWidth} \u00D7 ${img.naturalHeight} px`;
                workspace.style.display = 'block';
                updateSnippet();
            };
            img.src = base64DataUri;
        };
        reader.readAsDataURL(file);
    }

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeTab = this.getAttribute('data-tab');
            updateSnippet();
        });
    });

    function updateSnippet() {
        if (!base64DataUri) return;

        let output = '';
        switch(activeTab) {
            case 'datauri':
                output = base64DataUri;
                break;
            case 'html':
                output = `<img src="${base64DataUri}" alt="${currentFile.name}">`;
                break;
            case 'css':
                output = `.element {\n  background-image: url("${base64DataUri}");\n  background-repeat: no-repeat;\n  background-size: contain;\n}`;
                break;
            case 'js':
                output = `const image = new Image();\nimage.src = "${base64DataUri}";\ndocument.body.appendChild(image);`;
                break;
            case 'md':
                output = `![${currentFile.name}](${base64DataUri})`;
                break;
            case 'json':
                output = JSON.stringify({
                    filename: currentFile.name,
                    data_uri: base64DataUri
                }, null, 2);
                break;
        }

        textarea.value = output;
    }

    copyCodeBtn.addEventListener('click', function() {
        if (!textarea.value) return;
        navigator.clipboard.writeText(textarea.value).then(() => {
            const orig = copyCodeBtn.innerHTML;
            copyCodeBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => copyCodeBtn.innerHTML = orig, 2000);
        });
    });

    downloadTxtBtn.addEventListener('click', function() {
        if (!base64DataUri) return;
        const blob = new Blob([base64DataUri], { type: 'text/plain;charset=utf-8' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        const name = currentFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${name}-data-uri.txt`;
        a.click();
    });
});
</script>
@endsection
