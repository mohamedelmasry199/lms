<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Attendance, Batch, User, StudentProfile};
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $batches = Batch::all();
        $selectedBatch = request('batch');
        $date = request('date', today()->toDateString());

        $students = null;
        if ($selectedBatch) {
            $students = User::where('role', 'student')
                ->whereHas('profile', fn($q) => $q->where('batch_id', $selectedBatch))
                ->get()
                ->map(function($student) use ($date) {
                    $attendance = Attendance::where('student_id', $student->id)
                        ->whereDate('date', $date)
                        ->first();
                    $student->attendance_status = $attendance?->status;
                    $student->attendance_notes = $attendance?->notes;
                    return $student;
                });
        }

        return view('admin.attendance.index', compact('batches', 'students', 'selectedBatch', 'date'));
    }

    public function create()
    {
        $batches = Batch::with('students')->get();
        return view('admin.attendance.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:users,id',
            'batch_id'   => 'required|exists:batches,id',
            'date'       => 'required|date',
            'status'     => 'required|in:present,absent,late',
            'note'       => 'nullable|string',
        ]);

        Attendance::updateOrCreate(
            ['student_id' => $validated['student_id'], 'date' => $validated['date']],
            $validated
        );

        return back()->with('success', 'تم تسجيل الحضور');
    }

    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
            'batch_id'    => 'required|exists:batches,id',
            'date'        => 'required|date',
            'attendances' => 'required|array',
        ]);

        foreach ($validated['attendances'] as $studentId => $status) {
            Attendance::updateOrCreate(
                ['student_id' => $studentId, 'date' => $validated['date']],
                [
                    'batch_id' => $validated['batch_id'],
                    'status'   => $status,
                ]
            );
        }

        return back()->with('success', 'تم تسجيل الحضور للدفعة');
    }

    public function edit(Attendance $attendance)
    {
        return view('admin.attendance.edit', compact('attendance'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'status' => 'required|in:present,absent,late',
            'note'   => 'nullable|string',
        ]);

        $attendance->update($validated);

        return back()->with('success', 'تم التحديث');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return back()->with('success', 'تم الحذف');
    }
}
