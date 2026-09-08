<?php

namespace App\Console\Commands;

use App\Models\Tool;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:normalize-tool-slugs-command')]
#[Description('Normalize tool slugs with slashes to clean kebab-case')]
class NormalizeToolSlugsCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $slugMap = [
            'color/palette' => 'color-palette-generator',
            'color/gradient' => 'gradient-generator',
            'color/picker' => 'color-picker',
            'color/mixer' => 'color-mixer',
            'color/temperature' => 'color-temperature-converter',
            'color/hex-to-rgb' => 'hex-to-rgb-converter',
            'color/rgb-to-hex' => 'rgb-to-hex-converter',
            'color/cmyk-to-rgb' => 'cmyk-to-rgb-converter',
            'finance/auto-loan' => 'auto-loan-calculator',
            'finance/investment-return' => 'investment-return-calculator',
            'finance/stock' => 'stock-calculator',
            'finance/dividend' => 'dividend-calculator',
            'finance/fire' => 'fire-calculator',
            'finance/tax' => 'tax-calculator',
            'converter/acceleration-converter' => 'acceleration-converter',
            'converter/cm-to-feet-converter' => 'cm-to-feet-converter',
            'converter/cm-to-inches-converter' => 'cm-to-inches-converter',
            'converter/feet-to-inches-converter' => 'feet-to-inches-converter',
            'converter/feet-to-meters-converter' => 'feet-to-meters-converter',
            'converter/inches-to-cm-converter' => 'inches-to-cm-converter',
            'converter/inches-to-feet-converter' => 'inches-to-feet-converter',
            'converter/kg-to-pounds-converter' => 'kg-to-pounds-converter',
            'converter/liters-to-gallons-converter' => 'liters-to-gallons-converter',
            'converter/liters-to-ounces-converter' => 'liters-to-ounces-converter',
            'converter/liters-to-tons-converter' => 'liters-to-tons-converter',
            'converter/meters-to-feet-converter' => 'meters-to-feet-converter',
            'converter/mm-to-inches-converter' => 'mm-to-inches-converter',
            'converter/number-to-whatsapp' => 'number-to-whatsapp',
            'converter/number-to-words' => 'number-to-words',
            'converter/pounds-to-kg-converter' => 'pounds-to-kg-converter',
            'converter/stone-to-pounds-converter' => 'stone-to-pounds-converter',
            'converter/tons-to-liters-converter' => 'tons-to-liters-converter',
        ];

        $webPath = base_path('routes/web.php');
        $content = file_get_contents($webPath);

        // Pattern for /{prefix}/{tool}
        $pattern = '/Route::get\(\s*\'\/\{prefix\}\/([a-zA-Z0-9\-]+)\'[\s\S]*?\}\)->where\(\'prefix\',\s*\'[^\']+\'\);/';
        $replacement = "Route::get('/{prefix}/$1', function (string \$prefix) { return redirect('/$1', 301); })->where('prefix', 'calculator|converter|construction');";
        $content = preg_replace($pattern, $replacement, $content);

        // Pattern for explicit category prefixed routes e.g. Route::get('/finance/auto-loan', ...) or Route::get('/converter/...', ...) or Route::get('/color/...', ...)
        $explicitPrefixPattern = '/Route::get\(\s*\'\/(finance|converter|calculator|construction|colors|color|generator)\/([a-zA-Z0-9\-]+)\'[\s\S]*?\}\);/';
        $content = preg_replace_callback($explicitPrefixPattern, function ($matches) {
            $tool = $matches[2];
            $target = match($tool) {
                'gradient' => 'gradient-generator',
                'palette' => 'color-palette-generator',
                'picker' => 'color-picker',
                'mixer' => 'color-mixer',
                'temperature' => 'color-temperature-converter',
                'hex-to-rgb' => 'hex-to-rgb-converter',
                'rgb-to-hex' => 'rgb-to-hex-converter',
                'fire' => 'fire-calculator',
                'stock' => 'stock-calculator',
                'dividend' => 'dividend-calculator',
                'investment-return' => 'investment-return-calculator',
                'tax' => 'tax-calculator',
                default => $tool,
            };
            return "Route::get('/{$matches[1]}/{$tool}', function () { return redirect('/{$target}', 301); });";
        }, $content);

        file_put_contents($webPath, $content);
        $this->info("Tool slugs normalized successfully.");
    }
}


