<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Models\User;
use App\Models\Ticket;
use App\Notifications\TicketAssignedNotification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TicketService
{
    public function create(User $user, array $data): Ticket
    {
        $data['created_by'] = $user->id;
        $data['status'] = TicketStatus::OPEN;

        $ticket = Ticket::create($data);

        if ($ticket->assigned_to) {
            $ticket->assignee->notify(
                new TicketAssignedNotification($ticket)
            );
        }

        return $ticket;
    }

    public function update(Ticket $ticket, array $data): Ticket
    {
        $previousAssignee = $ticket->assigned_to;

        $ticket->update($data);

        if ($ticket->assigned_to && $ticket->assigned_to !== $previousAssignee)
        {
            $ticket->assignee->notify(
                new TicketAssignedNotification($ticket)
            );
        }

        return $ticket;
    }

    public function updateStatus(Ticket $ticket, array $data): Ticket
    {
        $ticket->update(['status' => $data['status'],]);

        return $ticket;
    }

    public function delete(Ticket $ticket): void
    {
        $ticket->delete();
    }

    public function getVisibleTo(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = Ticket::query()->with(['project', 'creator', 'assignee']);

        if (! $user->isAdmin()) {
            $query->whereHas('project.users', function ($q) use ($user) {
                $q->where('users.id', $user->id);
            });
        }

        if (! empty($filters['project'])) {
            $query->where('project_id', $filters['project']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (! empty($filters['assignee'])) {
            $query->where('assigned_to', $filters['assignee']);
        }

        if (! empty($filters['search'])) {
            $query->where('title', 'like', '%' . $filters['search'] . '%');
        }

        return $query->latest()->paginate(10);
    }

    public function getDetails(Ticket $ticket): Ticket
    {
        return $this->loadRelations($ticket, ['project','creator','assignee','comments.user',]);
    }

    private function loadRelations(Ticket $ticket, array $relations = ['project','creator','assignee',]): Ticket 
    {
        return $ticket->load($relations);
    }
}
