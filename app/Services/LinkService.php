<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class LinkService
{
    public function generateLink(User $user): string
    {
        try {
            $this->destroyLink($user);
            $token = (string)Str::uuid();
            $user->update([
                'token' => $token,
                'link_expires_at' => Carbon::now()->addDays(7),
                'is_link_active' => true
            ]);
            return $token;
        } catch (\Throwable $e) {
            Log::error('Generate link service error: ' . $e->getMessage());
            throw new \RuntimeException('Failed to generate link.');
        }
    }

    public function destroyLink(User $user): void
    {
        try {
            $user->luckyHistories()->delete();
            $user->update(['is_link_active' => false]);
        } catch (\Throwable $e) {
            Log::error('Destroy link service error: ' . $e->getMessage());
            throw new \RuntimeException('Failed to deactivate link.');
        }
    }
}
