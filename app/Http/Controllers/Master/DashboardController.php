<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\ProductionTask;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $siteId = auth()->user()->site_id;
        $masterId = auth()->id();

        $tasks = ProductionTask::with('worker')
            ->where('site_id', $siteId)
            ->where('master_id', $masterId)
            ->get();

        $metrics = [
            'total' => $tasks->count(),
            'in_progress' => $tasks->where('status', 'in_progress')->count(),
            'completed' => $tasks->where('status', 'completed_by_worker')->count(),
            'closed' => $tasks->where('status', 'closed')->count(),
            'returned' => $tasks->where('status', 'returned')->count(),
            'overdue' => $tasks
                ->whereNotIn('status', ['closed'])
                ->filter(fn ($task) => $task->planned_at && $task->planned_at->isPast())
                ->count(),
        ];

        $overdueTasks = $tasks
            ->whereNotIn('status', ['closed'])
            ->filter(fn ($task) => $task->planned_at && $task->planned_at->isPast())
            ->sortBy('planned_at')
            ->take(5);

        $activeTasks = $tasks
            ->where('status', 'in_progress')
            ->sortByDesc('started_at')
            ->take(5);

        return view('master.dashboard', compact(
            'metrics',
            'overdueTasks',
            'activeTasks'
        ));
    }
}
