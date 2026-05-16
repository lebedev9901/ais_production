<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskStatusHistory extends Model
{
    protected $fillable = [
        'production_task_id',
        'user_id',
        'old_status',
        'new_status',
        'action',
        'comment',
    ];

    public function task()
    {
        return $this->belongsTo(ProductionTask::class, 'production_task_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getOldStatusLabel(): string
{
    return $this->getStatusLabel($this->old_status);
}

public function getNewStatusLabel(): string
{
    return $this->getStatusLabel($this->new_status);
}

private function getStatusLabel(?string $status): string
{
    return match ($status) {
        null => '—',
        'created' => 'Создано',
        'assigned_to_master' => 'Назначено мастеру',
        'assigned_to_worker' => 'Назначено работнику',
        'in_progress' => 'В работе',
        'completed_by_worker' => 'Выполнено работником',
        'closed' => 'Закрыто',
        'returned' => 'Возврат на доработку',
        default => $status,
    };
}

public function getActionLabel(): string
{
    return match ($this->action) {
        'created' => 'Создание задания',
        'created_by_master' => 'Создание мастером',
        'started' => 'Начало работы',
        'completed' => 'Завершение работы',
        'assigned_worker' => 'Назначение работника',
        'returned' => 'Возврат на доработку',
        'closed' => 'Закрытие задания',
        'accepted_by_master' => 'Приёмка мастером',
        'attachment_uploaded' => 'Загрузка вложения',
        'comment_added' => 'Комментарий',
        'status_changed_by_drag' => 'Изменение статуса на доске',
        default => $this->action,
    };
}
}
