<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use App\Models\User;

class ProfileService
{
    public function update(Request $request, array $data): void
    {
        $user = $request->user();

        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();
    }

    public function delete(Request $request):void
    {
        $user = $request->user();

        if ($user->createdTickets()->exists() || $user->comments()->exists()) {
            throw ValidationException::withMessages([
                'profile' => 'Cannot delete an account that has related tickets or comments.',
            ]);
        }
    
        Auth::guard('web')->logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    public function getCurrentUser(Request $request): User
    {
        return $request->user();
    }
}