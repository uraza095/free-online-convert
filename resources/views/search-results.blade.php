@extends('layouts.app', ['title' => 'Search Results - Free Online Convert', 'platforms' => $platforms])

@push('head')
<meta name="robots" content="noindex, follow">
<meta name="bingbot" content="noindex, follow">
<style>
  .search-page-wrap {
    max-width: 1100px;
    margin: 0 auto;
    padding: 30px 16px 60px;
  }

  .search-header-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 32px 24px;
    text-align: center;
    margin-bottom: 30px;
    box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.04);
  }

  .search-header-box h1 {
    font-size: 26px;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 10px;
  }

  .search-query-badge {
    background: #eff6ff;
    color: #2563eb;
    padding: 4px 14px;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 700;
    display: inline-block;
  }

  .search-results-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
  }

  .search-result-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 20px;
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
  }

  .search-result-card:hover {
    transform: translateY(-2px);
    border-color: #93c5fd;
    box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.08);
  }

  .search-card-cat {
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 6px;
  }

  .search-card-title {
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .search-card-title i {
    color: #2563eb;
    font-size: 13px;
    transition: transform 0.15s;
  }

  .search-result-card:hover .search-card-title i {
    transform: translateX(3px);
  }

  .search-card-desc {
    font-size: 13px;
    color: #64748b;
    line-height: 1.5;
    margin: 0;
  }

  .search-empty-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 50px 20px;
    text-align: center;
    color: #64748b;
  }

  @media(max-width: 900px) {
    .search-results-grid { grid-template-columns: repeat(2, 1fr); }
  }

  @media(max-width: 580px) {
    .search-results-grid { grid-template-columns: 1fr; }
    .search-header-box { padding: 24px 16px; }
    .search-header-box h1 { font-size: 22px; }
  }
</style>
@endpush

@section('content')
<div class="search-page-wrap">
  <div class="search-header-box">
    <h1>Search Results</h1>
    @if ($q !== '')
      <p style="margin: 0 0 12px; color: #64748b; font-size: 14px;">
        Found <strong style="color: #0f172a;">{{ count($results) }}</strong> tool{{ count($results) === 1 ? '' : 's' }} matching:
      </p>
      <div class="search-query-badge">&ldquo;{{ $q }}&rdquo;</div>
    @else
      <p style="margin: 0; color: #64748b; font-size: 14px;">Please enter a keyword in the search bar above to find tools.</p>
    @endif
  </div>

  @if (count($results) > 0)
    <div class="search-results-grid">
      @foreach ($results as $item)
        <a href="{{ $item['url'] }}" class="search-result-card">
          <div>
            <div class="search-card-cat">{{ $item['category'] }}</div>
            <div class="search-card-title">
              <span>{{ $item['label'] }}</span>
              <i class="fas fa-arrow-right"></i>
            </div>
            @if (!empty($item['description']))
              <p class="search-card-desc">{{ $item['description'] }}</p>
            @endif
          </div>
          <div style="margin-top: 14px; padding-top: 10px; border-top: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; font-size: 12px; font-weight: 700; color: #2563eb;">
            <span>Open Tool</span>
            <i class="fas fa-bolt" style="font-size: 11px; color: #f59e0b;"></i>
          </div>
        </a>
      @endforeach
    </div>
  @elseif ($q !== '')
    <div class="search-empty-card">
      <div style="width: 54px; height: 54px; margin: 0 auto 16px; border-radius: 14px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 22px;">
        <i class="fas fa-magnifying-glass"></i>
      </div>
      <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">No tools found for &ldquo;{{ $q }}&rdquo;</h3>
      <p style="font-size: 13.5px; margin: 0 0 20px; max-width: 420px; margin-left: auto; margin-right: auto; line-height: 1.5;">
        Try searching for broader keywords like <em>&quot;pdf&quot;</em>, <em>&quot;calculator&quot;</em>, <em>&quot;image&quot;</em>, or <em>&quot;convert&quot;</em>.
      </p>
      <a href="/" style="display: inline-flex; align-items: center; gap: 8px; background: #2563eb; color: #ffffff; padding: 9px 18px; border-radius: 8px; font-weight: 700; font-size: 13px; text-decoration: none;">
        <i class="fas fa-border-all"></i>
        <span>Browse All 580+ Tools</span>
      </a>
    </div>
  @endif
</div>
@endsection
