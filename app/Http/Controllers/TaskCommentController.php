<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\ProductionTask;
use App\Models\TaskComment;
use App\Models\TaskStatusHistory;
use Illuminate\Http\Request;

class TaskCommentController extends Controller
{
     public function store(Request $request, ProductionTask $task)
    {
        $this->authorize('comment', $task);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        TaskComment::create([
            'production_task_id' => $task->id,
            'user_id' => auth()->id(),
            'message' => $validated['message'],
        ]);

        TaskStatusHistory::create([
            'production_task_id' => $task->id,
            'user_id' => auth()->id(),
            'old_status' => $task->status,
            'new_status' => $task->status,
            'action' => 'comment_added',
            'comment' => 'Добавлен комментарий',
        ]);

        $recipientId = auth()->id() === $task->worker_id
            ? $task->master_id
            : $task->worker_id;

        if ($recipientId) {
            Notification::create([
                'user_id' => $recipientId,
                'type' => 'task_comment',
                'title' => 'Новый комментарий',
                'message' => $task->title,
                'url' => $this->getTaskUrl($task, $recipientId),
            ]);
        }

        return back()->with('success', 'Комментарий добавлен');
    }

    private function checkAccess(ProductionTask $task): void
    {
        $user = auth()->user();

        if ($user->role === 'worker' && $task->worker_id !== $user->id) {
            abort(403);
        }

        if ($user->role === 'master' && $task->master_id !== $user->id) {
            abort(403);
        }

        if (in_array($user->role, ['admin', 'global_manager'], true)) {
            return;
        }
    }

    private function getTaskUrl(ProductionTask $task, int $recipientId): string
    {
        if ($task->worker_id === $recipientId) {
            return route('mobile.tasks.show', $task);
        }

        return route('master.tasks.show', $task);
    }
}
