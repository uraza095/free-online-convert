@extends('layouts.app', ['title' => 'PNG Resolution Checker - Check DPI, PPI, Tier & Display Suitability', 'platforms' => $platforms])

@section('content')
<style>
    .pngResWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngResHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngResBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(37, 99, 235, 0.15) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngResTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngResSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngResCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngResDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngResDropzone:hover, .pngResDropzone.dragover {
        border-color: #2563eb;
        background: #eff6ff;
    }
    .pngResDropIcon {
        width: 64px;
        height: 64px;
        background: #dbeafe;
        color: #2563eb;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Workspace */
    .pngResWorkspace {
        display: none;
    }

    /* Hero Resolution Classification */
    .resHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .resTierBadge {
        background: #2563eb;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 4px 10px;
        border-radius: 6px;
        display: inline-block;
        margin-bottom: 6px;
    }
    .resTierTitle {
        font-size: 26px;
        font-weight: 900;
        letter-spacing: -0.02em;
    }
    .resTierDim {
        font-size: 14px;
        color: #94a3b8;
        font-family: monospace;
    }

    /* Detail Grid */
    .detailGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .detailCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .detailVal {
        font-size: 18px;
        font-weight: 900;
        color: #2563eb;
        font-family: monospace;
        margin-bottom: 2px;
    }
    .detailLabel {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
    }

    /* Display Suitability */
    .suitabilityBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 20px;
    }
    .suitRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #e2e8f0;
        font-size: 13.5px;
    }
    .suitRow:last-child { border-bottom: none; }
    .badgeOk {
        background: #dcfce7;
        color: #15803d;
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 99px;
        font-weight: 800;
    }
    .badgeLow {
        background: #fee2e2;
        color: #b91c1c;
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 99px;
        font-weight: 800;
    }

    .pngResGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngResGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngResWrap">
    <div class="pngResHeader">
        <div class="pngResBadge"><i class="fas fa-tv"></i> Display Standards & pHYs Chunk Inspector</div>
        <h1 class="pngResTitle">PNG Resolution Checker</h1>
        <p class="pngResSub">Analyze PNG resolution quality standards (4K, 1080p Full HD, 720p HD), embedded pHYs DPI metadata, pixel densities, and Retina display scaling readiness.</p>
    </div>

    <div class="pngResCard">
        <!-- Dropzone -->
        <div class="pngResDropzone" id="pngResDropzone">
            <input type="file" id="pngResFileInput" accept="image/png,.png,image/*" style="display: none;">
            <div class="pngResDropIcon"><i class="fas fa-desktop"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px;">Upload any PNG image to check its resolution tier and display rating</p>
            <button type="button" class="btn btn-primary" onclick="event.stopPropagation(); document.getElementById('pngResFileInput').click();" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: #2563eb; color: #fff; font-size: 14px; font-weight: 700; border: none; border-radius: 10px; cursor: pointer; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);">
                <i class="fas fa-file-arrow-up"></i> Choose PNG File
            </button>
        </div>

        <!-- Workspace -->
        <div class="pngResWorkspace" id="pngResWorkspace">
            <!-- Hero Classification -->
            <div class="resHeroCard">
                <div>
                    <span class="resTierBadge" id="resTierBadge">Full HD</span>
                    <div class="resTierTitle" id="resTierTitle">1080p Standard</div>
                    <div class="resTierDim" id="resTierDim">1920 \u00D7 1080 px</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 32px; font-weight: 900; color: #38bdf8;" id="resMpVal">2.07 MP</div>
                    <div style="font-size: 12px; color: #94a3b8; font-weight: 700;">Total Pixel Payload</div>
                </div>
            </div>

            <!-- Detail Grid -->
            <div class="detailGrid">
                <div class="detailCard">
                    <div class="detailVal" id="detailDpi">72 DPI</div>
                    <div class="detailLabel">Embedded / Web DPI</div>
                </div>
                <div class="detailCard">
                    <div class="detailVal" id="detailPixels">0 px</div>
                    <div class="detailLabel">Total Pixels</div>
                </div>
                <div class="detailCard">
                    <div class="detailVal" id="detailOrientation">Landscape</div>
                    <div class="detailLabel">Orientation</div>
                </div>
                <div class="detailCard">
                    <div class="detailVal" id="detailFileSize">0 KB</div>
                    <div class="detailLabel">File Byte Size</div>
                </div>
            </div>

            <!-- Display Suitability -->
            <div class="suitabilityBox">
                <h4 style="margin: 0 0 12px; font-size: 14px; color: #0f172a; font-weight: 800;"><i class="fas fa-layer-group" style="color: #2563eb;"></i> Display & Retina Asset Suitability</h4>
                <div class="suitRow">
                    <div><strong>Standard 1x Web Display</strong> <span style="color: #64748b; font-size: 12px;">(Non-Retina screens & standard web pages)</span></div>
                    <div id="suit1x"><span class="badgeOk"><i class="fas fa-check"></i> Crisp & Optimal</span></div>
                </div>
                <div class="suitRow">
                    <div><strong>Apple Retina 2x Display (@2x)</strong> <span style="color: #64748b; font-size: 12px;">(MacBook Pro, iPhone, iPad screens)</span></div>
                    <div id="suit2x"><span class="badgeOk"><i class="fas fa-check"></i> Supported</span></div>
                </div>
                <div class="suitRow">
                    <div><strong>Ultra HiDPI 3x Display (@3x)</strong> <span style="color: #64748b; font-size: 12px;">(OLED flagship smartphones & 4K monitors)</span></div>
                    <div id="suit3x"><span class="badgeOk"><i class="fas fa-check"></i> Supported</span></div>
                </div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pngResGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #2563eb;"></i> Resolution Quality Tiers</h4>
            <ul class="pngResGuideList">
                <li><strong>4K / UHD (3840 &times; 2160):</strong> Ultra-high resolution ideal for wallpaper backgrounds, high-end commercial websites, and large-format digital signage.</li>
                <li><strong>Retina (@2x / @3x) Guidelines:</strong> Modern mobile devices pack 2 to 3 physical hardware pixels into every 1 CSS pixel point, requiring higher resolution source assets.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngResDropzone');
    const fileInput = document.getElementById('pngResFileInput');
    const workspace = document.getElementById('pngResWorkspace');

    const resTierBadge = document.getElementById('resTierBadge');
    const resTierTitle = document.getElementById('resTierTitle');
    const resTierDim = document.getElementById('resTierDim');
    const resMpVal = document.getElementById('resMpVal');

    const detailDpi = document.getElementById('detailDpi');
    const detailPixels = document.getElementById('detailPixels');
    const detailOrientation = document.getElementById('detailOrientation');
    const detailFileSize = document.getElementById('detailFileSize');

    const suit1x = document.getElementById('suit1x');
    const suit2x = document.getElementById('suit2x');
    const suit3x = document.getElementById('suit3x');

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

    function formatBytes(bytes, decimals = 1) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

    // Try parsing pHYs chunk for DPI
    function parseDpiFromPng(buffer) {
        const view = new DataView(buffer);
        let offset = 8; // skip PNG signature
        while (offset < buffer.byteLength - 8) {
            const length = view.getUint32(offset);
            const type = String.fromCharCode(
                view.getUint8(offset + 4),
                view.getUint8(offset + 5),
                view.getUint8(offset + 6),
                view.getUint8(offset + 7)
            );
            if (type === 'pHYs' && length >= 9) {
                const ppuX = view.getUint32(offset + 8);
                const unit = view.getUint8(offset + 16);
                if (unit === 1) { // 1 = meters
                    const dpi = Math.round(ppuX * 0.0254);
                    return dpi;
                }
            }
            offset += 12 + length;
        }
        return 72; // Default screen DPI
    }

    function handleFile(file) {
        if (!file.type.startsWith('image/')) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            const buffer = e.target.result;
            const dpi = parseDpiFromPng(buffer);

            const blobUrl = URL.createObjectURL(file);
            const img = new Image();
            img.onload = function() {
                const w = img.naturalWidth;
                const h = img.naturalHeight;
                const totalPx = w * h;
                const mp = (totalPx / 1000000).toFixed(2);

                // Resolution classification
                let tier = 'Standard SD';
                let tierBadge = 'SD';
                if (w >= 7680 || h >= 4320) {
                    tier = '8K Ultra HD'; tierBadge = '8K UHD';
                } else if (w >= 3840 || h >= 2160) {
                    tier = '4K Ultra HD'; tierBadge = '4K UHD';
                } else if (w >= 2560 || h >= 1440) {
                    tier = '2K Quad HD (1440p)'; tierBadge = '2K QHD';
                } else if (w >= 1920 || h >= 1080) {
                    tier = 'Full HD (1080p)'; tierBadge = '1080p FHD';
                } else if (w >= 1280 || h >= 720) {
                    tier = 'High Definition (720p)'; tierBadge = '720p HD';
                }

                resTierTitle.textContent = tier;
                resTierBadge.textContent = tierBadge;
                resTierDim.textContent = `${w.toLocaleString()} \u00D7 ${h.toLocaleString()} px`;
                resMpVal.textContent = `${mp} MP`;

                detailDpi.textContent = `${dpi} DPI`;
                detailPixels.textContent = totalPx.toLocaleString();
                detailOrientation.textContent = w > h ? 'Landscape (Horizontal)' : (w < h ? 'Portrait (Vertical)' : 'Square (1:1)');
                detailFileSize.textContent = formatBytes(file.size);

                // Retina suitability
                suit1x.innerHTML = w >= 600 ? '<span class="badgeOk"><i class="fas fa-check"></i> Crisp & Optimal</span>' : '<span class="badgeLow">Low Resolution</span>';
                suit2x.innerHTML = w >= 1200 ? '<span class="badgeOk"><i class="fas fa-check"></i> Retina 2x Ready</span>' : '<span class="badgeLow">May Blur on Retina</span>';
                suit3x.innerHTML = w >= 1800 ? '<span class="badgeOk"><i class="fas fa-check"></i> Super Retina 3x Ready</span>' : '<span class="badgeLow">Pixelated on 3x</span>';

                workspace.style.display = 'block';
            };
            img.src = blobUrl;
        };
        reader.readAsArrayBuffer(file);
    }
});
</script>
@endsection
