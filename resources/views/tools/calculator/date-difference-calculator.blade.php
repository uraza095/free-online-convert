@extends('layouts.app', ['title' => ($tool['label'] ?? 'Date Difference Calculator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <div class="date-difference-container">
        <!-- Header Section -->
        <div class="date-difference-header">
            <div class="header-icon">📅</div>
            <h1 class="header-title">{{ $tool['label'] ?? 'Date Difference Calculator' }}</h1>
            <p class="header-subtitle">Find the exact difference between two dates</p>
        </div>

        <!-- Main Card -->
        <div class="date-difference-card">
            <!-- Input Section -->
            <div class="input-section">
                <form id="ddForm" class="date-difference-form" autocomplete="off">
                    <div class="form-group">
                        <label for="ddStart" class="form-label">
                            <span class="label-icon">📅</span>
                            Start Date
                        </label>
                        <input id="ddStart" class="form-input" type="date" required aria-label="Start date">
                    </div>

                    <div class="form-group">
                        <label for="ddEnd" class="form-label">
                            <span class="label-icon">📅</span>
                            End Date
                        </label>
                        <input id="ddEnd" class="form-input" type="date" required aria-label="End date">
                    </div>

                    <div class="checkbox-group">
                        <label class="checkbox-label">
                            <input id="ddIncludeEnd" type="checkbox" aria-label="Include end date">
                            <span>Include end date</span>
                        </label>
                    </div>

                    <button class="submit-btn" type="submit">
                        <span class="btn-text">Calculate Difference</span>
                        <span class="btn-icon">→</span>
                    </button>
                </form>
            </div>

            <!-- Error Section -->
            <div id="ddError" class="error-container"></div>

            <!-- Results Section -->
            <div id="ddOut" class="results-section" style="display: none;">
                <h2 class="results-title">Date Difference</h2>
                <div class="results-grid">
                    <div class="result-card result-days-card">
                        <div class="result-value" id="ddDays">—</div>
                        <div class="result-label">Total Days</div>
                    </div>
                    <div class="result-card result-weeks-card">
                        <div class="result-value" id="ddWeeks">—</div>
                        <div class="result-label">Total Weeks</div>
                    </div>
                    <div class="result-card result-breakdown-card">
                        <div class="result-value" id="ddBreakdown">—</div>
                        <div class="result-label">Calendar</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .date-difference-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
        }

        /* Header */
        .date-difference-header {
            text-align: center;
            margin-bottom: 40px;
            animation: slideDown 0.6s ease-out;
        }

        .header-icon {
            font-size: 3.5rem;
            margin-bottom: 15px;
            animation: float 3s ease-in-out infinite;
        }

        .header-title {
            font-size: 2.5rem;
            color: #1a1a2e;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-subtitle {
            font-size: 1rem;
            color: #666;
            font-weight: 400;
        }

        /* Card */
        .date-difference-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            padding: 40px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .date-difference-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.12);
        }

        /* Form */
        .date-difference-form {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-label {
            font-size: 0.95rem;
            font-weight: 600;
            color: #1a1a2e;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .label-icon {
            font-size: 1.2rem;
        }

        .form-input {
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
            background-color: #f9f9f9;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .checkbox-group {
            display: flex;
            align-items: center;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            color: #1a1a2e;
            cursor: pointer;
        }

        .checkbox-label input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #667eea;
        }

        /* Button */
        .submit-btn {
            padding: 14px 28px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .btn-icon {
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }

        .submit-btn:hover .btn-icon {
            transform: translateX(4px);
        }

        /* Error */
        .error-container {
            display: none;
            padding: 14px 16px;
            background-color: #fee;
            border-left: 4px solid #e74c3c;
            border-radius: 8px;
            color: #c0392b;
            font-size: 0.95rem;
            margin-bottom: 20px;
            animation: slideDown 0.3s ease-out;
        }

        .error-container.show {
            display: block;
        }

        /* Results */
        .results-section {
            animation: fadeIn 0.5s ease-out;
            margin-top: 30px;
        }

        .results-title {
            text-align: center;
            font-size: 1.5rem;
            color: #1a1a2e;
            margin-bottom: 25px;
            font-weight: 700;
        }

        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .result-card {
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #f5f7fa 0%, #f0f4f8 100%);
        }

        .result-days-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .result-weeks-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        .result-breakdown-card {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }

        .result-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .result-value {
            font-size: 1.8rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 8px;
        }

        .result-label {
            font-size: 0.8rem;
            font-weight: 600;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Animations */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        /* Responsive */
        @media (max-width: 600px) {
            .date-difference-container {
                padding: 15px;
                margin: 20px auto;
            }

            .date-difference-card {
                padding: 25px;
            }

            .header-title {
                font-size: 2rem;
            }

            .results-grid {
                grid-template-columns: 1fr;
            }

            .submit-btn {
                padding: 12px 24px;
            }

            .result-value {
                font-size: 1.5rem;
            }
        }
    </style>

    <script>
        function daysInMonth(year, monthIndex) {
            return new Date(year, monthIndex + 1, 0).getDate();
        }

        function addMonths(date, months) {
            const d = date.getDate();
            const out = new Date(date);
            out.setDate(1);
            out.setMonth(out.getMonth() + months);
            out.setDate(Math.min(d, daysInMonth(out.getFullYear(), out.getMonth())));
            return out;
        }

        function addYears(date, years) {
            return addMonths(date, years * 12);
        }

        function parseDateInput(value) {
            if (!value) return null;
            const d = new Date(value + "T00:00:00");
            return Number.isFinite(d.getTime()) ? d : null;
        }

        function diffYmd(startDate, endDate) {
            let start = new Date(startDate);
            let end = new Date(endDate);
            if (end.getTime() < start.getTime()) {
                const tmp = start;
                start = end;
                end = tmp;
            }

            let years = end.getFullYear() - start.getFullYear();
            let cursor = addYears(start, years);
            if (cursor.getTime() > end.getTime()) {
                years -= 1;
                cursor = addYears(start, years);
            }

            let months = end.getMonth() - cursor.getMonth();
            if (months < 0) months += 12;
            let cursor2 = addMonths(cursor, months);
            if (cursor2.getTime() > end.getTime()) {
                months -= 1;
                cursor2 = addMonths(cursor, months);
            }

            const msPerDay = 24 * 60 * 60 * 1000;
            const days = Math.floor((end.getTime() - cursor2.getTime()) / msPerDay);

            return { years, months, days };
        }

        const form = document.getElementById("ddForm");
        const err = document.getElementById("ddError");
        const out = document.getElementById("ddOut");

        form.addEventListener("submit", (e) => {
            e.preventDefault();
            setError(err, "");
            hide(out);

            const start = parseDateInput(document.getElementById("ddStart").value);
            const end = parseDateInput(document.getElementById("ddEnd").value);
            const includeEnd = document.getElementById("ddIncludeEnd").checked;

            if (!start || !end) {
                setError(err, "Please enter valid dates.");
                return;
            }

            let a = start;
            let b = end;
            if (b.getTime() < a.getTime()) {
                const tmp = a;
                a = b;
                b = tmp;
            }

            const msPerDay = 24 * 60 * 60 * 1000;
            let totalDays = Math.floor((b.getTime() - a.getTime()) / msPerDay);
            if (includeEnd) totalDays += 1;

            const breakdown = diffYmd(a, b);
            const breakdownText = String(breakdown.years) + "y " + String(breakdown.months) + "m " + String(breakdown.days) + "d";

            document.getElementById("ddDays").textContent = String(totalDays);
            document.getElementById("ddWeeks").textContent = nf.format(totalDays / 7);
            document.getElementById("ddBreakdown").textContent = breakdownText;
            show(out);
        });
    </script>
@endsection
