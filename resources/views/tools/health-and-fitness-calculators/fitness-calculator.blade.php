@extends('layouts.app', ['title' => ($tool['label'] ?? 'Fitness Calculator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <div class="fitness-calculator-container">
        <!-- Header Section -->
        <div class="fitness-calculator-header">
            <div class="header-icon">🏃</div>
            <h1 class="header-title">{{ $tool['label'] ?? 'Fitness Calculator' }}</h1>
            <p class="header-subtitle">Estimate your one-rep max (1RM) based on weight and reps</p>
        </div>

        <!-- Main Card -->
        <div class="fitness-calculator-card">
            <!-- Input Section -->
            <div class="input-section">
                <form id="fitForm" class="fitness-form" autocomplete="off">
                    <div class="form-group">
                        <label for="fitWeight" class="form-label">
                            <span class="label-icon">⚖️</span>
                            Weight Lifted
                        </label>
                        <input id="fitWeight" class="form-input" type="number" inputmode="decimal" min="0" step="0.1" placeholder="Weight amount" required aria-label="Weight lifted">
                    </div>

                    <div class="form-group">
                        <label for="fitReps" class="form-label">
                            <span class="label-icon">🔢</span>
                            Reps (1–12)
                        </label>
                        <input id="fitReps" class="form-input" type="number" inputmode="numeric" min="1" step="1" placeholder="Number of reps" required aria-label="Number of reps">
                    </div>

                    <button class="submit-btn" type="submit">
                        <span class="btn-text">Calculate 1RM</span>
                        <span class="btn-icon">→</span>
                    </button>
                </form>
            </div>

            <!-- Error Section -->
            <div id="fitError" class="error-container"></div>

            <!-- Results Section -->
            <div id="fitOut" class="results-section" style="display: none;">
                <h2 class="results-title">Estimated 1RM</h2>
                <div class="results-grid">
                    <div class="result-card result-value-card">
                        <div class="result-value" id="fitOneRm">—</div>
                        <div class="result-label">One-Rep Max</div>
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

        .fitness-calculator-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
        }

        /* Header */
        .fitness-calculator-header {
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
        .fitness-calculator-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            padding: 40px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .fitness-calculator-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.12);
        }

        /* Form */
        .fitness-form {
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

        .result-value-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .result-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .result-value {
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 8px;
        }

        .result-label {
            font-size: 0.9rem;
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
            .fitness-calculator-container {
                padding: 15px;
                margin: 20px auto;
            }

            .fitness-calculator-card {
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
        const form = document.getElementById("fitForm");
        const err = document.getElementById("fitError");
        const out = document.getElementById("fitOut");

        form.addEventListener("submit", (e) => {
            e.preventDefault();
            setError(err, "");
            hide(out);

            const weight = toNumber(document.getElementById("fitWeight").value);
            const reps = toNumber(document.getElementById("fitReps").value);

            if (!(weight > 0) || !(reps > 0) || reps > 12) {
                setError(err, "Please enter a valid weight and reps (1–12).");
                return;
            }

            const oneRm = weight * (1 + reps / 30);
            document.getElementById("fitOneRm").textContent = nf.format(oneRm);
            show(out);
        });
    </script>
@endsection
