<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdminAssetController extends Controller
{
    public function show(string $path): BinaryFileResponse
    {
        $path = str_replace('\\', '/', $path);

        if ($path === '' || str_contains($path, '..') || str_starts_with($path, '/')) {
            abort(404);
        }

        $baseDir = base_path('html');
        $baseDirReal = realpath($baseDir);
        if ($baseDirReal === false) {
            abort(404);
        }

        $baseDirReal = rtrim($baseDirReal, DIRECTORY_SEPARATOR);
        $candidatePath = $baseDirReal.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $path);
        $fullPath = realpath($candidatePath);
        if ($fullPath === false) {
            abort(404);
        }

        $basePrefix = $baseDirReal.DIRECTORY_SEPARATOR;
        if (strtolower(substr($fullPath, 0, strlen($basePrefix))) !== strtolower($basePrefix) || ! is_file($fullPath)) {
            abort(404);
        }

        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $contentType = match ($extension) {
            'css' => 'text/css; charset=utf-8',
            'js' => 'application/javascript; charset=utf-8',
            'json' => 'application/json; charset=utf-8',
            'svg' => 'image/svg+xml',
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'ico' => 'image/x-icon',
            'woff2' => 'font/woff2',
            'woff' => 'font/woff',
            'ttf' => 'font/ttf',
            'eot' => 'application/vnd.ms-fontobject',
            default => null,
        };

        return response()->file($fullPath, [
            'Cache-Control' => 'public, max-age=86400',
            ...($contentType ? ['Content-Type' => $contentType] : []),
        ]);
    }
}
