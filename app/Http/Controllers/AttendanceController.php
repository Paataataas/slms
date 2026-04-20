<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Auth::user()->attendances()
            ->orderBy('date', 'desc')
            ->get();

        return response()->json($attendances);
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,excused',
            'remarks' => 'nullable|string',
        ]);

        $attendance = Auth::user()->attendances()->create($request->only([
            'subject', 'date', 'status', 'remarks',
        ]));

        return response()->json($attendance, 201);
    }

    public function update(Request $request, Attendance $attendance)
    {
        if ($attendance->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'subject' => 'sometimes|string|max:255',
            'date' => 'sometimes|date',
            'status' => 'sometimes|in:present,absent,late,excused',
            'remarks' => 'nullable|string',
        ]);

        $attendance->update($request->only([
            'subject', 'date', 'status', 'remarks',
        ]));

        return response()->json($attendance);
    }

    public function destroy(Attendance $attendance)
    {
        if ($attendance->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $attendance->delete();

        return response()->json(['success' => true]);
    }

    public function stats()
    {
        $user = Auth::user();
        $total = $user->attendances()->count();
        $present = $user->attendances()->where('status', 'present')->count();
        $absent = $user->attendances()->where('status', 'absent')->count();
        $late = $user->attendances()->where('status', 'late')->count();
        $excused = $user->attendances()->where('status', 'excused')->count();

        return response()->json([
            'total' => $total,
            'present' => $present,
            'absent' => $absent,
            'late' => $late,
            'excused' => $excused,
            'rate' => $total > 0 ? round(($present / $total) * 100, 1) : 0,
        ]);
    }
}
