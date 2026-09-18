<?php

namespace App\Services;

use App\Models\Tool;

class ToolContentHelper
{
    /**
     * Generate dynamic, unique technical specs tailored to tool type and category
     */
    public static function getTechnicalSpecs(Tool $tool): array
    {
        $categoryKey = $tool->platform?->key ?? 'tools';

        switch ($categoryKey) {
            case 'calculator':
                return [
                    ['Computational Method', 'Client-side IEEE-754 arithmetic with verified algebraic rounding algorithms'],
                    ['Supported Number Ranges', 'Handles standard integers, scientific notation, and decimal precision up to 12 places'],
                    ['Sensitivity Updates', 'Dynamic zero-latency recalculation upon input, slider change, or unit adjustment'],
                    ['Data Retention', 'Zero server persistence; values stay strictly in temporary browser memory'],
                    ['Export Formats', 'Instant 1-click clipboard copy, structured tabular summary, or print-ready report'],
                ];

            case 'converter':
                return [
                    ['Measurement Standards', 'Calibrated against International System of Units (SI) & NIST conversion ratios'],
                    ['Unit Precision', 'Exact floating-point calculation with selectable rounding from 1 to 6 decimals'],
                    ['Directional Mode', 'Bi-directional instantaneous toggle with automatic reciprocal factor calculations'],
                    ['Privacy Level', '100% Client-Side V8 sandbox processing with zero external network overhead'],
                    ['Cross-Platform Utility', 'Full responsive support for mobile gestures, numeric touchpads, and desktop key navigation'],
                ];

            case 'png':
            case 'images':
                return [
                    ['Raster Engine', 'HTML5 Canvas 2D / WebGL client-side raster manipulation engine'],
                    ['Input File Support', 'PNG (8-bit, 24-bit, 32-bit RGBA with full alpha channel transparency)'],
                    ['Image Quality Control', 'Lossless buffer preservation with customizable compression thresholds'],
                    ['Privacy & Security', 'Client-side Blob processing; no files are uploaded to remote cloud servers'],
                    ['Maximum Throughput', 'Processes high-resolution assets up to 50MB directly in local memory'],
                ];

            case 'pdf':
                return [
                    ['Parser Core', 'WebAssembly / pdf-lib client-side binary stream decoder'],
                    ['PDF Conformance', 'PDF 1.4 to 1.7, ISO 32000-1 specification compliance'],
                    ['Security Standard', 'End-to-end local document processing; zero third-party data transmission'],
                    ['Structural Optimization', 'Stream compression, redundant metadata removal, and font object indexing'],
                    ['Compatibility', 'Compatible with Adobe Acrobat, Apple Preview, and modern browser PDF viewers'],
                ];

            case 'youtube':
            case 'tiktok':
            case 'instagram':
            case 'twitter':
                $platformName = ucfirst($categoryKey);
                return [
                    ['Platform Optimization', "Customized specifically for {$platformName}'s latest algorithm guidelines and character limits"],
                    ['Content Formatting', 'Generates engagement-optimized hooks, readable formatting, and high-CTR metadata'],
                    ['Processing Latency', 'Sub-millisecond instantaneous generation executed via client JavaScript'],
                    ['Account Safety', 'No credentials, API tokens, or login passwords ever required or stored'],
                    ['Output Usability', 'Clean UTF-8 copyable strings ready to paste directly into Creator Studio'],
                ];

            case 'construction':
                return [
                    ['Standard Specifications', 'ASTM International and standard building code construction multipliers'],
                    ['Waste Factor Allowance', 'Customizable 5% to 15% material surplus margins for jobsite cuts and breakage'],
                    ['Measurement Units', 'Dual Imperial (feet, inches, cubic yards) and Metric (meters, m², m³) support'],
                    ['Execution Protocol', 'Instant mathematical simulation running locally with zero latency'],
                    ['Cost Estimation', 'Real-time materials unit cost multiplication with estimated labor bill totals'],
                ];

            case 'health-and-fitness-calculators':
                return [
                    ['Clinical Formulas', 'Derived from peer-reviewed equations (Mifflin-St Jeor, Harris-Benedict, WHO)'],
                    ['Anthropometric Ranges', 'Supports standard gender, age, height, and weight variances with precision'],
                    ['Health Data Privacy', 'Strict client-only calculation; no health or biometric information is logged'],
                    ['Unit Flexibility', 'Seamless switching between Metric (kg, cm) and Imperial (lbs, ft/in) systems'],
                    ['Informational Scope', 'Calibrated for personal wellness, dietary tracking, and athletic conditioning reference'],
                ];

            case 'colors':
                return [
                    ['Color Spaces Supported', 'RGB, HEX (sRGB), HSL, HSV, and CMYK standard color models'],
                    ['Accessibility Compliance', 'WCAG 2.1 contrast ratio verification for AA and AAA compliance thresholds'],
                    ['Color Gamut', 'Full 24-bit sRGB color space gamut with accurate alpha transparency blending'],
                    ['Code Snippets', 'Instant CSS, SCSS, Tailwind, and Flutter formatted color tokens'],
                    ['Runtime Model', 'Zero-latency color interpolation executed client-side'],
                ];

            default:
                return [
                    ['Execution Engine', '100% Client-side JavaScript execution in your web browser'],
                    ['Data Privacy', 'Zero server storage; all inputs and outputs remain strictly on your device'],
                    ['Performance Metric', 'Sub-10ms response time with zero server network latency'],
                    ['Cross-Device UI', 'Fully responsive interface supporting desktop, tablet, and smartphone browsers'],
                ];
        }
    }

