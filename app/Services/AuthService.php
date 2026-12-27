<?php

namespace App\Services;

use Illuminate\Auth\Events\Verified;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\Auth\LoginRequest;

class AuthService
{
    // Web 
    public function loginWeb(LoginRequest $request): void
    {
        $request->authenticate();

        $request->session()->regenerate();
    }

    public function logoutWeb(Request $request): void
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
    }

    // API 
    public function loginApi(array $credentials): array
    {
        if (! Auth::guard('web')->attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $user = Auth::user();

        $token = $user->createToken('api-token')->plainTextToken;

        Auth::logout();

        return [
            'message' => 'Login successful.',
            'user' => $user,
            'token' => $token,
        ];
    }

    public function logoutApi(User $user): void
    {
        $user->currentAccessToken()?->delete();
    }

    public function confirmPassword(Request $request): void
    {
        if (! Auth::guard('web')->validate([
            'email' => $request->user()->email,
            'password' => $request->password,
        ])) 
        
        {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        $request->session()->put('auth.password_confirmed_at', time());
    }

    public function sendVerificationNotification(User $user): void
    {
        if (! $user->hasVerifiedEmail()) {
            $user->sendEmailVerificationNotification();
        }
    }

    public function isEmailVerified(User $user): bool
    {
         return $user->hasVerifiedEmail();
    }

    public function resetPassword(array $data): string
    {
            return Password::reset($data,
                function (User $user) use ($data) {
                    $user->forceFill([
                        'password' => $data['password'],
                        'remember_token' => Str::random(60),
                    ])->save();

                event(new PasswordReset($user));
            }
        );
    }

    public function updatePassword(User $user, array $data): void
    {
        $user->update(['password' => $data['password'],]);
    }

    public function sendPasswordResetLink(array $data): string
    {
        return Password::sendResetLink($data);
    }

    public function verifyEmail(User $user): void
    {
        if (! $user->hasVerifiedEmail() && $user->markEmailAsVerified()) {
            event(new Verified($user));
        }
    }

}