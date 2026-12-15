<?php

namespace App\Services;

use App\Models\User;
use App\Models\Project;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class ProjectService
{
    public function create(array $data): Project
    {
        return Project::create($data);
    }

    public function store(array $data): Project
    {
        return Project::create($data);
    }

    public function edit(Project $project): Project
    {
         return $project;
    }

    public function update(Project $project, array $data): Project
    {
        $project->update($data);

        return $project;
    }

    public function delete(Project $project): void
    {
        if ($project->tickets()->exists()) {
            throw ValidationException::withMessages([
                'project' => 'Cannot delete a project that has tickets.',
            ]);
        }

        $project->delete();
    }

    public function getVisibleTo(User $user): Collection
    {   
        return $this->visibleProjectsQuery($user)
            ->latest()
            ->get();
    }

    public function getForTicketForm(User $user): Collection
    {
        return $this->visibleProjectsQuery($user)
            ->with(['users' => fn ($query) => $query->where('role', 'user'),])
            ->latest()
            ->get();
    }

    private function visibleProjectsQuery(User $user)
    {
        $query = Project::query();

        if (! $user->isAdmin()) { 
            $query->whereHas('users', fn ($query) => $query->where('users.id', $user->id));
        }

       return $query;
    }
}

