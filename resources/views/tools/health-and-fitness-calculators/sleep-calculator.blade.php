@extends('layouts.app')

@section('title', 'Sleep Calculator - 90-Minute Sleep Cycles & Optimal Bedtimes')
@section('description', 'Calculate your optimal bedtimes and wake-up times based on natural 90-minute sleep cycles. Wake up refreshed at the end of a sleep cycle without grogginess.')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-3">
            Sleep Calculator
        </h1>
        <p class="text-base sm:text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
            Calculate the exact times to fall asleep or wake up based on natural 90-minute REM/NREM sleep cycles so you wake up feeling energetic and alert.
        </p>
    </div>

    <!-- Mode Selector Tabs -->
    <div class="flex justify-center mb-8">
        <div class="inline-flex p-1.5 bg-gray-100 dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 max-w-full overflow-x-auto">
            <button type="button" id="tabWakeUp" class="tab-btn py-2.5 px-4 sm:px-6 rounded-xl font-semibold text-sm transition-all shadow-sm bg-indigo-600 text-white">
                I want to Wake Up at...
            </button>
            <button type="button" id="tabBedtime" class="tab-btn py-2.5 px-4 sm:px-6 rounded-xl font-semibold text-sm transition-all text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400">
                I am going to Bed at...
            </button>
            <button type="button" id="tabSleepNow" class="tab-btn py-2.5 px-4 sm:px-6 rounded-xl font-semibold text-sm transition-all text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400">
                Sleep Right Now
            </button>
        </div>
    </div>

    <!-- Calculator Card -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Time Input Section -->
            <div id="timeInputContainer">
                <label for="targetTime" id="timeInputLabel" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    What time do you need to wake up? <span class="text-red-500">*</span>
                </label>
                <input type="time" id="targetTime" value="07:00" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors text-lg">
                <span id="timeInputHelp" class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">The alarm time when you plan to get out of bed.</span>
            </div>

            <!-- Fall Asleep Latency -->
            <div>
                <label for="latencyInput" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Time to Fall Asleep (Sleep Latency)
                </label>
                <select id="latencyInput" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                    <option value="10">10 Minutes (Fast Sleeper)</option>
                    <option value="15" selected>15 Minutes (Average Adult)</option>
                    <option value="20">20 Minutes</option>
                    <option value="30">30 Minutes (Takes a while)</option>
                    <option value="45">45 Minutes</option>
                </select>
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Most healthy adults take 10–20 minutes to transition into stage 1 sleep.</span>
            </div>
        </div>

        <!-- Action Button -->
        <div class="pt-2">
            <button type="button" id="calcBtn" class="w-full bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold py-3.5 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 text-center text-base">
                Calculate Sleep Times
            </button>
        </div>
    </div>

    <!-- Results Section -->
    <div id="results" class="hidden space-y-8">
        <!-- Main Recommendation Banner -->
        <div class="bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 dark:from-gray-800 dark:via-gray-800 dark:to-gray-750 rounded-2xl p-6 sm:p-8 border border-indigo-100 dark:border-gray-700 shadow-md">
            <div class="text-center mb-6">
                <span id="bannerTag" class="text-xs uppercase tracking-wider font-bold text-indigo-600 dark:text-indigo-400 bg-indigo-100 dark:bg-indigo-900/40 px-3 py-1 rounded-full">
                    Optimal Sleep Recommendations
                </span>
                <h2 id="bannerHeading" class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white mt-3">
                    --
                </h2>
                <p id="bannerSub" class="text-gray-600 dark:text-gray-300 text-sm sm:text-base mt-2 max-w-2xl mx-auto">
                    Waking up in the middle of a 90-minute sleep cycle leaves you feeling groggy (sleep inertia). Aim for 5 or 6 complete cycles (7.5 to 9 hours of restorative sleep).
                </p>
            </div>

            <!-- Cycle Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" id="cycleCardsGrid">
                <!-- Injected via JS -->
            </div>
        </div>

        <!-- Visual Sleep Architecture & Stages -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                <svg class="w-6 h-6 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                Anatomy of a 90-Minute Ultradian Sleep Cycle
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="p-4 rounded-xl bg-blue-50/50 dark:bg-gray-700/50 border border-blue-100 dark:border-gray-600">
                    <div class="text-xs font-bold text-blue-600 dark:text-blue-400 uppercase">Stage N1 (Light Sleep)</div>
                    <div class="text-sm font-semibold text-gray-800 dark:text-white mt-1">5 - 10 Minutes</div>
                    <p class="text-xs text-gray-600 dark:text-gray-300 mt-1">Transition from wakefulness; brain waves slow (theta waves); muscles relax.</p>
                </div>
                <div class="p-4 rounded-xl bg-indigo-50/50 dark:bg-gray-700/50 border border-indigo-100 dark:border-gray-600">
                    <div class="text-xs font-bold text-indigo-600 dark:text-indigo-400 uppercase">Stage N2 (Light/True Sleep)</div>
                    <div class="text-sm font-semibold text-gray-800 dark:text-white mt-1">20 - 25 Minutes</div>
                    <p class="text-xs text-gray-600 dark:text-gray-300 mt-1">Heart rate drops, body temperature falls, sleep spindles preserve memory.</p>
                </div>
                <div class="p-4 rounded-xl bg-purple-50/50 dark:bg-gray-700/50 border border-purple-100 dark:border-gray-600">
                    <div class="text-xs font-bold text-purple-600 dark:text-purple-400 uppercase">Stage N3 (Deep / Delta Sleep)</div>
                    <div class="text-sm font-semibold text-gray-800 dark:text-white mt-1">20 - 40 Minutes</div>
                    <p class="text-xs text-gray-600 dark:text-gray-300 mt-1">Cellular repair, growth hormone release, immune boost, physical recovery.</p>
                </div>
                <div class="p-4 rounded-xl bg-pink-50/50 dark:bg-gray-700/50 border border-pink-100 dark:border-gray-600">
                    <div class="text-xs font-bold text-pink-600 dark:text-pink-400 uppercase">REM Sleep (Dreaming)</div>
                    <div class="text-sm font-semibold text-gray-800 dark:text-white mt-1">10 - 30 Minutes</div>
                    <p class="text-xs text-gray-600 dark:text-gray-300 mt-1">Rapid eye movement, vivid dreams, emotional processing, neuroplasticity.</p>
                </div>
            </div>

            <!-- Full Cycles Breakdown Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-750">
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Cycles</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Total Sleep Time</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Time Calculated</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Recommended For</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Rating</th>
                        </tr>
                    </thead>
                    <tbody id="cyclesTable" class="divide-y divide-gray-100 dark:divide-gray-700">
                        <!-- Injected via JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Power Nap Guide -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                <svg class="w-6 h-6 mr-2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                Optimal Power Nap Protocols
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-4 rounded-xl bg-amber-50/50 dark:bg-gray-700/50 border border-amber-100 dark:border-gray-600">
                    <div class="text-xs font-bold text-amber-600 dark:text-amber-400 uppercase">Power Nap (20 Mins)</div>
                    <div class="text-base font-bold text-gray-900 dark:text-white mt-1">Alertness Boost</div>
                    <p class="text-xs text-gray-600 dark:text-gray-300 mt-1">Stays within Stage N1/N2 light sleep. Enhances alertness, reaction time, and mood with zero post-nap grogginess.</p>
                </div>
                <div class="p-4 rounded-xl bg-orange-50/50 dark:bg-gray-700/50 border border-orange-100 dark:border-gray-600">
                    <div class="text-xs font-bold text-orange-600 dark:text-orange-400 uppercase">NASA Nap (26 Mins)</div>
                    <div class="text-base font-bold text-gray-900 dark:text-white mt-1">Cognitive Performance</div>
                    <p class="text-xs text-gray-600 dark:text-gray-300 mt-1">NASA pilots study proved a 26-minute nap improves overall alertness by 54% and performance by 34%.</p>
                </div>
                <div class="p-4 rounded-xl bg-purple-50/50 dark:bg-gray-700/50 border border-purple-100 dark:border-gray-600">
                    <div class="text-xs font-bold text-purple-600 dark:text-purple-400 uppercase">Full Cycle Nap (90 Mins)</div>
                    <div class="text-base font-bold text-gray-900 dark:text-white mt-1">Creativity & Physical Recharge</div>
                    <p class="text-xs text-gray-600 dark:text-gray-300 mt-1">Completes an entire deep & REM cycle. Best for making up sleep debt without waking from deep sleep.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Informational Content / SEO Guide -->
    <div class="mt-12 bg-white dark:bg-gray-800 rounded-2xl shadow-md border border-gray-100 dark:border-gray-700 p-6 sm:p-8 space-y-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">
                How Sleep Cycles Work (The Science of Sleep Inertia)
            </h2>
            <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                Human nocturnal sleep is not a uniform block of unconsciousness. Instead, the brain moves through repeating <strong>90-to-110-minute ultradian cycles</strong> consisting of non-REM (Stages N1, N2, and N3 Slow-Wave Deep Sleep) followed by REM (Rapid Eye Movement).
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-5 bg-indigo-50 dark:bg-gray-700/50 rounded-xl border border-indigo-100 dark:border-gray-600">
                <h3 class="font-bold text-indigo-700 dark:text-indigo-300 text-base mb-2">Why Waking in Deep Sleep Causes Fatigue</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">
                    If an alarm blares while you are in the middle of <strong>Stage N3 Deep Sleep</strong>, your brain experiences severe <em>sleep inertia</em>—a physiological state of heavy grogginess, impaired cognitive functioning, and brain fog that can last up to 60 minutes.
                </p>
            </div>

            <div class="p-5 bg-purple-50 dark:bg-gray-700/50 rounded-xl border border-purple-100 dark:border-gray-600">
                <h3 class="font-bold text-purple-700 dark:text-purple-300 text-base mb-2">The Sweet Spot: 5 to 6 Cycles (7.5 to 9 Hours)</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">
                    For 95% of healthy adults, <strong>5 cycles (7 hours 30 minutes)</strong> or <strong>6 cycles (9 hours)</strong> provides the ideal equilibrium between physical tissue repair (N3) and emotional/cognitive memory consolidation (REM).
                </p>
            </div>
        </div>

        <!-- FAQ Section -->
        <div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h3>
            <div class="space-y-4">
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/40">
                    <h4 class="font-semibold text-gray-900 dark:text-white text-sm sm:text-base">Why is 7.5 hours often better than 8 hours?</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                        7.5 hours is exactly five 90-minute cycles ($5 \times 90 = 450$ minutes). If you sleep 8 hours, your alarm will go off 30 minutes into your 6th cycle—right as you enter deep slow-wave sleep—often leaving you feeling more tired than if you woke up 30 minutes earlier.
                    </p>
                </div>
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/40">
                    <h4 class="font-semibold text-gray-900 dark:text-white text-sm sm:text-base">What is sleep latency?</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                        Sleep latency is the time it takes you to fall completely asleep after getting into bed and turning off the lights. The average adult takes 14 to 20 minutes. Falling asleep in under 5 minutes often indicates severe chronic sleep deprivation.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currentMode = 'wakeup'; // 'wakeup', 'bedtime', 'sleepnow'

    const tabWakeUp = document.getElementById('tabWakeUp');
    const tabBedtime = document.getElementById('tabBedtime');
    const tabSleepNow = document.getElementById('tabSleepNow');

    const targetTimeInput = document.getElementById('targetTime');
    const latencyInput = document.getElementById('latencyInput');
    const timeInputLabel = document.getElementById('timeInputLabel');
    const timeInputHelp = document.getElementById('timeInputHelp');
    const timeInputContainer = document.getElementById('timeInputContainer');

    const calcBtn = document.getElementById('calcBtn');
    const results = document.getElementById('results');

    function setTabActive(activeBtn) {
        [tabWakeUp, tabBedtime, tabSleepNow].forEach(btn => {
            btn.className = 'tab-btn py-2.5 px-4 sm:px-6 rounded-xl font-semibold text-sm transition-all text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400';
        });
        activeBtn.className = 'tab-btn py-2.5 px-4 sm:px-6 rounded-xl font-semibold text-sm transition-all shadow-sm bg-indigo-600 text-white';
    }

    tabWakeUp.addEventListener('click', function () {
        currentMode = 'wakeup';
        setTabActive(tabWakeUp);
        timeInputContainer.classList.remove('hidden');
        timeInputLabel.innerHTML = 'What time do you need to wake up? <span class="text-red-500">*</span>';
        timeInputHelp.textContent = 'The alarm time when you plan to get out of bed.';
        calcBtn.textContent = 'Calculate Best Bedtimes';
        calculateSleep();
    });

    tabBedtime.addEventListener('click', function () {
        currentMode = 'bedtime';
        setTabActive(tabBedtime);
        timeInputContainer.classList.remove('hidden');
        timeInputLabel.innerHTML = 'What time are you going to bed? <span class="text-red-500">*</span>';
        timeInputHelp.textContent = 'The time you plan to get into bed and close your eyes.';
        targetTimeInput.value = "23:00";
        calcBtn.textContent = 'Calculate Best Wake-Up Times';
        calculateSleep();
    });

    tabSleepNow.addEventListener('click', function () {
        currentMode = 'sleepnow';
        setTabActive(tabSleepNow);
        timeInputContainer.classList.add('hidden');
        calcBtn.textContent = 'Calculate Wake-Up Times If Sleeping Now';
        calculateSleep();
    });

    function formatTime(date) {
        let hours = date.getHours();
        let minutes = date.getMinutes();
        const ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12;
        hours = hours ? hours : 12; // 0 becomes 12
        minutes = minutes < 10 ? '0' + minutes : minutes;
        return `${hours}:${minutes} ${ampm}`;
    }

    function calculateSleep() {
        const latencyMins = parseInt(latencyInput.value, 10) || 15;
        const cycleDuration = 90; // mins

        const cycleCardsGrid = document.getElementById('cycleCardsGrid');
        const cyclesTable = document.getElementById('cyclesTable');
        cycleCardsGrid.innerHTML = '';
        cyclesTable.innerHTML = '';

        const bannerHeading = document.getElementById('bannerHeading');
        const bannerTag = document.getElementById('bannerTag');

        // Cycle definitions (3 to 6 cycles)
        const cyclesConfig = [
            { count: 6, hours: '9h 00m', desc: 'Optimal Sleep', badge: 'Optimal (6 Cycles)', color: 'emerald' },
            { count: 5, hours: '7h 30m', desc: 'Recommended Target', badge: 'Recommended (5 Cycles)', color: 'indigo' },
            { count: 4, hours: '6h 00m', desc: 'Minimum Recommended', badge: 'Passable (4 Cycles)', color: 'purple' },
            { count: 3, hours: '4h 30m', desc: 'Emergency / Short Rest', badge: 'Short Rest (3 Cycles)', color: 'amber' }
        ];

        if (currentMode === 'wakeup') {
            bannerTag.textContent = 'Bedtime Recommendations';
            const [wHours, wMins] = targetTimeInput.value.split(':').map(Number);
            const wakeDate = new Date();
            wakeDate.setHours(wHours, wMins, 0, 0);

            bannerHeading.textContent = `If you wake up at ${formatTime(wakeDate)}, go to bed at:`;

            // Bedtime = Wakeup - (Cycles * 90) - Latency
            cyclesConfig.forEach((cfg, idx) => {
                const totalMinsBefore = (cfg.count * cycleDuration) + latencyMins;
                const bedtime = new Date(wakeDate.getTime() - totalMinsBefore * 60000);
                const timeStr = formatTime(bedtime);

                // Card
                const card = document.createElement('div');
                const isTop = cfg.count === 5 || cfg.count === 6;
                card.className = `p-5 rounded-xl border transition-all text-center ${
                    cfg.count === 5
                        ? 'bg-white dark:bg-gray-700 border-indigo-500 shadow-md ring-2 ring-indigo-500/20'
                        : cfg.count === 6
                        ? 'bg-white dark:bg-gray-700 border-emerald-500 shadow-md'
                        : 'bg-white/80 dark:bg-gray-700/80 border-gray-200 dark:border-gray-600'
                }`;

                card.innerHTML = `
                    <div class="text-xs font-bold uppercase tracking-wider ${
                        cfg.count === 6 ? 'text-emerald-600 dark:text-emerald-400' :
                        cfg.count === 5 ? 'text-indigo-600 dark:text-indigo-400' :
                        cfg.count === 4 ? 'text-purple-600 dark:text-purple-400' : 'text-amber-600 dark:text-amber-400'
                    }">${cfg.badge}</div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white my-2">${timeStr}</div>
                    <div class="text-xs font-medium text-gray-500 dark:text-gray-400">${cfg.hours} of actual sleep (${cfg.count} cycles)</div>
                `;
                cycleCardsGrid.appendChild(card);

                // Table row
                const tr = document.createElement('tr');
                tr.className = isTop ? 'bg-indigo-50/40 dark:bg-gray-700/40 font-medium' : '';
                tr.innerHTML = `
                    <td class="py-3 px-4 font-bold text-gray-900 dark:text-white">${cfg.count} Sleep Cycles</td>
                    <td class="py-3 px-4 text-gray-700 dark:text-gray-300">${cfg.hours}</td>
                    <td class="py-3 px-4 font-bold text-indigo-600 dark:text-indigo-400 text-base">${timeStr}</td>
                    <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">${cfg.desc}</td>
                    <td class="py-3 px-4"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold ${
                        cfg.count >= 5 ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300' :
                        cfg.count === 4 ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-300' :
                        'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300'
                    }">${cfg.badge}</span></td>
                `;
                cyclesTable.appendChild(tr);
            });

        } else {
            // Bedtime or Sleep Now
            bannerTag.textContent = 'Wake-Up Time Recommendations';
            let startDate = new Date();

            if (currentMode === 'bedtime') {
                const [bHours, bMins] = targetTimeInput.value.split(':').map(Number);
                startDate.setHours(bHours, bMins, 0, 0);
                bannerHeading.textContent = `If you go to bed at ${formatTime(startDate)}, wake up at:`;
            } else {
                bannerHeading.textContent = `If you fall asleep right now (${formatTime(startDate)}), wake up at:`;
            }

            // Wakeup = Bedtime + Latency + (Cycles * 90)
            cyclesConfig.forEach((cfg) => {
                const totalMinsAfter = (cfg.count * cycleDuration) + latencyMins;
                const wakeTime = new Date(startDate.getTime() + totalMinsAfter * 60000);
                const timeStr = formatTime(wakeTime);

                const card = document.createElement('div');
                const isTop = cfg.count === 5 || cfg.count === 6;
                card.className = `p-5 rounded-xl border transition-all text-center ${
                    cfg.count === 5
                        ? 'bg-white dark:bg-gray-700 border-indigo-500 shadow-md ring-2 ring-indigo-500/20'
                        : cfg.count === 6
                        ? 'bg-white dark:bg-gray-700 border-emerald-500 shadow-md'
                        : 'bg-white/80 dark:bg-gray-700/80 border-gray-200 dark:border-gray-600'
                }`;

                card.innerHTML = `
                    <div class="text-xs font-bold uppercase tracking-wider ${
                        cfg.count === 6 ? 'text-emerald-600 dark:text-emerald-400' :
                        cfg.count === 5 ? 'text-indigo-600 dark:text-indigo-400' :
                        cfg.count === 4 ? 'text-purple-600 dark:text-purple-400' : 'text-amber-600 dark:text-amber-400'
                    }">${cfg.badge}</div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white my-2">${timeStr}</div>
                    <div class="text-xs font-medium text-gray-500 dark:text-gray-400">${cfg.hours} of actual sleep (${cfg.count} cycles)</div>
                `;
                cycleCardsGrid.appendChild(card);

                // Table row
                const tr = document.createElement('tr');
                tr.className = isTop ? 'bg-indigo-50/40 dark:bg-gray-700/40 font-medium' : '';
                tr.innerHTML = `
                    <td class="py-3 px-4 font-bold text-gray-900 dark:text-white">${cfg.count} Sleep Cycles</td>
                    <td class="py-3 px-4 text-gray-700 dark:text-gray-300">${cfg.hours}</td>
                    <td class="py-3 px-4 font-bold text-indigo-600 dark:text-indigo-400 text-base">${timeStr}</td>
                    <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">${cfg.desc}</td>
                    <td class="py-3 px-4"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold ${
                        cfg.count >= 5 ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300' :
                        cfg.count === 4 ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-300' :
                        'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300'
                    }">${cfg.badge}</span></td>
                `;
                cyclesTable.appendChild(tr);
            });
        }

        results.classList.remove('hidden');
        results.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    calcBtn.addEventListener('click', calculateSleep);

    // Initial calculation
    calculateSleep();
});
</script>
@endsection