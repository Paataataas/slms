<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function stats()
    {
        $user = Auth::user();

        $attendanceRate = 0;
        $totalAttendance = $user->attendances()->count();
        if ($totalAttendance > 0) {
            $presentCount = $user->attendances()->where('status', 'present')->count();
            $attendanceRate = round(($presentCount / $totalAttendance) * 100, 1);
        }

        $pomodoroCompleted = $user->pomodoroSessions()->where('completed', true)->count();
        $totalFocusMinutes = $user->pomodoroSessions()->where('completed', true)->sum('duration_minutes');

        $pendingTasks = $user->tasks()->where('completed', false)->count();
        $completedTasks = $user->tasks()->where('completed', true)->count();

        $totalNotes = $user->notes()->count();

        $upcomingTasks = $user->tasks()
            ->where('completed', false)
            ->whereNotNull('due_date')
            ->orderBy('due_date')
            ->take(5)
            ->get();

        $recentAttendance = $user->attendances()
            ->orderBy('date', 'desc')
            ->take(5)
            ->get();

        return response()->json([
            'attendance_rate' => $attendanceRate,
            'total_attendance' => $totalAttendance,
            'pomodoro_completed' => $pomodoroCompleted,
            'total_focus_minutes' => $totalFocusMinutes,
            'pending_tasks' => $pendingTasks,
            'completed_tasks' => $completedTasks,
            'total_notes' => $totalNotes,
            'upcoming_tasks' => $upcomingTasks,
            'recent_attendance' => $recentAttendance,
        ]);
    }
}
