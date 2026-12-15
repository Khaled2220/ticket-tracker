<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    public function __construct(private AuthService $authService) 
    {
        //
    }

    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        return $this->authService->isEmailVerified($request->user())
            ? redirect()->intended(route('projects.index', absolute: false))
            : view('auth.verify-email');
    }
}
