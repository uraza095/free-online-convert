@extends('layouts.app', ['title' => 'PNG to HTML Converter - Convert PNG to HTML Code & Data URIs', 'platforms' => $platforms])

@section('content')
<style>
    .pngHtmlWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngHtmlHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngHtmlBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(249, 115, 22, 0.15) 0%, rgba(234, 88, 12, 0.15) 100%);
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngHtmlTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngHtmlSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngHtmlCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngHtmlDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngHtmlDropzone:hover, .pngHtmlDropzone.dragover {
        border-color: #ea580c;
        background: #fff7ed;
    }
    .pngHtmlDropIcon {
        width: 64px;
        height: 64px;
        background: #ffedd5;
        color: #ea580c;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Workspace */
    .pngHtmlWorkspace {
        display: none;
    }
    .gridTwoCol {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media (max-width: 768px) {
        .gridTwoCol { grid-template-columns: 1fr; }
    }

    /* Preview box */
    .previewBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 240px;
        position: relative;
        overflow: auto;
    }
    .previewImg {
        max-width: 100%;
        max-height: 220px;
        object-fit: contain;
        border-radius: 8px;
    }

    /* Code Box */
    .codeContainer {
        position: relative;
        background: #0f172a;
        border-radius: 14px;
        padding: 16px;
        color: #f8fafc;
        font-family: monospace;
        font-size: 12.5px;
        line-height: 1.5;
        max-height: 320px;
        overflow-y: auto;
    }
    .codeHeaderActions {
        position: absolute;
        top: 10px;
        right: 10px;
        display: flex;
        gap: 8px;
    }
    .actionBtn {
        background: #ea580c;
        color: #ffffff;
        border: none;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 700;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .actionBtn:hover { background: #c2410c; }
    .secBtn {
        background: #334155;
    }
    .secBtn:hover { background: #475569; }

    .pngHtmlGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngHtmlGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngHtmlWrap">
    <div class="pngHtmlHeader">
        <div class="pngHtmlBadge"><i class="fab fa-html5"></i> PNG to HTML Embed & Canvas Generator</div>
        <h1 class="pngHtmlTitle">PNG to HTML Converter</h1>
        <p class="pngHtmlSub">Convert PNG images into self-contained Base64 <code>&lt;img&gt;</code> tags, HTML5 <code>&lt;canvas&gt;</code> scripts, pure HTML pixel tables, or responsive <code>&lt;picture&gt;</code> elements with 1-click code copying and file export.</p>
    </div>

    <div class="pngHtmlCard">
        <!-- Dropzone -->
        <div class="pngHtmlDropzone" id="pngHtmlDropzone">
            <input type="file" id="pngHtmlFileInput" accept="image/png,.png" style="display: none;">
            <div class="pngHtmlDropIcon"><i class="fab fa-html5"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload any PNG image to generate embedding HTML markup</p>
        </div>

        <!-- Workspace -->
        <div class="pngHtmlWorkspace" id="pngHtmlWorkspace">
            <!-- Format selector -->
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; margin-bottom: 20px;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px;">
                    <div>
                        <label style="font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">HTML Code Format</label>
                        <select id="htmlModeSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                            <option value="base64-img" selected>Inline Base64 &lt;img src="data:..."&gt;</option>
                            <option value="canvas-js">HTML5 &lt;canvas&gt; with JavaScript Loader</option>
                            <option value="picture-tag">Responsive &lt;picture&gt; with WebP Fallback</option>
                            <option value="table-art">HTML Table Pixel Art (&lt;table&gt;&lt;td&gt;)</option>
                            <option value="full-doc">Standalone HTML Document (.html page)</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Image Alt Text</label>
                        <input type="text" id="altTextInput" value="Embedded PNG graphic" class="form-control" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                    </div>
                </div>
            </div>

            <!-- Preview & Code -->
            <div class="gridTwoCol">
                <div>
                    <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 10px;">Live Preview</h4>
                    <div class="previewBox" id="previewContainer">
                        <img id="previewImg" class="previewImg" alt="preview">
                    </div>
                </div>

                <div>
                    <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 10px;">Generated HTML Markup</h4>
                    <div class="codeContainer">
                        <div class="codeHeaderActions">
                            <button type="button" class="actionBtn secBtn" id="downloadHtmlBtn"><i class="fas fa-download"></i> Save .html</button>
                            <button type="button" class="actionBtn" id="copyCodeBtn"><i class="fas fa-copy"></i> Copy HTML</button>
                        </div>
                        <pre id="htmlCodeOutput" style="margin: 0; white-space: pre-wrap; word-break: break-all; padding-top: 24px;"></pre>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pngHtmlGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #ea580c;"></i> Why Convert PNG to HTML?</h4>
            <ul class="pngHtmlGuideList">
                <li><strong>Zero-Asset HTML Newsletters & Emails:</strong> Inline Base64 Data URIs embed graphics directly into HTML body tags so images display without needing external hosting.</li>
                <li><strong>HTML5 Canvas Direct Rendering:</strong> Great for games, data visualization widgets, and interactive canvas graphics.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngHtmlDropzone');
    const fileInput = document.getElementById('pngHtmlFileInput');
    const workspace = document.getElementById('pngHtmlWorkspace');

    const htmlModeSelect = document.getElementById('htmlModeSelect');
    const altTextInput = document.getElementById('altTextInput');

    const previewContainer = document.getElementById('previewContainer');
    const previewImg = document.getElementById('previewImg');
    const htmlCodeOutput = document.getElementById('htmlCodeOutput');
    const copyCodeBtn = document.getElementById('copyCodeBtn');
    const downloadHtmlBtn = document.getElementById('downloadHtmlBtn');

    let currentImg = null;
    let currentDataUrl = '';
    let currentFileName = 'image.png';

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
        currentFileName = file.name;

        const reader = new FileReader();
        reader.onload = function(e) {
            currentDataUrl = e.target.result;
            const img = new Image();
            img.onload = function() {
                currentImg = img;
                previewImg.src = currentDataUrl;
                workspace.style.display = 'block';
                generateHtml();
            };
            img.src = currentDataUrl;
        };
        reader.readAsDataURL(file);
    }

    htmlModeSelect.addEventListener('change', generateHtml);
    altTextInput.addEventListener('input', generateHtml);

    function generateHtml() {
        if (!currentImg) return;

        const mode = htmlModeSelect.value;
        const alt = altTextInput.value.trim() || 'Embedded Image';
        const w = currentImg.naturalWidth;
        const h = currentImg.naturalHeight;

        let code = '';

        if (mode === 'base64-img') {
            code = `<img src="${currentDataUrl}" width="${w}" height="${h}" alt="${alt}" loading="lazy" style="max-width: 100%; height: auto;" />`;
        } else if (mode === 'canvas-js') {
            code = `<!-- HTML5 Canvas Rendering -->\n<canvas id="pngCanvas" width="${w}" height="${h}" style="max-width: 100%;"></canvas>\n\n<script>\n(function() {\n  const canvas = document.getElementById('pngCanvas');\n  const ctx = canvas.getContext('2d');\n  const img = new Image();\n  img.onload = function() {\n    ctx.drawImage(img, 0, 0, ${w}, ${h});\n  };\n  img.src = "${currentDataUrl}";\n})();\n<\/script>`;
        } else if (mode === 'picture-tag') {
            const baseName = currentFileName.replace(/\.[^/.]+$/, "");
            code = `<picture>\n  <source srcset="${baseName}.webp" type="image/webp">\n  <source srcset="${baseName}.png" type="image/png">\n  <img src="${currentDataUrl}" width="${w}" height="${h}" alt="${alt}" loading="lazy" style="max-width: 100%; height: auto;" />\n</picture>`;
        } else if (mode === 'table-art') {
            // Downsample to max 32x32 for table art
            const maxDim = 32;
            let sampleW = w;
            let sampleH = h;
            if (sampleW > maxDim || sampleH > maxDim) {
                const scale = Math.min(maxDim / sampleW, maxDim / sampleH);
                sampleW = Math.max(1, Math.round(sampleW * scale));
                sampleH = Math.max(1, Math.round(sampleH * scale));
            }

            const canvas = document.createElement('canvas');
            canvas.width = sampleW;
            canvas.height = sampleH;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(currentImg, 0, 0, sampleW, sampleH);
            const imgData = ctx.getImageData(0, 0, sampleW, sampleH).data;

            let tableHtml = `<table cellpadding="0" cellspacing="0" style="border-collapse: collapse; line-height: 0;">\n`;
            for (let y = 0; y < sampleH; y++) {
                tableHtml += `  <tr>\n`;
                for (let x = 0; x < sampleW; x++) {
                    const idx = (y * sampleW + x) * 4;
                    const r = imgData[idx];
                    const g = imgData[idx + 1];
                    const b = imgData[idx + 2];
                    const a = imgData[idx + 3] / 255;
                    const color = a > 0.05 ? `rgb(${r},${g},${b})` : 'transparent';
                    tableHtml += `    <td style="width: 4px; height: 4px; background: ${color};"></td>\n`;
                }
                tableHtml += `  </tr>\n`;
            }
            tableHtml += `</table>`;
            code = tableHtml;
        } else if (mode === 'full-doc') {
            code = `<!DOCTYPE html>\n<html lang="en">\n<head>\n  <meta charset="UTF-8">\n  <meta name="viewport" content="width=device-width, initial-scale=1.0">\n  <title>${alt}</title>\n  <style>\n    body { margin: 0; padding: 20px; display: flex; justify-content: center; align-items: center; min-height: 100vh; background: #0f172a; font-family: sans-serif; }\n    .image-card { background: #ffffff; padding: 16px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); text-align: center; }\n    img { max-width: 100%; height: auto; border-radius: 8px; }\n  </style>\n</head>\n<body>\n  <div class="image-card">\n    <img src="${currentDataUrl}" width="${w}" height="${h}" alt="${alt}">\n  </div>\n</body>\n</html>`;
        }

        htmlCodeOutput.textContent = code;
    }

    copyCodeBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(htmlCodeOutput.textContent).then(() => {
            copyCodeBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => {
                copyCodeBtn.innerHTML = '<i class="fas fa-copy"></i> Copy HTML';
            }, 2000);
        });
    });

    downloadHtmlBtn.addEventListener('click', function() {
        const code = htmlCodeOutput.textContent;
        const blob = new Blob([code], { type: 'text/html' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        const baseName = currentFileName.replace(/\.[^/.]+$/, "");
        a.download = `${baseName}_embedded.html`;
        a.click();
    });
});
</script>
@endsection
