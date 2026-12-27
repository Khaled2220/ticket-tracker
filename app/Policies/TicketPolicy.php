<?php

namespace App\Policies;

use App\Enums\TicketStatus;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Ticket $ticket): bool
    {
        return  $user->isAdmin() || $ticket->project->users()->where('users.id', $user->id)->exists();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, ?int $projectId = null): bool
    {
        return $user->isAdmin() || ( $user->isManager() && ( 
            $projectId === null ? $user->projects()->exists() : $user->projects()->whereKey($projectId)->exists())
        );
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Ticket $ticket): bool
    {
        return $ticket->status !== TicketStatus::CLOSED && (
            $user->isAdmin() || ($user->isManager() && $ticket->project->users()
                ->where('users.id', $user->id)
                ->exists())
        );
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->isAdmin() || ($user->isManager() && $ticket->project->users()
                ->where('users.id', $user->id)
                ->exists());
    }

    public function updateStatus(User $user, Ticket $ticket): bool
    {
        $isProjectMember = $ticket->project->users()
            ->where('users.id', $user->id)
            ->exists();

        if ($ticket->status === TicketStatus::CLOSED) {
            return $user->isAdmin() || ($user->isManager() && $isProjectMember);
        }

        return $user->isAdmin() || ($user->isManager() && $isProjectMember) || ($user->isUser() && $isProjectMember && $ticket->assigned_to === $user->id);
    }
}     
 