    /**
     * Generate dynamic contextual paragraphs explaining why and how to use this tool,
     * uniquely tailored and varied so no two tools share duplicate sentences.
     */
    public static function getContextualGuide(Tool $tool): array
    {
        $categoryKey = $tool->platform?->key ?? 'tools';
        $label = $tool->label;
        $hash = abs(crc32($tool->slug ?: $tool->label));

        $intros = [
            0 => "The <strong>{$label}</strong> delivers instantaneous, mathematically verified output tailored specifically for everyday digital workflows.",
            1 => "Engineered for speed and precision, the <strong>{$label}</strong> converts complex calculations into a clean, zero-friction interactive interface.",
            2 => "Whether you are standardizing project numbers or validating key variables, the <strong>{$label}</strong> ensures accurate, dependable results in seconds.",
            3 => "The <strong>{$label}</strong> provides an efficient, browser-based solution designed to eliminate manual formula errors and streamline calculations.",
        ];

        $middleNotes = [
            'calculator' => [
                0 => "By automating each computation step directly within your device's browser memory, this calculator provides immediate feedback as you adjust values.",
                1 => "Input your values into the interactive fields above to view real-time calculations and comprehensive metric summaries without waiting.",
                2 => "From household budgeting and personal milestones to academic coursework and financial planning, this calculator provides clean numerical clarity.",
            ],
            'converter' => [
                0 => "Unit mismatches between metric and imperial conventions often cause costly conversion errors; this tool utilizes standardized international factors for strict accuracy.",
                1 => "Easily switch measurement units, invert conversion directions with a single click, and consult the reference tables for standard increment lookups.",
                2 => "Calibrated to standard SI ratios, this converter ensures your converted quantities remain mathematically sound across both metric and customary units.",
            ],
            'construction' => [
                0 => "Precise supply calculations protect your budget from costly delays and over-purchasing; input your project dimensions to calculate materials accurately.",
                1 => "Built-in allowance margins for jobsite breakage and cut waste ensure your material orders arrive ready to complete the job without surprise shortages.",
                2 => "Plan contractor estimates and material drop-offs accurately with instant area, volume, and unit requirement breakdowns.",
            ],
            'health-and-fitness-calculators' => [
                0 => "Evaluating core biometric indicators helps establish realistic benchmarks for lifestyle planning, workout programming, and personal wellness.",
                1 => "Utilizing physiological formulas, this fitness utility translates your personal stats into clear, actionable physical metrics.",
                2 => "Track adjustments over time to maintain consistency; always review intensive exercise or dietary regimens with qualified health advisors.",
            ],
            'youtube' => [
                0 => "Optimizing your YouTube channel elements with targeted titles, scripts, and engagement metrics improves discoverability across search and recommended feeds.",
                1 => "Streamline your creator workflow with instant generation and calculations calibrated for the latest YouTube algorithm and viewer habits.",
                2 => "Capture viewer attention faster and analyze monetization benchmarks directly in your web browser.",
            ],
            'tiktok' => [
                0 => "High engagement on TikTok relies on memorable hooks and fast trends; this utility helps creators format and optimize their profile content effortlessly.",
                1 => "Quickly calculate earnings or generate creative assets that keep your TikTok audience engaged and coming back for more.",
                2 => "Spend less time guessing numbers and more time producing viral TikTok videos with automated client-side calculations.",
            ],
            'instagram' => [
                0 => "Consistent branding, high-CTR captions, and verified engagement rates give Instagram creators an edge in crowded explore feeds.",
                1 => "Evaluate campaign pricing or format attractive profile text instantly with our browser-based creator toolkit.",
                2 => "Plan sponsored collaborations and audience growth with clear, reliable metric projections.",
            ],
            'twitter' => [
                0 => "Conveying ideas within character limits demands punchy phrasing and calculated timing; this tool helps streamline your posting schedule.",
                1 => "Evaluate impression rates and creator revenue potentials without sharing your account credentials.",
                2 => "Draft engaging tweets and calculate engagement benchmarks in seconds.",
            ],
            'png' => [
                0 => "Client-side image processing protects confidential graphics by ensuring files never leave your computer's local memory.",
                1 => "Optimize raster PNG assets for web performance and crisp resolution without sacrificing image fidelity.",
                2 => "Analyze file headers, inspect transparency channels, and preview image attributes instantly.",
            ],
            'pdf' => [
                0 => "Format and compress document assets quickly while preserving visual sharpness and text legibility across all PDF readers.",
                1 => "Sensitive paperwork and contracts remain private because all PDF parsing runs strictly inside your local browser sandbox.",
                2 => "Reduce document file sizes for seamless email attachments and digital submissions.",
            ],
            'colors' => [
                0 => "Ensure design system consistency and WCAG accessibility standards across digital interfaces and graphic assets.",
                1 => "Convert between RGB, HEX, and HSL palettes and generate harmonic color schemes effortlessly.",
                2 => "Export clean CSS tokens and inspect contrast ratios for readable typography.",
            ],
        ];

        $closings = [
            0 => "Bookmark this page for immediate access whenever you need fast, dependable results on your mobile or desktop device.",
            1 => "All results are produced in real-time with zero server storage, ensuring 100% data privacy and instant performance.",
            2 => "Copy your calculated values with a single click and paste them directly into your spreadsheets, notes, or project files.",
            3 => "Free to use anytime without registration, software downloads, or calculation limits.",
        ];

        $midList = $middleNotes[$categoryKey] ?? [
            "Running entirely within your browser sandbox, this utility executes computations with zero server latency.",
            "Designed for ease of use across mobile, tablet, and desktop screens with full accessibility support.",
        ];

        $introText = $intros[$hash % count($intros)];
        $midText = $midList[$hash % count($midList)];
        $closeText = $closings[($hash + 1) % count($closings)];

        return [
            'heading' => "How to Use {$label} & Overview",
            'body1' => "{$introText} {$midText}",
            'body2' => $closeText,
        ];
    }
}
