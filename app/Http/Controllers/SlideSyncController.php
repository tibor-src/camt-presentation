<?php

namespace App\Http\Controllers;

use App\Slides\Deck;
use App\Slides\SlideSync;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

class SlideSyncController extends Controller
{
    public function show(Deck $deck): JsonResponse
    {
        return response()->json([
            'n' => $this->stored($deck),
        ]);
    }

    public function update(Request $request, Deck $deck): JsonResponse
    {
        $number = $request->integer('n');

        if ($deck->find($number) === null) {
            throw ValidationException::withMessages([
                'n' => 'Slide is outside the deck.',
            ]);
        }

        Cache::forever(SlideSync::CACHE_KEY, $number);

        return response()->json(['n' => $number]);
    }

    private function stored(Deck $deck): ?int
    {
        $number = Cache::get(SlideSync::CACHE_KEY);

        if (! is_int($number) && ! is_numeric($number)) {
            return null;
        }

        $number = (int) $number;

        return $deck->find($number) === null ? null : $number;
    }
}
