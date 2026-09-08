@extends('layouts.app', ['title' => 'YouTube Stylish Name Generator', 'platforms' => $platforms])

@section('content')
    @include('tools.partials.stylish-name-generator', [
        'platformLabel' => 'YouTube',
        'platformIcon' => 'fab fa-youtube',
        'badgeColor' => '#991b1b',
        'badgeBackground' => 'linear-gradient(135deg, rgba(248, 113, 113, 0.16) 0%, rgba(251, 191, 36, 0.12) 100%)',
        'buttonGradient' => 'linear-gradient(135deg, #dc2626 0%, #ef4444 55%, #f59e0b 100%)',
        'buttonShadow' => 'rgba(220, 38, 38, 0.18)',
        'previewGradient' => 'linear-gradient(135deg, #7f1d1d 0%, #b91c1c 55%, #111827 100%)',
        'description' => 'Generate stylish YouTube channel names with bold Unicode fonts, creator-friendly symbols, and copy-ready branding ideas.',
        'inputPlaceholder' => 'Enter your YouTube name...',
        'previewDescription' => 'Ideal for channels, shorts creators, vlog brands, gaming pages, and niche content creators.',
        'examples' => ['creator lab', 'daily vlog', 'tech review', 'stream squad', 'video spark', 'tutorial hub'],
    ])
@endsection
