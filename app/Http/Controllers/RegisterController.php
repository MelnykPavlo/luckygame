<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterFormRequest;
use App\Services\UserService;
use App\Services\LinkService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    protected UserService $userService;
    protected LinkService $linkService;

    public function __construct(UserService $userService, LinkService $linkService)
    {
        $this->userService = $userService;
        $this->linkService = $linkService;
    }

    public function registerForm(Request $request): Factory|View
    {
        $token = $request->input('token');
        return view('main', compact('token'));
    }

    public function register(RegisterFormRequest $request): RedirectResponse
    {
        try {
            $user = $this->userService->createUser($request->validated());
            $token = $this->linkService->generateLink($user);
            return redirect()->route('main', compact('token'));
        } catch (\Throwable $e) {
            Log::error('Register error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Registration failed. Please try again.');
        }
    }
}
