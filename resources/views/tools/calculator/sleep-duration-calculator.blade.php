@extends('layouts.app')

@section('title', 'Sleep Duration Calculator - Total Hours Slept, Cycles & Sleep Efficiency')
@section('description', 'Calculate your exact sleep duration, actual time asleep, completed 90-minute sleep cycles, sleep efficiency percentage, and accumulated sleep debt.')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-3">
            Sleep Duration Calculator
        </h1>
        <p class="text-base sm:text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
            Calculate your total sleep duration between bedtime and waking, analyze your completed 90-minute sleep cycles, measure sleep efficiency, and track sleep debt.
        </p>
    </div>

    <!-- Calculator Card -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8 mb-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Bedtime -->
            <div>
                <label for="bedTime" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Went to Bed At <span class="text-red-500">*</span>
                </label>
                <input type="time" id="bedTime" value="23:15" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors text-base">
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Time you got into bed</span>
            </div>

            <!-- Wake Time -->
            <div>
                <label for="wakeTime" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Woke Up At <span class="text-red-500">*</span>
                </label>
                <input type="time" id="wakeTime" value="07:30" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors text-base">
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Time you got out of bed</span>
            </div>

            <!-- Sleep Latency (Minutes to fall asleep) -->
            <div>
                <label for="latencyInput" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Time to Fall Asleep
                </label>
                <select id="latencyInput" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors text-base">
                    <option value="5">5 Minutes</option>
                    <option value="10">10 Minutes</option>
                    <option value="15" selected>15 Minutes (Normal)</option>
                    <option value="20">20 Minutes</option>
                    <option value="30">30 Minutes</option>
                    <option value="45">45 Minutes</option>
                </select>
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Minutes before sleep began</span>
            </div>

            <!-- Night Awakenings / Interruption -->
            <div>
                <label for="awakeInput" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Night Awakenings
                </label>
                <select id="awakeInput" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors text-base">
                    <option value="0" selected>0 Minutes (Slept straight)</option>
                    <option value="10">10 Minutes (Brief wake)</option>
                    <option value="20">20 Minutes</option>
                    <option value="30">30 Minutes (Restless)</option>
                    <option value="60">60 Minutes (Long wake)</option>
                </select>
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Time spent awake during night</span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
            <!-- Age Group -->
            <div>
                <label for="ageGroup" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Age Group
                </label>
                <select id="ageGroup" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors text-base">
                    <option value="adult" selected>Adult (18–64 yrs) • Target: 7.0–9.0 hrs (8.0 hr baseline)</option>
                    <option value="older_adult">Older Adult (65+ yrs) • Target: 7.0–8.0 hrs (7.5 hr baseline)</option>
                    <option value="teen">Teenager (14–17 yrs) • Target: 8.0–10.0 hrs (9.0 hr baseline)</option>
                    <option value="school_age">School Age (6–13 yrs) • Target: 9.0–11.0 hrs (10.0 hr baseline)</option>
                </select>
            </div>

            <!-- Optional Daytime Nap -->
            <div>
                <label for="napInput" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Daytime Nap Duration <span class="text-gray-400 font-normal text-xs">(Optional)</span>
                </label>
                <select id="napInput" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors text-base">
                    <option value="0" selected>None (0 mins)</option>
                    <option value="20">20 Minutes (Power Nap)</option>
                    <option value="30">30 Minutes</option>
                    <option value="60">60 Minutes</option>
                    <option value="90">90 Minutes (Full Cycle)</option>
                </select>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-4 pt-2">
            <button type="button" id="calcBtn" class="flex-1 bg-gradient-to-r from-teal-600 to-indigo-600 hover:from-teal-700 hover:to-indigo-700 text-white font-semibold py-3.5 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 text-center text-base">
                Calculate Sleep Duration
            </button>
            <button type="button" id="resetBtn" class="px-6 py-3.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Reset
            </button>
        </div>
    </div>

    <!-- Results Section -->
    <div id="results" class="hidden space-y-8">
        <!-- Main Duration & Efficiency Banner -->
        <div class="bg-gradient-to-br from-teal-50 via-indigo-50 to-purple-50 dark:from-gray-800 dark:via-gray-800 dark:to-gray-750 rounded-2xl p-6 sm:p-8 border border-teal-100 dark:border-gray-700 shadow-md">
            <div class="text-center mb-6">
                <span class="text-xs uppercase tracking-wider font-bold text-teal-600 dark:text-teal-400 bg-teal-100 dark:bg-teal-900/40 px-3 py-1 rounded-full">
                    Sleep Analysis & Score
                </span>
                <h2 id="totalSleepSummary" class="text-2xl sm:text-4xl font-extrabold text-gray-900 dark:text-white mt-3">
                    --
                </h2>
                <p id="sleepScoreSub" class="text-gray-600 dark:text-gray-300 text-sm sm:text-base mt-2 max-w-2xl mx-auto">
                    --
                </p>
            </div>

            <!-- Key Metrics Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-gray-700 p-4 rounded-xl shadow-sm text-center border border-gray-100 dark:border-gray-600">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Time in Bed</span>
                    <p id="timeInBedVal" class="text-lg sm:text-xl font-bold text-teal-600 dark:text-teal-400 mt-1">--</p>
                    <span class="text-xs text-gray-400 mt-0.5 block">Bed to alarm</span>
                </div>
                <div class="bg-white dark:bg-gray-700 p-4 rounded-xl shadow-sm text-center border border-gray-100 dark:border-gray-600">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Actual Sleep Time</span>
                    <p id="actualSleepVal" class="text-lg sm:text-xl font-bold text-indigo-600 dark:text-indigo-400 mt-1">--</p>
                    <span class="text-xs text-gray-400 mt-0.5 block">Excl. latency & awake</span>
                </div>
                <div class="bg-white dark:bg-gray-700 p-4 rounded-xl shadow-sm text-center border border-gray-100 dark:border-gray-600">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Sleep Efficiency</span>
                    <p id="efficiencyVal" class="text-lg sm:text-xl font-bold text-purple-600 dark:text-purple-400 mt-1">--</p>
                    <span id="efficiencyRating" class="text-xs font-semibold text-emerald-500 mt-0.5 block">--</span>
                </div>
                <div class="bg-white dark:bg-gray-700 p-4 rounded-xl shadow-sm text-center border border-gray-100 dark:border-gray-600">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Sleep Cycles (90m)</span>
                    <p id="cyclesCompletedVal" class="text-lg sm:text-xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">--</p>
                    <span id="cycleStatusText" class="text-xs text-gray-400 mt-0.5 block">--</span>
                </div>
            </div>
        </div>

        <!-- Sleep Debt & Recommended Target Evaluation -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Sleep Debt Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3 flex items-center">
                    <span class="p-2 bg-teal-100 dark:bg-teal-900/50 rounded-lg text-teal-600 dark:text-teal-400 mr-2">
                        ⚖️
                    </span>
                    Sleep Balance vs. Daily Need
                </h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center py-1.5 border-b border-gray-100 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Recommended Daily Sleep:</span>
                        <span id="targetSleepText" class="font-bold text-gray-900 dark:text-white">--</span>
                    </div>
                    <div class="flex justify-between items-center py-1.5 border-b border-gray-100 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Daily Balance / Debt:</span>
                        <span id="sleepDebtText" class="font-bold text-base">--</span>
                    </div>
                    <p id="debtAdvice" class="text-xs text-gray-600 dark:text-gray-300 pt-1">
                        --
                    </p>
                </div>
            </div>

            <!-- Sleep Quality & Clinical Efficiency Index -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3 flex items-center">
                    <span class="p-2 bg-purple-100 dark:bg-purple-900/50 rounded-lg text-purple-600 dark:text-purple-400 mr-2">
                        📈
                    </span>
                    Clinical Sleep Efficiency Index
                </h3>
                <div class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3 mt-2">
                        <div id="efficiencyBar" class="bg-gradient-to-r from-teal-500 to-indigo-600 h-3 rounded-full transition-all duration-500" style="width: 85%;"></div>
                    </div>
                    <div class="flex justify-between text-xs text-gray-400 pt-1">
                        <span>&lt; 80% (Poor)</span>
                        <span>85% (Good Baseline)</span>
                        <span>&gt; 90% (Excellent)</span>
                    </div>
                    <p id="efficiencyDetailedText" class="text-xs text-gray-500 dark:text-gray-400 pt-2">
                        --
                    </p>
                </div>
            </div>
        </div>

        <!-- Breakdown Timeline Table -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">
                Detailed Sleep Time Breakdown
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-750">
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Phase / Event</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Time Range / Duration</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Percentage of In-Bed Time</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Description</th>
                        </tr>
                    </thead>
                    <tbody id="breakdownTable" class="divide-y divide-gray-100 dark:divide-gray-700">
                        <!-- Injected via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Educational & Clinical Guide -->
    <div class="mt-12 bg-white dark:bg-gray-800 rounded-2xl shadow-md border border-gray-100 dark:border-gray-700 p-6 sm:p-8 space-y-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">
                Understanding Sleep Duration and Sleep Efficiency
            </h2>
            <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                Many people spend 8 hours in bed and assume they slept 8 hours. However, medical sleep medicine distinguishes between <strong>Time in Bed (TIB)</strong> and <strong>Total Sleep Time (TST)</strong>.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-5 bg-teal-50 dark:bg-gray-700/50 rounded-xl border border-teal-100 dark:border-gray-600">
                <h3 class="font-bold text-teal-700 dark:text-teal-300 text-base mb-2">Sleep Efficiency Formula</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300">
                    $\text{Sleep Efficiency} = \frac{\text{Total Sleep Time}}{\text{Total Time in Bed}} \times 100\%$. In clinical sleep studies (polysomnography), a score of <strong>85% or higher</strong> is considered healthy.
                </p>
            </div>

            <div class="p-5 bg-indigo-50 dark:bg-gray-700/50 rounded-xl border border-indigo-100 dark:border-gray-600">
                <h3 class="font-bold text-indigo-700 dark:text-indigo-300 text-base mb-2">Sleep Debt Accumulation</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300">
                    Losing just 1 hour of sleep per night builds 7 hours of accumulated sleep debt over a week, leading to micro-sleeps, insulin resistance, and reduced executive cognitive control.
                </p>
            </div>

            <div class="p-5 bg-purple-50 dark:bg-gray-700/50 rounded-xl border border-purple-100 dark:border-gray-600">
                <h3 class="font-bold text-purple-700 dark:text-purple-300 text-base mb-2">Ultradian 90-Min Waves</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300">
                    Ending your sleep near a multiple of 90 minutes (e.g. 7h30m rather than 8h00m) ensures you wake up during light Stage 1 or REM sleep, avoiding morning sleep inertia.
                </p>
            </div>
        </div>

        <!-- FAQs -->
        <div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h3>
            <div class="space-y-4">
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/40">
                    <h4 class="font-semibold text-gray-900 dark:text-white text-sm sm:text-base">What is a normal sleep latency?</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                        10 to 20 minutes is optimal. Falling asleep instantly in under 5 minutes usually indicates exhaustion or sleep deprivation. Taking over 30 minutes regularly is a common sign of sleep-onset insomnia or circadian misalignment.
                    </p>
                </div>
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/40">
                    <h4 class="font-semibold text-gray-900 dark:text-white text-sm sm:text-base">Can weekend catch-up sleep fix weekly sleep debt?</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                        Sleeping in for an extra 1–2 hours on weekends can alleviate acute fatigue, but chronic sleep debt of 10+ hours alters metabolic and hormonal markers that take multiple days of consistent sleep hygiene to restore.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const bedTimeInput = document.getElementById('bedTime');
    const wakeTimeInput = document.getElementById('wakeTime');
    const latencyInput = document.getElementById('latencyInput');
    const awakeInput = document.getElementById('awakeInput');
    const ageGroupSelect = document.getElementById('ageGroup');
    const napInput = document.getElementById('napInput');
    const calcBtn = document.getElementById('calcBtn');
    const resetBtn = document.getElementById('resetBtn');
    const results = document.getElementById('results');

    function calculateDuration() {
        const [bH, bM] = bedTimeInput.value.split(':').map(Number);
        const [wH, wM] = wakeTimeInput.value.split(':').map(Number);
        const latency = parseInt(latencyInput.value, 10) || 0;
        const awake = parseInt(awakeInput.value, 10) || 0;
        const nap = parseInt(napInput.value, 10) || 0;
        const ageGroup = ageGroupSelect.value;

        // Calculate Total Time in Bed (in minutes)
        let bDate = new Date();
        bDate.setHours(bH, bM, 0, 0);

        let wDate = new Date();
        wDate.setHours(wH, wM, 0, 0);

        if (wDate <= bDate) {
            // Crossed midnight
            wDate.setDate(wDate.getDate() + 1);
        }

        const timeInBedMins = Math.round((wDate - bDate) / 60000);
        const actualNightSleepMins = Math.max(0, timeInBedMins - latency - awake);
        const totalActualSleepMins = actualNightSleepMins + nap;

        // Hours & Minutes format
        const totalHours = Math.floor(totalActualSleepMins / 60);
        const totalRemainingMins = totalActualSleepMins % 60;

        const bedHours = Math.floor(timeInBedMins / 60);
        const bedRemainingMins = timeInBedMins % 60;

        // Sleep Efficiency (%)
        const efficiency = timeInBedMins > 0 ? Math.min(100, Math.round((actualNightSleepMins / timeInBedMins) * 100)) : 0;

        // 90-min sleep cycles
        const exactCycles = (totalActualSleepMins / 90).toFixed(1);
        const fullCycles = Math.floor(totalActualSleepMins / 90);

        // Baseline targets
        let targetHours = 8.0;
        if (ageGroup === 'older_adult') targetHours = 7.5;
        if (ageGroup === 'teen') targetHours = 9.0;
        if (ageGroup === 'school_age') targetHours = 10.0;

        const targetMins = targetHours * 60;
        const debtMins = totalActualSleepMins - targetMins;

        // Summary Text
        document.getElementById('totalSleepSummary').textContent = `${totalHours} Hours, ${totalRemainingMins} Minutes`;
        document.getElementById('timeInBedVal').textContent = `${bedHours}h ${bedRemainingMins}m`;
        document.getElementById('actualSleepVal').textContent = `${totalHours}h ${totalRemainingMins}m`;
        document.getElementById('efficiencyVal').textContent = `${efficiency}%`;
        document.getElementById('cyclesCompletedVal').textContent = `${exactCycles} Cycles`;
        document.getElementById('cycleStatusText').textContent = `${fullCycles} complete 90m cycles`;

        // Efficiency Rating
        const effRatingEl = document.getElementById('efficiencyRating');
        const effBar = document.getElementById('efficiencyBar');
        const effDetail = document.getElementById('efficiencyDetailedText');
        effBar.style.width = `${efficiency}%`;

        if (efficiency >= 88) {
            effRatingEl.textContent = 'Excellent Sleep Efficiency';
            effRatingEl.className = 'text-xs font-semibold text-emerald-500 mt-0.5 block';
            effDetail.textContent = `Outstanding sleep efficiency score (${efficiency}%). You spend minimal time tossing or awake in bed.`;
        } else if (efficiency >= 82) {
            effRatingEl.textContent = 'Normal / Good Sleep Efficiency';
            effRatingEl.className = 'text-xs font-semibold text-indigo-500 mt-0.5 block';
            effDetail.textContent = `Healthy clinical range (${efficiency}%). Meets standard adult benchmarks of ≥85%.`;
        } else {
            effRatingEl.textContent = 'Low Sleep Efficiency';
            effRatingEl.className = 'text-xs font-semibold text-amber-500 mt-0.5 block';
            effDetail.textContent = `Below optimal 85% benchmark (${efficiency}%). Consider reducing screen time or assessing restless night awakenings.`;
        }

        // Sleep Debt & Targets
        document.getElementById('targetSleepText').textContent = `${targetHours.toFixed(1)} Hours (${Math.floor(targetMins/60)}h ${targetMins%60}m)`;
        const debtEl = document.getElementById('sleepDebtText');
        const debtAdviceEl = document.getElementById('debtAdvice');

        if (debtMins >= 0) {
            const extraH = Math.floor(debtMins / 60);
            const extraM = debtMins % 60;
            debtEl.textContent = `+${extraH}h ${extraM}m Surplus`;
            debtEl.className = 'font-bold text-base text-emerald-600 dark:text-emerald-400';
            debtAdviceEl.textContent = 'You fully met your recommended physiological sleep quota for the day!';
        } else {
            const deficitM = Math.abs(debtMins);
            const defH = Math.floor(deficitM / 60);
            const defM = deficitM % 60;
            debtEl.textContent = `-${defH}h ${defM}m Sleep Deficit`;
            debtEl.className = 'font-bold text-base text-rose-600 dark:text-rose-400';
            debtAdviceEl.textContent = `You have a daily sleep debt of ${defH}h ${defM}m. Consider a 20-minute power nap or an earlier bedtime tonight.`;
        }

        // Sub summary
        document.getElementById('sleepScoreSub').textContent = `Equivalent to ${(totalActualSleepMins / 60).toFixed(2)} total hours across ${exactCycles} sleep cycles (Efficiency: ${efficiency}%).`;

        // Breakdown Table
        const breakdownTable = document.getElementById('breakdownTable');
        breakdownTable.innerHTML = '';

        const phases = [
            {
                name: 'Actual Restorative Sleep (Night)',
                duration: `${Math.floor(actualNightSleepMins / 60)}h ${actualNightSleepMins % 60}m`,
                pct: `${((actualNightSleepMins / timeInBedMins) * 100).toFixed(1)}%`,
                desc: 'Consolidated N1, N2, N3 deep slow-wave, and REM stages.'
            },
            {
                name: 'Sleep Latency (Falling Asleep)',
                duration: `${latency} mins`,
                pct: `${((latency / timeInBedMins) * 100).toFixed(1)}%`,
                desc: 'Time from head on pillow until onset of sleep.'
            },
            {
                name: 'Nighttime Awakenings',
                duration: `${awake} mins`,
                pct: `${((awake / timeInBedMins) * 100).toFixed(1)}%`,
                desc: 'WASO (Wake After Sleep Onset) time spent awake during the night.'
            }
        ];

        if (nap > 0) {
            phases.push({
                name: 'Daytime Power Nap',
                duration: `${nap} mins`,
                pct: 'Bonus',
                desc: 'Supplemental daytime recovery sleep.'
            });
        }

        phases.forEach((p, idx) => {
            const tr = document.createElement('tr');
            tr.className = idx === 0 ? 'bg-teal-50/50 dark:bg-gray-700/50 font-medium' : '';
            tr.innerHTML = `
                <td class="py-3 px-4 font-semibold text-gray-900 dark:text-white">${p.name}</td>
                <td class="py-3 px-4 text-teal-600 dark:text-teal-400 font-bold">${p.duration}</td>
                <td class="py-3 px-4 text-gray-700 dark:text-gray-300 font-medium">${p.pct}</td>
                <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">${p.desc}</td>
            `;
            breakdownTable.appendChild(tr);
        });

        results.classList.remove('hidden');
        results.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    calcBtn.addEventListener('click', calculateDuration);

    resetBtn.addEventListener('click', function () {
        bedTimeInput.value = '23:15';
        wakeTimeInput.value = '07:30';
        latencyInput.value = '15';
        awakeInput.value = '0';
        napInput.value = '0';
        ageGroupSelect.value = 'adult';
        results.classList.add('hidden');
    });

    // Run initial calculation
    calculateDuration();
});
</script>
@endsection