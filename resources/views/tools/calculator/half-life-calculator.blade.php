@extends('layouts.app', [
    'title' => 'Half-Life Calculator - Formula, Decay Table & Solvers',
    'meta_description' => 'Calculate half-life, remaining amount, initial quantity, or decay time using the formula N = N₀ × (1/2)^(t/T). Includes decay tables and worked examples.',
    'platforms' => $platforms
])

@section('content')
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@graph' => [
    [
      '@type' => 'SoftwareApplication',
      '@id' => 'https://free-online-convert.com/half-life-calculator#software',
      'name' => 'Half-Life Calculator',
      'url' => 'https://free-online-convert.com/half-life-calculator',
      'applicationCategory' => 'ScienceApplication',
      'operatingSystem' => 'All',
      'offers' => [
        '@type' => 'Offer',
        'price' => '0',
        'priceCurrency' => 'USD',
      ],
      'description' => 'Calculate half-life period, remaining substance quantity, initial quantity, and elapsed decay time using exponential decay formulas with isotope tables and step-by-step solutions.',
    ],
    [
      '@type' => 'BreadcrumbList',
      '@id' => 'https://free-online-convert.com/half-life-calculator#breadcrumb',
      'itemListElement' => [
        [
          '@type' => 'ListItem',
          'position' => 1,
          'name' => 'Home',
          'item' => 'https://free-online-convert.com',
        ],
        [
          '@type' => 'ListItem',
          'position' => 2,
          'name' => 'Calculators',
          'item' => 'https://free-online-convert.com/calculator',
        ],
        [
          '@type' => 'ListItem',
          'position' => 3,
          'name' => 'Half-Life Calculator',
          'item' => 'https://free-online-convert.com/half-life-calculator',
        ],
      ],
    ],
    [
      '@type' => 'FAQPage',
      '@id' => 'https://free-online-convert.com/half-life-calculator#faq',
      'mainEntity' => [
        [
          '@type' => 'Question',
          'name' => 'What is the half-life formula and what do the variables mean?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'The universal half-life decay formula is N(t) = N0 × (1/2)^(t/T) or N(t) = N0 × e^(-λt). N(t) is the remaining quantity, N0 is the starting initial quantity, t is the total elapsed decay time, T (or t1/2) is the half-life duration, and λ (lambda) is the decay constant equal to ln(2)/T.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'How do you calculate how much of a substance is left after a certain time?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'First, determine the number of half-lives elapsed by dividing elapsed time (t) by half-life (T): n = t / T. Then multiply the initial quantity (N0) by 0.5 raised to the power of n: N = N0 × (0.5)^n.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'How many half-lives does it take for a substance or drug to reach zero?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Exponential decay asymptotically approaches zero but mathematically never reaches absolute zero. However, in practical physics and medicine, after 7 half-lives less than 1% remains (0.78%), and after 10 half-lives less than 0.1% remains (0.098%), at which point a substance is considered completely eliminated.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'What is the difference between half-life (t1/2), decay constant (λ), and mean lifetime (τ)?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Half-life (t1/2) is the time required for 50% of atoms to decay. Decay constant (λ) is the fractional decay probability per unit time (λ = ln(2) / t1/2 ≈ 0.69315 / t1/2). Mean lifetime (τ) is the average lifespan of an unstable atom before decaying (τ = 1 / λ = t1/2 / ln(2)).',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'Why is Carbon-14 dating only effective up to ~50,000 years?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Carbon-14 has a half-life of 5,730 years. After ~50,000 years (roughly 9 to 10 half-lives), the remaining Carbon-14 activity drops below 0.1% of its original level, making remaining beta radiation indistinguishable from background laboratory noise.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'Can external heat, pressure, or chemical bonding alter an element\'s half-life?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'No. Nuclear radioactive decay is governed by the strong and weak nuclear forces inside atomic nuclei. Ordinary physical and chemical changes—such as boiling, freezing, extreme mechanical pressure, or chemical reactions—have no measurable effect on nuclear half-life.',
          ],
        ],
      ],
    ],
  ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>

