@extends('layouts.app', ['title' => 'Twitter (X) Hashtag Combiner - Multi-List Permutation & Matrix Generator', 'platforms' => $platforms])

@section('content')
<style>
    .thcWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .thcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .thcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(29, 161, 242, 0.12) 0%, rgba(15, 23, 42, 0.08) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .thcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .thcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .thcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .thcGridInputs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .thcGridInputs { grid-template-columns: 1fr; }
    }
    .thcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .thcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .thcTextarea {
        width: 100%;
        min-height: 130px;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-family: inherit;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
        resize: vertical;
    }
    .thcTextarea:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Options Bar */
    .thcOptionsBar {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 20px;
    }
    .thcCheckboxLbl {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
    }

    /* Results */
    .thcResultHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .thcResultTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        text-transform: uppercase;
    }
    .thcResultBox {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 16px;
        min-height: 120px;
        font-size: 15px;
        line-height: 1.6;
        color: #0284c7;
        font-weight: 600;
        word-break: break-word;
        margin-bottom: 20px;
    }

    .thcActions {
        display: flex;
        gap: 12px;
    }
    .thcBtnCopy {
        flex: 1;
        background: #0284c7;
        color: #fff;
        border: none;
        padding: 12px 18px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
    }
    .thcBtnCopy:hover { background: #0369a1; }
    .thcBtnClear {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        padding: 12px 18px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
    }
    .thcBtnClear:hover { background: #e2e8f0; color: #0f172a; }

    .thcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .thcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .thcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="thcWrap">
    <div class="thcHeader">
        <div class="thcBadge"><i class="fab fa-x-twitter"></i> Permutation Matrix & Combiner</div>
        <h1 class="thcTitle">Twitter Hashtag Combiner</h1>
        <p class="thcSub">Combine multiple keyword lists into high-converting compound Twitter/X hashtags with automated CamelCase formatting and 1-click export.</p>
    </div>

    <div class="thcCard">
        <div class="thcGridInputs">
            <div class="thcGroup">
                <label class="thcLabel">List A (Prefix / Modifier / Niche)</label>
                <textarea id="thcListA" class="thcTextarea" placeholder="Enter keywords (one per line)...">AI
SaaS
Tech
Crypto</textarea>
            </div>

            <div class="thcGroup">
                <label class="thcLabel">List B (Core Topic / Root Keyword)</label>
                <textarea id="thcListB" class="thcTextarea" placeholder="Enter keywords (one per line)...">Tools
Marketing
Founder
Trends</textarea>
            </div>
        </div>

        <div class="thcOptionsBar">
            <label class="thcCheckboxLbl">
                <input type="checkbox" id="thcOptCamel" checked> #CamelCase Formatting
            </label>
            <label class="thcCheckboxLbl">
                <input type="checkbox" id="thcOptHash" checked> Include '#' Prefix
            </label>
            <label class="thcCheckboxLbl">
                <input type="checkbox" id="thcOptDedup" checked> Remove Duplicates
            </label>
        </div>

        <div class="thcResultHeader">
            <span class="thcResultTitle"><i class="fas fa-hashtag" style="color: #0284c7;"></i> Generated Compound Hashtags (<span id="thcCount">16</span> Combinations)</span>
            <span style="font-size: 12px; color: #64748b;" id="thcCharFootprint">0 Characters</span>
        </div>

        <div class="thcResultBox" id="thcResult">
            <!-- Populated via JS -->
        </div>

        <div class="thcActions">
            <button type="button" class="thcBtnCopy" id="thcCopyBtn">
                <i class="far fa-copy"></i> Copy All Combined Hashtags
            </button>
            <button type="button" class="thcBtnClear" id="thcClearBtn">
                <i class="fas fa-trash-can"></i> Clear All
            </button>
        </div>

        <div class="thcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Why CamelCase Hashtags Rank Better on Twitter/X</h4>
            <ul class="thcGuideList">
                <li><strong>Accessibility & Screen Readers:</strong> Screen readers and Twitter's NLP parsers recognize compound words significantly better when capital letters separate words (e.g., <code>#AITools</code> vs <code>#aitools</code>).</li>
                <li><strong>Hashtag Permutation Strategy:</strong> Combine your core niche keyword with sub-verticals to discover low-competition search tags.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const listAInput = document.getElementById('thcListA');
    const listBInput = document.getElementById('thcListB');
    const optCamel = document.getElementById('thcOptCamel');
    const optHash = document.getElementById('thcOptHash');
    const optDedup = document.getElementById('thcOptDedup');

    const resultBox = document.getElementById('thcResult');
    const countEl = document.getElementById('thcCount');
    const charFootprintEl = document.getElementById('thcCharFootprint');
    const copyBtn = document.getElementById('thcCopyBtn');
    const clearBtn = document.getElementById('thcClearBtn');

    function capitalizeWord(w) {
        if (!w) return '';
        return w.charAt(0).toUpperCase() + w.slice(1);
    }

    function cleanKeyword(str) {
        return str.replace(/[^a-zA-Z0-9]/g, '');
    }

    function combineHashtags() {
        const linesA = listAInput.value.split('\n').map(s => cleanKeyword(s.trim())).filter(Boolean);
        const linesB = listBInput.value.split('\n').map(s => cleanKeyword(s.trim())).filter(Boolean);

        const useCamel = optCamel.checked;
        const useHash = optHash.checked;
        const useDedup = optDedup.checked;

        if (linesA.length === 0 || linesB.length === 0) {
            resultBox.textContent = 'Add keywords to both lists above to generate combinations.';
            countEl.textContent = '0';
            charFootprintEl.textContent = '0 Characters';
            return;
        }

        let combined = [];

        linesA.forEach(a => {
            linesB.forEach(b => {
                let termA = useCamel ? capitalizeWord(a) : a.toLowerCase();
                let termB = useCamel ? capitalizeWord(b) : b.toLowerCase();
                let full = termA + termB;
                if (useHash) full = '#' + full;
                combined.push(full);
            });
        });

        if (useDedup) {
            combined = Array.from(new Set(combined));
        }

        const outText = combined.join(' ');
        resultBox.textContent = outText;
        countEl.textContent = combined.length;
        charFootprintEl.textContent = `${outText.length} Characters`;
    }

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(resultBox.textContent).then(() => {
            const orig = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied Combinations!';
            copyBtn.style.background = '#16a34a';
            setTimeout(() => {
                copyBtn.innerHTML = orig;
                copyBtn.style.background = '#0284c7';
            }, 2000);
        });
    });

    clearBtn.addEventListener('click', function() {
        listAInput.value = '';
        listBInput.value = '';
        combineHashtags();
    });

    [listAInput, listBInput].forEach(el => el.addEventListener('input', combineHashtags));
    [optCamel, optHash, optDedup].forEach(el => el.addEventListener('change', combineHashtags));

    combineHashtags();
});
</script>
@endpush
@endsection
