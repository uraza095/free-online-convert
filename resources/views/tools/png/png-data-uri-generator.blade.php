@extends('layouts.app', ['title' => 'PNG Data URI Generator - Convert PNG Images to Data URI Scheme', 'platforms' => $platforms])

@section('content')
<style>
    .dataUriWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .dataUriHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .dataUriBadge {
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
    .dataUriTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .dataUriSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .dataUriCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .dataUriDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .dataUriDropzone:hover, .dataUriDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .dataUriDropIcon {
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
    .dataUriWorkspace {
        display: none;
    }

    .metaGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }
    .metaItem {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px;
        text-align: center;
    }
    .metaVal {
        font-size: 16px;
        font-weight: 800;
        color: #059669;
    }
    .metaLabel {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
    }

    .codeBox {
        position: relative;
        background: #0f172a;
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 16px;
    }
    .codeHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .codeTitle {
        color: #e2e8f0;
        font-size: 13px;
        font-weight: 800;
    }
    .codeText {
        color: #f8fafc;
        font-family: monospace;
        font-size: 12px;
        margin: 0;
        max-height: 140px;
        overflow-y: auto;
        white-space: pre-wrap;
        word-break: break-all;
    }
    .btnGroup {
        display: flex;
        gap: 8px;
    }
    .actionBtn {
        background: #059669;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .actionBtn:hover { background: #047857; }
    .secBtn {
        background: #334155;
    }
    .secBtn:hover { background: #475569; }

    .dataUriGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .dataUriGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="dataUriWrap">
    <div class="dataUriHeader">
        <div class="dataUriBadge"><i class="fas fa-link"></i> RFC 2397 Data URI Scheme Encoder</div>
        <h1 class="dataUriTitle">PNG Data URI Generator</h1>
        <p class="dataUriSub">Convert PNG images into <code>data:image/png;base64,...</code> URI strings ready for web applications, CSS stylesheets, HTML templates, and JSON payloads.</p>
    </div>

    <div class="dataUriCard">
        <!-- Dropzone -->
        <div class="dataUriDropzone" id="dataUriDropzone">
            <input type="file" id="dataUriFileInput" accept="image/png,.png" style="display: none;">
            <div class="dataUriDropIcon"><i class="fas fa-file-invoice"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload any PNG image to generate a formatted Data URI</p>
        </div>

        <!-- Workspace -->
        <div class="dataUriWorkspace" id="dataUriWorkspace">
            <!-- Stats -->
            <div class="metaGrid">
                <div class="metaItem">
                    <div class="metaVal" id="statDim">-</div>
                    <div class="metaLabel">Resolution</div>
                </div>
                <div class="metaItem">
                    <div class="metaVal" id="statFileSize">-</div>
                    <div class="metaLabel">File Size</div>
                </div>
                <div class="metaItem">
                    <div class="metaVal" id="statUriLength">-</div>
                    <div class="metaLabel">Data URI Length</div>
                </div>
                <div class="metaItem">
                    <div class="metaVal" id="statMime">image/png</div>
                    <div class="metaLabel">MIME Type</div>
                </div>
            </div>

            <!-- Code 1: Raw URI -->
            <div class="codeBox">
                <div class="codeHeader">
                    <span class="codeTitle"><i class="fas fa-terminal" style="color: #10b981;"></i> Raw Data URI String</span>
                    <div class="btnGroup">
                        <button type="button" class="actionBtn secBtn" onclick="downloadTxt('rawUriCode', 'data_uri.txt')"><i class="fas fa-download"></i> .txt</button>
                        <button type="button" class="actionBtn" onclick="copySnippet('rawUriCode')"><i class="fas fa-copy"></i> Copy</button>
                    </div>
                </div>
                <pre class="codeText" id="rawUriCode"></pre>
            </div>

            <!-- Code 2: HTML Image Tag -->
            <div class="codeBox">
                <div class="codeHeader">
                    <span class="codeTitle"><i class="fab fa-html5" style="color: #ea580c;"></i> HTML Image Tag</span>
                    <button type="button" class="actionBtn" onclick="copySnippet('htmlTagCode')"><i class="fas fa-copy"></i> Copy</button>
                </div>
                <pre class="codeText" id="htmlTagCode"></pre>
            </div>

            <!-- Code 3: CSS Background -->
            <div class="codeBox">
                <div class="codeHeader">
                    <span class="codeTitle"><i class="fab fa-css3-alt" style="color: #3b82f6;"></i> CSS Background Property</span>
                    <button type="button" class="actionBtn" onclick="copySnippet('cssBgCode')"><i class="fas fa-copy"></i> Copy</button>
                </div>
                <pre class="codeText" id="cssBgCode"></pre>
            </div>

            <!-- Code 4: React / JSX -->
            <div class="codeBox">
                <div class="codeHeader">
                    <span class="codeTitle"><i class="fab fa-react" style="color: #06b6d4;"></i> React / JSX &lt;img&gt;</span>
                    <button type="button" class="actionBtn" onclick="copySnippet('reactJsxCode')"><i class="fas fa-copy"></i> Copy</button>
                </div>
                <pre class="codeText" id="reactJsxCode"></pre>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="dataUriGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> About RFC 2397 Data URIs</h4>
            <ul class="dataUriGuideList">
                <li><strong>Format Standard:</strong> <code>data:[&lt;mediatype&gt;][;base64],&lt;data&gt;</code> allows embedding PNG binaries directly inside text-based documents.</li>
                <li><strong>Browser Compatibility:</strong> Supported across 100% of modern desktop and mobile browsers, email clients, and web rendering engines.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('dataUriDropzone');
    const fileInput = document.getElementById('dataUriFileInput');
    const workspace = document.getElementById('dataUriWorkspace');

    const statDim = document.getElementById('statDim');
    const statFileSize = document.getElementById('statFileSize');
    const statUriLength = document.getElementById('statUriLength');

    const rawUriCode = document.getElementById('rawUriCode');
    const htmlTagCode = document.getElementById('htmlTagCode');
    const cssBgCode = document.getElementById('cssBgCode');
    const reactJsxCode = document.getElementById('reactJsxCode');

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
        if (!file.type.startsWith('image/')) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            const dataUrl = e.target.result;
            const img = new Image();
            img.onload = function() {
                const w = img.naturalWidth;
                const h = img.naturalHeight;

                statDim.textContent = `${w} \u00D7 ${h} px`;
                statFileSize.textContent = formatBytes(file.size);
                statUriLength.textContent = `${dataUrl.length.toLocaleString()} chars`;

                rawUriCode.textContent = dataUrl;
                htmlTagCode.textContent = `<img src="${dataUrl}" width="${w}" height="${h}" alt="${file.name}" />`;
                cssBgCode.textContent = `background-image: url("${dataUrl}");`;
                reactJsxCode.textContent = `<img src="${dataUrl}" width={${w}} height={${h}} alt="${file.name}" />`;

                workspace.style.display = 'block';
            };
            img.src = dataUrl;
        };
        reader.readAsDataURL(file);
    }

    window.copySnippet = function(id) {
        const text = document.getElementById(id).textContent;
        navigator.clipboard.writeText(text).then(() => {
            const btn = event.currentTarget;
            const original = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => {
                btn.innerHTML = original;
            }, 2000);
        });
    };

    window.downloadTxt = function(id, filename) {
        const text = document.getElementById(id).textContent;
        const blob = new Blob([text], { type: 'text/plain' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = filename;
        a.click();
    };
});
</script>
@endsection
