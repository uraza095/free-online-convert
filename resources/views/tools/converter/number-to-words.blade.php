@extends('layouts.app', ['title' => ($tool['label'] ?? 'Number to Words Converter') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <div class="ntwWrap">
        <div class="ntwGrid">
            <div class="ntwCard">
                <div class="ntwDesc">Enter a number, select your preferred currency format, then view the instant conversion to words.</div>

                <div class="ntwBlock">
                    <div class="ntwLabel">Enter Number</div>
                    <input id="ntwInput" class="ntwInput" type="number" placeholder="123456" step="any">
                </div>

                <div class="ntwBlock">
                    <div class="ntwLabel">Currency Format</div>
                    <select id="ntwFormat" class="ntwSelect">
                        <option value="standard">Standard (None)</option>
                        <option value="usd">US Dollar ($)</option>
                        <option value="inr">Indian Rupee (₹)</option>
                        <option value="gbp">British Pound (£)</option>
                        <option value="eur">Euro (€)</option>
                    </select>
                </div>

                <div class="ntwBlock">
                    <div class="ntwLabel">Quick Examples</div>
                    <div class="ntwExamples">
                        <button type="button" class="ntwExBtn" data-value="1000">1,000</button>
                        <button type="button" class="ntwExBtn" data-value="50000">50,000</button>
                        <button type="button" class="ntwExBtn" data-value="1000000">1,000,000</button>
                        <button type="button" class="ntwExBtn" data-value="1500000">15,00,000</button>
                        <button type="button" class="ntwExBtn" data-value="10000000">1,00,00,000</button>
                    </div>
                </div>

                <div class="ntwBtnRow">
                    <button type="button" class="ntwBtn ntwBtnPrimary" id="ntwConvert">Convert to Words</button>
                    <button type="button" class="ntwBtn ntwBtnGhost" id="ntwReset">Reset</button>
                </div>

                <div id="ntwError" class="ntwError" aria-live="polite"></div>
            </div>

            <div class="ntwResultCard">
                <div class="ntwResultTop">
                    <div class="ntwResultTitle">Result</div>
                    <div class="ntwStatus" id="ntwStatus">Ready for conversion.</div>
                </div>

                <div class="ntwMainWords" id="ntwMainWords">Enter a number above to see it converted to words</div>
                <div class="ntwSubText" id="ntwSubText">Your converted number will appear here in written word format.</div>

                <div class="ntwStatsGrid">
                    <div class="ntwStatItem">
                        <div class="ntwStatLabel">FORMAT</div>
                        <div class="ntwStatValue" id="statFormat">Standard</div>
                    </div>
                    <div class="ntwStatItem">
                        <div class="ntwStatLabel">DIGITS</div>
                        <div class="ntwStatValue" id="statDigits">0</div>
                    </div>
                    <div class="ntwStatItem">
                        <div class="ntwStatLabel">WORDS</div>
                        <div class="ntwStatValue" id="statWords">0</div>
                    </div>
                    <div class="ntwStatItem">
                        <div class="ntwStatLabel">CHARACTERS</div>
                        <div class="ntwStatValue" id="statChars">0</div>
                    </div>
                </div>

                <button type="button" class="ntwCopyBtn" id="ntwCopy">
                    <i class="fas fa-copy"></i> Copy Result
                </button>
            </div>
        </div>
    </div>

    <style>
        .ntwWrap { max-width: 1100px; margin: 10px auto 0 auto; }
        .ntwGrid { display: grid; grid-template-columns: 420px 1fr; gap: 24px; align-items: start; }
        @media (max-width: 980px) { .ntwGrid { grid-template-columns: 1fr; } }

        .ntwCard {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
        }

        .ntwDesc { color: #64748b; font-size: 14px; margin-bottom: 24px; line-height: 1.6; }

        .ntwBlock { margin-bottom: 20px; }
        .ntwLabel { font-weight: 800; color: #0f172a; margin-bottom: 10px; font-size: 15px; }
        .ntwInput, .ntwSelect {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px;
            font-size: 15px;
            outline: none;
            background: #f8fafc;
            color: #0f172a;
            transition: all 0.2s ease;
        }
        .ntwInput:focus, .ntwSelect:focus { border-color: #2563eb; background: #fff; box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }

        .ntwExamples { display: flex; flex-wrap: wrap; gap: 8px; }
        .ntwExBtn {
            background: #eff6ff;
            border: none;
            color: #2563eb;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }
        .ntwExBtn:hover { background: #dbeafe; transform: translateY(-1px); }

        .ntwBtnRow { display: grid; grid-template-columns: 1fr auto; gap: 12px; margin-top: 10px; }
        .ntwBtn {
            height: 52px;
            border-radius: 12px;
            font-weight: 800;
            cursor: pointer;
            border: 1px solid transparent;
            padding: 0 24px;
            font-size: 15px;
            transition: all 0.2s;
        }
        .ntwBtnPrimary { background: #2563eb; color: #fff; }
        .ntwBtnPrimary:hover { background: #1d4ed8; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3); }
        .ntwBtnGhost { background: #fff; border-color: #e2e8f0; color: #64748b; min-width: 120px; }
        .ntwBtnGhost:hover { border-color: #cbd5e1; color: #0f172a; }

        .ntwError {
            display: none;
            margin-top: 16px;
            background: #fef2f2;
            border: 1px solid #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        /* Result Card - Blue Theme */
        .ntwResultCard {
            background: #0056e0;
            background: linear-gradient(135deg, #0056e0 0%, #0041a8 100%);
            border-radius: 24px;
            padding: 32px;
            color: #fff;
            box-shadow: 0 20px 40px rgba(0, 86, 224, 0.25);
            min-height: 480px;
            display: flex;
            flex-direction: column;
        }

        .ntwResultTop { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .ntwResultTitle { font-size: 24px; font-weight: 800; letter-spacing: -0.02em; }
        .ntwStatus { font-size: 13px; opacity: 0.8; }

        .ntwMainWords { font-size: 18px; font-weight: 600; margin-bottom: 24px; min-height: 60px; line-height: 1.6; }
        .ntwSubText { font-size: 14px; opacity: 0.7; margin-bottom: 32px; }

        .ntwStatsGrid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 32px; }
        .ntwStatItem { background: rgba(255, 255, 255, 0.1); border-radius: 16px; padding: 16px; border: 1px solid rgba(255, 255, 255, 0.1); }
        .ntwStatLabel { font-size: 11px; font-weight: 800; opacity: 0.6; letter-spacing: 0.05em; margin-bottom: 8px; }
        .ntwStatValue { font-size: 20px; font-weight: 800; }

        .ntwCopyBtn {
            margin-top: auto;
            width: 100%;
            height: 56px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.2s;
        }
        .ntwCopyBtn:hover { background: rgba(255, 255, 255, 0.2); }
    </style>

    <script>
        (function() {
            const input = document.getElementById('ntwInput');
            const formatSelect = document.getElementById('ntwFormat');
            const btnConvert = document.getElementById('ntwConvert');
            const btnReset = document.getElementById('ntwReset');
            const btnCopy = document.getElementById('ntwCopy');
            const err = document.getElementById('ntwError');

            const mainWords = document.getElementById('ntwMainWords');
            const status = document.getElementById('ntwStatus');
            const statFormat = document.getElementById('statFormat');
            const statDigits = document.getElementById('statDigits');
            const statWords = document.getElementById('statWords');
            const statChars = document.getElementById('statChars');

            const examples = document.querySelectorAll('.ntwExBtn');

            function showError(msg) {
                err.textContent = msg || '';
                err.style.display = msg ? 'block' : 'none';
            }

            function numberToWords(n, format = 'standard') {
                if (isNaN(n)) return '';
                if (n === 0) return 'Zero';

                const units = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
                const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
                
                let words = '';

                if (format === 'inr') {
                    // Indian System: Lakh, Crore
                    return convertIndian(n);
                }

                // International System: Million, Billion
                return convertInternational(n);

                function convertInternational(num) {
                    if (num === 0) return '';
                    if (num < 20) return units[num];
                    if (num < 100) return tens[Math.floor(num / 10)] + (num % 10 !== 0 ? ' ' + units[num % 10] : '');
                    if (num < 1000) return units[Math.floor(num / 100)] + ' Hundred' + (num % 100 !== 0 ? ' and ' + convertInternational(num % 100) : '');
                    
                    const scales = ['', 'Thousand', 'Million', 'Billion', 'Trillion', 'Quadrillion'];
                    let wordList = [];
                    let i = 0;
                    while (num > 0) {
                        let chunk = num % 1000;
                        if (chunk !== 0) {
                            let s = convertInternational(chunk);
                            wordList.unshift(s + (scales[i] ? ' ' + scales[i] : ''));
                        }
                        num = Math.floor(num / 1000);
                        i++;
                    }
                    return wordList.join(', ');
                }

                function convertIndian(num) {
                    if (num === 0) return '';
                    if (num < 20) return units[num];
                    if (num < 100) return tens[Math.floor(num / 10)] + (num % 10 !== 0 ? ' ' + units[num % 10] : '');
                    if (num < 1000) return units[Math.floor(num / 100)] + ' Hundred' + (num % 100 !== 0 ? ' ' + convertIndian(num % 100) : '');

                    const indianScales = [
                        { val: 10000000, label: 'Crore' },
                        { val: 100000, label: 'Lakh' },
                        { val: 1000, label: 'Thousand' }
                    ];

                    for (let scale of indianScales) {
                        if (num >= scale.val) {
                            return convertIndian(Math.floor(num / scale.val)) + ' ' + scale.label + (num % scale.val !== 0 ? ' ' + convertIndian(num % scale.val) : '');
                        }
                    }
                    return '';
                }
            }

            function handleConversion() {
                showError('');
                const val = parseFloat(input.value);
                if (isNaN(val)) {
                    showError('Please enter a valid number.');
                    return;
                }

                const format = formatSelect.value;
                let words = numberToWords(Math.floor(Math.abs(val)), format);
                
                if (val < 0) words = 'Minus ' + words;

                // Handle decimals if any
                if (val % 1 !== 0) {
                    const decimalPart = input.value.split('.')[1];
                    if (decimalPart) {
                        words += ' Point';
                        for (let digit of decimalPart) {
                            const d = parseInt(digit);
                            const digitWords = ['Zero', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine'];
                            words += ' ' + digitWords[d];
                        }
                    }
                }

                // Add Currency Suffix
                if (format === 'usd') words += ' US Dollars';
                else if (format === 'inr') words += ' Rupees';
                else if (format === 'gbp') words += ' British Pounds';
                else if (format === 'eur') words += ' Euros';

                mainWords.textContent = words;
                status.textContent = 'Conversion successful!';
                statFormat.textContent = formatSelect.options[formatSelect.selectedIndex].text.split(' (')[0];
                statDigits.textContent = input.value.replace(/[^0-9]/g, '').length;
                statWords.textContent = words.split(' ').length;
                statChars.textContent = words.length;
            }

            btnConvert.addEventListener('click', handleConversion);

            btnReset.addEventListener('click', function() {
                input.value = '';
                formatSelect.value = 'standard';
                mainWords.textContent = 'Enter a number above to see it converted to words';
                status.textContent = 'Ready for conversion.';
                statFormat.textContent = 'Standard';
                statDigits.textContent = '0';
                statWords.textContent = '0';
                statChars.textContent = '0';
                showError('');
            });

            examples.forEach(ex => {
                ex.addEventListener('click', () => {
                    input.value = ex.dataset.value;
                    handleConversion();
                });
            });

            btnCopy.addEventListener('click', async function() {
                const text = mainWords.textContent;
                if (!text || text.includes('Enter a number')) return;
                
                try {
                    await navigator.clipboard.writeText(text);
                    const originalText = btnCopy.innerHTML;
                    btnCopy.innerHTML = '<i class="fas fa-check"></i> Copied!';
                    setTimeout(() => { btnCopy.innerHTML = originalText; }, 2000);
                } catch (e) {
                    alert('Failed to copy to clipboard.');
                }
            });

            // Live update on input
            input.addEventListener('input', () => {
                if (input.value) handleConversion();
            });
            formatSelect.addEventListener('change', () => {
                if (input.value) handleConversion();
            });

        })();
    </script>
@endsection
