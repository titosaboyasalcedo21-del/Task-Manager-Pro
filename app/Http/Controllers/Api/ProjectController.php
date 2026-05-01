<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = $request->user()
            ->projects()
            ->withCount('tasks')
            ->with('tasks')
            ->latest()
            ->get();

        return ProjectResource::collection($projects);
    }

    public function store(StoreProjectRequest $request)
    {
        $project = $request->user()->projects()->create($request->validated());

        return response()->json([
            'data'    => new ProjectResource($project),
            'message' => 'Proyecto creado correctamente',
        ], 201);
    }

    public function show(Request $request, Project $project)
    {
        $this->authorize_owner($project, $request->user());

        $project->load(['tasks' => fn($q) => $q->orderBy('order')]);

        return new ProjectResource($project);
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $this->authorize_owner($project, $request->user());

        $project->update($request->validated());

        return response()->json([
            'data'    => new ProjectResource($project->fresh('tasks')),
            'message' => 'Proyecto actualizado',
        ]);
    }

    public function destroy(Request $request, Project $project)
    {
        $this->authorize_owner($project, $request->user());

        $project->delete();

        return response()->json(['message' => 'Proyecto eliminado']);
    }

    private function authorize_owner(Project $project, $user): void
    {
        if ($project->user_id !== $user->id) {
            abort(403, 'No tienes permiso para esta acción.');
        }
    }
}
