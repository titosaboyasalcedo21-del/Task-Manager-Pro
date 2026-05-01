<?php
namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string|max:2000',
            'status'      => 'sometimes|nullable|in:pending,in_progress,done',
            'priority'    => 'sometimes|nullable|in:low,medium,high',
            'due_date'    => 'sometimes|nullable|date|after_or_equal:today',
            'order'       => 'sometimes|nullable|integer|min:0',
        ];
    }
}
