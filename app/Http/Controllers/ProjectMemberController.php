<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectMemberRequest;
use App\Http\Requests\DestroyProjectMemberRequest;
use App\Models\Project;
use App\Services\ProjectMemberService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectMemberController extends Controller
{
    public function __construct(private ProjectMemberService $projectMemberService) 
    {
        //
    }

    public function index(Project $project): View
    {
        $data = $this->projectMemberService->getMembers($project);

        return view('projects.members', [
            'project' => $project,
            'members' => $data['members'],
            'availableUsers' => $data['availableUsers'],
        ]);
    }

    public function store(StoreProjectMemberRequest $request, Project $project): RedirectResponse 
    {
        $this->projectMemberService->addMember($project, $request->validated());

        return redirect()->route('projects.members', $project)
            ->with('success', 'Project member added successfully.');
    }

    public function destroy(DestroyProjectMemberRequest $request, Project $project, int $user): RedirectResponse 
    {
        $this->projectMemberService->removeMember($project, $user);

        return redirect()->route('projects.members', $project)
            ->with('success', 'Project member removed successfully.');
    }
}
