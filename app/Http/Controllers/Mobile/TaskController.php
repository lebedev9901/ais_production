<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\ProductionTask;
use App\Models\TaskStatusHistory;
use Illuminate\Http\Request;

class TaskController extends Controller
{
     public function index()
    {
        $teamIds = auth()->user()
            ->teams()
            ->pluck('teams.id');

        $tasks = ProductionTask::with('team')
            ->where(function ($query) use ($teamIds) {
                $query->where('worker_id', auth()->id())
                    ->orWhereIn('team_id', $teamIds);
            })
            ->latest()
            ->get();

        return view('mobile.tasks.index', compact('tasks'));
    }

    public function show(ProductionTask $task)
    {
        $this->authorize('view', $task);
        $task->load(['histories.user', 'attachments.user', 'comments.user']);


        $activities = collect();

        foreach ($task->histories as $history) {
            $activities->push([
                'title' => $history->getActionLabel(),
                'type' => 'comment',
                'user' => $history->user?->full_name ?? 'Система',
                'date' => $history->created_at,
                'meta' => $history->getOldStatusLabel() . ' → ' . $history->getNewStatusLabel(),
            ]);
        }

        foreach ($task->comments as $comment) {
            $activities->push([
                'title' => $history->comment ?? $history->getActionLabel(),
                'type' => 'comment',
                'user' => $comment->user?->full_name ?? 'Система',
                'date' => $comment->created_at,
                'meta' => 'Комментарий',
            ]);
        }

        foreach ($task->attachments as $attachment) {
            $activities->push([
                'type' => 'attachment',
                'title' => $attachment->comment ?? 'Загружено вложение',
                'user' => $attachment->user?->full_name ?? 'Система',
                'date' => $attachment->created_at,
                'meta' => 'Вложение: ' . $attachment->type,
                'url' => $attachment->getUrl(),
            ]);
        }

        $activities = $activities->sortByDesc('date');

        return view('mobile.tasks.show', compact('task', 'activities'));
    }

    public function start(ProductionTask $task)
    {
        $this->authorize('work', $task);

        if ($task->status !== 'assigned_to_worker') {
            return back()->withErrors([
                'task' => 'Это задание нельзя начать',
            ]);
        }
        $oldStatus = $task->status;
        $task->update([
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        TaskStatusHistory::create([
            'production_task_id' => $task->id,
            'user_id' => auth()->id(),
            'old_status' => $oldStatus,
            'new_status' => 'in_progress',
            'action' => 'started',
            'comment' => 'Работник начал работу',
        ]);

        return back()->with('success', 'Работа начата');
    }

    public function complete(ProductionTask $task)
    {
        $this->authorize('work', $task);

        if ($task->status !== 'in_progress') {
            return back()->withErrors([
                'task' => 'Это задание нельзя завершить',
            ]);
        }
        $oldStatus = $task->status;
        $task->update([
            'status' => 'completed_by_worker',
            'completed_at' => now(),
        ]);
        TaskStatusHistory::create([
            'production_task_id' => $task->id,
            'user_id' => auth()->id(),
            'old_status' => $oldStatus,
            'new_status' => 'completed_by_worker',
            'action' => 'completed',
            'comment' => 'Работник завершил работу',
        ]);

        if ($task->master_id) {
            Notification::create([
                'user_id' => $task->master_id,
                'type' => 'task_completed',
                'title' => 'Работник завершил задание',
                'message' => $task->title,
                'url' => route('master.tasks.show', $task),
            ]);
        }

        return back()->with('success', 'Работа завершена');
    }

  
}
