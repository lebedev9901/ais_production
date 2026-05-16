<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskAttachment extends Model
{
    protected $fillable = [
        'production_task_id',
        'user_id',
        'type',
        'file_path',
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

    public function getUrl(): string
    {
        return asset('storage/' . $this->file_path);
    }
}
