<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
{
    if ($request->user()->hasVerifiedEmail()) {
        return $this->redirectByRole($request);
    }

    if ($request->user()->markEmailAsVerified()) {
        event(new Verified($request->user()));
    }

    return $this->redirectByRole($request);
}

private function redirectByRole(EmailVerificationRequest $request): RedirectResponse
{
    return $request->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')->with('verified', 1)
        : redirect()->route('staff.dashboard')->with('verified', 1);
}
}
