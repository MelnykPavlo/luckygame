<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Services\UserService;
use App\Services\LinkService;
use Illuminate\Support\Facades\Log;

class LinkController extends Controller
{
    protected UserService $userService;
    protected LinkService $linkService;

    public function __construct(UserService $userService, LinkService $linkService)
    {
        $this->userService = $userService;
        $this->linkService = $linkService;
    }

    public function dashboard(Request $request): Factory|View
    {
        $user = $request->attributes->get('user');
        return view('dashboard', compact('user'));
    }

    public function generateLink(Request $request): RedirectResponse
    {
        try {
            $token = $this->linkService->generateLink($request->attributes->get('user'));
            return redirect()->route('main', compact('token'));
        } catch (\Throwable $e) {
            Log::error('Generate link error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to generate link.');
        }
    }

    public function destroyLink(Request $request): RedirectResponse
    {
        try {
            $this->linkService->destroyLink($request->attributes->get('user'));
            return redirect()->route('main');
        } catch (\Throwable $e) {
            Log::error('Destroy link error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to deactivate link.');
        }
    }
}
