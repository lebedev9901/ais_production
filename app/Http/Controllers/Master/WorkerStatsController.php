<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class WorkerStatsController extends Controller
{
    public function index()
    {
        $siteId = auth()->user()->site_id;

        $workers = User::with(['workerTasks.histories'])
            ->where('site_id', $siteId)
            ->where('role', 'worker')
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get()
            ->map(function ($worker) {
                $tasks = $worker->workerTasks;
                $durations = $tasks
                    ->map(fn ($task) => $task->getExecutionDurationInMinutes())
                    ->filter(fn ($minutes) => $minutes !== null);

                $avgDuration = $durations->count() > 0
                    ? round($durations->avg())
                    : null;

                return [
                    'worker' => $worker,
                    'total' => $tasks->count(),
                    'in_progress' => $tasks->where('status', 'in_progress')->count(),
                    'completed' => $tasks->where('status', 'completed_by_worker')->count(),
                    'closed' => $tasks->where('status', 'closed')->count(),
                    'returned' => $tasks->where('status', 'returned')->count(),
                    'overdue' => $tasks
                        ->whereNotIn('status', ['closed'])
                        ->filter(fn ($task) => $task->planned_at && $task->planned_at->isPast())
                        ->count(),
                        'avg_duration' => $avgDuration,
                ];
            });

        return view('master.workers.stats', compact('workers'));
    }
}
