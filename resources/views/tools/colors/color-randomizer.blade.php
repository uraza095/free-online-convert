@extends('layouts.app', ['title' => 'Color Randomizer - Instant Aesthetic Palette & Color Shuffler', 'platforms' => $platforms])

@section('content')
<style>
    .crzWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .crzHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .crzBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(249, 115, 22, 0.15) 0%, rgba(236, 72, 153, 0.15) 100%);
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .crzTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .crzSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .crzCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Control Toolbar */
    .crzToolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .crzFilterGroup {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }
    .crzFilterBtn {
        padding: 6px 14px;
        border-radius: 99px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .crzFilterBtn.active, .crzFilterBtn:hover {
        background: #ea580c;
        color: #ffffff;
        border-color: #ea580c;
    }

    .crzMainBtn {
        background: linear-gradient(135deg, #ea580c 0%, #db2777 100%);
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 10px 22px;
        font-weight: 800;
        font-size: 14px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);
        transition: all 0.15s;
    }
    .crzMainBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(234, 88, 12, 0.35);
    }

    /* Randomized Swatches Dynamic Grid */
    .crzGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 16px;
        margin-bottom: 28px;
    }
    .crzSwatchCard {
        border-radius: 16px;
        height: 220px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 16px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
        position: relative;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid rgba(0,0,0,0.06);
    }
    .crzSwatchCard:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    }
    .crzLockBtn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: rgba(255,255,255,0.25);
        backdrop-filter: blur(4px);
        border: none;
        color: inherit;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        align-self: flex-end;
        transition: background 0.15s;
    }
    .crzLockBtn:hover { background: rgba(255,255,255,0.4); }
    .crzLockBtn.locked {
        background: #ffffff;
        color: #0f172a;
    }
    .crzSwatchInfo {
        text-align: center;
    }
    .crzHexText {
        font-size: 16px;
        font-weight: 900;
        font-family: monospace;
        letter-spacing: -0.02em;
        margin-bottom: 2px;
    }
    .crzRgbText {
        font-size: 11px;
        opacity: 0.85;
        font-family: monospace;
    }

    /* Actions Bottom Bar */
    .crzActionsBar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .crzSpaceHint {
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .crzKbd {
        background: #e2e8f0;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 3px 8px;
        font-size: 11px;
        font-weight: 800;
        color: #0f172a;
    }

    .crzGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .crzGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="crzWrap">
    <div class="crzHeader">
        <div class="crzBadge"><i class="fas fa-dice"></i> Aesthetic Color Generator</div>
        <h1 class="crzTitle">Color Randomizer</h1>
        <p class="crzSub">Generate random color combinations filtered by mood and aesthetic palettes. Press Spacebar to shuffle or lock favorite colors.</p>
    </div>

    <div class="crzCard">
        <!-- Control Toolbar -->
        <div class="crzToolbar">
            <div class="crzFilterGroup">
                <button type="button" class="crzFilterBtn active" data-mood="all">All Random</button>
                <button type="button" class="crzFilterBtn" data-mood="vibrant">Vibrant</button>
                <button type="button" class="crzFilterBtn" data-mood="pastel">Pastel</button>
                <button type="button" class="crzFilterBtn" data-mood="neon">Cyber Neon</button>
                <button type="button" class="crzFilterBtn" data-mood="earthy">Earthy</button>
                <button type="button" class="crzFilterBtn" data-mood="dark">Deep Dark</button>
                <button type="button" class="crzFilterBtn" data-mood="golden">Golden Hour</button>
            </div>

            <div style="display: flex; gap: 10px; align-items: center;">
                <select id="crzCountSelect" class="form-select form-select-sm" style="width: 100px; font-weight: 800; border-radius: 8px;">
                    <option value="4">4 Colors</option>
                    <option value="5" selected>5 Colors</option>
                    <option value="6">6 Colors</option>
                    <option value="8">8 Colors</option>
                </select>

                <button type="button" class="crzMainBtn" id="crzShuffleBtn">
                    <i class="fas fa-arrows-rotate"></i> Randomize
                </button>
            </div>
        </div>

        <!-- Dynamic Randomized Grid -->
        <div class="crzGrid" id="crzGrid">
            <!-- Generated by JS -->
        </div>

        <!-- Actions Bottom Bar -->
        <div class="crzActionsBar">
            <div class="crzSpaceHint">
                <i class="fas fa-keyboard" style="color: #ea580c;"></i>
                Press <span class="crzKbd">SPACEBAR</span> anytime to shuffle unlocked swatches.
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="crzCopyHexBtn" style="font-weight: 800; border-radius: 8px;">
                    <i class="fas fa-copy"></i> Copy HEX List
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="crzCopyCssBtn" style="font-weight: 800; border-radius: 8px;">
                    <i class="fas fa-code"></i> Copy CSS Vars
                </button>
            </div>
        </div>

        <div class="crzGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #ea580c;"></i> Pro-Tips</h4>
            <ul class="crzGuideList">
                <li><strong>Lock Swatches:</strong> Click the padlock icon on any swatch to keep that color fixed while you randomize the rest.</li>
                <li><strong>1-Click Copy:</strong> Click directly on any swatch body to copy its HEX code instantly to your clipboard.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const grid = document.getElementById('crzGrid');
    const shuffleBtn = document.getElementById('crzShuffleBtn');
    const countSelect = document.getElementById('crzCountSelect');
    const filterBtns = document.querySelectorAll('.crzFilterBtn');
    const copyHexBtn = document.getElementById('crzCopyHexBtn');
    const copyCssBtn = document.getElementById('crzCopyCssBtn');

    let currentMood = 'all';
    let swatchesData = [];

    function getRandomHsl(mood) {
        let h = Math.floor(Math.random() * 360);
        let s, l;

        switch (mood) {
            case 'vibrant':
                s = Math.floor(Math.random() * 25) + 75; // 75-100%
                l = Math.floor(Math.random() * 20) + 45; // 45-65%
                break;
            case 'pastel':
                s = Math.floor(Math.random() * 30) + 45; // 45-75%
                l = Math.floor(Math.random() * 15) + 80; // 80-95%
                break;
            case 'neon':
                s = Math.floor(Math.random() * 15) + 85; // 85-100%
                l = Math.floor(Math.random() * 15) + 50; // 50-65%
                break;
            case 'earthy':
                h = Math.floor(Math.random() * 100) + 20; // 20-120 (Warm greens, browns, oranges)
                s = Math.floor(Math.random() * 35) + 30; // 30-65%
                l = Math.floor(Math.random() * 30) + 30; // 30-60%
                break;
            case 'dark':
                s = Math.floor(Math.random() * 40) + 40; // 40-80%
                l = Math.floor(Math.random() * 15) + 12; // 12-27%
                break;
            case 'golden':
                h = Math.floor(Math.random() * 50) + 20; // 20-70 (Amber, gold, warm orange)
                s = Math.floor(Math.random() * 25) + 75; // 75-100%
                l = Math.floor(Math.random() * 25) + 50; // 50-75%
                break;
            default: // all
                s = Math.floor(Math.random() * 60) + 35; // 35-95%
                l = Math.floor(Math.random() * 50) + 25; // 25-75%
                break;
        }

        return hslToRgb(h, s, l);
    }

    function hslToRgb(h, s, l) {
        s /= 100;
        l /= 100;
        const k = n => (n + h / 30) % 12;
        const a = s * Math.min(l, 1 - l);
        const f = n => l - a * Math.max(-1, Math.min(k(n) - 3, Math.min(9 - k(n), 1)));
        const r = Math.round(255 * f(0));
        const g = Math.round(255 * f(8));
        const b = Math.round(255 * f(4));
        const hex = "#" + [r, g, b].map(x => x.toString(16).padStart(2, '0')).join('').toUpperCase();
        return { r, g, b, hex };
    }

    function generate() {
        const count = parseInt(countSelect.value);

        // Adjust length
        while (swatchesData.length < count) {
            swatchesData.push({ color: getRandomHsl(currentMood), locked: false });
        }
        if (swatchesData.length > count) {
            swatchesData = swatchesData.slice(0, count);
        }

        // Randomize unlocked
        swatchesData.forEach(item => {
            if (!item.locked) {
                item.color = getRandomHsl(currentMood);
            }
        });

        render();
    }

    function render() {
        grid.innerHTML = '';
        swatchesData.forEach((item, index) => {
            const rgb = item.color;
            const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
            const textCol = yiq >= 128 ? '#0f172a' : '#ffffff';

            const card = document.createElement('div');
            card.className = 'crzSwatchCard';
            card.style.backgroundColor = rgb.hex;
            card.style.color = textCol;

            card.innerHTML = `
                <button type="button" class="crzLockBtn ${item.locked ? 'locked' : ''}" title="${item.locked ? 'Unlock Color' : 'Lock Color'}">
                    <i class="fas fa-${item.locked ? 'lock' : 'lock-open'}"></i>
                </button>
                <div class="crzSwatchInfo">
                    <div class="crzHexText">${rgb.hex}</div>
                    <div class="crzRgbText">rgb(${rgb.r}, ${rgb.g}, ${rgb.b})</div>
                </div>
            `;

            // Lock toggle
            const lockBtn = card.querySelector('.crzLockBtn');
            lockBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                item.locked = !item.locked;
                render();
            });

            // Copy Hex
            card.addEventListener('click', () => {
                navigator.clipboard.writeText(rgb.hex).then(() => {
                    alert(`Copied ${rgb.hex} to clipboard!`);
                });
            });

            grid.appendChild(card);
        });
    }

    // Filter Buttons
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentMood = this.dataset.mood;
            generate();
        });
    });

    countSelect.addEventListener('change', generate);
    shuffleBtn.addEventListener('click', generate);

    // Spacebar trigger
    document.addEventListener('keydown', function(e) {
        if (e.code === 'Space' && e.target.tagName !== 'INPUT' && e.target.tagName !== 'TEXTAREA') {
            e.preventDefault();
            generate();
        }
    });

    copyHexBtn.addEventListener('click', function() {
        const hexList = swatchesData.map(s => s.color.hex).join(', ');
        navigator.clipboard.writeText(hexList).then(() => {
            alert(`Copied HEX List: ${hexList}`);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        const cssLines = swatchesData.map((s, i) => `--color-${i+1}: ${s.color.hex};`).join('\n');
        navigator.clipboard.writeText(cssLines).then(() => {
            alert('Copied CSS Variables to clipboard!');
        });
    });

    generate();
});
</script>
@endsection
