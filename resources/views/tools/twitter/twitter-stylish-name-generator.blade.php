@extends('layouts.app', ['title' => 'Twitter Stylish Name Generator', 'platforms' => $platforms])

@section('content')
    @include('tools.partials.stylish-name-generator', [
        'platformLabel' => 'Twitter',
        'platformIcon' => 'fab fa-twitter',
        'badgeColor' => '#1d4ed8',
        'badgeBackground' => 'linear-gradient(135deg, rgba(96, 165, 250, 0.18) 0%, rgba(191, 219, 254, 0.14) 100%)',
        'buttonGradient' => 'linear-gradient(135deg, #2563eb 0%, #0ea5e9 100%)',
        'buttonShadow' => 'rgba(37, 99, 235, 0.18)',
        'previewGradient' => 'linear-gradient(135deg, #0f172a 0%, #1d4ed8 60%, #38bdf8 100%)',
        'description' => 'Generate stylish Twitter names with clean Unicode fonts, attention-grabbing decorations, and copy-ready identity ideas.',
        'inputPlaceholder' => 'Enter your Twitter name...',
        'previewDescription' => 'Useful for personal brands, thread writers, meme pages, news accounts, and niche Twitter communities.',
        'examples' => ['thread mode', 'news pulse', 'meme lane', 'calm writer', 'crypto alpha', 'hot takes'],
    ])
@endsection
