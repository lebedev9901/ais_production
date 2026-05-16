<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_id',
        'created_by',
        'master_id',
        'worker_id',
        'number',
        'title',
        'description',
        'status',
        'priority',
        'planned_at',
        'started_at',
        'completed_at',
        'closed_at',
        'team_id',
    ];

    protected $casts = [
        'planned_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function master()
    {
        return $this->belongsTo(User::class, 'master_id');
    }

    public function worker()
    {
        return $this->belongsTo(User::class, 'worker_id');
    }

    public function histories()
    {
        return $this->hasMany(TaskStatusHistory::class);
    }

    public function getStatusLabel(): string
    {
        return match ($this->status) {
            'created' => 'Создано',
            'assigned_to_master' => 'Назначено мастеру',
            'assigned_to_worker' => 'Назначено работнику',
            'in_progress' => 'В работе',
            'completed_by_worker' => 'Выполнено работником',
            'closed' => 'Закрыто',
            'returned' => 'Возврат',
            default => $this->status,
        };
    }

    public function getStatusClass(): string
    {
        return match ($this->status) {
            'created' => 'badge-gray',
            'assigned_to_master',
            'assigned_to_worker' => 'badge-blue',
            'in_progress' => 'badge-orange',
            'completed_by_worker',
            'closed' => 'badge-green',
            'returned' => 'badge-red',
            default => 'badge-gray',
        };
    }

    public function getPriorityLabel(): string
    {
        return match ($this->priority) {
            'low' => 'Низкий',
            'normal' => 'Обычный',
            'high' => 'Высокий',
            'urgent' => 'Срочный',
            default => $this->priority,
        };
    }

    public function getPriorityClass(): string
    {
        return match ($this->priority) {
            'low' => 'badge-gray',
            'normal' => 'badge-blue',
            'high' => 'badge-orange',
            'urgent' => 'badge-red',
            default => 'badge-gray',
        };
    }

    public function getExecutionDurationInMinutes(): ?int
    {
        if (! $this->started_at || ! $this->completed_at) {
            return null;
        }

        return $this->started_at->diffInMinutes($this->completed_at);
    }

    public function getExecutionDurationLabel(): string
    {
        $minutes = $this->getExecutionDurationInMinutes();

        if ($minutes === null) {
            return '—';
        }

        $hours = intdiv($minutes, 60);
        $remainingMinutes = $minutes % 60;

        if ($hours > 0) {
            return $hours . ' ч ' . $remainingMinutes . ' мин';
        }

        return $remainingMinutes . ' мин';
    }

    public function attachments()
    {
        return $this->hasMany(TaskAttachment::class);
    }

    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }

    public function canMoveToStatus(string $status): bool
    {
        $allowed = [
            'created' => [
                'assigned_to_master',
                'assigned_to_worker',
            ],

            'assigned_to_master' => [
                'assigned_to_worker',
            ],

            'assigned_to_worker' => [
                'in_progress',
                'returned',
            ],

            'in_progress' => [
                'completed_by_worker',
                'returned',
            ],

            'completed_by_worker' => [
                'closed',
                'returned',
            ],

            'returned' => [
                'assigned_to_worker',
                'in_progress',
            ],

            'closed' => [],
        ];

        return in_array($status, $allowed[$this->status] ?? [], true);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
