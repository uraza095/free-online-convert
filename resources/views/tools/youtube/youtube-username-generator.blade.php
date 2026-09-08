@extends('layouts.app', ['title' => 'YouTube Username Generator - Official @Handle Creator', 'platforms' => $platforms])

@section('content')
<style>
    .yungWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .yungHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .yungBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(255,0,0,0.12) 0%, rgba(200,0,0,0.08) 100%);
        color: #ff0000;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .yungTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .yungSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .yungCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .yungControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .yungControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .yungControls { grid-template-columns: 1fr; }
    }
    .yungGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .yungLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .yungInput, .yungSelect {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
    }
    .yungInput:focus, .yungSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .yungGenerateBtn {
        background: linear-gradient(135deg, #ff0000 0%, #cc0000 100%);
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        padding: 13px 24px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        justify-content: center;
        white-space: nowrap;
    }
    .yungGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Handles Output Grid */
    .yungHandlesGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
    @media(max-width: 768px) {
        .yungHandlesGrid { grid-template-columns: 1fr; }
    }
    .yungHandleCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.15s;
    }
    .yungHandleCard:hover {
        background: #ffffff;
        border-color: #ff0000;
        box-shadow: 0 4px 14px rgba(255,0,0,0.06);
        transform: translateY(-2px);
    }
    .yungHandleLeft {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .yungHandleTag {
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 2px 6px;
        border-radius: 4px;
        display: inline-block;
        width: fit-content;
    }
    .tagOfficial { background: rgba(37,99,235,0.1); color: #2563eb; }
    .tagClean { background: rgba(147,51,234,0.1); color: #9333ea; }
    .tagShort { background: rgba(16,185,129,0.1); color: #059669; }
    .tagBrand { background: rgba(234,88,12,0.1); color: #ea580c; }

    .yungHandleText {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }
    .yungUrlPreview {
        font-size: 12px;
        color: #64748b;
    }

    .yungCopyBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .yungCopyBtn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .yungGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .yungGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .yungGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="yungWrap">
    <div class="yungHeader">
        <div class="yungBadge"><i class="fab fa-youtube"></i> Official YouTube @Handle Generator</div>
        <h1 class="yungTitle">YouTube Username Generator</h1>
        <p class="yungSub">Generate clean, brandable YouTube @handles formatted to meet YouTube's official character requirements with instant channel URL previews.</p>
    </div>

    <div class="yungCard">
        <div class="yungControls">
            <div class="yungGroup">
                <label class="yungLabel">Target Keyword / Name</label>
                <input type="text" id="yungTopic" class="yungInput" placeholder="e.g. Alex, TechPulse, FitDaily..." value="Nexus Code">
            </div>

            <div class="yungGroup">
                <label class="yungLabel">Handle Style</label>
                <select id="yungStyle" class="yungSelect">
                    <option value="all" selected>All Handle Styles</option>
                    <option value="official">Official & Verified</option>
                    <option value="clean">Clean Minimalist</option>
                    <option value="creator">The Real / Original</option>
                    <option value="brand">Media & Production HQ</option>
                </select>
            </div>

            <div class="yungGroup">
                <label class="yungLabel">Include Separator</label>
                <select id="yungSep" class="yungSelect">
                    <option value="none" selected>No Separator (nexuscode)</option>
                    <option value="dot">Dot separator (nexus.code)</option>
                    <option value="underscore">Underscore (nexus_code)</option>
                </select>
            </div>

            <button type="button" id="yungGenerateBtn" class="yungGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Handles
            </button>
        </div>

        <!-- Generated Handles Grid -->
        <div id="yungContainer" class="yungHandlesGrid">
            <!-- Populated via JS -->
        </div>

        <div class="yungGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> Official YouTube @Handle Guidelines</h4>
            <ul class="yungGuideList">
                <li><strong>Character Limits:</strong> Handles must be between 3 and 30 characters long and can contain letters, numbers, periods (.), underscores (_), and hyphens (-).</li>
                <li><strong>Direct Channel URL:</strong> Your handle becomes your permanent URL (e.g. <code>youtube.com/@yourhandle</code>), making it easy to share across other social platforms and video descriptions.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('yungTopic');
    const styleSelect = document.getElementById('yungStyle');
    const sepSelect = document.getElementById('yungSep');
    const generateBtn = document.getElementById('yungGenerateBtn');
    const container = document.getElementById('yungContainer');

    function cleanWord(str) {
        return str.toLowerCase().replace(/[^a-z0-9]/g, '');
    }

    function formatWithSep(words, sep) {
        if (sep === 'dot') return words.join('.');
        if (sep === 'underscore') return words.join('_');
        return words.join('');
    }

    function generateHandles() {
        const raw = topicInput.value.trim() || 'nexus';
        const words = raw.split(/\s+/).map(cleanWord).filter(w => w.length > 0);
        const sep = sepSelect.value;
        const style = styleSelect.value;

        const base = formatWithSep(words, sep);

        const handleList = [
            // Official / Verified
            { style: 'official', tag: 'Official', cls: 'tagOfficial', handle: `@${base}official` },
            { style: 'official', tag: 'Official HQ', cls: 'tagOfficial', handle: `@${base}hq` },
            { style: 'official', tag: 'Verified Brand', cls: 'tagOfficial', handle: `@${base}tv` },

            // Clean Minimalist
            { style: 'clean', tag: 'Clean Handle', cls: 'tagClean', handle: `@${base}` },
            { style: 'clean', tag: 'Short & Punchy', cls: 'tagShort', handle: `@the${base}` },
            { style: 'clean', tag: 'Direct', cls: 'tagClean', handle: `@its${base}` },

            // The Real Creator
            { style: 'creator', tag: 'Real Creator', cls: 'tagBrand', handle: `@real${base}` },
            { style: 'creator', tag: 'Original', cls: 'tagBrand', handle: `@${base}original` },
            { style: 'creator', tag: 'Daily Channel', cls: 'tagBrand', handle: `@${base}daily` },

            // Media & Brand
            { style: 'brand', tag: 'Media Brand', cls: 'tagBrand', handle: `@${base}media` },
            { style: 'brand', tag: 'Studio', cls: 'tagBrand', handle: `@${base}studio` },
            { style: 'brand', tag: 'Network', cls: 'tagBrand', handle: `@${base}network` }
        ];

        const filtered = handleList.filter(item => {
            return (style === 'all' || item.style === style);
        });

        container.innerHTML = filtered.map(item => {
            const url = `youtube.com/${item.handle}`;

            return `
                <div class="yungHandleCard">
                    <div class="yungHandleLeft">
                        <span class="yungHandleTag ${item.cls}">${item.tag}</span>
                        <div class="yungHandleText">${item.handle}</div>
                        <div class="yungUrlPreview">${url}</div>
                    </div>
                    <button type="button" class="yungCopyBtn" onclick="copyHandle(this, '${item.handle}')">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
            `;
        }).join('');
    }

    window.copyHandle = function(btn, handle) {
        navigator.clipboard.writeText(handle).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    generateBtn.addEventListener('click', generateHandles);
    styleSelect.addEventListener('change', generateHandles);
    sepSelect.addEventListener('change', generateHandles);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateHandles();
    });

    generateHandles();
});
</script>
@endpush
@endsection
