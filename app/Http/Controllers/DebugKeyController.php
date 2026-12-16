<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DebugKeyController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        Log::info('[key]', [
            'key' => $request->input('key'),
            'keyCode' => $request->input('keyCode'),
            'view' => $request->input('view'),
        ]);

        return response()->json(['ok' => true]);
    }
}
