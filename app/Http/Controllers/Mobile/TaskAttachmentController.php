<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use App\Models\ProductionTask;
use App\Models\TaskAttachment;
use App\Models\TaskStatusHistory;
use Illuminate\Http\Request;

class TaskAttachmentController extends Controller
{
    public function store(Request $request, ProductionTask $task)
    {
        $this->authorize('attach', $task);

        $validated = $request->validate([
            'type' => ['required', 'in:photo,before,after,defect,document'],
            'file' => ['required', 'file', 'max:10240'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $path = $request->file('file')->store('task-attachments', 'public');

        TaskAttachment::create([
            'production_task_id' => $task->id,
            'user_id' => auth()->id(),
            'type' => $validated['type'],
            'file_path' => $path,
            'comment' => $validated['comment'] ?? null,
        ]);

        TaskStatusHistory::create([
            'production_task_id' => $task->id,
            'user_id' => auth()->id(),
            'old_status' => $task->status,
            'new_status' => $task->status,
            'action' => 'attachment_uploaded',
            'comment' => 'Работник загрузил вложение',
        ]);

        return back()->with('success', 'Файл загружен');
    }
}
