@extends('layouts.app', ['title' => 'Bulk PNG Renamer - Rename Multiple PNG Files Online', 'platforms' => $platforms])

@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<style>
    .bulkRenameWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bulkRenameHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bulkRenameBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(79, 70, 229, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .bulkRenameTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bulkRenameSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bulkRenameCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .bulkRenameDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .bulkRenameDropzone:hover, .bulkRenameDropzone.dragover {
        border-color: #4f46e5;
        background: #eef2ff;
    }
    .bulkRenameDropIcon {
        width: 64px;
        height: 64px;
        background: #e0e7ff;
        color: #4f46e5;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Controls */
    .bulkRenameControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .controlGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 16px;
    }

    /* Table */
    .bulkTableWrap {
        display: none;
        overflow-x: auto;
        margin-bottom: 24px;
    }
    .bulkTable {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13px;
    }
    .bulkTable th {
        background: #f1f5f9;
        color: #334155;
        font-weight: 800;
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
    }
    .bulkTable th:first-child { border-top-left-radius: 10px; }
    .bulkTable th:last-child { border-top-right-radius: 10px; text-align: right; }
    .bulkTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        font-weight: 600;
        vertical-align: middle;
    }
    .bulkTable td:last-child { text-align: right; }
    .fileThumb {
        width: 36px;
        height: 36px;
        object-fit: contain;
        border-radius: 6px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        margin-right: 10px;
        vertical-align: middle;
    }
    .renameBadge {
        background: #e0e7ff;
        color: #4338ca;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 12px;
        font-family: monospace;
    }
    .rowDlBtn {
        background: #4f46e5;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .rowDlBtn:hover { background: #4338ca; }

    /* Action Area */
    .bulkRenameActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .bulkRenameDlAllBtn {
        background: #4f46e5;
        color: #ffffff;
        font-size: 15px;
        font-weight: 800;
        padding: 12px 28px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background 0.15s;
    }
    .bulkRenameDlAllBtn:hover {
        background: #4338ca;
    }

    .bulkRenameGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bulkRenameGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bulkRenameWrap">
    <div class="bulkRenameHeader">
        <div class="bulkRenameBadge"><i class="fas fa-tag"></i> Batch Filename Formatting Engine</div>
        <h1 class="bulkRenameTitle">Bulk PNG Renamer</h1>
        <p class="bulkRenameSub">Standardize, clean, and organize filenames across dozens of PNG files simultaneously with sequential numbering, prefixes, suffixes, case converters, and date stamps.</p>
    </div>

    <div class="bulkRenameCard">
        <!-- Dropzone -->
        <div class="bulkRenameDropzone" id="bulkRenameDropzone">
            <input type="file" id="bulkRenameFileInput" accept="image/png,.png" multiple style="display: none;">
            <div class="bulkRenameDropIcon"><i class="fas fa-file-pen"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop Batch PNG Files</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload multiple PNG files to rename in bulk</p>
        </div>

        <!-- Controls -->
        <div class="bulkRenameControls" id="bulkRenameControls">
            <div class="controlGrid">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Rename Pattern Mode</label>
                    <select id="patternModeSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="custom" selected>Custom Name + Sequential Numbers</option>
                        <option value="prefix-suffix">Add Prefix & Suffix</option>
                        <option value="find-replace">Find and Replace Text</option>
                        <option value="change-case">Change Text Case</option>
                        <option value="date-stamp">Append Date / Timestamp</option>
                    </select>
                </div>

                <!-- Mode: Custom Base + Numbering -->
                <div class="modeField" id="fieldCustomBase">
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Base File Name</label>
                    <input type="text" id="baseNameInput" value="image" class="form-control" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                </div>

                <div class="modeField" id="fieldStartNum">
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Start Number & Padding</label>
                    <div style="display: flex; gap: 8px;">
                        <input type="number" id="startNumInput" value="1" min="0" class="form-control" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1; width: 50%;">
                        <select id="paddingSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1; width: 50%;">
                            <option value="1">1, 2, 3</option>
                            <option value="2" selected>01, 02, 03</option>
                            <option value="3">001, 002, 003</option>
                            <option value="4">0001, 0002</option>
                        </select>
                    </div>
                </div>

                <!-- Mode: Prefix & Suffix -->
                <div class="modeField" id="fieldPrefix" style="display: none;">
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Prefix</label>
                    <input type="text" id="prefixInput" placeholder="e.g. photo_" class="form-control" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                </div>

                <div class="modeField" id="fieldSuffix" style="display: none;">
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Suffix</label>
                    <input type="text" id="suffixInput" placeholder="e.g. _v2" class="form-control" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                </div>

                <!-- Mode: Find and Replace -->
                <div class="modeField" id="fieldFind" style="display: none;">
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Find Text</label>
                    <input type="text" id="findInput" placeholder="e.g. screenshot" class="form-control" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                </div>

                <div class="modeField" id="fieldReplace" style="display: none;">
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Replace With</label>
                    <input type="text" id="replaceInput" placeholder="e.g. capture" class="form-control" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                </div>

                <!-- Mode: Change Case -->
                <div class="modeField" id="fieldCase" style="display: none;">
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Target Case</label>
                    <select id="caseSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="lower">lowercase (all-small)</option>
                        <option value="upper">UPPERCASE (ALL-CAPS)</option>
                        <option value="kebab">kebab-case (hyphen-separated)</option>
                        <option value="snake">snake_case (underscore_separated)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- File Results Table -->
        <div class="bulkTableWrap" id="bulkTableWrap">
            <table class="bulkTable">
                <thead>
                    <tr>
                        <th>Thumbnail</th>
                        <th>Original Filename</th>
                        <th>New Filename</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="bulkTableBody"></tbody>
            </table>
        </div>

        <!-- Action Area -->
        <div class="bulkRenameActionArea" id="bulkRenameActionArea">
            <button type="button" class="bulkRenameDlAllBtn" id="downloadAllZipBtn">
                <i class="fas fa-file-zipper"></i> Download All Renamed PNGs (.ZIP)
            </button>
        </div>

        <!-- Guide Box -->
        <div class="bulkRenameGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-info" style="color: #4f46e5;"></i> Smart Bulk Renaming Features</h4>
            <ul class="bulkRenameGuideList">
                <li><strong>Zero Quality Degradation:</strong> Original binary image data is preserved identically without lossy re-encoding.</li>
                <li><strong>Padding & Sequence Alignment:</strong> Keeps assets properly ordered across file managers (01, 02, 03 instead of 1, 10, 2).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('bulkRenameDropzone');
    const fileInput = document.getElementById('bulkRenameFileInput');
    const controls = document.getElementById('bulkRenameControls');
    const bulkTableWrap = document.getElementById('bulkTableWrap');
    const bulkTableBody = document.getElementById('bulkTableBody');
    const actionArea = document.getElementById('bulkRenameActionArea');

    const patternModeSelect = document.getElementById('patternModeSelect');
    const baseNameInput = document.getElementById('baseNameInput');
    const startNumInput = document.getElementById('startNumInput');
    const paddingSelect = document.getElementById('paddingSelect');
    const prefixInput = document.getElementById('prefixInput');
    const suffixInput = document.getElementById('suffixInput');
    const findInput = document.getElementById('findInput');
    const replaceInput = document.getElementById('replaceInput');
    const caseSelect = document.getElementById('caseSelect');

    const downloadAllZipBtn = document.getElementById('downloadAllZipBtn');

    let loadedFiles = [];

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
            handleFiles(Array.from(e.dataTransfer.files));
        }
    });

    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            handleFiles(Array.from(this.files));
        }
    });

    function handleFiles(files) {
        const pngFiles = files.filter(f => f.type.startsWith('image/'));
        if (pngFiles.length === 0) return;

        controls.style.display = 'block';
        bulkTableWrap.style.display = 'block';
        actionArea.style.display = 'block';

        loadedFiles = [];
        let pending = pngFiles.length;

        pngFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                loadedFiles.push({
                    file: file,
                    name: file.name,
                    thumb: e.target.result,
                    index: index
                });
                pending--;
                if (pending === 0) {
                    renderTable();
                }
            };
            reader.readAsDataURL(file);
        });
    }

    patternModeSelect.addEventListener('change', function() {
        const mode = this.value;
        document.getElementById('fieldCustomBase').style.display = mode === 'custom' ? 'block' : 'none';
        document.getElementById('fieldStartNum').style.display = mode === 'custom' ? 'block' : 'none';
        document.getElementById('fieldPrefix').style.display = mode === 'prefix-suffix' ? 'block' : 'none';
        document.getElementById('fieldSuffix').style.display = mode === 'prefix-suffix' ? 'block' : 'none';
        document.getElementById('fieldFind').style.display = mode === 'find-replace' ? 'block' : 'none';
        document.getElementById('fieldReplace').style.display = mode === 'find-replace' ? 'block' : 'none';
        document.getElementById('fieldCase').style.display = mode === 'change-case' ? 'block' : 'none';

        renderTable();
    });

    [baseNameInput, startNumInput, paddingSelect, prefixInput, suffixInput, findInput, replaceInput, caseSelect].forEach(el => {
        el.addEventListener('input', renderTable);
        el.addEventListener('change', renderTable);
    });

    function getNewName(originalName, index) {
        const baseWithoutExt = originalName.replace(/\.[^/.]+$/, "");
        const ext = ".png";
        const mode = patternModeSelect.value;

        if (mode === 'custom') {
            const base = baseNameInput.value.trim() || 'image';
            const start = parseInt(startNumInput.value) || 1;
            const padLength = parseInt(paddingSelect.value) || 2;
            const numStr = String(start + index).padStart(padLength, '0');
            return `${base}_${numStr}${ext}`;
        } else if (mode === 'prefix-suffix') {
            const prefix = prefixInput.value || '';
            const suffix = suffixInput.value || '';
            return `${prefix}${baseWithoutExt}${suffix}${ext}`;
        } else if (mode === 'find-replace') {
            const find = findInput.value;
            const replace = replaceInput.value || '';
            if (!find) return originalName;
            const regex = new RegExp(find, 'gi');
            return `${baseWithoutExt.replace(regex, replace)}${ext}`;
        } else if (mode === 'change-case') {
            const c = caseSelect.value;
            let str = baseWithoutExt;
            if (c === 'lower') str = str.toLowerCase();
            else if (c === 'upper') str = str.toUpperCase();
            else if (c === 'kebab') str = str.toLowerCase().replace(/[\s_]+/g, '-');
            else if (c === 'snake') str = str.toLowerCase().replace(/[\s-]+/g, '_');
            return `${str}${ext}`;
        } else if (mode === 'date-stamp') {
            const d = new Date();
            const dateStr = d.toISOString().slice(0,10);
            return `${baseWithoutExt}_${dateStr}${ext}`;
        }
        return originalName;
    }

    function renderTable() {
        bulkTableBody.innerHTML = '';
        if (loadedFiles.length === 0) return;

        loadedFiles.forEach((item, idx) => {
            const newName = getNewName(item.name, idx);
            item.targetName = newName;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><img src="${item.thumb}" class="fileThumb" alt="thumb"></td>
                <td style="color: #64748b;">${item.name}</td>
                <td><span class="renameBadge">${newName}</span></td>
                <td>
                    <button type="button" class="rowDlBtn" onclick="downloadSingleRenamed(${idx})">
                        <i class="fas fa-download"></i> Save
                    </button>
                </td>
            `;
            bulkTableBody.appendChild(tr);
        });
    }

    window.downloadSingleRenamed = function(idx) {
        const item = loadedFiles[idx];
        if (!item) return;
        const a = document.createElement('a');
        a.href = item.thumb;
        a.download = item.targetName;
        a.click();
    };

    downloadAllZipBtn.addEventListener('click', function() {
        if (loadedFiles.length === 0) return;

        const zip = new JSZip();
        downloadAllZipBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Zipping Files...';

        loadedFiles.forEach(item => {
            zip.file(item.targetName, item.file);
        });

        zip.generateAsync({ type: 'blob' }).then(function(content) {
            const a = document.createElement('a');
            a.href = URL.createObjectURL(content);
            a.download = `renamed_png_files.zip`;
            a.click();
            downloadAllZipBtn.innerHTML = '<i class="fas fa-file-zipper"></i> Download All Renamed PNGs (.ZIP)';
        });
    });
});
</script>
@endsection
