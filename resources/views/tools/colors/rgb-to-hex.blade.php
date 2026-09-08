@extends('layouts.app', ['title' => $tool['label'] ?? 'RGB to HEX Converter - Free Online Color Code Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <style>
        .rthWrap {
            max-width: 980px;
            margin: 0 auto 30px auto;
            font-family: inherit;
        }
        .rthHeader {
            text-align: center;
            margin-bottom: 28px;
        }
        .rthBadge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
            color: #2563eb;
            font-weight: 700;
            font-size: 12px;
            padding: 5px 14px;
            border-radius: 99px;
            margin-bottom: 12px;
        }
        .rthTitle {
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin: 0 0 10px;
            color: #0f172a;
        }
        .rthSub {
            font-size: 15px;
            color: #64748b;
            max-width: 680px;
            margin: 0 auto;
            line-height: 1.5;
        }
        .rthCard {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
            margin-bottom: 24px;
        }

        .rthGrid {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 28px;
            align-items: start;
        }
        @media (max-width: 860px) {
            .rthGrid { grid-template-columns: 1fr; }
        }

        /* Left preview */
        .rthPreviewArea {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .rthPreviewBox {
            height: 180px;
            border-radius: 12px;
            background: #FF0000;
            border: 1px solid rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-weight: 800;
            font-size: 26px;
            box-shadow: inset 0 2px 8px rgba(0,0,0,0.06);
            transition: background 0.15s;
        }

        /* Right Channels Controls */
        .rthChannels {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 20px;
        }
        .rthChannelRow {
            display: grid;
            grid-template-columns: 75px 1fr 65px;
            gap: 12px;
            align-items: center;
        }
        .rthChannelLabel {
            font-size: 12.5px;
            font-weight: 800;
        }
        .rthRange {
            width: 100%;
            height: 8px;
            border-radius: 5px;
            background: #e2e8f0;
            outline: none;
            -webkit-appearance: none;
            cursor: pointer;
        }
        .rthRange::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.25);
        }
        #rthRngR::-webkit-slider-thumb { background: #ef4444; }
        #rthRngG::-webkit-slider-thumb { background: #10b981; }
        #rthRngB::-webkit-slider-thumb { background: #3b82f6; }

        .rthNumInput {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
            text-align: center;
            outline: none;
        }
        .rthNumInput:focus { border-color: #2563eb; }

        /* Outputs */
        .rthOutputs {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .rthOutputRow {
            display: grid;
            grid-template-columns: 90px 1fr 44px;
            gap: 10px;
            align-items: center;
        }
        .rthOutputLabel {
            font-size: 12px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
        }
        .rthOutputVal {
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            background: #fff;
            outline: none;
        }
        .rthCopyBtn {
            height: 40px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            cursor: pointer;
            display: grid;
            place-items: center;
            transition: all 0.15s;
        }
        .rthCopyBtn:hover {
            background: #2563eb;
            border-color: #2563eb;
            color: #fff;
        }

        /* Swatches */
        .rthSwatchesSection {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }
        .rthSwatchesTitle {
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            margin-bottom: 12px;
        }
        .rthSwatchesGrid {
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            gap: 8px;
        }
        @media (max-width: 640px) {
            .rthSwatchesGrid { grid-template-columns: repeat(4, 1fr); }
        }
        .rthSwatch {
            height: 44px;
            border-radius: 8px;
            border: 1px solid rgba(0,0,0,0.08);
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .rthSwatch:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.12);
        }

        .rthGuideBox {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 22px;
            margin-top: 24px;
        }
        .rthGuideBox h4 {
            margin: 0 0 12px;
            font-size: 15px;
            color: #0f172a;
        }
        .rthGuideList {
            margin: 0;
            padding-left: 20px;
            color: #475569;
            font-size: 13.5px;
            line-height: 1.6;
        }
    </style>

    <div class="rthWrap"
        data-rgb="{{ $initialRgb ?? '' }}"
        data-r="{{ $initialR ?? '' }}"
        data-g="{{ $initialG ?? '' }}"
        data-b="{{ $initialB ?? '' }}"
    >
        <div class="rthHeader">
            <div class="rthBadge"><i class="fas fa-arrow-right-arrow-left"></i> RGB to Hex Engine</div>
            <h1 class="rthTitle">RGB to HEX Converter</h1>
            <p class="rthSub">Convert Red, Green, and Blue integer color channels (0–255) into standard 6-digit HTML & CSS Hexadecimal codes with live preview.</p>
        </div>

        <div class="rthCard">
            <div class="rthGrid">
                <!-- Left Preview Area -->
                <div class="rthPreviewArea">
                    <div class="rthPreviewBox" id="rthPreview">
                        <span id="rthPreviewHex">#FF0000</span>
                    </div>

                    <div style="text-align: center; font-size: 13px; font-weight: 700; color: #64748b;" id="rthPreviewRgb">
                        rgb(255, 0, 0)
                    </div>
                </div>

                <!-- Right Controls Area -->
                <div>
                    <div class="rthChannels">
                        <div class="rthChannelRow">
                            <span class="rthChannelLabel" style="color:#ef4444;">RED (R)</span>
                            <input type="range" id="rthRngR" class="rthRange" min="0" max="255" value="255">
                            <input type="number" id="rthNumR" class="rthNumInput" min="0" max="255" value="255">
                        </div>

                        <div class="rthChannelRow">
                            <span class="rthChannelLabel" style="color:#10b981;">GREEN (G)</span>
                            <input type="range" id="rthRngG" class="rthRange" min="0" max="255" value="0">
                            <input type="number" id="rthNumG" class="rthNumInput" min="0" max="255" value="0">
                        </div>

                        <div class="rthChannelRow">
                            <span class="rthChannelLabel" style="color:#3b82f6;">BLUE (B)</span>
                            <input type="range" id="rthRngB" class="rthRange" min="0" max="255" value="0">
                            <input type="number" id="rthNumB" class="rthNumInput" min="0" max="255" value="0">
                        </div>
                    </div>

                    <div class="rthOutputs">
                        <div class="rthOutputRow">
                            <span class="rthOutputLabel">HEX CODE</span>
                            <input type="text" id="outHex" class="rthOutputVal" value="#FF0000" readonly>
                            <button type="button" class="rthCopyBtn" onclick="copyField('outHex', this)">
                                <i class="far fa-copy"></i>
                            </button>
                        </div>

                        <div class="rthOutputRow">
                            <span class="rthOutputLabel">CSS CODE</span>
                            <input type="text" id="outCss" class="rthOutputVal" value="color: #FF0000;" readonly>
                            <button type="button" class="rthCopyBtn" onclick="copyField('outCss', this)">
                                <i class="far fa-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Swatches -->
            <div class="rthSwatchesSection">
                <div class="rthSwatchesTitle"><i class="fas fa-palette" style="color: #2563eb;"></i> Quick Color Presets</div>
                <div class="rthSwatchesGrid" id="rthSwatchesGrid">
                    <!-- Populated via JS -->
                </div>
            </div>

            <div class="rthGuideBox">
                <h4><i class="fas fa-lightbulb" style="color: #2563eb;"></i> How RGB to HEX Conversion Works</h4>
                <ul class="rthGuideList">
                    <li><strong>Algorithm:</strong> Divide each channel value by 16 to find the first hex digit, and the remainder gives the second hex digit (Base-16 mapping: 10=A, 11=B, 12=C, 13=D, 14=E, 15=F).</li>
                    <li><strong>Example:</strong> RGB <code>(255, 128, 0)</code> → 255 = <code>FF</code>, 128 = <code>80</code>, 0 = <code>00</code> → <code>#FF8000</code>.</li>
                </ul>
            </div>
        </div>
    </div>

    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const rngR = document.getElementById('rthRngR');
        const rngG = document.getElementById('rthRngG');
        const rngB = document.getElementById('rthRngB');

        const numR = document.getElementById('rthNumR');
        const numG = document.getElementById('rthNumG');
        const numB = document.getElementById('rthNumB');

        const previewBox = document.getElementById('rthPreview');
        const previewHex = document.getElementById('rthPreviewHex');
        const previewRgb = document.getElementById('rthPreviewRgb');

        const outHex = document.getElementById('outHex');
        const outCss = document.getElementById('outCss');
        const swatchesGrid = document.getElementById('rthSwatchesGrid');

        const quick = [
            [255, 0, 0], [0, 255, 0], [0, 0, 255], [255, 255, 0],
            [255, 0, 255], [0, 255, 255], [255, 152, 0], [128, 0, 128],
            [255, 192, 203], [0, 128, 0], [128, 128, 128], [15, 23, 42],
            [59, 130, 246], [16, 185, 129], [236, 72, 153], [99, 102, 241]
        ];

        swatchesGrid.innerHTML = quick.map(c => `
            <div class="rthSwatch" style="background: rgb(${c[0]}, ${c[1]}, ${c[2]});" title="rgb(${c[0]}, ${c[1]}, ${c[2]})" onclick="setRgb(${c[0]}, ${c[1]}, ${c[2]})"></div>
        `).join('');

        function toHex(n) {
            const h = Math.max(0, Math.min(255, Math.round(n))).toString(16).toUpperCase();
            return h.length === 1 ? '0' + h : h;
        }

        function update() {
            const r = parseInt(rngR.value);
            const g = parseInt(rngG.value);
            const b = parseInt(rngB.value);

            numR.value = r;
            numG.value = g;
            numB.value = b;

            const hex = `#${toHex(r)}${toHex(g)}${toHex(b)}`;
            const rgbStr = `rgb(${r}, ${g}, ${b})`;

            previewBox.style.background = rgbStr;
            previewHex.textContent = hex;
            previewRgb.textContent = rgbStr;

            outHex.value = hex;
            outCss.value = `background-color: ${hex};`;

            // Contrast
            const yiq = ((r * 299) + (g * 587) + (b * 114)) / 1000;
            previewBox.style.color = (yiq >= 128) ? '#0f172a' : '#ffffff';
        }

        window.setRgb = function(r, g, b) {
            rngR.value = r;
            rngG.value = g;
            rngB.value = b;
            update();
        };

        function syncInput(num, rng) {
            num.addEventListener('input', function() {
                rng.value = num.value;
                update();
            });
        }

        syncInput(numR, rngR);
        syncInput(numG, rngG);
        syncInput(numB, rngB);

        [rngR, rngG, rngB].forEach(s => s.addEventListener('input', update));

        window.copyField = function(id, btn) {
            const el = document.getElementById(id);
            navigator.clipboard.writeText(el.value).then(() => {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i>';
                btn.style.background = '#16a34a';
                btn.style.borderColor = '#16a34a';
                btn.style.color = '#fff';
                setTimeout(() => {
                    btn.innerHTML = orig;
                    btn.style.background = '#fff';
                    btn.style.borderColor = '#cbd5e1';
                    btn.style.color = '#334155';
                }, 1500);
            });
        };

        update();
    });
    </script>
    
@endsection

