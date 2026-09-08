@extends('layouts.app', ['title' => 'PNG to Base64 HTML Generator - Embed PNG Images Directly in HTML', 'platforms' => $platforms])

@section('content')
<style>
    .b64HtmlWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .b64HtmlHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .b64HtmlBadge {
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
    .b64HtmlTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .b64HtmlSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .b64HtmlCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .b64HtmlDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .b64HtmlDropzone:hover, .b64HtmlDropzone.dragover {
        border-color: #0284c7;
        background: #f0f9ff;
    }
    .b64HtmlDropIcon {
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

    /* Workspace */
    .b64HtmlWorkspace {
        display: none;
    }

    /* Snippet Box */
    .snippetCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 16px;
    }
    .snippetHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .snippetTitle {
        font-size: 13.5px;
        font-weight: 800;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .snippetCode {
        background: #0f172a;
        color: #f8fafc;
        font-family: monospace;
        font-size: 12px;
        padding: 12px;
        border-radius: 10px;
        max-height: 120px;
        overflow-y: auto;
        white-space: pre-wrap;
        word-break: break-all;
        margin: 0;
    }
    .copyBtn {
        background: #0284c7;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .copyBtn:hover { background: #0369a1; }

    .statsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }
    .statItem {
        background: #f1f5f9;
        border-radius: 10px;
        padding: 12px;
        text-align: center;
    }
    .statVal {
        font-size: 16px;
        font-weight: 800;
        color: #0284c7;
    }
    .statLabel {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
    }

    .b64HtmlGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .b64HtmlGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="b64HtmlWrap">
    <div class="b64HtmlHeader">
        <div class="b64HtmlBadge"><i class="fas fa-code"></i> Direct Inline Image Embedder</div>
        <h1 class="b64HtmlTitle">PNG to Base64 HTML Generator</h1>
        <p class="b64HtmlSub">Instantly encode PNG images into Base64 Data URIs with ready-to-copy HTML <code>&lt;img&gt;</code> tags, CSS backgrounds, Favicon links, and JavaScript snippets.</p>
    </div>

    <div class="b64HtmlCard">
        <!-- Dropzone -->
        <div class="b64HtmlDropzone" id="b64HtmlDropzone">
            <input type="file" id="b64HtmlFileInput" accept="image/png,.png" style="display: none;">
            <div class="b64HtmlDropIcon"><i class="fas fa-file-code"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload any PNG image to generate Base64 HTML code</p>
        </div>

        <!-- Workspace -->
        <div class="b64HtmlWorkspace" id="b64HtmlWorkspace">
            <!-- Stats -->
            <div class="statsGrid">
                <div class="statItem">
                    <div class="statVal" id="statDim">-</div>
                    <div class="statLabel">Dimensions</div>
                </div>
                <div class="statItem">
                    <div class="statVal" id="statOrigSize">-</div>
                    <div class="statLabel">Original Size</div>
                </div>
                <div class="statItem">
                    <div class="statVal" id="statB64Size">-</div>
                    <div class="statLabel">Base64 Length</div>
                </div>
            </div>

            <!-- Snippets -->
            <div class="snippetCard">
                <div class="snippetHeader">
                    <span class="snippetTitle"><i class="fab fa-html5" style="color: #ea580c;"></i> HTML &lt;img&gt; Tag</span>
                    <button type="button" class="copyBtn" onclick="copySnippet('codeImg')"><i class="fas fa-copy"></i> Copy</button>
                </div>
                <pre class="snippetCode" id="codeImg"></pre>
            </div>

            <div class="snippetCard">
                <div class="snippetHeader">
                    <span class="snippetTitle"><i class="fab fa-css3-alt" style="color: #2563eb;"></i> CSS background-image</span>
                    <button type="button" class="copyBtn" onclick="copySnippet('codeCss')"><i class="fas fa-copy"></i> Copy</button>
                </div>
                <pre class="snippetCode" id="codeCss"></pre>
            </div>

            <div class="snippetCard">
                <div class="snippetHeader">
                    <span class="snippetTitle"><i class="fas fa-link" style="color: #059669;"></i> HTML Favicon &lt;link&gt;</span>
                    <button type="button" class="copyBtn" onclick="copySnippet('codeFavicon')"><i class="fas fa-copy"></i> Copy</button>
                </div>
                <pre class="snippetCode" id="codeFavicon"></pre>
            </div>

            <div class="snippetCard">
                <div class="snippetHeader">
                    <span class="snippetTitle"><i class="fab fa-js" style="color: #ca8a04;"></i> JavaScript Image Object</span>
                    <button type="button" class="copyBtn" onclick="copySnippet('codeJs')"><i class="fas fa-copy"></i> Copy</button>
                </div>
                <pre class="snippetCode" id="codeJs"></pre>
            </div>

            <div class="snippetCard">
                <div class="snippetHeader">
                    <span class="snippetTitle"><i class="fab fa-markdown" style="color: #9333ea;"></i> Markdown Embed</span>
                    <button type="button" class="copyBtn" onclick="copySnippet('codeMd')"><i class="fas fa-copy"></i> Copy</button>
                </div>
                <pre class="snippetCode" id="codeMd"></pre>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="b64HtmlGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Benefits of Base64 HTML Embedding</h4>
            <ul class="b64HtmlGuideList">
                <li><strong>Zero HTTP Requests:</strong> Small UI icons, badges, and logos embedded directly into HTML/CSS eliminate server round-trips for faster load times.</li>
                <li><strong>Offline Reliability:</strong> Self-contained documentation, single-file HTML reports, and emails render perfectly without internet access or CDN hosting.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('b64HtmlDropzone');
    const fileInput = document.getElementById('b64HtmlFileInput');
    const workspace = document.getElementById('b64HtmlWorkspace');

    const statDim = document.getElementById('statDim');
    const statOrigSize = document.getElementById('statOrigSize');
    const statB64Size = document.getElementById('statB64Size');

    const codeImg = document.getElementById('codeImg');
    const codeCss = document.getElementById('codeCss');
    const codeFavicon = document.getElementById('codeFavicon');
    const codeJs = document.getElementById('codeJs');
    const codeMd = document.getElementById('codeMd');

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
                statOrigSize.textContent = formatBytes(file.size);
                statB64Size.textContent = `${dataUrl.length.toLocaleString()} chars`;

                codeImg.textContent = `<img src="${dataUrl}" width="${w}" height="${h}" alt="${file.name}" style="max-width: 100%; height: auto;" />`;
                codeCss.textContent = `.custom-element {\n  background-image: url("${dataUrl}");\n  background-size: contain;\n  background-repeat: no-repeat;\n  width: ${w}px;\n  height: ${h}px;\n}`;
                codeFavicon.textContent = `<link rel="icon" type="image/png" href="${dataUrl}">`;
                codeJs.textContent = `const img = new Image();\nimg.src = "${dataUrl}";\ndocument.body.appendChild(img);`;
                codeMd.textContent = `![${file.name}](${dataUrl})`;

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
});
</script>
@endsection
