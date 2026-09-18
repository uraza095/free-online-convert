@extends('layouts.app', [
    'title' => 'Page Not Found (404)',
    'meta_description' => 'The page you are looking for could not be found. Explore our free online tools instead.',
    'platforms' => $platforms ?? [],
])

@section('content')
    <div style="min-height: 60vh; display: flex; align-items: center; justify-content: center; padding: 40px 16px;">
        <div style="text-align: center; max-width: 560px;">
            <div style="font-size: 96px; font-weight: 800; line-height: 1; background: linear-gradient(135deg, #2563eb, #4f46e5); -webkit-background-clip: text; background-clip: text; color: transparent; font-family: 'Outfit', sans-serif;">
                404
            </div>
            <h1 style="font-size: 24px; font-weight: 700; color: #0f172a; margin: 16px 0 8px;">Page Not Found</h1>
            <p style="font-size: 15px; color: #64748b; line-height: 1.6; margin: 0 0 28px;">
                The page you are looking for doesn't exist or may have been moved.
                Try one of our popular free online tools below.
            </p>
            <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                <a href="/" style="display: inline-flex; align-items: center; gap: 8px; background: #2563eb; color: #fff; font-weight: 700; font-size: 14px; padding: 12px 24px; border-radius: 10px; text-decoration: none;">
                    <i class="fas fa-house"></i> Back to Home
                </a>
                <a href="/search?q=" style="display: inline-flex; align-items: center; gap: 8px; background: #eff6ff; color: #2563eb; font-weight: 700; font-size: 14px; padding: 12px 24px; border-radius: 10px; text-decoration: none; border: 1px solid #bfdbfe;">
                    <i class="fas fa-magnifying-glass"></i> Browse All Tools
                </a>
            </div>
        </div>
    </div>
@endsection
