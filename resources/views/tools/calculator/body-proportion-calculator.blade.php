@extends('layouts.app')

@section('title', 'Body Proportion Calculator - Golden Ratio, Adonis Index & Body Shape')
@section('description', 'Calculate your body proportions, Golden Ratio symmetry, shoulder-to-waist ratio (Adonis Index), torso-to-leg proportions, and body silhouette shape.')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-3">
            Body Proportion Calculator
        </h1>
        <p class="text-base sm:text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
            Analyze your physical symmetry, shoulder-to-waist ratio (Adonis Index), waist-to-hip ratio, torso-to-leg balance, and body frame silhouette against classical aesthetic and anatomical proportions.
        </p>
    </div>

    <!-- Calculator Card -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8 mb-8">
        <!-- Unit and Gender Selection -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Biological Sex</label>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" id="sexMaleBtn" class="sex-toggle-btn py-2.5 px-4 rounded-xl border border-indigo-600 bg-indigo-600 text-white font-medium text-sm transition-colors text-center">
                        Male
                    </button>
                    <button type="button" id="sexFemaleBtn" class="sex-toggle-btn py-2.5 px-4 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium text-sm transition-colors text-center">
                        Female
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Unit System</label>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" id="unitCmBtn" class="unit-toggle-btn py-2.5 px-4 rounded-xl border border-indigo-600 bg-indigo-600 text-white font-medium text-sm transition-colors text-center">
                        Metric (cm)
                    </button>
                    <button type="button" id="unitInBtn" class="unit-toggle-btn py-2.5 px-4 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium text-sm transition-colors text-center">
                        Imperial (inches)
                    </button>
                </div>
            </div>
        </div>

        <!-- Measurements Inputs -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
            <!-- Height -->
            <div>
                <label for="heightInput" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Total Height <span class="unit-label text-indigo-500 font-normal">(cm)</span> <span class="text-red-500">*</span>
                </label>
                <input type="number" id="heightInput" value="178" step="0.5" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
            </div>

            <!-- Shoulder / Bust Circumference -->
            <div>
                <label for="shoulderInput" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Shoulder Circumference <span class="unit-label text-indigo-500 font-normal">(cm)</span> <span class="text-red-500">*</span>
                </label>
                <input type="number" id="shoulderInput" value="122" step="0.5" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Around widest point across deltoids</span>
            </div>

            <!-- Chest / Bust -->
            <div>
                <label for="chestInput" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Chest / Bust <span class="unit-label text-indigo-500 font-normal">(cm)</span> <span class="text-red-500">*</span>
                </label>
                <input type="number" id="chestInput" value="102" step="0.5" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Across nipple line / fullest part</span>
            </div>

            <!-- Waist Circumference -->
            <div>
                <label for="waistInput" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Waist Circumference <span class="unit-label text-indigo-500 font-normal">(cm)</span> <span class="text-red-500">*</span>
                </label>
                <input type="number" id="waistInput" value="76" step="0.5" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">At narrowest point above navel</span>
            </div>

            <!-- Hip Circumference -->
            <div>
                <label for="hipInput" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Hip Circumference <span class="unit-label text-indigo-500 font-normal">(cm)</span> <span class="text-red-500">*</span>
                </label>
                <input type="number" id="hipInput" value="96" step="0.5" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">At widest part of buttocks</span>
            </div>

            <!-- Inseam / Leg Length (Optional) -->
            <div>
                <label for="inseamInput" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Inseam / Leg Length <span class="unit-label text-indigo-500 font-normal">(cm)</span> <span class="text-gray-400 font-normal text-xs">(Optional)</span>
                </label>
                <input type="number" id="inseamInput" value="84" step="0.5" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">From crotch to ground</span>
            </div>

            <!-- Wrist Circumference (Optional for Bone Structure) -->
            <div>
                <label for="wristInput" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Wrist Circumference <span class="unit-label text-indigo-500 font-normal">(cm)</span> <span class="text-gray-400 font-normal text-xs">(Optional)</span>
                </label>
                <input type="number" id="wristInput" value="17.5" step="0.5" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Around wrist bone (frame size)</span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-4 pt-2">
            <button type="button" id="calcBtn" class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold py-3.5 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 text-center text-base">
                Calculate Proportions
            </button>
            <button type="button" id="resetBtn" class="px-6 py-3.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Reset
            </button>
        </div>
    </div>

    <!-- Results Section -->
    <div id="results" class="hidden space-y-8">
        <!-- Overview Score Banner -->
        <div class="bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 dark:from-gray-800 dark:via-gray-800 dark:to-gray-750 rounded-2xl p-6 sm:p-8 border border-indigo-100 dark:border-gray-700 shadow-md">
            <div class="text-center mb-6">
                <span class="text-xs uppercase tracking-wider font-bold text-indigo-600 dark:text-indigo-400 bg-indigo-100 dark:bg-indigo-900/40 px-3 py-1 rounded-full">
                    Body Silhouette & Symmetry
                </span>
                <h2 id="shapeSummary" class="text-2xl sm:text-4xl font-extrabold text-gray-900 dark:text-white mt-3">
                    --
                </h2>
                <p id="shapeDescription" class="text-gray-600 dark:text-gray-300 text-sm sm:text-base mt-2 max-w-2xl mx-auto">
                    --
                </p>
            </div>

            <!-- Key Ratios Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-gray-700 p-4 rounded-xl shadow-sm text-center border border-gray-100 dark:border-gray-600">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Shoulder-to-Waist (Adonis)</span>
                    <p id="swRatio" class="text-xl sm:text-2xl font-bold text-indigo-600 dark:text-indigo-400 mt-1">--</p>
                    <span id="swIdeal" class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Ideal: 1.618</span>
                </div>
                <div class="bg-white dark:bg-gray-700 p-4 rounded-xl shadow-sm text-center border border-gray-100 dark:border-gray-600">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Waist-to-Hip (WHR)</span>
                    <p id="whRatio" class="text-xl sm:text-2xl font-bold text-purple-600 dark:text-purple-400 mt-1">--</p>
                    <span id="whIdeal" class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Ideal: 0.7 - 0.9</span>
                </div>
                <div class="bg-white dark:bg-gray-700 p-4 rounded-xl shadow-sm text-center border border-gray-100 dark:border-gray-600">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Chest-to-Waist</span>
                    <p id="cwRatio" class="text-xl sm:text-2xl font-bold text-pink-600 dark:text-pink-400 mt-1">--</p>
                    <span id="cwIdeal" class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Ideal: 1.33 - 1.40</span>
                </div>
                <div class="bg-white dark:bg-gray-700 p-4 rounded-xl shadow-sm text-center border border-gray-100 dark:border-gray-600">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Leg-to-Body Ratio</span>
                    <p id="legRatio" class="text-xl sm:text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">--</p>
                    <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Ideal: ~47% - 50%</span>
                </div>
            </div>
        </div>

        <!-- Detailed Proportions & Golden Ratio (Phi) Comparison -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                <svg class="w-6 h-6 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Classical Golden Ratio ($\Phi \approx 1.618$) & Aesthetic Ideal Targets
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-750">
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Body Measurement</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Your Value</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Ideal Golden Ratio Target</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Difference</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Symmetry Status</th>
                        </tr>
                    </thead>
                    <tbody id="goldenTable" class="divide-y divide-gray-100 dark:divide-gray-700">
                        <!-- Injected via JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Body Frame Size & Vertical Balance -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Bone Frame Size Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3 flex items-center">
                    <span class="p-2 bg-indigo-100 dark:bg-indigo-900/50 rounded-lg text-indigo-600 dark:text-indigo-400 mr-2">
                        🦴
                    </span>
                    Bone Frame Architecture
                </h3>
                <div id="frameDetails" class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                    <!-- Injected via JS -->
                </div>
            </div>

            <!-- Vertical Leg-to-Torso Balance Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3 flex items-center">
                    <span class="p-2 bg-purple-100 dark:bg-purple-900/50 rounded-lg text-purple-600 dark:text-purple-400 mr-2">
                        📐
                    </span>
                    Vertical Proportion & Leg Balance
                </h3>
                <div id="verticalDetails" class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                    <!-- Injected via JS -->
                </div>
            </div>
        </div>
    </div>

    <!-- Educational & Scientific Guide -->
    <div class="mt-12 bg-white dark:bg-gray-800 rounded-2xl shadow-md border border-gray-100 dark:border-gray-700 p-6 sm:p-8 space-y-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">
                The Science of Body Proportions & Golden Ratio
            </h2>
            <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                Body proportion analysis dates back to ancient Greece (Polykleitos' Canon and the Golden Ratio $\Phi \approx 1.618$) and Leonardo da Vinci's Vitruvian Man. In modern exercise science, anthropometry, and fashion styling, proportional balance is more important than absolute body weight.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-5 bg-indigo-50 dark:bg-gray-700/50 rounded-xl border border-indigo-100 dark:border-gray-600">
                <h3 class="font-bold text-indigo-700 dark:text-indigo-300 text-base mb-2">The Adonis Index (1.618)</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300">
                    The classic "V-Taper" physique is defined by a shoulder circumference roughly 1.618 times the waist circumference. It represents upper-body clavicle width, latissimus dorsi development, and a lean waistline.
                </p>
            </div>

            <div class="p-5 bg-purple-50 dark:bg-gray-700/50 rounded-xl border border-purple-100 dark:border-gray-600">
                <h3 class="font-bold text-purple-700 dark:text-purple-300 text-base mb-2">Waist-to-Hip Ratio (WHR)</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300">
                    For women, a WHR around 0.70 is classically considered the hourglass benchmark. In clinical health, WHR under 0.85 (women) and under 0.90 (men) signals low visceral abdominal fat and optimal cardiovascular health.
                </p>
            </div>

            <div class="p-5 bg-pink-50 dark:bg-gray-700/50 rounded-xl border border-pink-100 dark:border-gray-600">
                <h3 class="font-bold text-pink-700 dark:text-pink-300 text-base mb-2">Torso-to-Leg Balance</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300">
                    A balanced physique has an inseam roughly 47% to 50% of total height. Higher than 50% indicates long legs/short torso; lower than 47% indicates shorter legs/long torso, influencing clothing fits and lifting biomechanics (e.g. squat vs deadlift leverage).
                </p>
            </div>
        </div>

        <!-- FAQs -->
        <div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h3>
            <div class="space-y-4">
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/40">
                    <h4 class="font-semibold text-gray-900 dark:text-white text-sm sm:text-base">Can you change your natural bone structure and proportions?</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                        While skeletal clavicle width, pelvic width, and limb lengths are genetically fixed, you can significantly alter visual proportions through targeted strength training (building lats, deltoids, and glutes) and reducing visceral waist fat.
                    </p>
                </div>
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/40">
                    <h4 class="font-semibold text-gray-900 dark:text-white text-sm sm:text-base">What are the primary female body shapes calculated?</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                        Standard styling archetypes include <strong>Hourglass</strong> (balanced bust and hips with defined waist), <strong>Pear / Triangle</strong> (hips wider than bust/shoulders), <strong>Inverted Triangle</strong> (shoulders/bust wider than hips), <strong>Rectangle / Athletic</strong> (bust, waist, and hips of similar width), and <strong>Apple / Round</strong> (waist wider than hips and chest).
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currentSex = 'male';
    let currentUnit = 'cm'; // 'cm' or 'inch'

    const sexMaleBtn = document.getElementById('sexMaleBtn');
    const sexFemaleBtn = document.getElementById('sexFemaleBtn');
    const unitCmBtn = document.getElementById('unitCmBtn');
    const unitInBtn = document.getElementById('unitInBtn');

    const heightInput = document.getElementById('heightInput');
    const shoulderInput = document.getElementById('shoulderInput');
    const chestInput = document.getElementById('chestInput');
    const waistInput = document.getElementById('waistInput');
    const hipInput = document.getElementById('hipInput');
    const inseamInput = document.getElementById('inseamInput');
    const wristInput = document.getElementById('wristInput');

    const calcBtn = document.getElementById('calcBtn');
    const resetBtn = document.getElementById('resetBtn');
    const results = document.getElementById('results');

    function updateSexUI() {
        if (currentSex === 'male') {
            sexMaleBtn.className = 'sex-toggle-btn py-2.5 px-4 rounded-xl border border-indigo-600 bg-indigo-600 text-white font-medium text-sm transition-colors text-center';
            sexFemaleBtn.className = 'sex-toggle-btn py-2.5 px-4 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium text-sm transition-colors text-center';
            document.getElementById('swIdeal').textContent = 'Ideal: 1.618 (V-Taper)';
            document.getElementById('whIdeal').textContent = 'Ideal: 0.85 - 0.90';
        } else {
            sexFemaleBtn.className = 'sex-toggle-btn py-2.5 px-4 rounded-xl border border-indigo-600 bg-indigo-600 text-white font-medium text-sm transition-colors text-center';
            sexMaleBtn.className = 'sex-toggle-btn py-2.5 px-4 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium text-sm transition-colors text-center';
            document.getElementById('swIdeal').textContent = 'Ideal: 1.40 - 1.50';
            document.getElementById('whIdeal').textContent = 'Ideal: 0.70 (Hourglass)';
        }
    }

    function updateUnitUI() {
        const labels = document.querySelectorAll('.unit-label');
        labels.forEach(l => {
            l.textContent = `(${currentUnit})`;
        });

        if (currentUnit === 'cm') {
            unitCmBtn.className = 'unit-toggle-btn py-2.5 px-4 rounded-xl border border-indigo-600 bg-indigo-600 text-white font-medium text-sm transition-colors text-center';
            unitInBtn.className = 'unit-toggle-btn py-2.5 px-4 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium text-sm transition-colors text-center';
        } else {
            unitInBtn.className = 'unit-toggle-btn py-2.5 px-4 rounded-xl border border-indigo-600 bg-indigo-600 text-white font-medium text-sm transition-colors text-center';
            unitCmBtn.className = 'unit-toggle-btn py-2.5 px-4 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium text-sm transition-colors text-center';
        }
    }

    sexMaleBtn.addEventListener('click', function() {
        currentSex = 'male';
        updateSexUI();
        if (currentUnit === 'cm') {
            heightInput.value = 178;
            shoulderInput.value = 122;
            chestInput.value = 102;
            waistInput.value = 76;
            hipInput.value = 96;
            inseamInput.value = 84;
            wristInput.value = 17.5;
        } else {
            heightInput.value = 70;
            shoulderInput.value = 48;
            chestInput.value = 40;
            waistInput.value = 30;
            hipInput.value = 38;
            inseamInput.value = 33;
            wristInput.value = 7;
        }
    });

    sexFemaleBtn.addEventListener('click', function() {
        currentSex = 'female';
        updateSexUI();
        if (currentUnit === 'cm') {
            heightInput.value = 165;
            shoulderInput.value = 100;
            chestInput.value = 90;
            waistInput.value = 65;
            hipInput.value = 93;
            inseamInput.value = 78;
            wristInput.value = 15;
        } else {
            heightInput.value = 65;
            shoulderInput.value = 39.5;
            chestInput.value = 35.5;
            waistInput.value = 25.5;
            hipInput.value = 36.5;
            inseamInput.value = 31;
            wristInput.value = 6;
        }
    });

    unitCmBtn.addEventListener('click', function() {
        if (currentUnit !== 'cm') {
            currentUnit = 'cm';
            heightInput.value = (parseFloat(heightInput.value) * 2.54).toFixed(1);
            shoulderInput.value = (parseFloat(shoulderInput.value) * 2.54).toFixed(1);
            chestInput.value = (parseFloat(chestInput.value) * 2.54).toFixed(1);
            waistInput.value = (parseFloat(waistInput.value) * 2.54).toFixed(1);
            hipInput.value = (parseFloat(hipInput.value) * 2.54).toFixed(1);
            if (inseamInput.value) inseamInput.value = (parseFloat(inseamInput.value) * 2.54).toFixed(1);
            if (wristInput.value) wristInput.value = (parseFloat(wristInput.value) * 2.54).toFixed(1);
            updateUnitUI();
        }
    });

    unitInBtn.addEventListener('click', function() {
        if (currentUnit !== 'inch') {
            currentUnit = 'inch';
            heightInput.value = (parseFloat(heightInput.value) / 2.54).toFixed(1);
            shoulderInput.value = (parseFloat(shoulderInput.value) / 2.54).toFixed(1);
            chestInput.value = (parseFloat(chestInput.value) / 2.54).toFixed(1);
            waistInput.value = (parseFloat(waistInput.value) / 2.54).toFixed(1);
            hipInput.value = (parseFloat(hipInput.value) / 2.54).toFixed(1);
            if (inseamInput.value) inseamInput.value = (parseFloat(inseamInput.value) / 2.54).toFixed(1);
            if (wristInput.value) wristInput.value = (parseFloat(wristInput.value) / 2.54).toFixed(1);
            updateUnitUI();
        }
    });

    function calculateProportions() {
        const height = parseFloat(heightInput.value);
        const shoulder = parseFloat(shoulderInput.value);
        const chest = parseFloat(chestInput.value);
        const waist = parseFloat(waistInput.value);
        const hip = parseFloat(hipInput.value);
        const inseam = parseFloat(inseamInput.value) || 0;
        const wrist = parseFloat(wristInput.value) || 0;

        if (!height || !shoulder || !chest || !waist || !hip) {
            alert('Please enter all required measurements (Height, Shoulder, Chest, Waist, and Hip).');
            return;
        }

        const swRatioVal = (shoulder / waist).toFixed(3);
        const whRatioVal = (waist / hip).toFixed(3);
        const cwRatioVal = (chest / waist).toFixed(3);
        const legRatioVal = inseam ? ((inseam / height) * 100).toFixed(1) : null;

        // Display Ratios
        document.getElementById('swRatio').textContent = swRatioVal;
        document.getElementById('whRatio').textContent = whRatioVal;
        document.getElementById('cwRatio').textContent = cwRatioVal;
        document.getElementById('legRatio').textContent = legRatioVal ? `${legRatioVal}%` : 'N/A';

        // Determine Body Shape Archetype
        let shapeName = "";
        let shapeDesc = "";

        const bustHipDiff = (chest - hip) / chest;
        const waistHipRatio = waist / hip;
        const waistBustRatio = waist / chest;

        if (currentSex === 'female') {
            if (waistHipRatio <= 0.75 && waistBustRatio <= 0.75 && Math.abs(bustHipDiff) < 0.05) {
                shapeName = "Classic Hourglass";
                shapeDesc = "Balanced bust and hips with a clearly defined, narrow waistline. Meets classic aesthetic symmetry.";
            } else if (hip > chest * 1.05 && waistHipRatio <= 0.8) {
                shapeName = "Pear / Triangle Shape";
                shapeDesc = "Hips and thighs are wider than shoulders/bust, with a well-defined waist.";
            } else if (shoulder > hip * 1.08 || chest > hip * 1.05) {
                shapeName = "Inverted Triangle Shape";
                shapeDesc = "Athletic silhouette with broader shoulders and bust tapering down to narrower hips.";
            } else if (waistHipRatio > 0.85) {
                shapeName = "Apple / Round Shape";
                shapeDesc = "Weight is distributed primarily around the midsection with narrower hips and limbs.";
            } else {
                shapeName = "Rectangle / Athletic Shape";
                shapeDesc = "Bust, waist, and hips are fairly uniform with a straight, athletic silhouette.";
            }
        } else {
            // Male classification
            if (swRatioVal >= 1.55) {
                shapeName = "Classic V-Taper (Adonis Ratio)";
                shapeDesc = "Wide clavicles and developed shoulders tapering down to a lean, narrow waist. Exceptional Golden Ratio aesthetic alignment.";
            } else if (swRatioVal >= 1.40 && swRatioVal < 1.55) {
                shapeName = "Athletic Trapezoid Frame";
                shapeDesc = "Broad chest and shoulders with a moderately tapered, healthy waist.";
            } else if (swRatioVal < 1.30 && whRatioVal > 0.92) {
                shapeName = "Oval / Endomorph Silhouette";
                shapeDesc = "Waist measurement is close to or exceeds chest/shoulder measurements.";
            } else if (swRatioVal < 1.40) {
                shapeName = "Rectangle Frame";
                shapeDesc = "Shoulders, chest, and waist have comparable widths with a straight vertical line.";
            } else {
                shapeName = "Balanced Proportion";
                shapeDesc = "Well-balanced upper and lower body proportions.";
            }
        }

        document.getElementById('shapeSummary').textContent = shapeName;
        document.getElementById('shapeDescription').textContent = shapeDesc;

        // Golden Ratio Table (Phi = 1.618)
        const goldenTable = document.getElementById('goldenTable');
        goldenTable.innerHTML = '';

        const PHI = 1.618;
        // Classical ideal models:
        // Ideal Shoulder = Waist * 1.618
        // Ideal Chest = Waist * 1.35 (male) or Waist * 1.40 (female)
        // Ideal Waist (health index) ~ 0.45 * Height
        // Ideal Hip = Waist / 0.70 (female) or Waist / 0.85 (male)
        const idealWaist = (height * 0.45).toFixed(1);
        const idealShoulder = (waist * (currentSex === 'male' ? PHI : 1.45)).toFixed(1);
        const idealChest = (waist * (currentSex === 'male' ? 1.35 : 1.38)).toFixed(1);
        const idealHip = (waist / (currentSex === 'female' ? 0.70 : 0.85)).toFixed(1);

        const rowsData = [
            {
                name: 'Shoulder Circumference',
                val: shoulder,
                ideal: idealShoulder,
                ratioText: currentSex === 'male' ? 'Waist × 1.618' : 'Waist × 1.45'
            },
            {
                name: 'Chest / Bust Circumference',
                val: chest,
                ideal: idealChest,
                ratioText: currentSex === 'male' ? 'Waist × 1.35' : 'Waist × 1.38'
            },
            {
                name: 'Waist Circumference',
                val: waist,
                ideal: idealWaist,
                ratioText: 'Height × 0.45'
            },
            {
                name: 'Hip Circumference',
                val: hip,
                ideal: idealHip,
                ratioText: currentSex === 'female' ? 'Waist ÷ 0.70' : 'Waist ÷ 0.85'
            }
        ];

        rowsData.forEach(r => {
            const diff = (r.val - parseFloat(r.ideal)).toFixed(1);
            const pct = Math.abs((diff / parseFloat(r.ideal)) * 100);
            
            let statusBadge = '';
            if (pct <= 5) {
                statusBadge = '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300">Near Perfect (±5%)</span>';
            } else if (diff > 0) {
                statusBadge = `<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-indigo-100 text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-300">+${diff} ${currentUnit}</span>`;
            } else {
                statusBadge = `<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300">${diff} ${currentUnit}</span>`;
            }

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="py-3 px-4 font-semibold text-gray-900 dark:text-white">${r.name}</td>
                <td class="py-3 px-4 text-gray-700 dark:text-gray-300 font-medium">${r.val} ${currentUnit}</td>
                <td class="py-3 px-4 text-indigo-600 dark:text-indigo-400 font-medium">${r.ideal} ${currentUnit} <span class="text-xs text-gray-400 block font-normal">(${r.ratioText})</span></td>
                <td class="py-3 px-4 text-gray-600 dark:text-gray-400">${diff > 0 ? '+' : ''}${diff} ${currentUnit}</td>
                <td class="py-3 px-4">${statusBadge}</td>
            `;
            goldenTable.appendChild(tr);
        });

        // Frame Details
        const frameContainer = document.getElementById('frameDetails');
        if (wrist && height) {
            // Height to Wrist ratio (r = Height / Wrist)
            const heightCm = currentUnit === 'cm' ? height : height * 2.54;
            const wristCm = currentUnit === 'cm' ? wrist : wrist * 2.54;
            const rRatio = heightCm / wristCm;

            let frameType = "";
            let frameNote = "";

            if (currentSex === 'male') {
                if (rRatio > 10.4) {
                    frameType = "Small Frame (Ectomorph Tendency)";
                    frameNote = "Narrower joint circumference; naturally lean bone structure.";
                } else if (rRatio >= 9.6 && rRatio <= 10.4) {
                    frameType = "Medium Frame (Mesomorph Tendency)";
                    frameNote = "Balanced joint-to-height ratio with natural muscular leverage.";
                } else {
                    frameType = "Large Frame (Endomorph / Heavy Bone)";
                    frameNote = "Dense, robust joint structure capable of holding higher lean mass.";
                }
            } else {
                if (rRatio > 11.0) {
                    frameType = "Small Frame (Delicate Bone Structure)";
                    frameNote = "Slim wrists and ankles relative to stature.";
                } else if (rRatio >= 10.1 && rRatio <= 11.0) {
                    frameType = "Medium Frame (Balanced Stature)";
                    frameNote = "Proportional bone density and frame size.";
                } else {
                    frameType = "Large Frame (Sturdy Bone Architecture)";
                    frameNote = "Wider joint diameter and athletic bone support.";
                }
            }

            frameContainer.innerHTML = `
                <div class="flex justify-between items-center py-1 border-b border-gray-100 dark:border-gray-700">
                    <span class="text-gray-500 dark:text-gray-400">Frame Category:</span>
                    <span class="font-bold text-gray-900 dark:text-white">${frameType}</span>
                </div>
                <div class="flex justify-between items-center py-1 border-b border-gray-100 dark:border-gray-700">
                    <span class="text-gray-500 dark:text-gray-400">Height-to-Wrist Ratio (r):</span>
                    <span class="font-semibold text-indigo-600 dark:text-indigo-400">${rRatio.toFixed(2)}</span>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 pt-1">${frameNote}</p>
            `;
        } else {
            frameContainer.innerHTML = `
                <p class="text-xs text-gray-500 dark:text-gray-400 italic">Enter wrist circumference above to reveal your exact skeletal bone frame size.</p>
            `;
        }

        // Vertical Balance
        const verticalContainer = document.getElementById('verticalDetails');
        if (inseam) {
            const legPct = (inseam / height) * 100;
            let legType = "";
            let legNote = "";

            if (legPct > 51) {
                legType = "Long Legs / Short Torso";
                legNote = "Higher center of mass; benefits from hip hinge movements; clothing may require tall inseams.";
            } else if (legPct >= 47 && legPct <= 51) {
                legType = "Harmonious 1:1 Torso-to-Leg Balance";
                legNote = "Standard anatomical equilibrium; optimal biomechanics for versatile athletic movement.";
            } else {
                legType = "Long Torso / Short Legs";
                legNote = "Lower center of gravity; excellent mechanical leverage for deep squats and powerlifting.";
            }

            verticalContainer.innerHTML = `
                <div class="flex justify-between items-center py-1 border-b border-gray-100 dark:border-gray-700">
                    <span class="text-gray-500 dark:text-gray-400">Vertical Balance:</span>
                    <span class="font-bold text-gray-900 dark:text-white">${legType}</span>
                </div>
                <div class="flex justify-between items-center py-1 border-b border-gray-100 dark:border-gray-700">
                    <span class="text-gray-500 dark:text-gray-400">Leg-to-Height Ratio:</span>
                    <span class="font-semibold text-purple-600 dark:text-purple-400">${legPct.toFixed(1)}%</span>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 pt-1">${legNote}</p>
            `;
        } else {
            verticalContainer.innerHTML = `
                <p class="text-xs text-gray-500 dark:text-gray-400 italic">Enter inseam measurement above to evaluate vertical torso-to-leg proportions.</p>
            `;
        }

        results.classList.remove('hidden');
        results.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    calcBtn.addEventListener('click', calculateProportions);

    resetBtn.addEventListener('click', function() {
        if (currentSex === 'male') {
            sexMaleBtn.click();
        } else {
            sexFemaleBtn.click();
        }
        results.classList.add('hidden');
    });

    // Run initial calculation
    calculateProportions();
});
</script>
@endsection