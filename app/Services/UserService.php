<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserService
{
    public function create(array $data): User
    {
        return User::create($data);
    }

    public function update(User $user, array $data): User
    {
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return $user;
    }

    public function delete(User $user): void
    {
        if ($user->createdTickets()->exists() || $user->comments()->exists()) {
            throw ValidationException::withMessages([
                'user' => 'Cannot delete a user who has created tickets or comments.',
            ]);
        }

        $user->delete();
    }

    public function getAll(): LengthAwarePaginator
    {
        return User::latest()->paginate(10);
    }
}
