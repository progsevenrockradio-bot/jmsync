<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreProjectRequest;
use App\Http\Requests\Api\UpdateProjectRequest;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): JsonResponse { return response()->json(Project::with('category:id,name,slug')->orderBy('order')->latest()->paginate($request->integer('per_page', 20))); }
    public function show(Project $project): JsonResponse { return response()->json($project->load('category:id,name,slug')); }
    public function store(StoreProjectRequest $request): JsonResponse { return response()->json(Project::create($request->validated())->fresh('category:id,name,slug'), 201); }
    public function update(UpdateProjectRequest $request, Project $project): JsonResponse { $project->update($request->validated()); return response()->json($project->fresh('category:id,name,slug')); }
}
