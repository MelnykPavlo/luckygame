<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class UserService
{
    protected LinkService $linkService;

    public function __construct(LinkService $linkService)
    {
        $this->linkService = $linkService;
    }

    public function getUser(string $key, string $value): User|null
    {
        return User::where($key, $value)->first();
    }

    public function createUser(array $data): User
    {
        try {
            $username = $data['username'];
            $phone = $data['phone'];
            $user = $this->getUser('phone', $phone);
            if (!$user) {
                $user = User::create(compact(['username', 'phone']));
            } elseif ($user->username != $username) {
                $user->update(compact('username'));
            }
            return $user;
        } catch (\Throwable $e) {
            Log::error('User creation error: ' . $e->getMessage());
            throw new \RuntimeException('Failed to create or update user.');
        }
    }
}
