<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request, Project $project)
    {
        $this->authorize_project($project, $request->user());

        $tasks = $project->tasks()->orderBy('order')->get();

        return TaskResource::collection($tasks);
    }

    public function store(StoreTaskRequest $request, Project $project)
    {
        $this->authorize_project($project, $request->user());

        $task = $project->tasks()->create($request->validated());

        return response()->json([
            'data'    => new TaskResource($task),
            'message' => 'Tarea creada correctamente',
        ], 201);
    }

    public function show(Request $request, Task $task)
    {
        $this->authorize_project($task->project, $request->user());
        return new TaskResource($task->load('project'));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorize_project($task->project, $request->user());
        $task->update($request->validated());

        return response()->json([
            'data'    => new TaskResource($task),
            'message' => 'Tarea actualizada',
        ]);
    }

    public function destroy(Request $request, Task $task)
    {
        $this->authorize_project($task->project, $request->user());
        $task->delete();

        return response()->json(['message' => 'Tarea eliminada']);
    }

    public function updateStatus(Request $request, Task $task)
    {
        $this->authorize_project($task->project, $request->user());

        $request->validate([
            'status' => 'required|in:pending,in_progress,done',
        ]);

        $task->update(['status' => $request->status]);

        return response()->json([
            'data'    => new TaskResource($task),
            'message' => 'Estado actualizado',
        ]);
    }

    public function updateOrder(Request $request, Task $task)
    {
        $this->authorize_project($task->project, $request->user());

        $request->validate(['order' => 'required|integer|min:0']);

        $task->update(['order' => $request->order]);

        return response()->json(['message' => 'Orden actualizado']);
    }

    private function authorize_project(Project $project, $user): void
    {
        if ($project->user_id !== $user->id) {
            abort(403, 'No tienes permiso para esta acción.');
        }
    }
}
