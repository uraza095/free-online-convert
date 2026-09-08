@extends('layouts.app', ['title' => 'TikTok Stylish Name Generator', 'platforms' => $platforms])

@section('content')
    @include('tools.partials.stylish-name-generator', [
        'platformLabel' => 'TikTok',
        'platformIcon' => 'fab fa-tiktok',
        'badgeColor' => '#0f172a',
        'badgeBackground' => 'linear-gradient(135deg, rgba(34, 211, 238, 0.16) 0%, rgba(244, 63, 94, 0.12) 100%)',
        'buttonGradient' => 'linear-gradient(135deg, #111827 0%, #ec4899 50%, #22d3ee 100%)',
        'buttonShadow' => 'rgba(17, 24, 39, 0.18)',
        'previewGradient' => 'linear-gradient(135deg, #09090b 0%, #111827 45%, #ec4899 100%)',
        'description' => 'Generate stylish TikTok names with fancy Unicode fonts, trendy decorations, and ready-to-copy nickname ideas for creators.',
        'inputPlaceholder' => 'Enter your TikTok name...',
        'previewDescription' => 'Perfect for TikTok display names, fan pages, creator brands, and viral profile makeovers.',
        'examples' => ['viral vibe', 'trend queen', 'edit king', 'foryou glow', 'dance zone', 'clip master'],
    ])
@endsection