<style>
    .hlCalcWrap {
        max-width: 1060px;
        margin: 0 auto 40px auto;
        font-family: inherit;
    }
    .hlCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hlCalcBadges {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .hlCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        font-weight: 700;
        font-size: 12px;
        padding: 4px 12px;
        border-radius: 99px;
    }
    .hlCalcBadgeDate {
        background: #ede9fe;
        color: #6b21a8;
        border-color: #ddd6fe;
    }
    .hlCalcBadgePhysics {
        background: #eff6ff;
        color: #1e40af;
        border-color: #bfdbfe;
    }
    .hlCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 12px;
        color: #0f172a;
        line-height: 1.25;
    }
    .hlCalcSub {
        font-size: 15.5px;
        color: #475569;
        max-width: 780px;
        margin: 0 auto;
        line-height: 1.6;
    }

    /* Calculator Card */
    .hlCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 32px;
    }

    /* Mode Tabs */
    .hlTabs {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 14px;
        margin-bottom: 22px;
    }
    @media (max-width: 768px) {
        .hlTabs { grid-template-columns: repeat(2, 1fr); }
    }
    .hlTabBtn {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        font-size: 13px;
        font-weight: 800;
        color: #475569;
        padding: 10px 14px;
        border-radius: 10px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.15s;
    }
    .hlTabBtn:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .hlTabBtn.active {
        background: #065f46;
        color: #ffffff;
        border-color: #047857;
        box-shadow: 0 4px 10px rgba(6, 95, 70, 0.2);
    }

    /* Preset Isotope Select */
    .hlPresetRow {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .hlPresetSelect {
        flex: 1;
        min-width: 260px;
        padding: 8px 12px;
        border: 1px solid #86efac;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        background: #ffffff;
        color: #065f46;
        outline: none;
        cursor: pointer;
    }
    .hlPresetSelect:focus {
        border-color: #059669;
    }

    /* Form Grid */
    .hlFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 24px;
    }
    .hlField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .hlField label {
        font-size: 13px;
        font-weight: 800;
        color: #1e293b;
    }
    .hlInputGroup {
        display: flex;
        gap: 6px;
    }
    .hlInput {
        flex: 1;
        padding: 10px 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
        outline: none;
        box-sizing: border-box;
    }
    .hlInput:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    .hlSelect {
        padding: 10px 12px;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        background: #ffffff;
        color: #334155;
        cursor: pointer;
        outline: none;
    }
    .hlSelect:focus {
        border-color: #059669;
    }

    /* Hero Result Card */
    .hlHeroCard {
        background: linear-gradient(135deg, #064e3b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 22px;
        box-shadow: 0 8px 24px rgba(6, 78, 59, 0.15);
    }
    .hlHeroVal {
        font-size: 38px;
        font-weight: 900;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin: 6px 0 8px;
        color: #34d399;
        word-break: break-all;
    }

    /* Metrics Grid */
    .hlStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 12px;
        margin-bottom: 22px;
    }
    .hlStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .hlStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }
    .hlStatVal {
        font-size: 18px;
        font-weight: 900;
        color: #0f172a;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    }

    /* Step Breakdown Box */
    .hlStepsBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .hlStepItem {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.75;
        margin-bottom: 8px;
    }

    /* Content Sections with H2s */
    .hlContentSection {
        margin-top: 36px;
        padding-top: 30px;
        border-top: 1px solid #e2e8f0;
    }
    .hlH2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 12px 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .hlPara {
        font-size: 15px;
        color: #475569;
        line-height: 1.7;
        margin-bottom: 14px;
    }

    /* Formula Banner */
    .hlFormulaCard {
        background: #f0fdf4;
        border: 1.5px solid #86efac;
        border-radius: 14px;
        padding: 22px 26px;
        margin: 20px 0;
        text-align: center;
    }
    .hlFormulaMain {
        font-size: 26px;
        font-weight: 900;
        color: #065f46;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        margin: 8px 0;
    }
    .hlFormulaDerivations {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-top: 16px;
        text-align: left;
    }
    @media (max-width: 680px) {
        .hlFormulaDerivations { grid-template-columns: 1fr; }
    }
    .hlDerivBox {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 12px 16px;
    }

    /* Worked Examples Cards */
    .hlExamplesGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin: 20px 0;
    }
    @media (max-width: 768px) {
        .hlExamplesGrid { grid-template-columns: 1fr; }
    }
    .hlExampleCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
    }
    .hlExampleBadge {
        display: inline-block;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 3px 8px;
        border-radius: 6px;
        background: #ecfdf5;
        color: #065f46;
        margin-bottom: 8px;
    }
    .hlExampleTitle {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 8px 0;
    }

    /* Tables */
    .hlTableWrap {
        overflow-x: auto;
        margin: 18px 0;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }
    .hlTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .hlTable th {
        background: #f8fafc;
        color: #0f172a;
        font-weight: 800;
        padding: 12px 16px;
        border-bottom: 1px solid #e2e8f0;
    }
    .hlTable td {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
    }
    .hlTable tr:last-child td {
        border-bottom: none;
    }

    /* FAQ Section */
    .hlSectionH2 {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 36px 0 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .hlAccordion {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 30px;
    }
    .hlAccordionItem {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        transition: border-color 0.15s;
    }
    .hlAccordionItem.open {
        border-color: #059669;
    }
    .hlAccordionHeader {
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        font-weight: 700;
        font-size: 15px;
        color: #0f172a;
        background: #ffffff;
        user-select: none;
    }
    .hlAccordionHeader:hover {
        background: #f8fafc;
    }
    .hlAccordionBody {
        padding: 0 20px 16px;
        font-size: 14px;
        color: #475569;
        line-height: 1.65;
        display: none;
    }
    .hlAccordionItem.open .hlAccordionBody {
        display: block;
    }

    /* Related Tools Box */
    .hlRelatedBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 30px;
    }
</style>

