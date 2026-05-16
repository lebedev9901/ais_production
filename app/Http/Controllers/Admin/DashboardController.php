<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductionTask;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $tasks = ProductionTask::with(['master', 'worker'])
            ->latest()
            ->get();

        $metrics = [
            'sites' => Site::count(),
            'users' => User::count(),
            'workers' => User::where('role', 'worker')->count(),
            'masters' => User::where('role', 'master')->count(),
            'tasks_total' => $tasks->count(),
            'tasks_in_progress' => $tasks->where('status', 'in_progress')->count(),
            'tasks_completed' => $tasks->where('status', 'completed_by_worker')->count(),
            'tasks_closed' => $tasks->where('status', 'closed')->count(),
            'tasks_overdue' => $tasks
                ->whereNotIn('status', ['closed'])
                ->filter(fn ($task) => $task->planned_at && $task->planned_at->isPast())
                ->count(),
        ];

        $latestTasks = $tasks->take(6);

        $overdueTasks = $tasks
            ->whereNotIn('status', ['closed'])
            ->filter(fn ($task) => $task->planned_at && $task->planned_at->isPast())
            ->sortBy('planned_at')
            ->take(6);

        return view('admin.dashboard', compact(
            'metrics',
            'latestTasks',
            'overdueTasks'
        ));
    }
}
