<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\ProductionTask;
use App\Models\TaskStatusHistory;
use App\Models\User;
use Illuminate\Http\Request;

class ProductionTaskController extends Controller
{
    public function index()
    {
        $tasks = ProductionTask::with(['site', 'creator', 'master', 'worker'])
            ->latest()
            ->get();

        return view('admin.tasks.index', compact('tasks'));
    }

    public function create()
    {
        $siteId = auth()->user()->site_id;

        $masters = User::where('site_id', $siteId)
            ->where('role', 'master')
            ->where('is_active', true)
            ->get();

        $workers = User::where('site_id', $siteId)
            ->where('role', 'worker')
            ->where('is_active', true)
            ->get();

        return view('admin.tasks.create', compact('masters', 'workers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'master_id' => ['nullable', 'exists:users,id'],
            'worker_id' => ['nullable', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:low,normal,high,urgent'],
            'planned_at' => ['nullable', 'date'],
        ]);

        $task = ProductionTask::create([
            'site_id' => auth()->user()->site_id,
            'created_by' => auth()->id(),
            'master_id' => $validated['master_id'] ?? null,
            'worker_id' => $validated['worker_id'] ?? null,
            'number' => 'TASK-' . now()->format('YmdHis'),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => ! empty($validated['worker_id'])
                ? 'assigned_to_worker'
                : (! empty($validated['master_id']) ? 'assigned_to_master' : 'created'),
            'priority' => $validated['priority'],
            'planned_at' => $validated['planned_at'] ?? null,
        ]);

        TaskStatusHistory::create([
            'production_task_id' => $task->id,
            'user_id' => auth()->id(),
            'old_status' => null,
            'new_status' => $task->status,
            'action' => 'created',
            'comment' => 'Задание создано',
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

        if ($task->master_id) {
            Notification::create([
                'user_id' => $task->master_id,
                'type' => 'task_created',
                'title' => 'Новое задание мастеру',
                'message' => $task->title,
                'url' => route('master.tasks.show', $task),
            ]);
        }

        return redirect()
            ->route('admin.tasks.index')
            ->with('success', 'Задание создано');
    }
}
