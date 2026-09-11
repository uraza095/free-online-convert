@extends('layouts.app')

@section('title', 'Baby Age Calculator - Exact Age in Months, Weeks & Days')
@section('description', 'Calculate your baby\'s exact age in weeks, months, days, hours, and developmental milestones. Supports adjusted/corrected age for premature babies.')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-3">
            Baby Age Calculator
        </h1>
        <p class="text-base sm:text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
            Track your little one's precise chronological age, corrected age (for premature babies), total weeks/days, and upcoming developmental milestones.
        </p>
    </div>

    <!-- Calculator Card -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Birth Date -->
            <div>
                <label for="birthDate" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Baby's Date of Birth <span class="text-red-500">*</span>
                </label>
                <input type="date" id="birthDate" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-colors">
            </div>

            <!-- Birth Time (Optional) -->
            <div>
                <label for="birthTime" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Time of Birth <span class="text-gray-400 font-normal text-xs">(Optional)</span>
                </label>
                <input type="time" id="birthTime" value="12:00" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-colors">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Calculation Date -->
            <div>
                <label for="targetDate" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                    Calculate Age At Date
                </label>
                <input type="date" id="targetDate" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition-colors">
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Defaults to today</span>
            </div>

            <!-- Premature / Due Date Checkbox -->
            <div class="flex flex-col justify-center">
                <div class="flex items-center space-x-3 mb-2">
                    <input type="checkbox" id="isPremature" class="w-4 h-4 text-pink-600 bg-gray-100 border-gray-300 rounded focus:ring-pink-500 dark:focus:ring-pink-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                    <label for="isPremature" class="text-sm font-semibold text-gray-700 dark:text-gray-300 cursor-pointer">
                        Was baby born premature? (Adjusted Age)
                    </label>
                </div>
                <div id="dueDateContainer" class="hidden mt-2">
                    <label for="dueDate" class="block text-xs font-semibold text-pink-600 dark:text-pink-400 mb-1">
                        Original Due Date
                    </label>
                    <input type="date" id="dueDate" class="w-full px-4 py-2.5 rounded-xl border border-pink-300 dark:border-pink-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-pink-500 text-sm">
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-4 pt-2">
            <button type="button" id="calcBtn" class="flex-1 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-semibold py-3.5 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 text-center text-base">
                Calculate Baby Age
            </button>
            <button type="button" id="resetBtn" class="px-6 py-3.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                Reset
            </button>
        </div>
    </div>

    <!-- Results Section -->
    <div id="results" class="hidden space-y-8">
        <!-- Main Age Overview Banner -->
        <div class="bg-gradient-to-br from-pink-50 via-purple-50 to-indigo-50 dark:from-gray-800 dark:via-gray-800 dark:to-gray-750 rounded-2xl p-6 sm:p-8 border border-pink-100 dark:border-gray-700 shadow-md">
            <div class="text-center mb-6">
                <span class="text-xs uppercase tracking-wider font-bold text-pink-600 dark:text-pink-400 bg-pink-100 dark:bg-pink-900/40 px-3 py-1 rounded-full">
                    Baby's Exact Age
                </span>
                <h2 id="exactAgeSummary" class="text-2xl sm:text-4xl font-extrabold text-gray-900 dark:text-white mt-3">
                    --
                </h2>
                <p id="subSummary" class="text-gray-600 dark:text-gray-300 text-sm sm:text-base mt-2">
                    --
                </p>
            </div>

            <!-- Adjusted Age Banner if premature -->
            <div id="adjustedAgeBox" class="hidden bg-white/80 dark:bg-gray-700/80 rounded-xl p-4 border border-pink-200 dark:border-pink-800 mb-6 text-center">
                <div class="text-xs font-bold text-pink-600 dark:text-pink-300 uppercase tracking-wider">Corrected / Adjusted Age</div>
                <div id="adjustedAgeText" class="text-lg sm:text-xl font-bold text-gray-800 dark:text-white mt-1">--</div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Pediatricians use corrected age up to age 2 to evaluate physical growth & motor milestones.</p>
            </div>

            <!-- Metrics Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-gray-700 p-4 rounded-xl shadow-sm text-center border border-gray-100 dark:border-gray-600">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Months</span>
                    <p id="totalMonths" class="text-xl sm:text-2xl font-bold text-pink-600 dark:text-pink-400 mt-1">--</p>
                </div>
                <div class="bg-white dark:bg-gray-700 p-4 rounded-xl shadow-sm text-center border border-gray-100 dark:border-gray-600">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Weeks</span>
                    <p id="totalWeeks" class="text-xl sm:text-2xl font-bold text-purple-600 dark:text-purple-400 mt-1">--</p>
                </div>
                <div class="bg-white dark:bg-gray-700 p-4 rounded-xl shadow-sm text-center border border-gray-100 dark:border-gray-600">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Days</span>
                    <p id="totalDays" class="text-xl sm:text-2xl font-bold text-indigo-600 dark:text-indigo-400 mt-1">--</p>
                </div>
                <div class="bg-white dark:bg-gray-700 p-4 rounded-xl shadow-sm text-center border border-gray-100 dark:border-gray-600">
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Hours</span>
                    <p id="totalHours" class="text-xl sm:text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">--</p>
                </div>
            </div>
        </div>

        <!-- Next Major Milestone Countdown -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                <svg class="w-6 h-6 mr-2 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Upcoming Birthday & Milestone Countdown
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4" id="countdownGrid">
                <!-- Injected via JS -->
            </div>
        </div>

        <!-- Developmental Stage & Milestones -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 flex items-center">
                <svg class="w-6 h-6 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                </svg>
                Current Stage & Key Developmental Milestones (CDC / AAP)
            </h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6" id="stageDescription">
                Typical motor, social, language, and cognitive milestones for this age range.
            </p>

            <div id="milestonesContent" class="space-y-4">
                <!-- Populated via JS -->
            </div>
        </div>

        <!-- Month by Month Table of Key Dates -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">
                Baby's Monthiversary Calendar (First 12 Months)
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-750">
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Milestone Month</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Exact Date</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Status</th>
                            <th class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">Key Focus</th>
                        </tr>
                    </thead>
                    <tbody id="monthiversaryTable" class="divide-y divide-gray-100 dark:divide-gray-700">
                        <!-- Injected via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Informational Content / SEO Section -->
    <div class="mt-12 bg-white dark:bg-gray-800 rounded-2xl shadow-md border border-gray-100 dark:border-gray-700 p-6 sm:p-8 space-y-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">
                Understanding Your Baby's Age and Milestones
            </h2>
            <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                Babies change rapidly in their first weeks and months of life. While standard adult age is measured in years, pediatric guidelines, vaccination schedules, sleep regressions, and feeding intervals are calculated in precise <strong>days, weeks, and completed months</strong>.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-pink-50 dark:bg-gray-700/50 p-5 rounded-xl border border-pink-100 dark:border-gray-600">
                <h3 class="font-bold text-pink-700 dark:text-pink-300 text-base mb-2">Chronological Age vs. Adjusted Age</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">
                    <strong>Chronological age</strong> is the time elapsed since birth. <strong>Adjusted (or corrected) age</strong> is calculated based on the baby's original estimated due date. If a baby is born 6 weeks premature, at 14 weeks after birth their adjusted age is 8 weeks. Pediatricians track developmental milestones against adjusted age until approximately 2 years old.
                </p>
            </div>

            <div class="bg-purple-50 dark:bg-gray-700/50 p-5 rounded-xl border border-purple-100 dark:border-gray-600">
                <h3 class="font-bold text-purple-700 dark:text-purple-300 text-base mb-2">Why Tracking Weeks vs. Months Matters</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">
                    Because a calendar month is 30–31 days (about 4.3 weeks), a "4-week-old baby" is not yet 1 month old (1 month = ~30.4 days). Growth spurts and wonder weeks (mental leap periods) occur around specific week marks (e.g., 5 weeks, 8 weeks, 12 weeks, 19 weeks).
                </p>
            </div>
        </div>

        <!-- FAQ Section -->
        <div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">
                Frequently Asked Questions
            </h3>
            <div class="space-y-4">
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/40">
                    <h4 class="font-semibold text-gray-900 dark:text-white text-sm sm:text-base">When does a baby turn 1 month old?</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                        A baby turns 1 month old on the matching date of the next month (e.g., born January 15 &rarr; 1 month old on February 15). At that point, they are roughly 4 weeks and 3 days old.
                    </p>
                </div>
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/40">
                    <h4 class="font-semibold text-gray-900 dark:text-white text-sm sm:text-base">What are the major baby developmental leap periods?</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                        Common developmental leaps and sleep regressions occur around 5 weeks (sensations), 8 weeks (patterns), 12 weeks (smooth transitions), 19 weeks (events & 4-month sleep regression), 6 months (sitting/solid foods), 9 months (crawling/separation anxiety), and 12 months (first steps/words).
                    </p>
                </div>
                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-700/40">
                    <h4 class="font-semibold text-gray-900 dark:text-white text-sm sm:text-base">Until what age should I use adjusted age for premature infants?</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                        Most healthcare providers and organizations (including the American Academy of Pediatrics) recommend using adjusted age until the child reaches 24 to 36 months (2–3 years old), by which time most premature children have caught up with their peers.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const birthDateInput = document.getElementById('birthDate');
    const birthTimeInput = document.getElementById('birthTime');
    const targetDateInput = document.getElementById('targetDate');
    const isPrematureCheck = document.getElementById('isPremature');
    const dueDateContainer = document.getElementById('dueDateContainer');
    const dueDateInput = document.getElementById('dueDate');
    const calcBtn = document.getElementById('calcBtn');
    const resetBtn = document.getElementById('resetBtn');
    const results = document.getElementById('results');

    // Set default target date to today
    const now = new Date();
    const todayStr = now.toISOString().split('T')[0];
    targetDateInput.value = todayStr;

    // Set default birth date to 3 months ago for easy demo
    const defaultBirth = new Date();
    defaultBirth.setMonth(defaultBirth.getMonth() - 3);
    defaultBirth.setDate(defaultBirth.getDate() - 10);
    birthDateInput.value = defaultBirth.toISOString().split('T')[0];

    isPrematureCheck.addEventListener('change', function() {
        if (this.checked) {
            dueDateContainer.classList.remove('hidden');
        } else {
            dueDateContainer.classList.add('hidden');
        }
    });

    const milestoneStages = [
        {
            minDays: 0,
            maxDays: 30,
            stage: 'Newborn (0 - 1 Month)',
            description: 'Focusing on feeding, bonding, circadian rhythm formation, and reflexes.',
            milestones: [
                'Lifts head briefly during tummy time',
                'Focuses on faces 8 to 12 inches away',
                'Responds to loud sounds and familiar voices',
                'Strong rooting, sucking, and grasp reflexes'
            ]
        },
        {
            minDays: 31,
            maxDays: 91,
            stage: 'Infant (1 - 3 Months)',
            description: 'Emerging social awareness, head control, and intentional smiles.',
            milestones: [
                'First intentional social smile (around 6-8 weeks)',
                'Follows moving objects with eyes smoothly',
                'Holds head up 45-90 degrees while lying on stomach',
                'Opens and closes hands, brings hands to mouth',
                'Coos and makes soft gurgling vowel sounds'
            ]
        },
        {
            minDays: 92,
            maxDays: 182,
            stage: 'Infant (4 - 6 Months)',
            description: 'Rolling over, reaching, babbling, and preparing for solid foods.',
            milestones: [
                'Rolls from tummy to back (and eventually back to tummy)',
                'Reaches for toys with both hands and grasps them',
                'Babbles with consonant sounds (ba-ba, ma-ma)',
                'Sits with support and demonstrates good head stability',
                'Shows interest in family meal times'
            ]
        },
        {
            minDays: 183,
            maxDays: 273,
            stage: 'Older Infant (7 - 9 Months)',
            description: 'Independent sitting, crawling/scooting, and pincer grasp development.',
            milestones: [
                'Sits steadily without support',
                'Transfers objects from one hand to the other',
                'Begins crawling, scooting, or army crawling',
                'Develops crude pincer grasp (thumb and finger)',
                'Responds to own name and understands "no"'
            ]
        },
        {
            minDays: 274,
            maxDays: 365,
            stage: 'Late Infant (10 - 12 Months)',
            description: 'Pulling to stand, cruising, first words, and first birthday celebration.',
            milestones: [
                'Pulls up to stand on furniture and cruises along walls',
                'Drinks from an open or straw cup with assistance',
                'Waves "bye-bye" and plays peek-a-boo',
                'Says first meaningful words (mama, dada, ball)',
                'May stand independently or take first unassisted steps'
            ]
        },
        {
            minDays: 366,
            maxDays: 730,
            stage: 'Toddler (1 - 2 Years)',
            description: 'Walking, running, vocabulary explosion, and pretend play.',
            milestones: [
                'Walks well, climbs onto furniture, begins to run',
                'Builds towers of 4+ blocks and scribbles with crayons',
                'Uses 20-50+ words and begins 2-word phrases',
                'Follows 2-step instructions and points to body parts',
                'Imitates household activities and shows independence'
            ]
        },
        {
            minDays: 731,
            maxDays: 1825,
            stage: 'Preschooler (2 - 5 Years)',
            description: 'Sentences, jumping, social play, potty training, and imagination.',
            milestones: [
                'Speaks in full sentences and asks "why?" frequently',
                'Pedals a tricycle, hops on one foot, catches large balls',
                'Dresses and undresses with minimal help',
                'Engages in interactive play with peers and shares toys'
            ]
        }
    ];

    const monthFocuses = [
        "First smiles, tummy time, black & white high-contrast toys",
        "Social smiling, neck strength, tracking objects with eyes",
        "Reaching for objects, laughing, vocal play / cooing",
        "Rolling tummy to back, grasping toys, sleep regression awareness",
        "Rolling back to tummy, babbling consonants, teething begins",
        "Sitting with assistance, introducing solid foods / purees",
        "Sitting without support, transferring items between hands",
        "Pincer grasp development, peek-a-boo, responding to name",
        "Crawling / scooting, standing with help, separation anxiety",
        "Cruising along furniture, waving goodbye, pointing",
        "Standing unassisted, drinking from sippy cup, imitation",
        "First steps, first words, 1st Birthday milestone!"
    ];

    function calculateAge() {
        const bDateVal = birthDateInput.value;
        const bTimeVal = birthTimeInput.value || "00:00";
        const tDateVal = targetDateInput.value;

        if (!bDateVal) {
            alert('Please select the baby\'s date of birth.');
            return;
        }

        const birthDateTime = new Date(`${bDateVal}T${bTimeVal}:00`);
        let targetDateTime = tDateVal ? new Date(`${tDateVal}T23:59:59`) : new Date();

        if (birthDateTime > targetDateTime) {
            alert('Birth date cannot be after the calculation date.');
            return;
        }

        // Chronological breakdown
        const birthDateObj = new Date(bDateVal + 'T00:00:00');
        const targetDateObj = new Date(tDateVal + 'T00:00:00');

        let years = targetDateObj.getFullYear() - birthDateObj.getFullYear();
        let months = targetDateObj.getMonth() - birthDateObj.getMonth();
        let days = targetDateObj.getDate() - birthDateObj.getDate();

        if (days < 0) {
            months--;
            const prevMonthDate = new Date(targetDateObj.getFullYear(), targetDateObj.getMonth(), 0);
            days += prevMonthDate.getDate();
        }
        if (months < 0) {
            years--;
            months += 12;
        }

        // Total ms diff
        const diffMs = targetDateTime - birthDateTime;
        const totalDaysNum = Math.floor(diffMs / (1000 * 60 * 60 * 24));
        const totalWeeksNum = Math.floor(totalDaysNum / 7);
        const remainingDaysAfterWeeks = totalDaysNum % 7;
        const totalMonthsExact = (years * 12 + months + (days / 30.4375)).toFixed(1);
        const totalHoursNum = Math.floor(diffMs / (1000 * 60 * 60));

        // Format Main Summary
        let summaryText = "";
        if (years > 0) {
            summaryText = `${years} ${years === 1 ? 'Year' : 'Years'}, ${months} ${months === 1 ? 'Month' : 'Months'}, ${days} ${days === 1 ? 'Day' : 'Days'}`;
        } else if (months > 0) {
            summaryText = `${months} ${months === 1 ? 'Month' : 'Months'}, ${days} ${days === 1 ? 'Day' : 'Days'}`;
        } else {
            summaryText = `${days} ${days === 1 ? 'Day' : 'Days'}`;
        }

        document.getElementById('exactAgeSummary').textContent = summaryText;
        document.getElementById('subSummary').textContent = `Equivalent to ${totalWeeksNum} weeks and ${remainingDaysAfterWeeks} days (${totalDaysNum.toLocaleString()} total days)`;

        // Total metrics
        document.getElementById('totalMonths').textContent = totalMonthsExact;
        document.getElementById('totalWeeks').textContent = totalWeeksNum.toLocaleString();
        document.getElementById('totalDays').textContent = totalDaysNum.toLocaleString();
        document.getElementById('totalHours').textContent = totalHoursNum.toLocaleString();

        // Premature / Adjusted Age
        const adjustedBox = document.getElementById('adjustedAgeBox');
        if (isPrematureCheck.checked && dueDateInput.value) {
            const dueDateObj = new Date(dueDateInput.value + 'T00:00:00');
            if (targetDateObj >= dueDateObj) {
                let adjYears = targetDateObj.getFullYear() - dueDateObj.getFullYear();
                let adjMonths = targetDateObj.getMonth() - dueDateObj.getMonth();
                let adjDays = targetDateObj.getDate() - dueDateObj.getDate();

                if (adjDays < 0) {
                    adjMonths--;
                    const prevMonth = new Date(targetDateObj.getFullYear(), targetDateObj.getMonth(), 0);
                    adjDays += prevMonth.getDate();
                }
                if (adjMonths < 0) {
                    adjYears--;
                    adjMonths += 12;
                }

                let adjWeeks = Math.floor((targetDateObj - dueDateObj) / (1000 * 60 * 60 * 24 * 7));
                let adjSummary = "";
                if (adjYears > 0) {
                    adjSummary = `${adjYears}y ${adjMonths}m ${adjDays}d (approx. ${adjWeeks} weeks)`;
                } else {
                    adjSummary = `${adjMonths} months, ${adjDays} days (approx. ${adjWeeks} weeks)`;
                }
                document.getElementById('adjustedAgeText').textContent = adjSummary;
                adjustedBox.classList.remove('hidden');
            } else {
                const daysUntilDue = Math.ceil((dueDateObj - targetDateObj) / (1000 * 60 * 60 * 24));
                document.getElementById('adjustedAgeText').textContent = `Target date is before original due date (Due in ${daysUntilDue} days)`;
                adjustedBox.classList.remove('hidden');
            }
        } else {
            adjustedBox.classList.add('hidden');
        }

        // Countdown Cards
        const countdownGrid = document.getElementById('countdownGrid');
        countdownGrid.innerHTML = '';

        // Next Half-Birthday or Full Birthday
        let nextBirthday = new Date(birthDateObj);
        nextBirthday.setFullYear(targetDateObj.getFullYear());
        if (nextBirthday <= targetDateObj) {
            nextBirthday.setFullYear(targetDateObj.getFullYear() + 1);
        }
        const bdayDiffDays = Math.ceil((nextBirthday - targetDateObj) / (1000 * 60 * 60 * 24));
        const turningAge = nextBirthday.getFullYear() - birthDateObj.getFullYear();

        // Next Monthiversary
        let nextMonthiversary = new Date(birthDateObj);
        let curMonthDiff = (targetDateObj.getFullYear() - birthDateObj.getFullYear()) * 12 + (targetDateObj.getMonth() - birthDateObj.getMonth());
        if (targetDateObj.getDate() >= birthDateObj.getDate()) {
            curMonthDiff++;
        }
        nextMonthiversary.setMonth(birthDateObj.getMonth() + curMonthDiff);
        const monthivDiffDays = Math.ceil((nextMonthiversary - targetDateObj) / (1000 * 60 * 60 * 24));

        // 100 Days Celebration (Common in many cultures)
        let hundredDays = new Date(birthDateObj);
        hundredDays.setDate(hundredDays.getDate() + 100);
        let hundredDiffDays = Math.ceil((hundredDays - targetDateObj) / (1000 * 60 * 60 * 24));

        const countdowns = [
            {
                title: `Next Birthday (${turningAge} yr)`,
                date: nextBirthday.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }),
                days: bdayDiffDays === 0 ? 'Today!' : `${bdayDiffDays} days away`,
                color: 'text-pink-600 dark:text-pink-400'
            },
            {
                title: `Next Monthiversary (${curMonthDiff} mo)`,
                date: nextMonthiversary.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }),
                days: monthivDiffDays === 0 ? 'Today!' : `${monthivDiffDays} days away`,
                color: 'text-purple-600 dark:text-purple-400'
            },
            {
                title: '100-Day Milestone',
                date: hundredDays.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }),
                days: hundredDiffDays < 0 ? 'Completed' : (hundredDiffDays === 0 ? 'Today!' : `${hundredDiffDays} days away`),
                color: 'text-indigo-600 dark:text-indigo-400'
            }
        ];

        countdowns.forEach(item => {
            const card = document.createElement('div');
            card.className = 'bg-gray-50 dark:bg-gray-700/50 p-4 rounded-xl border border-gray-200 dark:border-gray-600 text-center';
            card.innerHTML = `
                <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">${item.title}</div>
                <div class="text-lg font-bold text-gray-800 dark:text-white mt-1">${item.date}</div>
                <div class="text-sm font-semibold ${item.color} mt-1">${item.days}</div>
            `;
            countdownGrid.appendChild(card);
        });

        // Milestones
        const effectiveDays = (isPrematureCheck.checked && dueDateInput.value)
            ? Math.max(0, Math.floor((targetDateObj - new Date(dueDateInput.value + 'T00:00:00')) / (1000 * 60 * 60 * 24)))
            : totalDaysNum;

        let activeStage = milestoneStages.find(s => effectiveDays >= s.minDays && effectiveDays <= s.maxDays) || milestoneStages[milestoneStages.length - 1];
        
        document.getElementById('stageDescription').textContent = `${activeStage.stage}: ${activeStage.description}`;
        
        const milestonesContent = document.getElementById('milestonesContent');
        milestonesContent.innerHTML = '';
        
        const grid = document.createElement('div');
        grid.className = 'grid grid-cols-1 sm:grid-cols-2 gap-3';
        activeStage.milestones.forEach(m => {
            const item = document.createElement('div');
            item.className = 'flex items-start space-x-3 p-3 rounded-lg bg-pink-50/50 dark:bg-gray-700/50 border border-pink-100 dark:border-gray-600';
            item.innerHTML = `
                <svg class="w-5 h-5 text-pink-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span class="text-sm text-gray-700 dark:text-gray-200">${m}</span>
            `;
            grid.appendChild(item);
        });
        milestonesContent.appendChild(grid);

        // Monthiversary Table
        const monthTable = document.getElementById('monthiversaryTable');
        monthTable.innerHTML = '';
        for (let i = 1; i <= 12; i++) {
            let mDate = new Date(birthDateObj);
            mDate.setMonth(birthDateObj.getMonth() + i);
            
            let isPast = targetDateObj >= mDate;
            let statusBadge = isPast 
                ? '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300">Achieved</span>'
                : '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">Upcoming</span>';

            const row = document.createElement('tr');
            row.className = isPast ? 'opacity-80' : 'font-medium';
            row.innerHTML = `
                <td class="py-3 px-4 font-semibold text-gray-900 dark:text-white">${i} ${i === 1 ? 'Month' : 'Months'}</td>
                <td class="py-3 px-4 text-gray-600 dark:text-gray-300">${mDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}</td>
                <td class="py-3 px-4">${statusBadge}</td>
                <td class="py-3 px-4 text-xs text-gray-500 dark:text-gray-400">${monthFocuses[i - 1]}</td>
            `;
            monthTable.appendChild(row);
        }

        results.classList.remove('hidden');
        results.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    calcBtn.addEventListener('click', calculateAge);

    resetBtn.addEventListener('click', function () {
        birthDateInput.value = '';
        birthTimeInput.value = '12:00';
        targetDateInput.value = todayStr;
        isPrematureCheck.checked = false;
        dueDateContainer.classList.add('hidden');
        dueDateInput.value = '';
        results.classList.add('hidden');
    });

    // Run initial calculation
    calculateAge();
});
</script>
@endsection