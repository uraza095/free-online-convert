<?php

namespace App\Http\Controllers;

use App\Models\Platform;
use App\Models\Tool;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Throwable;

class HealthFitnessCalculatorController extends Controller
{
    /**
     * Unified show/render method for health & fitness calculator tools.
     */
    public function show(Request $request, string $slug)
    {
        $platform = null;
        try {
            $platforms = Cache::remember('global_platforms_data', 3600, function () {
                return Platform::with('tools')->orderBy('sort_order')->get()->toArray();
            });
        } catch (Throwable) {
            $platforms = [];
        }

        if (empty($platforms)) {
            $platforms = config('social_tools', []);
        }

        foreach ($platforms as $p) {
            if (($p['key'] ?? null) === 'health-and-fitness-calculators') {
                $platform = $p;
                break;
            }
        }

        $toolModel = Tool::query()
            ->with(['platform', 'imageStyleCategory'])
            ->where('slug', $slug)
            ->first();

        if (! $toolModel) {
            abort(404);
        }

        $candidateViews = [
            'tools.health-and-fitness-calculators.' . $slug,
            'tools.health-and-fitness-calculators.' . str_replace('-calculator', '', $slug),
            'tools.calculator.' . $slug,
            'tools.calculator.' . str_replace('-calculator', '', $slug),
        ];

        $viewName = null;
        foreach ($candidateViews as $candidate) {
            if (View::exists($candidate)) {
                $viewName = $candidate;
                break;
            }
        }

        $toolUiHtml = null;
        if ($viewName) {
            $toolArray = [
                'slug' => $toolModel->slug,
                'label' => $toolModel->label,
            ];
            $sections = View::make($viewName, [
                'platforms' => $platforms,
                'platform' => $platform ?: [
                    'key' => 'health-and-fitness-calculators',
                    'label' => 'Health and fitness calculators',
                    'description' => 'Accurate health, body composition, nutrition, and workout fitness calculators.',
                    'tools' => [],
                ],
                'tool' => $toolArray,
                'toolRecord' => $toolModel,
            ])->renderSections();

            $toolUiHtml = $sections['content'] ?? null;
        }

        return view('tool-preview', [
            'platforms' => $platforms,
            'tool' => $toolModel,
            'toolUiHtml' => $toolUiHtml,
        ]);
    }

    /**
     * Unified calculation endpoint for health and fitness tools (if needed for API/AJAX calculations).
     */
    public function calculate(Request $request, string $slug): JsonResponse
    {
        $inputs = $request->all();

        return response()->json([
            'ok' => true,
            'slug' => $slug,
            'result' => [],
        ]);
    }
}
