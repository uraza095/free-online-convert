@extends('layouts.app')

@section('title', 'Bedtime Calculator - What Time Should I Go To Bed?')
@section('description', 'Calculate your exact ideal bedtime based on when you need to wake up, your age group, and natural 90-minute sleep cycles for peak morning alertness.')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-3">
            Bedtime Calculator
        </h1>
        <p class="text-base sm:text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
            Find out what exact time you should head to bed so you complete full sleep cycles and wake up at your alarm feeling refreshed, sharp, and alert.
        </p>
    </div>

    <!-- Calculator Card -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- Wake-Up Alarm Time -->
            <div>
                <label for="wakeTime" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    I need to wake up at <span class="text-red-500">*</span>
                </label>
                <input type="time" id="wakeTime" value="06:30" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors text-lg">
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Your target morning alarm time</span>
            </div>

            <!-- Age Group -->
            <div>
                <label for="ageGroup" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Age Group (Sleep Needs)
                </label>
                <select id="ageGroup" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                    <option value="adult" selected>Adult (18–64 yrs) • 7–9 hrs</option>
                    <option value="older_adult">Older Adult (65+ yrs) • 7–8 hrs</option>
                    <option value="teen">Teen (14–17 yrs) • 8–10 hrs</option>
                    <option value="school_age">School Age (6–13 yrs) • 9–11 hrs</option>
                    <option value="preschool">Preschool (3–5 yrs) • 10–13 hrs</option>
                    <option value="toddler">Toddler (1–2 yrs) • 11–14 hrs</option>
                </select>
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">National Sleep Foundation guidelines</span>
            </div>

            <!-- Time to Fall Asleep -->
            <div>
                <label for="sleepLatency" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Time to Fall Asleep
                </label>
                <select id="sleepLatency" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                    <option value="10">10 Minutes (Quick)</option>
                    <option value="15" selected>15 Minutes (Average)</option>
                    <option value="20">20 Minutes</option>
                    <option value="30">30 Minutes</option>
                    <option value="45">45 Minutes (Wind down)</option>
                </select>
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Buffer before actual sleep begins</span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-4 pt-2">
            <button type="button" id="calcBtn" class="flex-1 bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-3.5 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 text-center text-base">
                Calculate Bedtimes
            </button>
            <button type="button" id="resetBtn" class="px-6 py-3.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Reset
            </button>
        </div>
    </div>

    <!-- Results Section -->
    <div id="results" class="hidden space-y-8">
        <!-- Main Bedtime Recommendations Banner -->
        <div class="bg-gradient-to-br from-purple-50 via-indigo-50 to-blue-50 dark:from-gray-800 dark:via-gray-800 dark:to-gray-750 rounded-2xl p-6 sm:p-8 border border-purple-100 dark:border-gray-700 shadow-md">
            <div class="text-center mb-6">
                <span class="text-xs uppercase tracking-wider font-bold text-purple-600 dark:text-purple-400 bg-purple-100 dark:bg-purple-900/40 px-3 py-1 rounded-full">
                    Recommended Bedtimes
                </span>
                <h2 id="bannerHeading" class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white mt-3">
                    --
                </h2>
                <p class="text-gray-600 dark:text-gray-300 text-sm sm:text-base mt-2 max-w-2xl mx-auto">
                    To wake up refreshed at your alarm, aim to be asleep by one of the times below (factoring in your wind-down time):
                </p>
            </div>

            <!-- Cycle Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" id="bedtimeCardsGrid">
                <!-- Injected via JS -->
            </div>
        </div>

        <!-- Night Routine & Wind-Down Timeline -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                <svg class="w-6 h-6 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Optimal Evening Wind-Down Timeline (For 5-Cycle Bedtime)
            </h3>
            <div class="space-y-4" id="timelineContainer">
                <!-- Injected via JS -->
            </div>
        </div>

        <!-- Age Group Sleep Norms Table -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">
                Recommended Daily Sleep Durations by Age (NSF / CDC)
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-750">
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Age Category</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Recommended Hours</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Ideal Cycles (90m)</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Key Health Focus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        <tr>
                            <td class="py-3 px-4 font-semibold text-gray-900 dark:text-white">Toddlers (1–2 yrs)</td>
                            <td class="py-3 px-4 text-purple-600 dark:text-purple-400 font-medium">11 – 14 hours</td>
                            <td class="py-3 px-4 text-gray-600 dark:text-gray-300">7 – 9 cycles (inc. naps)</td>
                            <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">Physical growth, neural wiring</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-semibold text-gray-900 dark:text-white">Preschoolers (3–5 yrs)</td>
                            <td class="py-3 px-4 text-purple-600 dark:text-purple-400 font-medium">10 – 13 hours</td>
                            <td class="py-3 px-4 text-gray-600 dark:text-gray-300">6 – 8 cycles</td>
                            <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">Emotional regulation, language growth</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-semibold text-gray-900 dark:text-white">School Age (6–13 yrs)</td>
                            <td class="py-3 px-4 text-purple-600 dark:text-purple-400 font-medium">9 – 11 hours</td>
                            <td class="py-3 px-4 text-gray-600 dark:text-gray-300">6 – 7 cycles</td>
                            <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">Cognitive development, immune health</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-semibold text-gray-900 dark:text-white">Teens (14–17 yrs)</td>
                            <td class="py-3 px-4 text-purple-600 dark:text-purple-400 font-medium">8 – 10 hours</td>
                            <td class="py-3 px-4 text-gray-600 dark:text-gray-300">5 – 6.5 cycles</td>
                            <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">Circadian phase shift, mental health</td>
                        </tr>
                        <tr class="bg-purple-50/50 dark:bg-gray-750">
                            <td class="py-3 px-4 font-bold text-gray-900 dark:text-white">Adults (18–64 yrs)</td>
                            <td class="py-3 px-4 text-purple-600 dark:text-purple-400 font-bold">7 – 9 hours</td>
                            <td class="py-3 px-4 font-semibold text-gray-800 dark:text-gray-200">5 – 6 cycles</td>
                            <td class="py-3 px-4 text-xs text-gray-600 dark:text-gray-300">Metabolism, memory consolidation, DNA repair</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-semibold text-gray-900 dark:text-white">Older Adults (65+ yrs)</td>
                            <td class="py-3 px-4 text-purple-600 dark:text-purple-400 font-medium">7 – 8 hours</td>
                            <td class="py-3 px-4 text-gray-600 dark:text-gray-300">4.5 – 5.5 cycles</td>
                            <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">Brain plaque clearance, cognitive resilience</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Educational & Science Guide -->
    <div class="mt-12 bg-white dark:bg-gray-800 rounded-2xl shadow-md border border-gray-100 dark:border-gray-700 p-6 sm:p-8 space-y-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">
                Why Timing Your Bedtime Matters
            </h2>
            <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                Going to bed at an arbitrary time often results in waking up mid-cycle during Stage 3 Slow-Wave Deep Sleep. By timing your bedtime backward from your required alarm time in 90-minute intervals, you wake up naturally at the end of a REM cycle feeling refreshed.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-5 bg-purple-50 dark:bg-gray-700/50 rounded-xl border border-purple-100 dark:border-gray-600">
                <h3 class="font-bold text-purple-700 dark:text-purple-300 text-base mb-2">The 10-3-2-1-0 Rule</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300">
                    <strong>10 hrs before bed:</strong> No more caffeine.<br>
                    <strong>3 hrs before:</strong> No food or alcohol.<br>
                    <strong>2 hrs before:</strong> Stop work tasks.<br>
                    <strong>1 hr before:</strong> Turn off screens.<br>
                    <strong>0:</strong> Times you hit snooze.
                </p>
            </div>

            <div class="p-5 bg-indigo-50 dark:bg-gray-700/50 rounded-xl border border-indigo-100 dark:border-gray-600">
                <h3 class="font-bold text-indigo-700 dark:text-indigo-300 text-base mb-2">Melatonin Secretion</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300">
                    The brain's pineal gland releases melatonin roughly 2 hours before natural bedtime as ambient blue light dims. Dimming room lights supports this biological transition.
                </p>
            </div>

            <div class="p-5 bg-blue-50 dark:bg-gray-700/50 rounded-xl border border-blue-100 dark:border-gray-600">
                <h3 class="font-bold text-blue-700 dark:text-blue-300 text-base mb-2">Consistent Sleep Window</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300">
                    Keeping consistent bedtimes and wake times—even on weekends—anchors your central circadian pacemaker, making falling asleep and waking up effortless.
                </p>
            </div>
        </div>

        <!-- FAQs -->
        <div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Frequently Asked Questions</h3>
            <div class="space-y-4">
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/40">
                    <h4 class="font-semibold text-gray-900 dark:text-white text-sm sm:text-base">What if I can't fall asleep in 15 minutes?</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                        If you are still awake after 20–30 minutes, get out of bed and do a relaxing activity in dim light (like reading a physical book). Return to bed only when you feel sleepy to avoid associating your bed with frustration.
                    </p>
                </div>
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/40">
                    <h4 class="font-semibold text-gray-900 dark:text-white text-sm sm:text-base">Should teenagers follow the same bedtime calculation as adults?</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                        Teens naturally experience a 1–2 hour delayed circadian phase shift, making it biologically difficult to fall asleep before 11:00 PM. However, because they need 8–10 hours of sleep, early school start times often necessitate prioritizing earlier bedtimes.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const wakeTimeInput = document.getElementById('wakeTime');
    const ageGroupSelect = document.getElementById('ageGroup');
    const sleepLatencySelect = document.getElementById('sleepLatency');
    const calcBtn = document.getElementById('calcBtn');
    const resetBtn = document.getElementById('resetBtn');
    const results = document.getElementById('results');

    function formatTime(date) {
        let hours = date.getHours();
        let minutes = date.getMinutes();
        const ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12;
        hours = hours ? hours : 12;
        minutes = minutes < 10 ? '0' + minutes : minutes;
        return `${hours}:${minutes} ${ampm}`;
    }

    function calculateBedtimes() {
        const [wH, wM] = wakeTimeInput.value.split(':').map(Number);
        const latencyMins = parseInt(sleepLatencySelect.value, 10) || 15;
        const ageGroup = ageGroupSelect.value;

        const wakeDate = new Date();
        wakeDate.setHours(wH, wM, 0, 0);

        document.getElementById('bannerHeading').textContent = `To wake up at ${formatTime(wakeDate)}, be in bed by:`;

        const cycleLength = 90; // mins

        // Age group cycle presets
        let cycleConfigs = [];
        if (ageGroup === 'toddler' || ageGroup === 'preschool') {
            cycleConfigs = [
                { cycles: 8, hours: '12h 00m', label: 'Recommended for Age', color: 'emerald', top: true },
                { cycles: 7, hours: '10h 30m', label: 'Good Target', color: 'indigo', top: true },
                { cycles: 6, hours: '9h 00m', label: 'Minimum for Age', color: 'purple', top: false },
                { cycles: 5, hours: '7h 30m', label: 'Short for Age', color: 'amber', top: false }
            ];
        } else if (ageGroup === 'school_age' || ageGroup === 'teen') {
            cycleConfigs = [
                { cycles: 6.5, hours: '9h 45m', label: 'Optimal Sleep', color: 'emerald', top: true },
                { cycles: 6, hours: '9h 00m', label: 'Recommended Target', color: 'indigo', top: true },
                { cycles: 5, hours: '7h 30m', label: 'Acceptable', color: 'purple', top: false },
                { cycles: 4, hours: '6h 00m', label: 'Sleep Deprived', color: 'amber', top: false }
            ];
        } else {
            // Adults & Older Adults
            cycleConfigs = [
                { cycles: 6, hours: '9h 00m', label: 'Optimal Sleep', color: 'emerald', top: false },
                { cycles: 5, hours: '7h 30m', label: '★ Recommended Ideal', color: 'indigo', top: true },
                { cycles: 4, hours: '6h 00m', label: 'Passable Rest', color: 'purple', top: false },
                { cycles: 3, hours: '4h 30m', label: 'Short Rest', color: 'amber', top: false }
            ];
        }

        const cardsGrid = document.getElementById('bedtimeCardsGrid');
        cardsGrid.innerHTML = '';

        let idealBedtimeDate = null;

        cycleConfigs.forEach((cfg) => {
            const totalSleepMins = cfg.cycles * cycleLength;
            const totalMinsBefore = totalSleepMins + latencyMins;
            const bedtime = new Date(wakeDate.getTime() - totalMinsBefore * 60000);
            const timeStr = formatTime(bedtime);

            if (cfg.top && !idealBedtimeDate) {
                idealBedtimeDate = bedtime;
            }

            const card = document.createElement('div');
            card.className = `p-5 rounded-xl border transition-all text-center ${
                cfg.top
                    ? 'bg-white dark:bg-gray-700 border-purple-500 shadow-md ring-2 ring-purple-500/20'
                    : 'bg-white/80 dark:bg-gray-700/80 border-gray-200 dark:border-gray-600'
            }`;

            card.innerHTML = `
                <div class="text-xs font-bold uppercase tracking-wider ${
                    cfg.color === 'emerald' ? 'text-emerald-600 dark:text-emerald-400' :
                    cfg.color === 'indigo' ? 'text-indigo-600 dark:text-indigo-400' :
                    cfg.color === 'purple' ? 'text-purple-600 dark:text-purple-400' : 'text-amber-600 dark:text-amber-400'
                }">${cfg.label}</div>
                <div class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white my-2">${timeStr}</div>
                <div class="text-xs font-medium text-gray-500 dark:text-gray-400">${cfg.hours} sleep (${cfg.cycles} cycles)</div>
            `;
            cardsGrid.appendChild(card);
        });

        if (!idealBedtimeDate) idealBedtimeDate = new Date(wakeDate.getTime() - (5 * 90 + latencyMins) * 60000);

        // Timeline based on idealBedtimeDate
        const timelineContainer = document.getElementById('timelineContainer');
        timelineContainer.innerHTML = '';

        const t3hr = new Date(idealBedtimeDate.getTime() - 180 * 60000);
        const t2hr = new Date(idealBedtimeDate.getTime() - 120 * 60000);
        const t1hr = new Date(idealBedtimeDate.getTime() - 60 * 60000);

        const timelineItems = [
            {
                time: formatTime(t3hr),
                title: 'Finish Dinner & Heavy Exercise',
                desc: 'Allow your digestive tract and core temperature to cool down before bedtime.',
                dotColor: 'bg-indigo-500'
            },
            {
                time: formatTime(t2hr),
                title: 'Dim Overhead Lights & Stop Work',
                desc: 'Signals to your circadian clock to start natural melatonin release.',
                dotColor: 'bg-purple-500'
            },
            {
                time: formatTime(t1hr),
                title: 'Power Down Screens (Blue Light)',
                desc: 'Turn off smartphones, tablets, and computers or use warm night-shift filters.',
                dotColor: 'bg-pink-500'
            },
            {
                time: formatTime(idealBedtimeDate),
                title: 'Lights Out / Head to Pillow',
                desc: `Get into bed with cool room temperature (~65°F / 18°C) to fall asleep in ~${latencyMins} minutes.`,
                dotColor: 'bg-emerald-500'
            }
        ];

        timelineItems.forEach(item => {
            const div = document.createElement('div');
            div.className = 'flex items-start space-x-4 p-3.5 rounded-xl bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-600';
            div.innerHTML = `
                <div class="w-2.5 h-2.5 rounded-full ${item.dotColor} mt-2 shrink-0"></div>
                <div class="flex-1">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center">
                        <h4 class="font-bold text-gray-900 dark:text-white text-sm sm:text-base">${item.title}</h4>
                        <span class="text-xs font-semibold text-purple-600 dark:text-purple-400 mt-0.5 sm:mt-0">${item.time}</span>
                    </div>
                    <p class="text-xs text-gray-600 dark:text-gray-300 mt-1">${item.desc}</p>
                </div>
            `;
            timelineContainer.appendChild(div);
        });

        results.classList.remove('hidden');
        results.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    calcBtn.addEventListener('click', calculateBedtimes);

    resetBtn.addEventListener('click', function () {
        wakeTimeInput.value = '06:30';
        ageGroupSelect.value = 'adult';
        sleepLatencySelect.value = '15';
        results.classList.add('hidden');
    });

    // Run initial calculation
    calculateBedtimes();
});
</script>
@endsection