<div class="hlCalcWrap">
    <div class="hlCalcHeader">
        <div class="hlCalcBadges">
            <span class="hlCalcBadge"><i class="fas fa-atom"></i> Physics &amp; Chemistry Calculator</span>
            <span class="hlCalcBadge hlCalcBadgeDate"><i class="fas fa-clock"></i> Updated September 2026</span>
            <span class="hlCalcBadge hlCalcBadgePhysics"><i class="fas fa-calculator"></i> Step-by-Step Solutions</span>
        </div>
        <h1 class="hlCalcTitle">Half-Life Calculator (Solve for Remaining Amount, Time &amp; Half-Life)</h1>
        <p class="hlCalcSub">
            Calculate radioactive exponential decay, remaining quantity ($N$), starting quantity ($N_0$), half-life period ($T$), or elapsed time ($t$) with isotope presets, decay tables, and full mathematical derivation steps.
        </p>
    </div>

    <div class="hlCalcCard">
        <!-- Quick Preset Isotope Selector -->
        <div class="hlPresetRow">
            <span style="font-size: 13px; font-weight: 800; color: #065f46;"><i class="fas fa-radiation"></i> Common Radioactive Isotopes:</span>
            <select id="presetIsotope" class="hlPresetSelect">
                <option value="">-- Load Isotope Preset --</option>
                <option value="5730,years">Carbon-14 (14C) - 5,730 Years (Radiocarbon Dating)</option>
                <option value="30.17,years">Cesium-137 (137Cs) - 30.17 Years (Industrial Radiography)</option>
                <option value="28.8,years">Strontium-90 (90Sr) - 28.8 Years (Fission Product)</option>
                <option value="12.32,years">Tritium (3H) - 12.32 Years (Self-Powered Lighting / Fusion)</option>
                <option value="8.02,days">Iodine-131 (131I) - 8.02 Days (Thyroid Radiotherapy)</option>
                <option value="6.01,hours">Technetium-99m (99mTc) - 6.01 Hours (Medical SPECT Imaging)</option>
                <option value="5.27,years">Cobalt-60 (60Co) - 5.27 Years (Industrial Sterilization)</option>
                <option value="3.82,days">Radon-222 (222Rn) - 3.82 Days (Environmental Decay)</option>
                <option value="24110,years">Plutonium-239 (239Pu) - 24,110 Years (Nuclear Fuel)</option>
                <option value="4468000000,years">Uranium-238 (238U) - 4.468 Billion Years (Geological Dating)</option>
                <option value="703800000,years">Uranium-235 (235U) - 703.8 Million Years (Nuclear Energy)</option>
            </select>
        </div>

        <!-- Mode Tabs -->
        <div class="hlTabs">
            <button type="button" class="hlTabBtn active" data-mode="remaining">
                <i class="fas fa-hourglass-end"></i> Remaining Amount ($N$)
            </button>
            <button type="button" class="hlTabBtn" data-mode="initial">
                <i class="fas fa-hourglass-start"></i> Initial Quantity ($N_0$)
            </button>
            <button type="button" class="hlTabBtn" data-mode="time">
                <i class="fas fa-clock"></i> Elapsed Time ($t$)
            </button>
            <button type="button" class="hlTabBtn" data-mode="halflife">
                <i class="fas fa-divide"></i> Half-Life ($T$)
            </button>
        </div>

        <!-- Form Inputs -->
        <div class="hlFormGrid">
            <!-- Initial Quantity N0 -->
            <div class="hlField" id="fieldN0Wrap">
                <label for="valN0">Initial Starting Quantity ($N_0$):</label>
                <input type="number" id="valN0" class="hlInput" value="100" min="0" step="any" placeholder="e.g. 100">
            </div>

            <!-- Remaining Quantity Nt -->
            <div class="hlField" id="fieldNtWrap" style="display: none;">
                <label for="valNt">Remaining Amount ($N$):</label>
                <input type="number" id="valNt" class="hlInput" value="25" min="0" step="any" placeholder="e.g. 25">
            </div>

            <!-- Half-Life Period T -->
            <div class="hlField" id="fieldHlWrap">
                <label for="valHl">Half-Life Period ($T$ or $t_{1/2}$):</label>
                <div class="hlInputGroup">
                    <input type="number" id="valHl" class="hlInput" value="5730" min="0.000001" step="any" placeholder="e.g. 5730">
                    <select id="unitHl" class="hlSelect">
                        <option value="seconds">Seconds</option>
                        <option value="minutes">Minutes</option>
                        <option value="hours">Hours</option>
                        <option value="days">Days</option>
                        <option value="years" selected>Years</option>
                    </select>
                </div>
            </div>

            <!-- Elapsed Decay Time t -->
            <div class="hlField" id="fieldTimeWrap">
                <label for="valTime">Total Elapsed Time ($t$):</label>
                <div class="hlInputGroup">
                    <input type="number" id="valTime" class="hlInput" value="11460" min="0" step="any" placeholder="e.g. 11460">
                    <select id="unitTime" class="hlSelect">
                        <option value="seconds">Seconds</option>
                        <option value="minutes">Minutes</option>
                        <option value="hours">Hours</option>
                        <option value="days">Days</option>
                        <option value="years" selected>Years</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="hlHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #a7f3d0; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Calculated Remaining Amount (N)</div>
            <div class="hlHeroVal" id="resHeroVal">25.0000</div>
            <div style="font-size: 13.5px; color: #e2e8f0; line-height: 1.5;" id="resSummary">After 11,460 years (2.00 half-lives), exactly 25.00% of the initial 100 remains.</div>
        </div>

        <!-- Metrics Grid -->
        <div class="hlStatsGrid">
            <div class="hlStatBox">
                <div class="hlStatLbl">Half-Lives Elapsed ($n$)</div>
                <div class="hlStatVal" id="stHalfLives" style="color: #059669;">2.0000</div>
            </div>
            <div class="hlStatBox">
                <div class="hlStatLbl">Fraction Remaining</div>
                <div class="hlStatVal" id="stFraction" style="color: #2563eb;">25.00%</div>
            </div>
            <div class="hlStatBox">
                <div class="hlStatLbl">Decayed Percentage</div>
                <div class="hlStatVal" id="stDecayed" style="color: #dc2626;">75.00%</div>
            </div>
            <div class="hlStatBox">
                <div class="hlStatLbl">Decay Constant ($\lambda$)</div>
                <div class="hlStatVal" id="stConstant" style="color: #7c3aed; font-size: 15px;">1.2097 &times; 10⁻⁴</div>
            </div>
            <div class="hlStatBox">
                <div class="hlStatLbl">Mean Lifetime ($\tau$)</div>
                <div class="hlStatVal" id="stTau" style="color: #b45309; font-size: 15px;">8,266.6 Years</div>
            </div>
        </div>

        <!-- Dynamic Steps Box -->
        <div class="hlStepsBox">
            <h4 style="margin: 0 0 12px; font-size: 14.5px; font-weight: 800; color: #0f172a;">
                <i class="fas fa-list-check" style="color: #059669;"></i> Step-by-Step Mathematical Solution
            </h4>
            <div id="stepsList"></div>
        </div>
    </div>

    <!-- Core Intent Content Sections with H2s -->

    <!-- Section 1: The Half-Life Formula -->
    <div class="hlContentSection" id="half-life-formula">
        <h2 class="hlH2"><i class="fas fa-square-root-variable text-emerald-600"></i> The Half-Life Formula: How to Calculate Exponential Decay</h2>
        <p class="hlPara">
            Half-life ($T$ or $t_{1/2}$) is the characteristic time duration required for an unstable substance (such as a radioactive isotope, pharmaceutical drug, or chemical reactant) to decrease to exactly half ($50\%$) of its initial quantity through exponential decay.
        </p>

        <div class="hlFormulaCard">
            <div style="font-size: 13px; font-weight: 800; text-transform: uppercase; color: #065f46; letter-spacing: 0.04em;">Universal Half-Life Decay Equation</div>
            <div class="hlFormulaMain">N = N₀ &times; (1/2)^(t / T) = N₀ &times; e^(-&lambda;t)</div>
            <div style="font-size: 13px; color: #047857; margin-top: 4px;">Where &lambda; (decay constant) = ln(2) / T &approx; 0.693147 / T</div>

            <div class="hlFormulaDerivations">
                <div class="hlDerivBox">
                    <strong style="color: #0f172a; font-size: 13px;">1. Solve for Remaining Amount ($N$):</strong>
                    <div style="font-family: monospace; font-weight: 700; color: #059669; margin-top: 4px;">N = N₀ &times; (0.5)^(t / T)</div>
                </div>
                <div class="hlDerivBox">
                    <strong style="color: #0f172a; font-size: 13px;">2. Solve for Initial Quantity ($N_0$):</strong>
                    <div style="font-family: monospace; font-weight: 700; color: #059669; margin-top: 4px;">N₀ = N / (0.5)^(t / T)</div>
                </div>
                <div class="hlDerivBox">
                    <strong style="color: #0f172a; font-size: 13px;">3. Solve for Elapsed Time ($t$):</strong>
                    <div style="font-family: monospace; font-weight: 700; color: #059669; margin-top: 4px;">t = T &times; [ ln(N / N₀) / ln(0.5) ]</div>
                </div>
                <div class="hlDerivBox">
                    <strong style="color: #0f172a; font-size: 13px;">4. Solve for Half-Life ($T$):</strong>
                    <div style="font-family: monospace; font-weight: 700; color: #059669; margin-top: 4px;">T = t &times; ln(0.5) / ln(N / N₀)</div>
                </div>
            </div>
        </div>

        <p class="hlPara">
            <strong>Variable Definitions:</strong>
        </p>
        <ul style="margin: 0 0 16px; padding-left: 20px; font-size: 14px; color: #475569; line-height: 1.7;">
            <li><strong>$N$ (or $N_t$):</strong> The remaining mass, activity, or concentration of the substance after elapsed time $t$.</li>
            <li><strong>$N_0$:</strong> The initial starting mass or activity at time $t = 0$.</li>
            <li><strong>$t$:</strong> The total elapsed time of the decay process.</li>
            <li><strong>$T$ (or $t_{1/2}$):</strong> The half-life duration (in identical time units as $t$).</li>
            <li><strong>$\lambda$ (Lambda):</strong> The decay constant, representing the probability of decay per unit time ($\lambda = \frac{\ln(2)}{T}$).</li>
            <li><strong>$\tau$ (Tau):</strong> The mean lifetime of the particle ($\tau = \frac{1}{\lambda} = \frac{T}{\ln(2)}$).</li>
        </ul>
    </div>

    <!-- Section 2: Step-by-Step Worked Examples -->
    <div class="hlContentSection" id="worked-examples">
        <h2 class="hlH2"><i class="fas fa-graduation-cap text-indigo-600"></i> Step-by-Step Worked Examples</h2>
        <p class="hlPara">
            Below are two real-world worked examples demonstrating how to solve for remaining amount ($N$) and elapsed decay time ($t$) in radiocarbon dating and medical physics.
        </p>

        <div class="hlExamplesGrid">
            <!-- Example 1: Radiocarbon Dating -->
            <div class="hlExampleCard">
                <span class="hlExampleBadge">Example 1: Archaeology &amp; Carbon Dating</span>
                <h3 class="hlExampleTitle">Calculating Remaining Carbon-14 Mass</h3>
                <p style="font-size: 13.5px; color: #475569; line-height: 1.6; margin-bottom: 12px;">
                    <strong>Problem:</strong> An ancient wooden artifact initially contained <strong>500 grams</strong> of Carbon-14 ($T = 5,730\text{ years}$). After <strong>17,190 years</strong> of burial, how much Carbon-14 remains in the artifact?
                </p>
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; font-size: 13px; color: #334155; line-height: 1.7;">
                    <div><strong>1. Find elapsed half-lives ($n$):</strong></div>
                    <div style="font-family: monospace; color: #065f46;">n = t / T = 17,190 / 5,730 = 3 half-lives</div>
                    <div style="margin-top: 6px;"><strong>2. Apply the decay formula:</strong></div>
                    <div style="font-family: monospace; color: #065f46;">N = 500 &times; (1/2)³ = 500 &times; 0.125 = 62.5 g</div>
                    <div style="margin-top: 6px;"><strong>3. Conclusion:</strong> Exactly <strong>62.5 grams</strong> ($12.5\%$) of Carbon-14 remains, while 437.5 grams ($87.5\%$) has decayed into Nitrogen-14.</div>
                </div>
            </div>

            <!-- Example 2: Medical Dosages -->
            <div class="hlExampleCard">
                <span class="hlExampleBadge" style="background: #eff6ff; color: #1e40af;">Example 2: Nuclear Medicine</span>
                <h3 class="hlExampleTitle">Calculating Elapsed Time for Technetium-99m</h3>
                <p style="font-size: 13.5px; color: #475569; line-height: 1.6; margin-bottom: 12px;">
                    <strong>Problem:</strong> A radiopharmacy prepares an <strong>80 mCi</strong> dose of Technetium-99m ($T = 6.01\text{ hours}$) for a patient. When administered, only <strong>10 mCi</strong> remains. How much time has elapsed?
                </p>
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; font-size: 13px; color: #334155; line-height: 1.7;">
                    <div><strong>1. Calculate fraction remaining:</strong></div>
                    <div style="font-family: monospace; color: #1e40af;">N / N₀ = 10 / 80 = 0.125 = (1/2)³</div>
                    <div style="margin-top: 6px;"><strong>2. Determine half-lives ($n$):</strong></div>
                    <div style="font-family: monospace; color: #1e40af;">n = ln(0.125) / ln(0.5) = 3 half-lives</div>
                    <div style="margin-top: 6px;"><strong>3. Multiply by half-life period:</strong></div>
                    <div style="font-family: monospace; color: #1e40af;">t = 3 &times; 6.01 hours = 18.03 hours</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 3: Radioactive Decay Reference Table -->
    <div class="hlContentSection" id="decay-table">
        <h2 class="hlH2"><i class="fas fa-table-cells text-emerald-600"></i> Radioactive Decay Reference Table &amp; Half-Life Schedule</h2>
        <p class="hlPara">
            The table below lists common radioactive isotopes used in radiometric dating, medical diagnostics, radiation therapy, and nuclear power generation, alongside their corresponding decay half-life periods.
        </p>

        <div class="hlTableWrap">
            <table class="hlTable">
                <thead>
                    <tr>
                        <th>Isotope Name</th>
                        <th>Symbol</th>
                        <th>Half-Life Period</th>
                        <th>Primary Scientific / Industrial Application</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Technetium-99m</strong></td>
                        <td>⁹⁹ᵐTc</td>
                        <td>6.01 Hours</td>
                        <td>Nuclear medicine SPECT gamma scans (bone, heart, brain)</td>
                    </tr>
                    <tr>
                        <td><strong>Iodine-131</strong></td>
                        <td>¹³¹I</td>
                        <td>8.02 Days</td>
                        <td>Thyroid cancer ablation and hyperthyroidism therapy</td>
                    </tr>
                    <tr>
                        <td><strong>Radon-222</strong></td>
                        <td>²²²Rn</td>
                        <td>3.82 Days</td>
                        <td>Naturally occurring indoor radioactive gas tracking</td>
                    </tr>
                    <tr>
                        <td><strong>Cobalt-60</strong></td>
                        <td>⁶⁰Co</td>
                        <td>5.27 Years</td>
                        <td>Industrial gamma sterilization &amp; external beam radiotherapy</td>
                    </tr>
                    <tr>
                        <td><strong>Tritium</strong></td>
                        <td>³H</td>
                        <td>12.32 Years</td>
                        <td>Self-luminous exit signs, watch dials, and nuclear fusion research</td>
                    </tr>
                    <tr>
                        <td><strong>Strontium-90</strong></td>
                        <td>⁹⁰Sr</td>
                        <td>28.8 Years</td>
                        <td>Nuclear fission waste management and thermoelectric generators</td>
                    </tr>
                    <tr>
                        <td><strong>Cesium-137</strong></td>
                        <td>¹³⁷Cs</td>
                        <td>30.17 Years</td>
                        <td>Industrial density gauges and food irradiation</td>
                    </tr>
                    <tr>
                        <td><strong>Carbon-14</strong></td>
                        <td>¹⁴C</td>
                        <td>5,730 Years</td>
                        <td>Radiocarbon dating of organic archaeological artifacts</td>
                    </tr>
                    <tr>
                        <td><strong>Plutonium-239</strong></td>
                        <td>²³⁹Pu</td>
                        <td>24,110 Years</td>
                        <td>Nuclear power reactor fuel and breeder reactors</td>
                    </tr>
                    <tr>
                        <td><strong>Uranium-235</strong></td>
                        <td>²³⁵U</td>
                        <td>703.8 Million Years</td>
                        <td>Commercial nuclear fission reactors and enrichment</td>
                    </tr>
                    <tr>
                        <td><strong>Uranium-238</strong></td>
                        <td>²³⁸U</td>
                        <td>4.468 Billion Years</td>
                        <td>Uranium-Lead radiometric dating of Earth's oldest rock strata</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Half-Life Decay Schedule Table -->
        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 24px 0 10px;">Exponential Half-Life Depletion Schedule (0 to 10 Cycles)</h3>
        <div class="hlTableWrap">
            <table class="hlTable">
                <thead>
                    <tr>
                        <th>Half-Lives ($n$)</th>
                        <th>Fraction Remaining</th>
                        <th>Percentage Remaining</th>
                        <th>Percentage Decayed</th>
                        <th>Practical Significance</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><strong>0</strong></td><td>1 / 1 (1.0)</td><td>100.00%</td><td>0.00%</td><td>Original pristine sample at time $t=0$</td></tr>
                    <tr><td><strong>1</strong></td><td>1 / 2 (0.5)</td><td>50.00%</td><td>50.00%</td><td>Exactly one half-life elapsed</td></tr>
                    <tr><td><strong>2</strong></td><td>1 / 4 (0.25)</td><td>25.00%</td><td>75.00%</td><td>One quarter remaining</td></tr>
                    <tr><td><strong>3</strong></td><td>1 / 8 (0.125)</td><td>12.50%</td><td>87.50%</td><td>One eighth remaining</td></tr>
                    <tr><td><strong>4</strong></td><td>1 / 16 (0.0625)</td><td>6.25%</td><td>93.75%</td><td>Pharmacology: steady-state elimination threshold</td></tr>
                    <tr><td><strong>5</strong></td><td>1 / 32 (0.03125)</td><td>3.13%</td><td>96.88%</td><td>Over 96% of active drug or substance cleared</td></tr>
                    <tr><td><strong>7</strong></td><td>1 / 128 (0.0078125)</td><td>0.78%</td><td>99.22%</td><td>Less than 1% active material remains</td></tr>
                    <tr><td><strong>10</strong></td><td>1 / 1024 (0.000976)</td><td>0.098%</td><td>99.90%</td><td>Practically and clinically inert (radiologically safe)</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section 4: Half-Life in Pharmacology & Science -->
    <div class="hlContentSection" id="pharmacology-applications">
        <h2 class="hlH2"><i class="fas fa-pills text-purple-600"></i> Half-Life in Pharmacology, Medicine &amp; Environmental Science</h2>
        <p class="hlPara">
            In pharmacology, <strong>elimination half-life ($t_{1/2}$)</strong> measures the time taken for the plasma concentration of a drug in the bloodstream to decrease by 50%. This metric dictates dosing intervals and safety guidelines:
        </p>
        <ul style="margin: 0 0 16px; padding-left: 20px; font-size: 14px; color: #475569; line-height: 1.7;">
            <li><strong>Steady-State Concentration:</strong> When a medication is taken at regular intervals, steady-state blood plasma concentration is reached after approximately <strong>4 to 5 half-lives</strong>.</li>
            <li><strong>Complete Drug Clearance:</strong> A drug is considered clinically cleared from the human body after <strong>5.5 half-lives</strong> (over 97% eliminated).</li>
            <li><strong>Environmental Dissipation:</strong> Environmental scientists apply half-life equations to model pesticide degradation, chemical groundwater runoff, and atmospheric greenhouse gas breakdown over decades.</li>
        </ul>
    </div>

    <!-- 6-Question FAQ Section -->
    <h2 class="hlSectionH2"><i class="fas fa-circle-question text-emerald-600"></i> Frequently Asked Questions</h2>
    <div class="hlAccordion">
        <div class="hlAccordionItem open">
            <div class="hlAccordionHeader" onclick="toggleFaq(this)">
                <span>What is the half-life formula and what do the variables mean?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="hlAccordionBody">
                The universal half-life decay formula is $N(t) = N_0 \cdot (1/2)^{t/T}$ or $N(t) = N_0 \cdot e^{-\lambda t}$. $N(t)$ is the remaining quantity, $N_0$ is the starting initial quantity, $t$ is the total elapsed decay time, $T$ (or $t_{1/2}$) is the half-life duration, and $\lambda$ (lambda) is the decay constant equal to $\ln(2)/T \approx 0.693147/T$.
            </div>
        </div>

        <div class="hlAccordionItem">
            <div class="hlAccordionHeader" onclick="toggleFaq(this)">
                <span>How do you calculate how much of a substance is left after a certain time?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="hlAccordionBody">
                First, determine the number of half-lives elapsed by dividing elapsed time ($t$) by half-life ($T$): $n = t / T$. Then multiply the initial quantity ($N_0$) by $0.5$ raised to the power of $n$: $N = N_0 \cdot (0.5)^n$.
            </div>
        </div>

        <div class="hlAccordionItem">
            <div class="hlAccordionHeader" onclick="toggleFaq(this)">
                <span>How many half-lives does it take for a substance or drug to reach zero?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="hlAccordionBody">
                Exponential decay asymptotically approaches zero but mathematically never reaches absolute zero. However, in practical physics and medicine, after 7 half-lives less than 1% remains (0.78%), and after 10 half-lives less than 0.1% remains (0.098%), at which point a substance is considered completely eliminated.
            </div>
        </div>

        <div class="hlAccordionItem">
            <div class="hlAccordionHeader" onclick="toggleFaq(this)">
                <span>What is the difference between half-life ($t_{1/2}$), decay constant ($\lambda$), and mean lifetime ($\tau$)?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="hlAccordionBody">
                Half-life ($t_{1/2}$) is the time required for 50% of atoms to decay. Decay constant ($\lambda$) is the fractional decay probability per unit time ($\lambda = \ln(2) / t_{1/2} \approx 0.69315 / t_{1/2}$). Mean lifetime ($\tau$) is the average lifespan of an unstable atom before decaying ($\tau = 1 / \lambda = t_{1/2} / \ln(2)$).
            </div>
        </div>

        <div class="hlAccordionItem">
            <div class="hlAccordionHeader" onclick="toggleFaq(this)">
                <span>Why is Carbon-14 dating only effective up to ~50,000 years?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="hlAccordionBody">
                Carbon-14 has a half-life of 5,730 years. After ~50,000 years (roughly 9 to 10 half-lives), the remaining Carbon-14 activity drops below 0.1% of its original level, making remaining beta radiation indistinguishable from background laboratory noise.
            </div>
        </div>

        <div class="hlAccordionItem">
            <div class="hlAccordionHeader" onclick="toggleFaq(this)">
                <span>Can external heat, pressure, or chemical bonding alter an element's half-life?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="hlAccordionBody">
                No. Nuclear radioactive decay is governed by the strong and weak nuclear forces inside atomic nuclei. Ordinary physical and chemical changes—such as boiling, freezing, extreme mechanical pressure, or chemical reactions—have no measurable effect on nuclear half-life.
            </div>
        </div>
    </div>

    <!-- Related Science & Calculator Tools Module -->
    <div class="hlRelatedBox">
        <h4 style="margin: 0 0 12px; font-size: 15px; font-weight: 800; color: #0f172a;">
            <i class="fas fa-calculator text-emerald-600"></i> Explore Related Free Science &amp; Math Calculators
        </h4>
        <p style="margin: 0 0 14px; font-size: 13.5px; color: #64748b; line-height: 1.6;">
            Perform scientific calculations, convert percentages, and estimate construction projects with our companion tools:
        </p>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="/scientific-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #059669; text-decoration: none; transition: all 0.15s;">
                <i class="fas fa-flask text-emerald-600"></i> Scientific Calculator &rarr;
            </a>
            <a href="/brick-wall-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                <i class="fas fa-cubes-stacked text-amber-600"></i> Brick Wall Calculator
            </a>
            <a href="/percentage-to-decimal-converter" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                <i class="fas fa-percent text-blue-600"></i> Percentage to Decimal
            </a>
            <a href="/calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                <i class="fas fa-calculator text-purple-600"></i> All 80+ Calculators
            </a>
            <a href="/converter" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                <i class="fas fa-arrow-right-arrow-left text-cyan-600"></i> Unit Converters
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const valN0 = document.getElementById('valN0');
    const valNt = document.getElementById('valNt');
    const valHl = document.getElementById('valHl');
    const unitHl = document.getElementById('unitHl');
    const valTime = document.getElementById('valTime');
    const unitTime = document.getElementById('unitTime');
    const presetIsotope = document.getElementById('presetIsotope');

    const fieldN0Wrap = document.getElementById('fieldN0Wrap');
    const fieldNtWrap = document.getElementById('fieldNtWrap');
    const fieldHlWrap = document.getElementById('fieldHlWrap');
    const fieldTimeWrap = document.getElementById('fieldTimeWrap');

    const heroResLbl = document.getElementById('heroResLbl');
    const resHeroVal = document.getElementById('resHeroVal');
    const resSummary = document.getElementById('resSummary');
    const stHalfLives = document.getElementById('stHalfLives');
    const stFraction = document.getElementById('stFraction');
    const stDecayed = document.getElementById('stDecayed');
    const stConstant = document.getElementById('stConstant');
    const stTau = document.getElementById('stTau');
    const stepsList = document.getElementById('stepsList');

    const tabBtns = document.querySelectorAll('.hlTabBtn');
    let currentMode = 'remaining';

    const unitSeconds = {
        seconds: 1,
        minutes: 60,
        hours: 3600,
        days: 86400,
        years: 31557600
    };

    function fmt(n, decimals = 4) {
        if (!isFinite(n)) return '0';
        if (Math.abs(n) < 0.0001 && n !== 0) {
            return n.toExponential(4);
        }
        return Number(n).toFixed(decimals).replace(/\.?0+$/, function(m) {
            return m === '.0000' ? '.00' : (m.length > 3 ? '' : m);
        });
    }

    function calculate() {
        const hlRaw = parseFloat(valHl.value);
        const timeRaw = parseFloat(valTime.value);
        const n0Raw = parseFloat(valN0.value);
        const ntRaw = parseFloat(valNt.value);

        const hlSec = hlRaw * (unitSeconds[unitHl.value] || 1);
        const timeSec = timeRaw * (unitSeconds[unitTime.value] || 1);

        let resVal = 0;
        let n0 = n0Raw;
        let nt = ntRaw;
        let elapsedHalfLives = 0;
        let lambda = 0;
        let tauSec = 0;
        let steps = [];

        if (currentMode === 'remaining') {
            heroResLbl.textContent = 'Calculated Remaining Amount (N)';
            if (hlSec <= 0) {
                resHeroVal.textContent = 'Error';
                resSummary.textContent = 'Half-life period must be greater than 0.';
                return;
            }
            elapsedHalfLives = timeSec / hlSec;
            nt = n0 * Math.pow(0.5, elapsedHalfLives);
            resVal = nt;
            resHeroVal.textContent = fmt(resVal);

            const pctRem = n0 > 0 ? (nt / n0) * 100 : 0;
            resSummary.textContent = `After ${valTime.value} ${unitTime.value} (${fmt(elapsedHalfLives, 2)} half-lives), exactly ${pctRem.toFixed(2)}% of the initial ${n0} remains.`;

            lambda = Math.LN2 / hlSec;
            tauSec = 1 / lambda;
            steps.push(`<strong>Step 1: Calculate Half-Lives Elapsed ($n$):</strong> $n = \\frac{t}{T} = \\frac{${valTime.value}\\text{ ${unitTime.value}}}{${valHl.value}\\text{ ${unitHl.value}}} = \\mathbf{${fmt(elapsedHalfLives, 4)}}$`);
            steps.push(`<strong>Step 2: Apply Exponential Half-Life Equation:</strong> $N = N_0 \\cdot (0.5)^n = ${n0} \\cdot (0.5)^{${fmt(elapsedHalfLives, 4)}} = \\mathbf{${fmt(nt, 4)}}$`);
            steps.push(`<strong>Step 3: Calculate Decay Constant ($\\lambda$):</strong> $\\lambda = \\frac{\\ln(2)}{T} = \\mathbf{${lambda.toExponential(4)}}\\text{ s}^{-1}$`);
        } else if (currentMode === 'initial') {
            heroResLbl.textContent = 'Calculated Initial Quantity (N₀)';
            if (hlSec <= 0) {
                resHeroVal.textContent = 'Error';
                return;
            }
            elapsedHalfLives = timeSec / hlSec;
            n0 = nt / Math.pow(0.5, elapsedHalfLives);
            resVal = n0;
            resHeroVal.textContent = fmt(resVal);

            resSummary.textContent = `Initial starting quantity was ${fmt(n0)} to leave a remaining amount of ${nt} after ${valTime.value} ${unitTime.value}.`;

            lambda = Math.LN2 / hlSec;
            tauSec = 1 / lambda;
            steps.push(`<strong>Step 1: Calculate Half-Lives Elapsed ($n$):</strong> $n = \\frac{t}{T} = \\mathbf{${fmt(elapsedHalfLives, 4)}}$`);
            steps.push(`<strong>Step 2: Reverse-Calculate Initial Quantity:</strong> $N_0 = \\frac{N}{(0.5)^n} = \\frac{${nt}}{(0.5)^{${fmt(elapsedHalfLives, 4)}}} = \\mathbf{${fmt(n0, 4)}}$`);
        } else if (currentMode === 'time') {
            heroResLbl.textContent = `Calculated Elapsed Time (${unitTime.value})`;
            if (nt <= 0 || n0 <= 0 || hlSec <= 0) {
                resHeroVal.textContent = 'Error';
                resSummary.textContent = 'Quantities must be positive numbers greater than zero.';
                return;
            }
            if (nt > n0) {
                resHeroVal.textContent = 'Error';
                resSummary.textContent = 'Remaining quantity (N) cannot exceed starting initial quantity (N₀).';
                return;
            }
            elapsedHalfLives = Math.log(nt / n0) / Math.log(0.5);
            const totalSec = elapsedHalfLives * hlSec;
            const resTime = totalSec / (unitSeconds[unitTime.value] || 1);
            resVal = resTime;
            resHeroVal.textContent = `${fmt(resVal)} ${unitTime.value}`;

            resSummary.textContent = `It takes ${fmt(resVal)} ${unitTime.value} for the substance to decay from ${n0} down to ${nt}.`;

            lambda = Math.LN2 / hlSec;
            tauSec = 1 / lambda;
            steps.push(`<strong>Step 1: Compute fraction remaining:</strong> $\\frac{N}{N_0} = \\frac{${nt}}{${n0}} = ${fmt(nt / n0, 4)}$`);
            steps.push(`<strong>Step 2: Solve for Elapsed Half-Lives:</strong> $n = \\frac{\\ln(N / N_0)}{\\ln(0.5)} = \\mathbf{${fmt(elapsedHalfLives, 4)}}$`);
            steps.push(`<strong>Step 3: Multiply by Half-Life:</strong> $t = n \\cdot T = \\mathbf{${fmt(resVal, 4)}}\\text{ ${unitTime.value}}$`);
        } else if (currentMode === 'halflife') {
            heroResLbl.textContent = `Calculated Half-Life Period (${unitHl.value})`;
            if (nt <= 0 || n0 <= 0 || timeSec <= 0) {
                resHeroVal.textContent = 'Error';
                resSummary.textContent = 'Quantities and elapsed time must be positive numbers.';
                return;
            }
            if (nt >= n0) {
                resHeroVal.textContent = 'Error';
                resSummary.textContent = 'Decay requires remaining amount (N) to be less than initial quantity (N₀).';
                return;
            }
            elapsedHalfLives = Math.log(nt / n0) / Math.log(0.5);
            const hlCalculatedSec = timeSec / elapsedHalfLives;
            const resHl = hlCalculatedSec / (unitSeconds[unitHl.value] || 1);
            resVal = resHl;
            resHeroVal.textContent = `${fmt(resVal)} ${unitHl.value}`;

            resSummary.textContent = `The half-life period is ${fmt(resVal)} ${unitHl.value} based on decay from ${n0} to ${nt} over ${valTime.value} ${unitTime.value}.`;

            lambda = Math.LN2 / hlCalculatedSec;
            tauSec = 1 / lambda;
            steps.push(`<strong>Step 1: Determine number of half-lives ($n$):</strong> $n = \\frac{\\ln(N / N_0)}{\\ln(0.5)} = \\mathbf{${fmt(elapsedHalfLives, 4)}}$`);
            steps.push(`<strong>Step 2: Compute Half-Life Period:</strong> $T = \\frac{t}{n} = \\frac{${valTime.value}\\text{ ${unitTime.value}}}{${fmt(elapsedHalfLives, 4)}} = \\mathbf{${fmt(resVal, 4)}}\\text{ ${unitHl.value}}$`);
        }

        const pctRemain = n0 > 0 ? (nt / n0) * 100 : 0;
        const pctDecayed = Math.max(0, 100 - pctRemain);

        stHalfLives.textContent = fmt(elapsedHalfLives, 4);
        stFraction.textContent = `${pctRemain.toFixed(2)}%`;
        stDecayed.textContent = `${pctDecayed.toFixed(2)}%`;
        stConstant.textContent = lambda > 0 ? `${lambda.toExponential(4)} s⁻¹` : '--';

        const tauInCurrentUnit = tauSec / (unitSeconds[unitHl.value] || 1);
        stTau.textContent = tauSec > 0 ? `${fmt(tauInCurrentUnit, 2)} ${unitHl.value}` : '--';

        stepsList.innerHTML = steps.map(s => `<div class="hlStepItem"><i class="fas fa-angle-right" style="color: #059669; margin-right: 6px;"></i>${s}</div>`).join('');
    }

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentMode = this.dataset.mode;

            // Adjust input visibility based on mode
            if (currentMode === 'remaining') {
                fieldN0Wrap.style.display = 'flex';
                fieldNtWrap.style.display = 'none';
                fieldHlWrap.style.display = 'flex';
                fieldTimeWrap.style.display = 'flex';
            } else if (currentMode === 'initial') {
                fieldN0Wrap.style.display = 'none';
                fieldNtWrap.style.display = 'flex';
                fieldHlWrap.style.display = 'flex';
                fieldTimeWrap.style.display = 'flex';
            } else if (currentMode === 'time') {
                fieldN0Wrap.style.display = 'flex';
                fieldNtWrap.style.display = 'flex';
                fieldHlWrap.style.display = 'flex';
                fieldTimeWrap.style.display = 'none';
            } else if (currentMode === 'halflife') {
                fieldN0Wrap.style.display = 'flex';
                fieldNtWrap.style.display = 'flex';
                fieldHlWrap.style.display = 'none';
                fieldTimeWrap.style.display = 'flex';
            }
            calculate();
        });
    });

    presetIsotope.addEventListener('change', function() {
        if (!this.value) return;
        const [val, unit] = this.value.split(',');
        valHl.value = val;
        unitHl.value = unit;
        calculate();
    });

    [valN0, valNt, valHl, unitHl, valTime, unitTime].forEach(el => {
        el.addEventListener('input', calculate);
        el.addEventListener('change', calculate);
    });

    window.toggleFaq = function(header) {
        const item = header.parentElement;
        item.classList.toggle('open');
    };

    calculate();
});
</script>
@endsection
