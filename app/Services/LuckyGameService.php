<?php

namespace App\Services;

use App\Models\LuckyHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class LuckyGameService
{
    public function getResult(): array
    {
        try {
            $number = random_int(1, 1000);
            $isWin = $number % 2 === 0;
            $amount = 0;
            if ($isWin) {
                if ($number > 900) {
                    $amount = $number * 0.7;
                } elseif ($number > 600) {
                    $amount = $number * 0.5;
                } elseif ($number > 300) {
                    $amount = $number * 0.3;
                } else {
                    $amount = $number * 0.1;
                }
                $amount = round($amount, 2);
            }
            return [
                'number' => $number,
                'is_win' => $isWin,
                'amount' => $amount,
            ];
        } catch (\Throwable $e) {
            Log::error('Get game result error: ' . $e->getMessage());
            throw new \RuntimeException('Failed to get game result.');
        }
    }

    public function createRecord(User $user): LuckyHistory
    {
        try {
            return $user->luckyHistories()->create($this->getResult());
        } catch (\Throwable $e) {
            Log::error('Create lucky history error: ' . $e->getMessage());
            throw new \RuntimeException('Failed to create lucky game record.');
        }
    }

    public function getHistory(User $user, $limit = 3): Collection
    {
        try {
            return $user->luckyHistories()->orderByDesc('created_at')->limit($limit)->get();
        } catch (\Throwable $e) {
            Log::error('Get lucky history error: ' . $e->getMessage());
            throw new \RuntimeException('Failed to fetch lucky history.');
        }
    }
}
