<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id', 'title', 'description',
        'status', 'priority', 'due_date', 'order',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    protected $appends = ['is_overdue'];

    // Relación
    public function project(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    // Accessor
    public function getIsOverdueAttribute(): bool
    {
        if (!$this->due_date || $this->status === 'done') return false;
        return $this->due_date->isPast();
    }
}