<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Models\Project;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class ProjectMemberService
{
    public function addMember(Project $project, array $data): void
    {
        $user = User::findOrFail($data['user_id']);

        if ($user->isAdmin()) {
            throw ValidationException::withMessages([
                'user_id' => 'Admins cannot be added as project members.',
            ]);
        }

        $project->users()->syncWithoutDetaching([$user->id]);
    }

    public function removeMember(Project $project, int $userId): void
    {
        $user = User::findOrFail($userId);

        $hasOpenAssignedTickets = $project->tickets()
            ->where('assigned_to', $user->id)
            ->whereNotIn('status', [
                TicketStatus::RESOLVED->value,
                TicketStatus::CLOSED->value,
            ])
            ->exists();

        if ($hasOpenAssignedTickets) {
            throw ValidationException::withMessages([
                'user' => 'Cannot remove a member who has open assigned tickets.',
            ]);

        }

        $project->users()->detach($user->id);
    }

    public function getMembers(Project $project): array
    {
        return [
            'members' => $project->users()->get(),
            'availableUsers' => User::where('role', '!=', 'admin')
                ->whereDoesntHave('projects', function ($query) use ($project) {
                    $query->where('projects.id', $project->id);
                })
                ->get(),
        ];
    }
}
