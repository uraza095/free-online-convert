@extends('layouts.app', ['title' => 'Color Code Finder - Universal Color Search & Conversion Tool', 'platforms' => $platforms])

@section('content')
<style>
    .ccfWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ccfHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ccfBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ccfTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ccfSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ccfCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Universal Search Bar */
    .ccfSearchBox {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 16px;
        padding: 8px 14px;
        margin-bottom: 24px;
        transition: border-color 0.15s;
    }
    .ccfSearchBox:focus-within {
        border-color: #0284c7;
        background: #ffffff;
    }
    .ccfColorPickerInput {
        width: 48px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .ccfSearchInput {
        flex: 1;
        border: none;
        background: transparent;
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .ccfSearchInput::placeholder { color: #94a3b8; font-weight: 500; }

    /* Results Layout */
    .ccfResultsGrid {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 24px;
        align-items: start;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .ccfResultsGrid { grid-template-columns: 1fr; }
    }
    .ccfHeroCard {
        border-radius: 16px;
        padding: 24px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.06);
        transition: background 0.2s;
    }
    .ccfHeroName {
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 4px;
    }
    .ccfHeroHex {
        font-size: 28px;
        font-weight: 900;
        font-family: monospace;
        letter-spacing: -0.02em;
    }

    /* Formats Breakdown Table */
    .ccfCodesGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    @media (max-width: 580px) {
        .ccfCodesGrid { grid-template-columns: 1fr; }
    }
    .ccfCodeCard {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        background: #f8fafc;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: all 0.15s;
    }
    .ccfCodeCard:hover {
        border-color: #0284c7;
        background: #f0f9ff;
        transform: translateY(-2px);
    }
    .ccfFormatLabel {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }
    .ccfFormatVal {
        font-size: 13.5px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
    }

    /* Shades & Tints Bar */
    .ccfSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .ccfStripRow {
        display: flex;
        height: 48px;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: inset 0 0 0 1px rgba(0,0,0,0.08);
    }
    .ccfStripSlice {
        flex: 1;
        height: 100%;
        cursor: pointer;
        transition: transform 0.15s;
    }
    .ccfStripSlice:hover {
        transform: scaleY(1.1);
        z-index: 2;
    }

    .ccfGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ccfGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ccfWrap">
    <div class="ccfHeader">
        <div class="ccfBadge"><i class="fas fa-search"></i> Universal Color Code Finder</div>
        <h1 class="ccfTitle">Color Code Finder</h1>
        <p class="ccfSub">Find, inspect, and translate any color code across HEX, RGB, HSL, HSV, CMYK, and CSS named colors with instant one-click copying.</p>
    </div>

    <div class="ccfCard">
        <!-- Universal Search Input Bar -->
        <div class="ccfSearchBox">
            <input type="color" id="ccfPicker" class="ccfColorPickerInput" value="#3B82F6">
            <input type="text" id="ccfSearch" class="ccfSearchInput" placeholder="Enter HEX (#3b82f6), RGB (59, 130, 246), HSL (217, 91%, 60%), or Color Name (coral)..." value="#3B82F6">
            <button type="button" class="btn btn-light" id="ccfRandomBtn" style="padding: 8px 14px; font-weight: 800; font-size: 13px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer; white-space: nowrap;">
                <i class="fas fa-arrows-rotate"></i> Random
            </button>
        </div>

        <!-- Main Display Grid -->
        <div class="ccfResultsGrid">
            <!-- Hero Swatch Card -->
            <div class="ccfHeroCard" id="ccfHeroCard" style="background: #3B82F6; color: #ffffff;">
                <div class="ccfHeroName" id="ccfHeroName">Dodger Blue</div>
                <div class="ccfHeroHex" id="ccfHeroHex">#3B82F6</div>
                <div style="margin-top: 14px;">
                    <button type="button" id="ccfCopyHexBtn" style="padding: 6px 14px; font-weight: 800; font-size: 12px; border-radius: 6px; border: none; background: rgba(255,255,255,0.9); color: #0f172a; cursor: pointer;">
                        <i class="far fa-copy"></i> Copy HEX
                    </button>
                </div>
            </div>

            <!-- Full Code Formats Grid -->
            <div class="ccfCodesGrid" id="ccfCodesGrid">
                <div class="ccfCodeCard" onclick="copyFormatVal(this)">
                    <span class="ccfFormatLabel">HEX</span>
                    <span class="ccfFormatVal" id="valHex">#3B82F6</span>
                </div>
                <div class="ccfCodeCard" onclick="copyFormatVal(this)">
                    <span class="ccfFormatLabel">RGB</span>
                    <span class="ccfFormatVal" id="valRgb">rgb(59, 130, 246)</span>
                </div>
                <div class="ccfCodeCard" onclick="copyFormatVal(this)">
                    <span class="ccfFormatLabel">HSL</span>
                    <span class="ccfFormatVal" id="valHsl">hsl(217°, 91%, 60%)</span>
                </div>
                <div class="ccfCodeCard" onclick="copyFormatVal(this)">
                    <span class="ccfFormatLabel">HSV</span>
                    <span class="ccfFormatVal" id="valHsv">hsv(217°, 76%, 96%)</span>
                </div>
                <div class="ccfCodeCard" onclick="copyFormatVal(this)">
                    <span class="ccfFormatLabel">CMYK</span>
                    <span class="ccfFormatVal" id="valCmyk">cmyk(76%, 47%, 0%, 4%)</span>
                </div>
                <div class="ccfCodeCard" onclick="copyFormatVal(this)">
                    <span class="ccfFormatLabel">CSS / Named</span>
                    <span class="ccfFormatVal" id="valName">Royal Blue</span>
                </div>
            </div>
        </div>

        <!-- Shades & Tints Matrix -->
        <div class="ccfSectionTitle">Lightness Tints & Dark Shades</div>
        <div class="ccfStripRow" id="ccfTintsRow">
            <!-- Rendered by JS -->
        </div>

        <div class="ccfGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Supported Color Queries</h4>
            <ul class="ccfGuideList">
                <li><strong>Hexadecimal:</strong> 3-digit (#f00) or 6-digit (#ff0055).</li>
                <li><strong>RGB / RGBA:</strong> <code>rgb(255, 99, 71)</code> or raw comma-separated values.</li>
                <li><strong>CSS Color Names:</strong> Over 140 standard named colors (e.g., <em>coral, crimson, teal, indigo, lavender</em>).</li>
            </ul>
        </div>

        <!-- Related Color Tools Module -->
        <div style="margin-top: 24px; padding: 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px;">
            <h4 style="margin: 0 0 12px; font-size: 15px; font-weight: 800; color: #0f172a;">
                <i class="fas fa-palette text-purple-600"></i> Explore Related Color Tools &amp; Palette Generators
            </h4>
            <p style="margin: 0 0 14px; font-size: 13.5px; color: #64748b; line-height: 1.6;">
                Looking for cohesive harmonies or era-specific aesthetics? Combine individual color codes with our dedicated palette creators:
            </p>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="/color/palette" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #4338ca; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-camera-retro text-amber-600"></i> Vintage &amp; Themed Color Palette Generator &rarr;
                </a>
                <a href="/pastel-color-generator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-wand-magic-sparkles text-pink-500"></i> Pastel Color Generator
                </a>
                <a href="/neon-color-generator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-bolt text-cyan-500"></i> Neon Color Generator
                </a>
                <a href="/colors" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-swatchbook text-indigo-600"></i> All 40+ Color Tools
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('ccfPicker');
    const search = document.getElementById('ccfSearch');
    const randomBtn = document.getElementById('ccfRandomBtn');

    const heroCard = document.getElementById('ccfHeroCard');
    const heroName = document.getElementById('ccfHeroName');
    const heroHex = document.getElementById('ccfHeroHex');
    const copyHexBtn = document.getElementById('ccfCopyHexBtn');

    const valHex = document.getElementById('valHex');
    const valRgb = document.getElementById('valRgb');
    const valHsl = document.getElementById('valHsl');
    const valHsv = document.getElementById('valHsv');
    const valCmyk = document.getElementById('valCmyk');
    const valName = document.getElementById('valName');

    const tintsRow = document.getElementById('ccfTintsRow');

    const namedColors = {
        "aliceblue": "#F0F8FF", "antiquewhite": "#FAEBD7", "aqua": "#00FFFF", "aquamarine": "#7FFFD4", "azure": "#F0FFFF",
        "beige": "#F5F5DC", "bisque": "#FFE4C4", "black": "#000000", "blanchedalmond": "#FFEBCD", "blue": "#0000FF",
        "blueviolet": "#8A2BE2", "brown": "#A52A2A", "burlywood": "#DEB887", "cadetblue": "#5F9EA0", "chartreuse": "#7FFF00",
        "chocolate": "#D2691E", "coral": "#FF7F50", "cornflowerblue": "#6495ED", "crimson": "#DC143C", "cyan": "#00FFFF",
        "darkblue": "#00008B", "darkcyan": "#008B8B", "darkgoldenrod": "#B8860B", "darkgray": "#A9A9A9", "darkgreen": "#006400",
        "darkkhaki": "#BDB76B", "darkmagenta": "#8B008B", "darkolivegreen": "#556B2F", "darkorange": "#FF8C00", "darkorchid": "#9932CC",
        "darkred": "#8B0000", "darksalmon": "#E9967A", "darkseagreen": "#8FBC8F", "darkslateblue": "#483D8B", "darkslategray": "#2F4F4F",
        "darkturquoise": "#00CED1", "darkviolet": "#9400D3", "deeppink": "#FF1493", "deepskyblue": "#00BFFF", "dimgray": "#696969",
        "dodgerblue": "#1E90FF", "firebrick": "#B22222", "forestgreen": "#228B22", "fuchsia": "#FF00FF", "gainsboro": "#DCDCDC",
        "gold": "#FFD700", "goldenrod": "#DAA520", "gray": "#808080", "green": "#008000", "greenyellow": "#ADFF2F",
        "hotpink": "#FF69B4", "indianred": "#CD5C5C", "indigo": "#4B0082", "ivory": "#FFFFF0", "khaki": "#F0E68C",
        "lavender": "#E6E6FA", "lawngreen": "#7CFC00", "lemonchiffon": "#FFFACD", "lightblue": "#ADD8E6", "lightcoral": "#F08080",
        "lightgreen": "#90EE90", "lightpink": "#FFB6C1", "lightsalmon": "#FFA07A", "lightseagreen": "#20B2AA", "lightskyblue": "#87CEFA",
        "limegreen": "#32CD32", "magenta": "#FF00FF", "maroon": "#800000", "midnightblue": "#191970", "mintcream": "#F5FFFA",
        "navy": "#000080", "olive": "#808000", "orange": "#FFA500", "orangered": "#FF4500", "orchid": "#DA70D6",
        "palegreen": "#98FB98", "paleturquoise": "#AFEEEE", "pink": "#FFC0CB", "plum": "#DDA0DD", "powderblue": "#B0E0E6",
        "purple": "#800080", "red": "#FF0000", "royalblue": "#4169E1", "salmon": "#FA8072", "sandybrown": "#F4A460",
        "seagreen": "#2E8B57", "sienna": "#A0522D", "silver": "#C0C0C0", "skyblue": "#87CEEB", "slateblue": "#6A5ACD",
        "slategray": "#708090", "snow": "#FFFAFA", "springgreen": "#00FF7F", "steelblue": "#4682B4", "tan": "#D2B48C",
        "teal": "#008080", "thistle": "#D8BFD8", "tomato": "#FF6347", "turquoise": "#40E0D0", "violet": "#EE82EE",
        "wheat": "#F5DEB3", "white": "#FFFFFF", "yellow": "#FFFF00", "yellowgreen": "#9ACD32"
    };

    function parseInput(val) {
        val = val.trim().toLowerCase();
        if (namedColors[val]) return hexToRgb(namedColors[val]);

        if (val.startsWith('#')) {
            let c = val.replace('#', '');
            if (c.length === 3) c = c.split('').map(x => x+x).join('');
            if (c.length === 6) return hexToRgb('#' + c);
        }

        const rgbMatch = val.match(/rgba?\(?(\d+)[,\s]+(\d+)[,\s]+(\d+)/);
        if (rgbMatch) {
            return {
                r: Math.min(255, parseInt(rgbMatch[1])),
                g: Math.min(255, parseInt(rgbMatch[2])),
                b: Math.min(255, parseInt(rgbMatch[3]))
            };
        }

        const hslMatch = val.match(/hsla?\(?(\d+)[,\s]+(\d+)%?[,\s]+(\d+)%/);
        if (hslMatch) {
            return hslToRgb(parseInt(hslMatch[1]), parseInt(hslMatch[2]), parseInt(hslMatch[3]));
        }

        return null;
    }

    function hexToRgb(hex) {
        let clean = hex.replace('#', '');
        return {
            r: parseInt(clean.substring(0, 2), 16),
            g: parseInt(clean.substring(2, 4), 16),
            b: parseInt(clean.substring(4, 6), 16)
        };
    }

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
    }

    function rgbToHsl(r, g, b) {
        r /= 255; g /= 255; b /= 255;
        const max = Math.max(r, g, b), min = Math.min(r, g, b);
        let h, s, l = (max + min) / 2;
        if (max === min) {
            h = s = 0;
        } else {
            const d = max - min;
            s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
            switch (max) {
                case r: h = (g - b) / d + (g < b ? 6 : 0); break;
                case g: h = (b - r) / d + 2; break;
                case b: h = (r - g) / d + 4; break;
            }
            h /= 6;
        }
        return { h: Math.round(h * 360), s: Math.round(s * 100), l: Math.round(l * 100) };
    }

    function hslToRgb(h, s, l) {
        s /= 100; l /= 100;
        const k = n => (n + h / 30) % 12;
        const a = s * Math.min(l, 1 - l);
        const f = n => l - a * Math.max(-1, Math.min(k(n) - 3, Math.min(9 - k(n), 1)));
        return { r: Math.round(255 * f(0)), g: Math.round(255 * f(8)), b: Math.round(255 * f(4)) };
    }

    function rgbToHsv(r, g, b) {
        r /= 255; g /= 255; b /= 255;
        const max = Math.max(r, g, b), min = Math.min(r, g, b);
        const d = max - min;
        let h = 0, s = max === 0 ? 0 : d / max, v = max;
        if (max !== min) {
            switch (max) {
                case r: h = (g - b) / d + (g < b ? 6 : 0); break;
                case g: h = (b - r) / d + 2; break;
                case b: h = (r - g) / d + 4; break;
            }
            h /= 6;
        }
        return { h: Math.round(h * 360), s: Math.round(s * 100), v: Math.round(v * 100) };
    }

    function rgbToCmyk(r, g, b) {
        let c = 1 - (r / 255), m = 1 - (g / 255), y = 1 - (b / 255);
        let k = Math.min(c, Math.min(m, y));
        if (k === 1) return { c: 0, m: 0, y: 0, k: 100 };
        c = Math.round(((c - k) / (1 - k)) * 100);
        m = Math.round(((m - k) / (1 - k)) * 100);
        y = Math.round(((y - k) / (1 - k)) * 100);
        k = Math.round(k * 100);
        return { c, m, y, k };
    }

    function findClosestName(hex) {
        let minDiff = Infinity;
        let closest = "Custom Color";
        const rgb = hexToRgb(hex);

        for (const [name, h] of Object.entries(namedColors)) {
            const nRgb = hexToRgb(h);
            const diff = Math.sqrt(Math.pow(rgb.r - nRgb.r, 2) + Math.pow(rgb.g - nRgb.g, 2) + Math.pow(rgb.b - nRgb.b, 2));
            if (diff < minDiff) {
                minDiff = diff;
                closest = name.charAt(0).toUpperCase() + name.slice(1);
            }
        }
        return closest;
    }

    function updateView(rgb) {
        if (!rgb) return;
        const hex = rgbToHex(rgb.r, rgb.g, rgb.b);
        const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);
        const hsv = rgbToHsv(rgb.r, rgb.g, rgb.b);
        const cmyk = rgbToCmyk(rgb.r, rgb.g, rgb.b);
        const name = findClosestName(hex);

        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';

        heroCard.style.background = hex;
        heroCard.style.color = textColor;
        heroName.textContent = name;
        heroHex.textContent = hex;

        picker.value = hex;

        valHex.textContent = hex;
        valRgb.textContent = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;
        valHsl.textContent = `hsl(${hsl.h}°, ${hsl.s}%, ${hsl.l}%)`;
        valHsv.textContent = `hsv(${hsv.h}°, ${hsv.s}%, ${hsv.v}%)`;
        valCmyk.textContent = `cmyk(${cmyk.c}%, ${cmyk.m}%, ${cmyk.y}%, ${cmyk.k}%)`;
        valName.textContent = name;

        // Render Tints Strip
        const steps = [10, 25, 40, 55, 70, 85, 95];
        tintsRow.innerHTML = steps.map(l => {
            const tintRgb = hslToRgb(hsl.h, hsl.s, l);
            const tintHex = rgbToHex(tintRgb.r, tintRgb.g, tintRgb.b);
            return `<div class="ccfStripSlice" style="background: ${tintHex};" title="${tintHex}" onclick="setFromHex('${tintHex}')"></div>`;
        }).join('');
    }

    window.setFromHex = function(hex) {
        search.value = hex;
        updateView(hexToRgb(hex));
    };

    window.copyFormatVal = function(el) {
        const valEl = el.querySelector('.ccfFormatVal');
        if (valEl) {
            navigator.clipboard.writeText(valEl.textContent).then(() => {
                const orig = valEl.textContent;
                valEl.textContent = 'COPIED!';
                setTimeout(() => { valEl.textContent = orig; }, 1000);
            });
        }
    };

    search.addEventListener('input', function() {
        const rgb = parseInput(this.value);
        if (rgb) updateView(rgb);
    });

    picker.addEventListener('input', function() {
        search.value = this.value.toUpperCase();
        updateView(hexToRgb(this.value));
    });

    copyHexBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(heroHex.textContent).then(() => {
            const orig = copyHexBtn.innerHTML;
            copyHexBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyHexBtn.innerHTML = orig; }, 1200);
        });
    });

    randomBtn.addEventListener('click', function() {
        const r = Math.floor(Math.random() * 256);
        const g = Math.floor(Math.random() * 256);
        const b = Math.floor(Math.random() * 256);
        const hex = rgbToHex(r, g, b);
        search.value = hex;
        updateView({ r, g, b });
    });

    updateView({ r: 59, g: 130, b: 246 });
});
</script>
@endsection
