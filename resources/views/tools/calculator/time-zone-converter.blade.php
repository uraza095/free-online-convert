@extends('layouts.app', ['title' => ($tool['label'] ?? 'Time Zone Converter') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <div class="time-zone-container">
        <!-- Header Section -->
        <div class="time-zone-header">
            <div class="header-icon">🌍</div>
            <h1 class="header-title">{{ $tool['label'] ?? 'Time Zone Converter' }}</h1>
            <p class="header-subtitle">Convert a date/time between UTC (or your local time) and a time zone</p>
        </div>

        <!-- Main Card -->
        <div class="time-zone-card">
            <!-- Input Section -->
            <div class="input-section">
                <form id="tzForm" class="time-zone-form" autocomplete="off">
                    <div class="form-group">
                        <label for="tzWhen" class="form-label">
                            <span class="label-icon">📅</span>
                            Date & Time
                        </label>
                        <input id="tzWhen" class="form-input" type="datetime-local" required aria-label="Date and time">
                    </div>

                    <div class="form-group">
                        <label for="tzFromMode" class="form-label">
                            <span class="label-icon">📍</span>
                            Input Time Is
                        </label>
                        <select id="tzFromMode" class="form-input" required aria-label="Input time basis">
                            <option value="local" selected>Local Time</option>
                            <option value="utc">UTC</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tzToZone" class="form-label">
                            <span class="label-icon">🌐</span>
                            Target Time Zone
                        </label>
                        <select id="tzToZone" class="form-input" required aria-label="Target time zone">
                            <option value="UTC" selected>UTC</option>
                            <option value="America/New_York">America/New_York</option>
                            <option value="Europe/London">Europe/London</option>
                            <option value="Asia/Dubai">Asia/Dubai</option>
                            <option value="Asia/Karachi">Asia/Karachi</option>
                            <option value="Asia/Kolkata">Asia/Kolkata</option>
                            <option value="Asia/Tokyo">Asia/Tokyo</option>
                            <option value="Australia/Sydney">Australia/Sydney</option>
                        </select>
                    </div>

                    <button class="submit-btn" type="submit">
                        <span class="btn-text">Convert Time</span>
                        <span class="btn-icon">→</span>
                    </button>
                </form>
            </div>

            <!-- Error Section -->
            <div id="tzError" class="error-container"></div>

            <!-- Results Section -->
            <div id="tzOut" class="results-section" style="display: none;">
                <h2 class="results-title">Converted Times</h2>
                <div class="results-grid">
                    <div class="result-card result-target-card">
                        <div class="result-value" id="tzResult">—</div>
                        <div class="result-label">Target Zone</div>
                    </div>
                    <div class="result-card result-utc-card">
                        <div class="result-value" id="tzUtc">—</div>
                        <div class="result-label">UTC</div>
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

        .time-zone-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
        }

        /* Header */
        .time-zone-header {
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
        .time-zone-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            padding: 40px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .time-zone-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.12);
        }

        /* Form */
        .time-zone-form {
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

        .result-target-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .result-utc-card {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }

        .result-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .result-value {
            font-size: 1.2rem;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 8px;
            word-break: break-word;
        }

        .result-label {
            font-size: 0.85rem;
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
            .time-zone-container {
                padding: 15px;
                margin: 20px auto;
            }

            .time-zone-card {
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
        }
    </style>

    <script>
        function formatZoned(date, timeZone) {
            const formatter = new Intl.DateTimeFormat(undefined, {
                timeZone,
                year: "numeric",
                month: "2-digit",
                day: "2-digit",
                hour: "2-digit",
                minute: "2-digit",
                second: "2-digit",
            });

            return formatter.format(date);
        }

        const form = document.getElementById("tzForm");
        const err = document.getElementById("tzError");
        const out = document.getElementById("tzOut");

        form.addEventListener("submit", (e) => {
            e.preventDefault();
            setError(err, "");
            hide(out);

            const when = document.getElementById("tzWhen").value;
            const fromMode = document.getElementById("tzFromMode").value;
            const toZone = document.getElementById("tzToZone").value;

            if (!when) {
                setError(err, "Please select a date and time.");
                return;
            }

            let d = null;
            if (fromMode === "utc") {
                d = new Date(when + ":00Z");
            } else {
                d = new Date(when);
            }

            if (!Number.isFinite(d.getTime())) {
                setError(err, "Please enter a valid date and time.");
                return;
            }

            document.getElementById("tzResult").textContent = formatZoned(d, toZone) + " (" + toZone + ")";
            document.getElementById("tzUtc").textContent = formatZoned(d, "UTC") + " (UTC)";
            show(out);
        });
    </script>
@endsection
