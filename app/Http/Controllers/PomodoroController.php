<?php

namespace App\Http\Controllers;

use App\Models\PomodoroSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PomodoroController extends Controller
{
    public function index()
    {
        $sessions = Auth::user()->pomodoroSessions()
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();

        return response()->json($sessions);
    }

    public function store(Request $request)
    {
        $request->validate([
            'label' => 'nullable|string|max:255',
            'duration_minutes' => 'required|integer|min:1|max:120',
            'break_minutes' => 'required|integer|min:1|max:30',
            'completed' => 'required|boolean',
            'started_at' => 'nullable|date',
            'ended_at' => 'nullable|date',
        ]);

        $session = Auth::user()->pomodoroSessions()->create($request->only([
            'label', 'duration_minutes', 'break_minutes', 'completed', 'started_at', 'ended_at',
        ]));

        return response()->json($session, 201);
    }

    public function stats()
    {
        $user = Auth::user();
        $totalSessions = $user->pomodoroSessions()->count();
        $completedSessions = $user->pomodoroSessions()->where('completed', true)->count();
        $totalMinutes = $user->pomodoroSessions()
            ->where('completed', true)
            ->sum('duration_minutes');

        return response()->json([
            'total_sessions' => $totalSessions,
            'completed_sessions' => $completedSessions,
            'total_focus_minutes' => $totalMinutes,
            'total_focus_hours' => round($totalMinutes / 60, 1),
        ]);
    }
}
