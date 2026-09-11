@extends('layouts.app')

@section('title', 'Wrist Size Calculator - Body Frame Size & Watch / Bracelet Sizing')
@section('description', 'Calculate your exact wrist size category, skeletal body frame (small, medium, large), ideal watch case diameter (mm), lug-to-lug limits, and bracelet/strap sizes.')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-3">
            Wrist Size Calculator
        </h1>
        <p class="text-base sm:text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
            Determine your skeletal body frame size, wrist circumference classification, ideal proportional watch case diameter (mm), and bracelet strap fit.
        </p>
    </div>

    <!-- Calculator Card -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8 mb-8">
        <!-- Toggle Biological Sex and Unit -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Biological Sex</label>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" id="sexMaleBtn" class="sex-btn py-2.5 px-4 rounded-xl border border-blue-600 bg-blue-600 text-white font-medium text-sm transition-colors text-center">
                        Male
                    </button>
                    <button type="button" id="sexFemaleBtn" class="sex-btn py-2.5 px-4 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium text-sm transition-colors text-center">
                        Female
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Measurement Unit</label>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" id="unitInBtn" class="unit-btn py-2.5 px-4 rounded-xl border border-blue-600 bg-blue-600 text-white font-medium text-sm transition-colors text-center">
                        Inches (in)
                    </button>
                    <button type="button" id="unitCmBtn" class="unit-btn py-2.5 px-4 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium text-sm transition-colors text-center">
                        Centimeters (cm)
                    </button>
                </div>
            </div>
        </div>

        <!-- Inputs Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
            <!-- Wrist Circumference -->
            <div>
                <label for="wristInput" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Wrist Circumference <span id="wristUnitLabel" class="text-blue-500 font-normal">(inches)</span> <span class="text-red-500">*</span>
                </label>
                <input type="number" id="wristInput" value="7.0" step="0.1" min="3" max="35" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Measure just above the wrist bone (towards elbow)</span>
            </div>

            <!-- Total Height -->
            <div>
                <label for="heightInput" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Total Height <span id="heightUnitLabel" class="text-blue-500 font-normal">(inches)</span> <span class="text-red-500">*</span>
                </label>
                <input type="number" id="heightInput" value="70" step="0.5" min="20" max="250" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Used for accurate skeletal body frame sizing</span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-4 pt-2">
            <button type="button" id="calcBtn" class="flex-1 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold py-3.5 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 text-center text-base">
                Calculate Sizing & Frame
            </button>
            <button type="button" id="resetBtn" class="px-6 py-3.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Reset
            </button>
        </div>
    </div>

    <!-- Results Section -->
    <div id="results" class="hidden space-y-8">
        <!-- Main Frame & Wrist Category Banner -->
        <div class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 dark:from-gray-800 dark:via-gray-800 dark:to-gray-750 rounded-2xl p-6 sm:p-8 border border-blue-100 dark:border-gray-700 shadow-md">
            <div class="text-center mb-6">
                <span class="text-xs uppercase tracking-wider font-bold text-blue-600 dark:text-blue-400 bg-blue-100 dark:bg-blue-900/40 px-3 py-1 rounded-full">
                    Skeletal Analysis & Sizing
                </span>
                <h2 id="frameSummary" class="text-2xl sm:text-4xl font-extrabold text-gray-900 dark:text-white mt-3">
                    --
                </h2>
                <p id="frameDescription" class="text-gray-600 dark:text-gray-300 text-sm sm:text-base mt-2 max-w-2xl mx-auto">
                    --
                </p>
            </div>

            <!-- Key Metrics Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-gray-700 p-4 rounded-xl shadow-sm text-center border border-gray-100 dark:border-gray-600">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Wrist Category</span>
                    <p id="wristCategory" class="text-lg sm:text-xl font-bold text-blue-600 dark:text-blue-400 mt-1">--</p>
                    <span id="wristInCmText" class="text-xs text-gray-400 mt-0.5 block">--</span>
                </div>
                <div class="bg-white dark:bg-gray-700 p-4 rounded-xl shadow-sm text-center border border-gray-100 dark:border-gray-600">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Ideal Watch Case</span>
                    <p id="watchCaseSize" class="text-lg sm:text-xl font-bold text-indigo-600 dark:text-indigo-400 mt-1">--</p>
                    <span class="text-xs text-gray-400 mt-0.5 block">Diameter (mm)</span>
                </div>
                <div class="bg-white dark:bg-gray-700 p-4 rounded-xl shadow-sm text-center border border-gray-100 dark:border-gray-600">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Max Lug-to-Lug</span>
                    <p id="lugToLugSize" class="text-lg sm:text-xl font-bold text-purple-600 dark:text-purple-400 mt-1">--</p>
                    <span class="text-xs text-gray-400 mt-0.5 block">Span limit (mm)</span>
                </div>
                <div class="bg-white dark:bg-gray-700 p-4 rounded-xl shadow-sm text-center border border-gray-100 dark:border-gray-600">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Bracelet / Strap Size</span>
                    <p id="braceletSize" class="text-lg sm:text-xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">--</p>
                    <span id="braceletLenText" class="text-xs text-gray-400 mt-0.5 block">--</span>
                </div>
            </div>
        </div>

        <!-- Watch Case Sizing Guide & Proportions -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                <svg class="w-6 h-6 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Watch Case & Dial Proportion Guide
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-750">
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Style Profile</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Recommended Diameter</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Ideal Lug-to-Lug</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Strap Width</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Suitability</th>
                        </tr>
                    </thead>
                    <tbody id="watchTable" class="divide-y divide-gray-100 dark:divide-gray-700">
                        <!-- Injected via JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Frame Size & Ideal Weight Correlation -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Skeletal Frame Index Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3 flex items-center">
                    <span class="p-2 bg-blue-100 dark:bg-blue-900/50 rounded-lg text-blue-600 dark:text-blue-400 mr-2">
                        🦴
                    </span>
                    Height-to-Wrist Ratio (r)
                </h3>
                <div class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                    <div class="flex justify-between items-center py-1 border-b border-gray-100 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Calculated Index $r$:</span>
                        <span id="rIndexVal" class="font-bold text-blue-600 dark:text-blue-400 text-base">--</span>
                    </div>
                    <div class="flex justify-between items-center py-1 border-b border-gray-100 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Clinical Classification:</span>
                        <span id="frameClass" class="font-semibold text-gray-900 dark:text-white">--</span>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 pt-1" id="frameAdvice">
                        --
                    </p>
                </div>
            </div>

            <!-- Jewelry & Bracelet Sizing Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3 flex items-center">
                    <span class="p-2 bg-indigo-100 dark:bg-indigo-900/50 rounded-lg text-indigo-600 dark:text-indigo-400 mr-2">
                        ✨
                    </span>
                    Bracelet & Jewelry Fit Guide
                </h3>
                <div class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                    <div class="flex justify-between items-center py-1 border-b border-gray-100 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Snug / Fitted:</span>
                        <span id="snugFit" class="font-semibold text-gray-900 dark:text-white">--</span>
                    </div>
                    <div class="flex justify-between items-center py-1 border-b border-gray-100 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Comfort Fit (Recommended):</span>
                        <span id="comfortFit" class="font-bold text-indigo-600 dark:text-indigo-400">--</span>
                    </div>
                    <div class="flex justify-between items-center py-1 border-b border-gray-100 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Loose / Bangle Fit:</span>
                        <span id="looseFit" class="font-semibold text-gray-900 dark:text-white">--</span>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 pt-1">
                        Add 0.5 to 0.75 inches (1.3 to 2 cm) to your raw circumference for everyday comfort fit.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Informational Guide -->
    <div class="mt-12 bg-white dark:bg-gray-800 rounded-2xl shadow-md border border-gray-100 dark:border-gray-700 p-6 sm:p-8 space-y-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">
                How Wrist Size Determines Body Frame & Watch Proportion
            </h2>
            <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                The wrist is one of the few areas on the human body with virtually no adipose (fat) storage or substantial muscle mass. Because of this, medical anthropometrists use wrist circumference combined with height to calculate the <strong>Height-to-Wrist Ratio ($r = \text{Height} / \text{Wrist}$)</strong>, establishing your innate bone density and frame architecture.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-5 bg-blue-50 dark:bg-gray-700/50 rounded-xl border border-blue-100 dark:border-gray-600">
                <h3 class="font-bold text-blue-700 dark:text-blue-300 text-base mb-2">Small Frame</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300">
                    $r > 10.4$ (Men) / $r > 11.0$ (Women). Narrow joint diameter. Naturally suited for 36mm–39mm dress watches and slim jewelry. Natural lean body mass capacity is slightly lower.
                </p>
            </div>

            <div class="p-5 bg-indigo-50 dark:bg-gray-700/50 rounded-xl border border-indigo-100 dark:border-gray-600">
                <h3 class="font-bold text-indigo-700 dark:text-indigo-300 text-base mb-2">Medium Frame</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300">
                    $9.6 \le r \le 10.4$ (Men) / $10.1 \le r \le 11.0$ (Women). Proportional bone structure. Ideal for standard 39mm–42mm tool watches, divers, and chronographs.
                </p>
            </div>

            <div class="p-5 bg-purple-50 dark:bg-gray-700/50 rounded-xl border border-purple-100 dark:border-gray-600">
                <h3 class="font-bold text-purple-700 dark:text-purple-300 text-base mb-2">Large Frame</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300">
                    $r < 9.6$ (Men) / $r < 10.1$ (Women). Heavy, robust skeletal build. Carries 42mm–46mm oversized watches and wide cuff bracelets with natural balance.
                </p>
            </div>
        </div>

        <!-- FAQ -->
        <div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h3>
            <div class="space-y-4">
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/40">
                    <h4 class="font-semibold text-gray-900 dark:text-white text-sm sm:text-base">What is the "Lug-to-Lug" watch rule?</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                        Case diameter (e.g. 40mm) is only half the equation. The <em>lug-to-lug length</em> is the total distance from the top horn/lug of the watch case to the bottom horn. To prevent the watch from looking oversized or hanging over the edge of your wrist, the lug-to-lug distance should not exceed the flat surface width of your wrist (typically ~70-75% of your wrist span).
                    </p>
                </div>
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/40">
                    <h4 class="font-semibold text-gray-900 dark:text-white text-sm sm:text-base">Can you make your wrists bigger through exercise?</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                        No significant change will occur at the wrist joint itself, as it consists predominantly of bones, tendons, and ligaments rather than muscle bellies. However, training your forearms (wrist flexors, extensors, and brachioradialis) will build dramatic muscular mass just 2–3 inches above the wrist.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currentSex = 'male';
    let currentUnit = 'inch'; // 'inch' or 'cm'

    const sexMaleBtn = document.getElementById('sexMaleBtn');
    const sexFemaleBtn = document.getElementById('sexFemaleBtn');
    const unitInBtn = document.getElementById('unitInBtn');
    const unitCmBtn = document.getElementById('unitCmBtn');

    const wristInput = document.getElementById('wristInput');
    const heightInput = document.getElementById('heightInput');
    const wristUnitLabel = document.getElementById('wristUnitLabel');
    const heightUnitLabel = document.getElementById('heightUnitLabel');

    const calcBtn = document.getElementById('calcBtn');
    const resetBtn = document.getElementById('resetBtn');
    const results = document.getElementById('results');

    function updateSexUI() {
        if (currentSex === 'male') {
            sexMaleBtn.className = 'sex-btn py-2.5 px-4 rounded-xl border border-blue-600 bg-blue-600 text-white font-medium text-sm transition-colors text-center';
            sexFemaleBtn.className = 'sex-btn py-2.5 px-4 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium text-sm transition-colors text-center';
        } else {
            sexFemaleBtn.className = 'sex-btn py-2.5 px-4 rounded-xl border border-blue-600 bg-blue-600 text-white font-medium text-sm transition-colors text-center';
            sexMaleBtn.className = 'sex-btn py-2.5 px-4 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium text-sm transition-colors text-center';
        }
    }

    function updateUnitUI() {
        if (currentUnit === 'inch') {
            unitInBtn.className = 'unit-btn py-2.5 px-4 rounded-xl border border-blue-600 bg-blue-600 text-white font-medium text-sm transition-colors text-center';
            unitCmBtn.className = 'unit-btn py-2.5 px-4 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium text-sm transition-colors text-center';
            wristUnitLabel.textContent = '(inches)';
            heightUnitLabel.textContent = '(inches)';
        } else {
            unitCmBtn.className = 'unit-btn py-2.5 px-4 rounded-xl border border-blue-600 bg-blue-600 text-white font-medium text-sm transition-colors text-center';
            unitInBtn.className = 'unit-btn py-2.5 px-4 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium text-sm transition-colors text-center';
            wristUnitLabel.textContent = '(cm)';
            heightUnitLabel.textContent = '(cm)';
        }
    }

    sexMaleBtn.addEventListener('click', function() {
        currentSex = 'male';
        updateSexUI();
        if (currentUnit === 'inch') {
            wristInput.value = 7.0;
            heightInput.value = 70;
        } else {
            wristInput.value = 17.8;
            heightInput.value = 178;
        }
    });

    sexFemaleBtn.addEventListener('click', function() {
        currentSex = 'female';
        updateSexUI();
        if (currentUnit === 'inch') {
            wristInput.value = 6.0;
            heightInput.value = 65;
        } else {
            wristInput.value = 15.2;
            heightInput.value = 165;
        }
    });

    unitInBtn.addEventListener('click', function() {
        if (currentUnit !== 'inch') {
            currentUnit = 'inch';
            wristInput.value = (parseFloat(wristInput.value) / 2.54).toFixed(1);
            heightInput.value = (parseFloat(heightInput.value) / 2.54).toFixed(1);
            updateUnitUI();
        }
    });

    unitCmBtn.addEventListener('click', function() {
        if (currentUnit !== 'cm') {
            currentUnit = 'cm';
            wristInput.value = (parseFloat(wristInput.value) * 2.54).toFixed(1);
            heightInput.value = (parseFloat(heightInput.value) * 2.54).toFixed(1);
            updateUnitUI();
        }
    });

    function calculateWrist() {
        const rawWrist = parseFloat(wristInput.value);
        const rawHeight = parseFloat(heightInput.value);

        if (!rawWrist || !rawHeight) {
            alert('Please enter both wrist circumference and height.');
            return;
        }

        const wristInches = currentUnit === 'inch' ? rawWrist : rawWrist / 2.54;
        const wristCm = currentUnit === 'cm' ? rawWrist : rawWrist * 2.54;
        const heightInches = currentUnit === 'inch' ? rawHeight : rawHeight / 2.54;
        const heightCm = currentUnit === 'cm' ? rawHeight : rawHeight * 2.54;

        // Height-to-Wrist Ratio (r)
        const rRatio = heightCm / wristCm;

        // Determine Frame Size
        let frameCategory = "";
        let frameDesc = "";
        let frameAdviceText = "";

        if (currentSex === 'male') {
            if (rRatio > 10.4) {
                frameCategory = "Small Skeletal Frame";
                frameDesc = "Lean bone structure. Ideal body weight targets are slightly lower than average; best suited for vintage, dress, and moderate-proportioned watches.";
                frameAdviceText = "Ideal for leaner builds. High reps, progressive volume, and focus on clavicle & back width will maximize silhouette visual power.";
            } else if (rRatio >= 9.6 && rRatio <= 10.4) {
                frameCategory = "Medium Skeletal Frame";
                frameDesc = "Harmonious bone density and joint architecture. Balanced proportions suitable for virtually all standard watch sizes and bracelet types.";
                frameAdviceText = "Optimal biomechanical leverage for balanced strength and muscle hypertrophy across all compound movements.";
            } else {
                frameCategory = "Large Skeletal Frame";
                frameDesc = "Dense, heavy bone architecture. Naturally capable of carrying substantial lean muscle mass; comfortably accommodates large sports watches.";
                frameAdviceText = "Higher bone mineral density and natural joint resilience for heavy loading and power athletics.";
            }
        } else {
            // Female
            if (rRatio > 11.0) {
                frameCategory = "Small Skeletal Frame";
                frameDesc = "Delicate, slim joint structure. Best suited for delicate bracelets, petite timepieces (26mm - 32mm), and sleek jewelry.";
                frameAdviceText = "Naturally slender frame with smaller joint circumference.";
            } else if (rRatio >= 10.1 && rRatio <= 11.0) {
                frameCategory = "Medium Skeletal Frame";
                frameDesc = "Proportional bone structure and average skeletal density. Fits standard women's watch sizes (32mm - 36mm) and medium bracelets.";
                frameAdviceText = "Well-balanced bone proportions and versatile aesthetic symmetry.";
            } else {
                frameCategory = "Large Skeletal Frame";
                frameDesc = "Sturdy, athletic skeletal structure. Confidently wears boyfriend/oversized watches (36mm - 40mm) and statement cuff bracelets.";
                frameAdviceText = "Broad joint structure providing high stability and structural athletic strength.";
            }
        }

        // Wrist Classification
        let wristClass = "";
        let watchDiameterMin = 0;
        let watchDiameterMax = 0;
        let maxLugToLug = 0;
        let strapSizeText = "";

        if (wristInches < 6.0) {
            wristClass = "Petite / Extra Small";
            watchDiameterMin = currentSex === 'male' ? 34 : 26;
            watchDiameterMax = currentSex === 'male' ? 38 : 30;
            maxLugToLug = Math.round(wristCm * 2.2);
            strapSizeText = "Short (XS / S)";
        } else if (wristInches >= 6.0 && wristInches < 6.75) {
            wristClass = "Small to Medium-Small";
            watchDiameterMin = currentSex === 'male' ? 36 : 30;
            watchDiameterMax = currentSex === 'male' ? 40 : 34;
            maxLugToLug = Math.round(wristCm * 2.35);
            strapSizeText = "Standard Short (S)";
        } else if (wristInches >= 6.75 && wristInches < 7.5) {
            wristClass = "Standard / Medium";
            watchDiameterMin = currentSex === 'male' ? 38 : 34;
            watchDiameterMax = currentSex === 'male' ? 42 : 38;
            maxLugToLug = Math.round(wristCm * 2.5);
            strapSizeText = "Regular (M / L)";
        } else if (wristInches >= 7.5 && wristInches < 8.25) {
            wristClass = "Large";
            watchDiameterMin = currentSex === 'male' ? 42 : 38;
            watchDiameterMax = currentSex === 'male' ? 45 : 42;
            maxLugToLug = Math.round(wristCm * 2.65);
            strapSizeText = "Long (L / XL)";
        } else {
            wristClass = "Extra Large";
            watchDiameterMin = currentSex === 'male' ? 44 : 40;
            watchDiameterMax = currentSex === 'male' ? 48 : 44;
            maxLugToLug = Math.round(wristCm * 2.8);
            strapSizeText = "Extra Long (XL / XXL)";
        }

        // Update Banner UI
        document.getElementById('frameSummary').textContent = frameCategory;
        document.getElementById('frameDescription').textContent = frameDesc;
        document.getElementById('wristCategory').textContent = wristClass;
        document.getElementById('wristInCmText').textContent = `${wristInches.toFixed(2)} in / ${wristCm.toFixed(1)} cm`;
        document.getElementById('watchCaseSize').textContent = `${watchDiameterMin} - ${watchDiameterMax} mm`;
        document.getElementById('lugToLugSize').textContent = `≤ ${maxLugToLug} mm`;
        document.getElementById('braceletSize').textContent = strapSizeText;
        document.getElementById('braceletLenText').textContent = `Fit: ${(wristInches + 0.6).toFixed(1)} in (${(wristCm + 1.5).toFixed(1)} cm)`;

        // R Index & Frame Details
        document.getElementById('rIndexVal').textContent = rRatio.toFixed(2);
        document.getElementById('frameClass').textContent = frameCategory;
        document.getElementById('frameAdvice').textContent = frameAdviceText;

        // Bracelet Fits
        document.getElementById('snugFit').textContent = `${(wristInches + 0.25).toFixed(2)}" / ${(wristCm + 0.6).toFixed(1)} cm`;
        document.getElementById('comfortFit').textContent = `${(wristInches + 0.6).toFixed(2)}" / ${(wristCm + 1.5).toFixed(1)} cm`;
        document.getElementById('looseFit').textContent = `${(wristInches + 1.0).toFixed(2)}" / ${(wristCm + 2.5).toFixed(1)} cm`;

        // Watch Table
        const watchTable = document.getElementById('watchTable');
        watchTable.innerHTML = '';

        const watchProfiles = [
            {
                style: 'Dress / Classic Vintage',
                dia: `${watchDiameterMin - 2} - ${watchDiameterMin + 1} mm`,
                lug: `~${maxLugToLug - 6} mm`,
                strap: currentSex === 'male' ? '18 - 20 mm' : '14 - 16 mm',
                suitability: 'Perfect under shirt cuffs'
            },
            {
                style: 'Everyday / Proportional Sweet Spot',
                dia: `${watchDiameterMin} - ${watchDiameterMax} mm`,
                lug: `~${maxLugToLug - 2} mm`,
                strap: currentSex === 'male' ? '20 mm' : '16 - 18 mm',
                suitability: '★ Most Versatile & Balanced'
            },
            {
                style: 'Diver / Sports / Chronograph',
                dia: `${watchDiameterMin + 2} - ${watchDiameterMax + 2} mm`,
                lug: `~${maxLugToLug} mm`,
                strap: currentSex === 'male' ? '20 - 22 mm' : '18 - 20 mm',
                suitability: 'Bold presence; ensure lugs do not overhang'
            },
            {
                style: 'Oversized / Pilot / Tool',
                dia: `${watchDiameterMax + 2} - ${watchDiameterMax + 5} mm`,
                lug: `~${maxLugToLug + 3} mm`,
                strap: currentSex === 'male' ? '22 - 24 mm' : '20 mm',
                suitability: 'Statement piece (may overhang wrist span)'
            }
        ];

        watchProfiles.forEach((p, idx) => {
            const tr = document.createElement('tr');
            tr.className = idx === 1 ? 'bg-blue-50/50 dark:bg-gray-700/60 font-medium' : '';
            tr.innerHTML = `
                <td class="py-3 px-4 font-semibold text-gray-900 dark:text-white">${p.style}</td>
                <td class="py-3 px-4 text-blue-600 dark:text-blue-400 font-semibold">${p.dia}</td>
                <td class="py-3 px-4 text-gray-700 dark:text-gray-300">${p.lug}</td>
                <td class="py-3 px-4 text-gray-700 dark:text-gray-300">${p.strap}</td>
                <td class="py-3 px-4 text-xs ${idx === 1 ? 'text-indigo-600 dark:text-indigo-400 font-bold' : 'text-gray-500 dark:text-gray-400'}">${p.suitability}</td>
            `;
            watchTable.appendChild(tr);
        });

        results.classList.remove('hidden');
        results.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    calcBtn.addEventListener('click', calculateWrist);

    resetBtn.addEventListener('click', function() {
        if (currentSex === 'male') {
            sexMaleBtn.click();
        } else {
            sexFemaleBtn.click();
        }
        results.classList.add('hidden');
    });

    // Run initial calculation
    calculateWrist();
});
</script>
@endsection