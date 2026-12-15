<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Services\ProjectService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectController extends Controller
{
    public function __construct(private ProjectService $projectService) 
    {
        //
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $projects = $this->projectService->getVisibleTo($request->user());

        return ProjectResource::collection($projects);
    }
}
