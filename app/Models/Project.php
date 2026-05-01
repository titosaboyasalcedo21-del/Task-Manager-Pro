<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'description', 'color'];

    protected $appends = ['progress', 'tasks_count_by_status'];

    // Relaciones
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tasks(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Task::class)->orderBy('order');
    }

    // Accessor calculado desde la colección en memoria (sin N+1 queries)
    public function getProgressAttribute(): int
    {
        $tasks = $this->tasks; // usa colección ya cargada
        $total = $tasks->count();
        if ($total === 0) return 0;
        $done = $tasks->where('status', 'done')->count();
        return (int) round(($done / $total) * 100);
    }

    public function getTasksCountByStatusAttribute(): array
    {
        $tasks = $this->tasks; // usa colección ya cargada
        return [
            'pending'     => $tasks->where('status', 'pending')->count(),
            'in_progress' => $tasks->where('status', 'in_progress')->count(),
            'done'        => $tasks->where('status', 'done')->count(),
        ];
    }
}