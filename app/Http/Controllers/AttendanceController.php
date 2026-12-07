<?php

namespace App\Http\Controllers;

use App\Http\Requests\MarkAttendanceRequest;
use App\Models\Attendance;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class AttendanceController extends Controller
{
    public function index(): Response
    {
        $user = Auth::user();

        $teachingCourses = $user->isAdmin()
            ? Course::with('teacher')->withCount('students')->get()
            : ($user->isTeacher() ? $user->courses()->withCount('students')->get() : collect());

        $enrolledCourses = $user->isStudent()
            ? $user->enrolledCourses()->with('teacher')->get()
            : collect();

        return Inertia::render('Attendances/Index', [
            'teachingCourses' => $teachingCourses,
            'enrolledCourses' => $enrolledCourses,
        ]);
    }

    public function store(MarkAttendanceRequest $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
        ]);

        $course = Course::findOrFail($validated['course_id']);
        $user = Auth::user();
        abort_unless($course->user_id === $user->id || $user->isAdmin(), 403);

        $data = $request->validated();
        $this->saveAttendanceRecords($course, $data, $user->isAdmin());

        return redirect()->back()->with('success', 'Absensi berhasil disimpan.');
    }

    public function update(Request $request, Attendance $attendance): RedirectResponse
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:present,absent,late,excused'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $attendance->update($validated);

        return redirect()->back()->with('success', 'Status absensi diperbarui.');
    }

    public function destroy(Attendance $attendance): RedirectResponse
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $attendance->delete();

        return redirect()->back()->with('success', 'Data absensi dihapus.');
    }

    public function markAttendance(MarkAttendanceRequest $request, Course $course): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($course->user_id === $user->id || $user->isAdmin(), 403);

        $data = $request->validated();
        $this->saveAttendanceRecords($course, $data, $user->isAdmin());

        return redirect()
            ->route('attendance.report', ['course' => $course->id, 'date' => $data['date']])
            ->with('success', 'Absensi berhasil dicatat.');
    }

    private function saveAttendanceRecords(Course $course, array $data, bool $canOverwrite): void
    {
        foreach ($data['attendances'] as $item) {
            $existing = Attendance::where('course_id', $course->id)
                ->where('user_id', $item['user_id'])
                ->whereDate('date', $data['date'])
                ->first();

            if ($existing) {
                if ($canOverwrite) {
                    $existing->update([
                        'status' => $item['status'],
                        'note' => $item['note'] ?? null,
                    ]);
                }

                continue;
            }

            Attendance::create([
                'course_id' => $course->id,
                'user_id' => $item['user_id'],
                'date' => $data['date'],
                'status' => $item['status'],
                'note' => $item['note'] ?? null,
            ]);
        }
    }

    public function courseReport(Request $request, Course $course): Response
    {
        abort_unless($course->user_id === Auth::id() || Auth::user()->isAdmin(), 403);

        $date = $request->input('date', now()->toDateString());
        $course->load('students');

        $attendancesForDate = $course->attendances()
            ->whereDate('date', $date)
            ->get()
            ->keyBy('user_id');

        $history = $course->attendances()
            ->with('user:id,name,email')
            ->latest('date')
            ->get();

        return Inertia::render('Attendances/CourseReport', [
            'course' => $course,
            'date' => $date,
            'attendancesForDate' => $attendancesForDate,
            'history' => $history,
        ]);
    }

    public function myAttendance(): Response
    {
        $user = Auth::user();

        $attendances = $user->attendances()
            ->with('course.teacher')
            ->latest('date')
            ->get();

        $summary = [
            'present' => $attendances->where('status', 'present')->count(),
            'late' => $attendances->where('status', 'late')->count(),
            'excused' => $attendances->where('status', 'excused')->count(),
            'absent' => $attendances->where('status', 'absent')->count(),
            'total' => $attendances->count(),
        ];

        return Inertia::render('Attendances/MyAttendance', [
            'attendances' => $attendances,
            'summary' => $summary,
        ]);
    }

    public function export(Course $course)
    {
        abort_unless($course->user_id === Auth::id() || Auth::user()->isAdmin(), 403);

        $rows = $course->attendances()
            ->with('user:id,name,email')
            ->latest('date')
            ->get();

        $filename = 'absensi-kursus-' . $course->id . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tanggal', 'Nama Siswa', 'Email', 'Status', 'Catatan']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->date?->format('Y-m-d') ?? $row->date,
                    $row->user?->name ?? '-',
                    $row->user?->email ?? '-',
                    $row->status,
                    $row->note ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
