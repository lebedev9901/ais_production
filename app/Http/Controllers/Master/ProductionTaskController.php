<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\ProductionTask;
use App\Models\TaskStatusHistory;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class ProductionTaskController extends Controller
{
    public function index()
    {
        $siteId = auth()->user()->site_id;

        $tasks = ProductionTask::with(['worker', 'creator'])
            ->where('site_id', $siteId)
            ->where('master_id', auth()->id())
            ->latest()
            ->get();

        return view('master.tasks.index', compact('tasks'));
    }

    public function create()
    {
        $siteId = auth()->user()->site_id;

        $workers = User::where('site_id', $siteId)
            ->where('role', 'worker')
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();

        $teams = Team::where('site_id', $siteId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        

        return view('master.tasks.create', compact('workers', 'teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'worker_id' => ['nullable', 'exists:users,id'],
            'team_id' => ['nullable', 'exists:teams,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:low,normal,high,urgent'],
            'planned_at' => ['nullable', 'date'],
        ]);

        if (! empty($validated['worker_id']) && ! empty($validated['team_id'])) {
            return back()
                ->withErrors(['worker_id' => 'Нельзя одновременно назначить работника и команду'])
                ->withInput();
        }

        $status = (! empty($validated['worker_id']) || ! empty($validated['team_id']))
            ? 'assigned_to_worker'
            : 'assigned_to_master';

        $task = ProductionTask::create([
            'site_id' => auth()->user()->site_id,
            'created_by' => auth()->id(),
            'master_id' => auth()->id(),
            'worker_id' => $validated['worker_id'] ?? null,
            'team_id' => $validated['team_id'] ?? null,
            'number' => 'TASK-' . now()->format('YmdHis'),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => $status,
            'priority' => $validated['priority'],
            'planned_at' => $validated['planned_at'] ?? null,
        ]);

        TaskStatusHistory::create([
            'production_task_id' => $task->id,
            'user_id' => auth()->id(),
            'old_status' => null,
            'new_status' => $task->status,
            'action' => 'created_by_master',
            'comment' => 'Задание создано мастером',
        ]);

        if ($task->worker_id) {
            Notification::create([
                'user_id' => $task->worker_id,
                'type' => 'task_assigned',
                'title' => 'Новое задание',
                'message' => $task->title,
                'url' => route('mobile.tasks.show', $task),
            ]);
        }

        if ($task->team_id) {
            $task->load('team.workers');

            foreach ($task->team->workers as $worker) {
                Notification::create([
                    'user_id' => $worker->id,
                    'type' => 'task_assigned',
                    'title' => 'Новое командное задание',
                    'message' => $task->title,
                    'url' => route('mobile.tasks.show', $task),
                ]);
            }
        }

        return redirect()
            ->route('master.tasks.index')
            ->with('success', 'Задание создано');
    }

    public function show(ProductionTask $task)
    {
        $this->checkAccess($task);

        $task->load(['worker', 'creator', 'histories.user', 'attachments.user', 'comments.user']);

        $activities = collect();

        foreach ($task->histories as $history) {
            $activities->push([
                'type' => 'history',
                'title' => $history->comment ?? $history->getActionLabel(),
                'user' => $history->user?->full_name ?? 'Система',
                'date' => $history->created_at,
                'meta' => $history->getOldStatusLabel() . ' → ' . $history->getNewStatusLabel(),
            ]);
        }

        foreach ($task->comments as $comment) {
            $activities->push([
                'type' => 'comment',
                'title' => $history->comment ?? $history->getActionLabel(),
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


        $workers = User::where('site_id', auth()->user()->site_id)
            ->where('role', 'worker')
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();

        return view('master.tasks.show', compact('task', 'workers', 'activities'));
    }

    public function assignWorker(Request $request, ProductionTask $task)
    {
        $this->checkAccess($task);

        $validated = $request->validate([
            'worker_id' => ['required', 'exists:users,id'],
        ]);

        $oldStatus = $task->status;

        $task->update([
            'worker_id' => $validated['worker_id'],
            'status' => 'assigned_to_worker',
        ]);

        TaskStatusHistory::create([
            'production_task_id' => $task->id,
            'user_id' => auth()->id(),
            'old_status' => $oldStatus,
            'new_status' => 'assigned_to_worker',
            'action' => 'assigned_worker',
            'comment' => 'Мастер назначил работника',
        ]);

        Notification::create([
            'user_id' => $task->worker_id,
            'type' => 'task_assigned',
            'title' => 'Вам назначено задание',
            'message' => $task->title,
            'url' => route('mobile.tasks.show', $task),
        ]);

        return back()->with('success', 'Работник назначен');
    }

    public function returnTask(Request $request, ProductionTask $task)
    {
        $this->checkAccess($task);

        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        $oldStatus = $task->status;

        $task->update([
            'status' => 'returned',
        ]);

        TaskStatusHistory::create([
            'production_task_id' => $task->id,
            'user_id' => auth()->id(),
            'old_status' => $oldStatus,
            'new_status' => 'returned',
            'action' => 'returned',
            'comment' => $validated['comment'],
        ]);

        if ($task->worker_id) {
            Notification::create([
                'user_id' => $task->worker_id,
                'type' => 'task_returned',
                'title' => 'Задание возвращено',
                'message' => $validated['comment'],
                'url' => route('mobile.tasks.show', $task),
            ]);
        }

        return back()->with('success', 'Задание возвращено');
    }

    public function close(ProductionTask $task)
    {
        $this->checkAccess($task);

        if ($task->status !== 'completed_by_worker') {
            return back()->withErrors([
                'task' => 'Принять можно только задание, выполненное работником',
            ]);
        }

        $oldStatus = $task->status;

        $task->update([
            'status' => 'closed',
            'closed_at' => now(),
        ]);

        TaskStatusHistory::create([
            'production_task_id' => $task->id,
            'user_id' => auth()->id(),
            'old_status' => $oldStatus,
            'new_status' => 'closed',
            'action' => 'accepted_by_master',
            'comment' => 'Мастер принял работу',
        ]);

        if ($task->worker_id) {
            Notification::create([
                'user_id' => $task->worker_id,
                'type' => 'task_accepted',
                'title' => 'Работа принята',
                'message' => $task->title,
                'url' => route('mobile.tasks.show', $task),
            ]);
        }

        return back()->with('success', 'Работа принята');
    }

    private function checkAccess(ProductionTask $task): void
    {
        if ($task->site_id !== auth()->user()->site_id) {
            abort(403, 'Нет доступа к заданию другой площадки');
        }

        if ($task->master_id !== auth()->id()) {
            abort(403, 'Это задание не назначено текущему мастеру');
        }
    }

    public function board()
    {
        $tasks = ProductionTask::with(['worker'])
            ->where('site_id', auth()->user()->site_id)
            ->where('master_id', auth()->id())
            ->latest()
            ->get();

        $columns = [
            'created' => 'Создано',
            'assigned_to_master' => 'У мастера',
            'assigned_to_worker' => 'Назначено',
            'in_progress' => 'В работе',
            'completed_by_worker' => 'На проверке',
            'returned' => 'Возврат',
            'closed' => 'Закрыто',
        ];

        $groupedTasks = [];

        foreach ($columns as $status => $label) {
            $groupedTasks[$status] = $tasks->where('status', $status);
        }

        return view('master.tasks.board', compact('columns', 'groupedTasks'));
    }

    public function updateStatus(Request $request, ProductionTask $task)
    {
        $this->checkAccess($task);

        $validated = $request->validate([
            'status' => [
                'required',
                'in:created,assigned_to_master,assigned_to_worker,in_progress,completed_by_worker,returned,closed',
            ],
        ]);

        $newStatus = $validated['status'];

        if (! $task->canMoveToStatus($newStatus)) {
            return response()->json([
                'message' => 'Недопустимый переход статуса',
            ], 422);
        }

        $oldStatus = $task->status;

        $updateData = [
            'status' => $newStatus,
        ];

        if ($newStatus === 'in_progress' && ! $task->started_at) {
            $updateData['started_at'] = now();
        }

        if ($newStatus === 'completed_by_worker' && ! $task->completed_at) {
            $updateData['completed_at'] = now();
        }

        if ($newStatus === 'closed' && ! $task->closed_at) {
            $updateData['closed_at'] = now();
        }

        $task->update($updateData);

        TaskStatusHistory::create([
            'production_task_id' => $task->id,
            'user_id' => auth()->id(),
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'action' => 'status_changed_by_drag',
            'comment' => 'Мастер изменил статус через доску',
        ]);

        return response()->json([
            'message' => 'Статус обновлён',
            'status' => $newStatus,
        ]);
    }
}
