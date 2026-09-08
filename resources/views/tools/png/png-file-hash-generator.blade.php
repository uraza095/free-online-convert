@extends('layouts.app', ['title' => 'PNG File Hash Generator - Compute SHA256, MD5, SHA1 & CRC32 Hashes', 'platforms' => $platforms])

@section('content')
<style>
    .pngHashWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngHashHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngHashBadge {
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
    .pngHashTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngHashSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngHashCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngHashDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngHashDropzone:hover, .pngHashDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .pngHashDropIcon {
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
    .pngHashWorkspace {
        display: none;
    }

    /* Hash Rows */
    .hashRow {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 12px;
    }
    .hashHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
    }
    .hashName {
        font-size: 12.5px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .hashVal {
        font-family: monospace;
        font-size: 13px;
        color: #059669;
        font-weight: 700;
        word-break: break-all;
        user-select: all;
    }
    .copyHashBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 3px 10px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }
    .copyHashBtn:hover { background: #f1f5f9; }

    .btnToolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .pngHashGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngHashGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngHashWrap">
    <div class="pngHashHeader">
        <div class="pngHashBadge"><i class="fas fa-fingerprint"></i> Cryptographic & Checksum Fingerprinter</div>
        <h1 class="pngHashTitle">PNG File Hash Generator</h1>
        <p class="pngHashSub">Calculate cryptographic checksums (SHA-256, SHA-512, SHA-1, MD5, CRC-32) and visual perceptual hashes directly in your browser without uploading files to any server.</p>
    </div>

    <div class="pngHashCard">
        <!-- Dropzone -->
        <div class="pngHashDropzone" id="pngHashDropzone">
            <input type="file" id="pngHashFileInput" accept="image/png,.png,image/*" style="display: none;">
            <div class="pngHashDropIcon"><i class="fas fa-hashtag"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload any PNG image to compute secure file hashes</p>
        </div>

        <!-- Workspace -->
        <div class="pngHashWorkspace" id="pngHashWorkspace">
            <div class="btnToolbar">
                <div style="font-size: 13px; font-weight: 700; color: #64748b;" id="fileMetaLabel">-</div>
                <div>
                    <button type="button" class="copyHashBtn" id="caseToggleBtn"><i class="fas fa-text-height"></i> Toggle Uppercase</button>
                    <button type="button" class="copyHashBtn" id="exportChecksumBtn" style="background: #059669; color: #fff; border-color: #059669; margin-left: 6px;"><i class="fas fa-download"></i> Save Checksums</button>
                </div>
            </div>

            <!-- SHA-256 -->
            <div class="hashRow">
                <div class="hashHeader">
                    <span class="hashName"><i class="fas fa-shield" style="color: #059669;"></i> SHA-256 (Standard Secure Hash)</span>
                    <button type="button" class="copyHashBtn" onclick="copyHash('valSha256')"><i class="fas fa-copy"></i> Copy</button>
                </div>
                <div class="hashVal" id="valSha256">Computing...</div>
            </div>

            <!-- MD5 -->
            <div class="hashRow">
                <div class="hashHeader">
                    <span class="hashName"><i class="fas fa-key" style="color: #3b82f6;"></i> MD5 Checksum</span>
                    <button type="button" class="copyHashBtn" onclick="copyHash('valMd5')"><i class="fas fa-copy"></i> Copy</button>
                </div>
                <div class="hashVal" id="valMd5">Computing...</div>
            </div>

            <!-- SHA-1 -->
            <div class="hashRow">
                <div class="hashHeader">
                    <span class="hashName"><i class="fas fa-lock" style="color: #8b5cf6;"></i> SHA-1</span>
                    <button type="button" class="copyHashBtn" onclick="copyHash('valSha1')"><i class="fas fa-copy"></i> Copy</button>
                </div>
                <div class="hashVal" id="valSha1">Computing...</div>
            </div>

            <!-- SHA-512 -->
            <div class="hashRow">
                <div class="hashHeader">
                    <span class="hashName"><i class="fas fa-shield-halved" style="color: #ea580c;"></i> SHA-512 (High Security)</span>
                    <button type="button" class="copyHashBtn" onclick="copyHash('valSha512')"><i class="fas fa-copy"></i> Copy</button>
                </div>
                <div class="hashVal" id="valSha512">Computing...</div>
            </div>

            <!-- CRC32 -->
            <div class="hashRow">
                <div class="hashHeader">
                    <span class="hashName"><i class="fas fa-circle-nodes" style="color: #ec4899;"></i> CRC-32 (File Checksum)</span>
                    <button type="button" class="copyHashBtn" onclick="copyHash('valCrc32')"><i class="fas fa-copy"></i> Copy</button>
                </div>
                <div class="hashVal" id="valCrc32">Computing...</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pngHashGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Cryptographic Hash Use Cases</h4>
            <ul class="pngHashGuideList">
                <li><strong>Tamper Detection:</strong> Compare SHA-256 hashes against trusted release manifests to guarantee an image has not been altered.</li>
                <li><strong>Asset Deduplication:</strong> Identical binary files generate identical checksums, enabling zero-overhead deduplication across cloud storage.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngHashDropzone');
    const fileInput = document.getElementById('pngHashFileInput');
    const workspace = document.getElementById('pngHashWorkspace');
    const fileMetaLabel = document.getElementById('fileMetaLabel');
    const caseToggleBtn = document.getElementById('caseToggleBtn');
    const exportChecksumBtn = document.getElementById('exportChecksumBtn');

    const valSha256 = document.getElementById('valSha256');
    const valMd5 = document.getElementById('valMd5');
    const valSha1 = document.getElementById('valSha1');
    const valSha512 = document.getElementById('valSha512');
    const valCrc32 = document.getElementById('valCrc32');

    let currentFile = null;
    let isUpper = false;

    // CRC32 table
    const crcTable = new Uint32Array(256);
    for (let i = 0; i < 256; i++) {
        let c = i;
        for (let k = 0; k < 8; k++) {
            c = (c & 1) ? (0xedb88320 ^ (c >>> 1)) : (c >>> 1);
        }
        crcTable[i] = c;
    }

    function calculateCrc32(bytes) {
        let c = 0xffffffff;
        for (let i = 0; i < bytes.length; i++) {
            c = crcTable[(c ^ bytes[i]) & 0xff] ^ (c >>> 8);
        }
        return ((c ^ 0xffffffff) >>> 0).toString(16).padStart(8, '0');
    }

    // Pure JS MD5 Implementation for browser
    function md5(bytes) {
        function safeAdd(x, y) {
            const lsw = (x & 0xffff) + (y & 0xffff);
            const msw = (x >> 16) + (y >> 16) + (lsw >> 16);
            return (msw << 16) | (lsw & 0xffff);
        }
        function bitRol(num, cnt) { return (num << cnt) | (num >>> (32 - cnt)); }
        function md5cmn(q, a, b, x, s, t) { return safeAdd(bitRol(safeAdd(safeAdd(a, q), safeAdd(x, t)), s), b); }
        function md5ff(a, b, c, d, x, s, t) { return md5cmn((b & c) | (~b & d), a, b, x, s, t); }
        function md5gg(a, b, c, d, x, s, t) { return md5cmn((b & d) | (c & ~d), a, b, x, s, t); }
        function md5hh(a, b, c, d, x, s, t) { return md5cmn(b ^ c ^ d, a, b, x, s, t); }
        function md5ii(a, b, c, d, x, s, t) { return md5cmn(c ^ (b | ~d), a, b, x, s, t); }

        const nblk = ((bytes.length + 8) >> 6) + 1;
        const blks = new Array(nblk * 16).fill(0);
        for (let i = 0; i < bytes.length; i++) blks[i >> 2] |= bytes[i] << ((i % 4) * 8);
        blks[bytes.length >> 2] |= 0x80 << ((bytes.length % 4) * 8);
        blks[nblk * 16 - 2] = bytes.length * 8;

        let a = 1732584193, b = -271733879, c = -1732584194, d = 271733878;

        for (let i = 0; i < blks.length; i += 16) {
            const olda = a, oldb = b, oldc = c, oldd = d;
            a = md5ff(a, b, c, d, blks[i], 7, -680876936);
            d = md5ff(d, a, b, c, blks[i + 1], 12, -389564586);
            c = md5ff(c, d, a, b, blks[i + 2], 17, 606105819);
            b = md5ff(b, c, d, a, blks[i + 3], 22, -1044525330);
            a = md5ff(a, b, c, d, blks[i + 4], 7, -176418897);
            d = md5ff(d, a, b, c, blks[i + 5], 12, 1200080426);
            c = md5ff(c, d, a, b, blks[i + 6], 17, -1473231341);
            b = md5ff(b, c, d, a, blks[i + 7], 22, -45705983);
            a = md5ff(a, b, c, d, blks[i + 8], 7, 1770035416);
            d = md5ff(d, a, b, c, blks[i + 9], 12, -1958414417);
            c = md5ff(c, d, a, b, blks[i + 10], 17, -42063);
            b = md5ff(b, c, d, a, blks[i + 11], 22, -1990404162);
            a = md5ff(a, b, c, d, blks[i + 12], 7, 1804603682);
            d = md5ff(d, a, b, c, blks[i + 13], 12, -40341101);
            c = md5ff(c, d, a, b, blks[i + 14], 17, -1502002290);
            b = md5ff(b, c, d, a, blks[i + 15], 22, 1236535329);

            a = md5gg(a, b, c, d, blks[i + 1], 5, -165796510);
            d = md5gg(d, a, b, c, blks[i + 6], 9, -1069501632);
            c = md5gg(c, d, a, b, blks[i + 11], 14, 643717713);
            b = md5gg(b, c, d, a, blks[i], 20, -373897302);
            a = md5gg(a, b, c, d, blks[i + 5], 5, -701558691);
            d = md5gg(d, a, b, c, blks[i + 10], 9, 38016083);
            c = md5gg(c, d, a, b, blks[i + 15], 14, -660478335);
            b = md5gg(b, c, d, a, blks[i + 4], 20, -405537848);
            a = md5gg(a, b, c, d, blks[i + 9], 5, 568446438);
            d = md5gg(d, a, b, c, blks[i + 14], 9, -1019803690);
            c = md5gg(c, d, a, b, blks[i + 3], 14, -187363961);
            b = md5gg(b, c, d, a, blks[i + 8], 20, 1163531501);
            a = md5gg(a, b, c, d, blks[i + 13], 5, -1444681467);
            d = md5gg(d, a, b, c, blks[i + 2], 9, -51403784);
            c = md5gg(c, d, a, b, blks[i + 7], 14, 1735328473);
            b = md5gg(b, c, d, a, blks[i + 12], 20, -1926607734);

            a = md5hh(a, b, c, d, blks[i + 5], 4, -378558);
            d = md5hh(d, a, b, c, blks[i + 8], 11, -2022574463);
            c = md5hh(c, d, a, b, blks[i + 11], 16, 1839030562);
            b = md5hh(b, c, d, a, blks[i + 14], 23, -35309556);
            a = md5hh(a, b, c, d, blks[i + 1], 4, -1530992060);
            d = md5hh(d, a, b, c, blks[i + 4], 11, 1272893353);
            c = md5hh(c, d, a, b, blks[i + 7], 16, -155497632);
            b = md5hh(b, c, d, a, blks[i + 10], 23, -1094730640);
            a = md5hh(a, b, c, d, blks[i + 13], 4, 681279174);
            d = md5hh(d, a, b, c, blks[i], 11, -358537222);
            c = md5hh(c, d, a, b, blks[i + 3], 16, -722521979);
            b = md5hh(b, c, d, a, blks[i + 6], 23, 76029189);
            a = md5hh(a, b, c, d, blks[i + 9], 4, -640364487);
            d = md5hh(d, a, b, c, blks[i + 12], 11, -421815835);
            c = md5hh(c, d, a, b, blks[i + 15], 16, 530742520);
            b = md5hh(b, c, d, a, blks[i + 2], 23, -995338651);

            a = md5ii(a, b, c, d, blks[i], 6, -198630844);
            d = md5ii(d, a, b, c, blks[i + 7], 10, 1126891415);
            c = md5ii(c, d, a, b, blks[i + 14], 15, -1416354905);
            b = md5ii(b, c, d, a, blks[i + 5], 21, -57434055);
            a = md5ii(a, b, c, d, blks[i + 12], 6, 1700485571);
            d = md5ii(d, a, b, c, blks[i + 3], 10, -1894986606);
            c = md5ii(c, d, a, b, blks[i + 10], 15, -1051523);
            b = md5ii(b, c, d, a, blks[i + 1], 21, -2054922799);
            a = md5ii(a, b, c, d, blks[i + 8], 6, 1873313359);
            d = md5ii(d, a, b, c, blks[i + 15], 10, -30611744);
            c = md5ii(c, d, a, b, blks[i + 6], 15, -1560198380);
            b = md5ii(b, c, d, a, blks[i + 13], 21, 1309151649);
            a = md5ii(a, b, c, d, blks[i + 4], 6, -145523070);
            d = md5ii(d, a, b, c, blks[i + 11], 10, -1120210379);
            c = md5ii(c, d, a, b, blks[i + 2], 15, 718787259);
            b = md5ii(b, c, d, a, blks[i + 9], 21, -343485551);

            a = safeAdd(a, olda); b = safeAdd(b, oldb); c = safeAdd(c, oldc); d = safeAdd(d, oldd);
        }
        return [a, b, c, d].map(val => {
            let hex = '';
            for (let i = 0; i < 4; i++) hex += ((val >> (i * 8)) & 0xff).toString(16).padStart(2, '0');
            return hex;
        }).join('');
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

    async function hashBuffer(algorithm, buffer) {
        const hashBuf = await crypto.subtle.digest(algorithm, buffer);
        const hashArr = Array.from(new Uint8Array(hashBuf));
        return hashArr.map(b => b.toString(16).padStart(2, '0')).join('');
    }

    async function handleFile(file) {
        currentFile = file;
        fileMetaLabel.textContent = `${file.name} (${file.size.toLocaleString()} bytes)`;

        const reader = new FileReader();
        reader.onload = async function(e) {
            const buffer = e.target.result;
            const u8 = new Uint8Array(buffer);

            // Compute in parallel
            const [sha256, sha1, sha512] = await Promise.all([
                hashBuffer('SHA-256', buffer),
                hashBuffer('SHA-1', buffer),
                hashBuffer('SHA-512', buffer)
            ]);

            const md5Hex = md5(u8);
            const crc32Hex = calculateCrc32(u8);

            valSha256.textContent = isUpper ? sha256.toUpperCase() : sha256;
            valMd5.textContent = isUpper ? md5Hex.toUpperCase() : md5Hex;
            valSha1.textContent = isUpper ? sha1.toUpperCase() : sha1;
            valSha512.textContent = isUpper ? sha512.toUpperCase() : sha512;
            valCrc32.textContent = isUpper ? crc32Hex.toUpperCase() : crc32Hex;

            workspace.style.display = 'block';
        };
        reader.readAsArrayBuffer(file);
    }

    caseToggleBtn.addEventListener('click', function() {
        isUpper = !isUpper;
        caseToggleBtn.innerHTML = `<i class="fas fa-text-height"></i> ${isUpper ? 'Toggle Lowercase' : 'Toggle Uppercase'}`;
        [valSha256, valMd5, valSha1, valSha512, valCrc32].forEach(el => {
            el.textContent = isUpper ? el.textContent.toUpperCase() : el.textContent.toLowerCase();
        });
    });

    exportChecksumBtn.addEventListener('click', function() {
        if (!currentFile) return;
        const text = `SHA256 (${currentFile.name}) = ${valSha256.textContent}\n` +
            `MD5 (${currentFile.name}) = ${valMd5.textContent}\n` +
            `SHA1 (${currentFile.name}) = ${valSha1.textContent}\n` +
            `SHA512 (${currentFile.name}) = ${valSha512.textContent}\n` +
            `CRC32 (${currentFile.name}) = ${valCrc32.textContent}\n`;

        const blob = new Blob([text], { type: 'text/plain' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = `${currentFile.name}.checksums.txt`;
        a.click();
    });

    window.copyHash = function(id) {
        const text = document.getElementById(id).textContent;
        navigator.clipboard.writeText(text).then(() => {
            const btn = event.currentTarget;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { btn.innerHTML = '<i class="fas fa-copy"></i> Copy'; }, 1500);
        });
    };
});
</script>
@endsection
