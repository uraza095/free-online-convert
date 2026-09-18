@extends('layouts.app', ['title' => $platform['label'].'s', 'platforms' => $platforms])

@section('content')
    @php
        $isCalculator = true;
        $icons = [
            'basic' => 'fa-calculator',
            'scientific' => 'fa-square-root-variable',
            'bmi' => 'fa-heart-pulse',
            'body-fat' => 'fa-weight-scale',
            'calorie' => 'fa-utensils',
            'mortgage' => 'fa-house-chimney',
            'loan' => 'fa-hand-holding-dollar',
            'investment' => 'fa-chart-line',
            'retirement' => 'fa-umbrella-beach',
            'percentage' => 'fa-percent',
            'age' => 'fa-hourglass-half',
            'date-difference' => 'fa-calendar-days',
            'time-zone' => 'fa-clock',
            'length' => 'fa-ruler',
            'weight' => 'fa-weight',
            'temperature' => 'fa-thermometer-half',
        ];

        $colors = [
            'calculator' => 'linear-gradient(135deg, #06b6d4 0%, #7c3aed 100%)',
        ];
        $pColor = $colors[$platform['key']] ?? 'var(--primary)';
    @endphp

    <style>
        .headerSection { margin-bottom: 40px; }
        .platformBadge { display: inline-block; background: {{ $pColor }}; width: 40px; height: 4px; border-radius: 2px; margin-bottom: 12px; }
        .searchBox { position: relative; max-width: 600px; margin-top: 24px; }
        .searchBox i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none; }
        .search { width: 100%; padding: 16px 20px 16px 50px; border: 1px solid var(--border); border-radius: 14px; font-size: 15px; outline: none; background: #fff; transition: all 0.2s ease; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); }
        .search:focus { border-color: var(--primary); box-shadow: 0 10px 15px -3px rgba(79,70,229,0.1); }
        .toolIcon { width: 48px; height: 48px; background: #f8fafc; border-radius: 12px; display:flex; align-items:center; justify-content:center; font-size:20px; color:var(--primary); margin-bottom:20px; transition: all 0.3s ease; }
        .toolCard:hover .toolIcon { background: var(--primary); color: #fff; transform: scale(1.1) rotate(-5deg); }
    </style>

    <div class="headerSection">
        <div class="platformBadge"></div>
        <h1>{{ $platform['label'] }}s</h1>
        <p class="sub">{{ $platform['description'] }}</p>

        <div class="searchBox">
            <i class="fas fa-search"></i>
            <input id="toolSearch" class="search" placeholder="Search for a calculator..." />
        </div>
    </div>

    <div class="grid" id="toolsGrid">
        @foreach ($platform['tools'] as $tool)
            @php
                $iconClass = 'fa-calculator';
                foreach ($icons as $key => $val) {
                    if (str_contains($tool['slug'], $key)) {
                        $iconClass = $val;
                        break;
                    }
                }
            @endphp
            <a class="card toolCard" href="/{{ $tool['slug'] }}" data-search="{{ strtolower($tool['label'].' '.$platform['label']) }}">
                <div class="toolIcon"><i class="fas {{ $iconClass }}"></i></div>
                <div class="cardTitle">
                    {{ $tool['label'] }}
                    <i class="fas fa-arrow-right" style="margin-left: auto; font-size: 12px; opacity: 0; transition: 0.3s; transform: translateX(-10px);"></i>
                </div>
                <p class="cardDesc">Free online calculator for {{ strtolower($tool['label']) }}.</p>
                <style>
                    .toolCard:hover .cardTitle i { opacity: 0.3; transform: translateX(0); }
                </style>
            </a>
        @endforeach
    
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_5d739c72" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Results
            </button>
            <button type="button" id="btnResetTool_5d739c72" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

    <script>
        (function(){
            const input = document.getElementById('toolSearch');
            const grid = document.getElementById('toolsGrid');
            if (!input || !grid) return;
            input.addEventListener('input', function(){
                const q = this.value.trim().toLowerCase();
                Array.from(grid.querySelectorAll('.card')).forEach(function(card){
                    const s = (card.getAttribute('data-search')||'');
                    card.style.display = q === '' || s.indexOf(q) !== -1 ? '' : 'none';
                });
            });
        })();
    
    const btnSubmit = document.getElementById('btnSubmitTool_5d739c72');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            window.dispatchEvent(new Event('resize'));
        });
    }
    const btnReset = document.getElementById('btnResetTool_5d739c72');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            
        });
    }
</script>
@endsection
