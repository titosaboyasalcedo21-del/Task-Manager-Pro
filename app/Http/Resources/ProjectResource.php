<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                    => $this->id,
            'name'                  => $this->name,
            'description'           => $this->description,
            'color'                 => $this->color,
            'progress'              => $this->progress,
            'tasks_count'           => $this->tasks_count ?? $this->tasks->count(),
            'tasks_count_by_status' => $this->tasks_count_by_status,
            'tasks'                 => TaskResource::collection($this->whenLoaded('tasks')),
            'created_at'            => $this->created_at->format('Y-m-d'),
        ];
    }
}
