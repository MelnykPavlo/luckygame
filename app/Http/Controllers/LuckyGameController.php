<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use App\Services\LuckyGameService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LuckyGameController extends Controller
{
    protected UserService $userService;
    protected LuckyGameService $luckyGameService;

    public function __construct(UserService $userService, LuckyGameService $luckyGameService)
    {
        $this->userService = $userService;
        $this->luckyGameService = $luckyGameService;
    }

    public function play(Request $request): JsonResponse
    {
        try {
            $record = $this->luckyGameService->createRecord($request->attributes->get('user'));
            return response()->json(compact('record'));
        } catch (\Throwable $e) {
            Log::error('Lucky game play error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to play lucky game.'], 500);
        }
    }

    public function history(Request $request): JsonResponse
    {
        try {
            $records = $this->luckyGameService->getHistory($request->attributes->get('user'));
            return response()->json(compact('records'));
        } catch (\Throwable $e) {
            Log::error('Lucky game history error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to fetch history.'], 500);
        }
    }
}
