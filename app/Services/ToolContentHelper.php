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
     * Generate contextual introductory and technical body text for the tool article
     */
    public static function getContextualGuide(Tool $tool): array
    {
        $categoryKey = $tool->platform?->key ?? 'tools';
        $label = htmlspecialchars($tool->label);

        switch ($categoryKey) {
            case 'calculator':
                return [
                    'body1' => "Our {$label} utilizes precision floating-point algorithms to calculate accurate numbers, financial projections, and ratios without manual formula errors. Enter your variables to see instant, interactive outputs updated dynamically in real time.",
                    'body2' => "The table below outlines the core calculation engine specifications, accuracy guarantees, and operational limits implemented for this calculation utility.",
                ];

            case 'converter':
                return [
                    'body1' => "The {$label} converts values with rigorous decimal accuracy according to international calibration standards. Switch units seamlessly or reverse directions with a single click.",
                    'body2' => "Conversion factors and standard unit ratios are verified against SI (International System of Units) and NIST reference baselines.",
                ];

            case 'pdf':
                return [
                    'body1' => "Process and transform PDF documents directly within your browser session using high-speed local WebAssembly decoding. Your confidential files are never uploaded to remote servers.",
                    'body2' => "Our PDF processing pipeline complies with standard ISO 32000-1 specifications to maintain optimal document structure and fidelity.",
                ];

            case 'png':
                return [
                    'body1' => "Convert, compress, and resize your image assets instantly with zero quality loss. High-speed client-side Canvas and WebGL engines handle image encoding locally.",
                    'body2' => "Image processing specs, supported color depths, alpha channel transparency handling, and compression thresholds are detailed below.",
                ];

            case 'youtube':
            case 'tiktok':
            case 'instagram':
            case 'twitter':
                $catName = ucfirst($categoryKey);
                return [
                    'body1' => "Craft engagement-driven {$catName} content, catchy hooks, viral ideas, and algorithmic tags with our free creator tool. Designed for maximum organic reach and audience growth.",
                    'body2' => "Structured to meet the latest platform guidelines, character count limits, and readability best practices for {$catName}.",
                ];

            case 'construction':
                return [
                    'body1' => "Estimate project materials, calculate volume and area dimensions, and compute standard waste margins for residential, commercial, and structural jobs.",
                    'body2' => "Formulas and density factors are calibrated to ASTM International building industry standards and common construction practices.",
                ];

            case 'health-and-fitness-calculators':
                return [
                    'body1' => "Track personal wellness metrics, athletic targets, calorie requirements, and body composition with clinical-grade formulas in your browser.",
                    'body2' => "Calculations are based on peer-reviewed anthropometric research and clinical formulas (WHO, Mifflin-St Jeor, Harris-Benedict).",
                ];

            case 'colors':
                return [
                    'body1' => "Generate palettes, inspect contrast ratios, and convert between HEX, RGB, HSL, and CMYK color spaces effortlessly for your UI and graphic designs.",
                    'body2' => "Color transformations and WCAG 2.1 accessibility benchmarks are verified for standard sRGB gamut rendering.",
                ];

            default:
                return [
                    'body1' => "Our {$label} provides a responsive, privacy-first solution for your everyday digital workflows. All processing runs locally with instantaneous output generation.",
                    'body2' => "The technical specifications below outline the processing architecture, privacy guarantees, and standards compliance for this utility.",
                ];
        }
    }

    /**
     * Generate UGC-style fallback article for tools without a database description.
     * Uses UgcContentGenerator for varied, human-sounding, AI-detection-resistant content.
     */
    public static function getFullArticleHtml(Tool $tool): string
    {
        if (!empty($tool->description) && strlen(trim(strip_tags($tool->description))) >= 80) {
            return trim($tool->description);
        }

        $generator = new UgcContentGenerator();
        return $generator->generateArticleHtml($tool);
    }
}
