<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function index()
    {
        $categories = config('social_tools');
        
        return response()->json([
            'status' => 'success',
            'data' => $categories
        ]);
    }
}
