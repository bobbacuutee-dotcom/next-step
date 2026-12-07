<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class PerformanceController extends Controller
{
    public function studentPerformance(): Response
    {
        $user = Auth::user();

        $enrolledCourses = $user->enrolledCourses()
            ->with(['teacher', 'quizzes', 'assignments'])
            ->get();

        $quizAttempts = $user->quizAttempts()
            ->with('quiz.course')
            ->whereNotNull('submitted_at')
            ->latest('submitted_at')
            ->get();

        $submissions = $user->submissions()
            ->with('assignment.course')
            ->whereNotNull('score')
            ->latest('graded_at')
            ->get();

        $attendances = $user->attendances()->get();

        $quizAvg = $quizAttempts->count() > 0
            ? round($quizAttempts->avg(fn ($a) => $a->total_score > 0 ? ($a->score / $a->total_score) * 100 : 0), 1)
            : 0;

        $assignmentAvg = $submissions->count() > 0
            ? round($submissions->avg(fn ($s) => $s->assignment->max_score > 0 ? ($s->score / $s->assignment->max_score) * 100 : 0), 1)
            : 0;

        $totalAtt = $attendances->count();
        $presentAtt = $attendances->whereIn('status', ['present', 'late'])->count();
        $attendanceRate = $totalAtt > 0 ? round(($presentAtt / $totalAtt) * 100, 1) : 0;

        $courseBreakdown = $enrolledCourses->map(function (Course $course) use ($quizAttempts, $submissions, $attendances) {
            $courseQuizAttempts = $quizAttempts->filter(fn ($a) => $a->quiz->course_id === $course->id);
            $courseSubmissions = $submissions->filter(fn ($s) => $s->assignment->course_id === $course->id);
            $courseAttendances = $attendances->where('course_id', $course->id);

            $cQuizAvg = $courseQuizAttempts->count() > 0
                ? round($courseQuizAttempts->avg(fn ($a) => $a->total_score > 0 ? ($a->score / $a->total_score) * 100 : 0), 1)
                : null;

            $cAssignAvg = $courseSubmissions->count() > 0
                ? round($courseSubmissions->avg(fn ($s) => $s->assignment->max_score > 0 ? ($s->score / $s->assignment->max_score) * 100 : 0), 1)
                : null;

            $cTotalAtt = $courseAttendances->count();
            $cPresentAtt = $courseAttendances->whereIn('status', ['present', 'late'])->count();
            $cAttRate = $cTotalAtt > 0 ? round(($cPresentAtt / $cTotalAtt) * 100, 1) : null;

            return [
                'id' => $course->id,
                'title' => $course->title,
                'teacher_name' => $course->teacher->name,
                'quiz_avg' => $cQuizAvg,
                'assignment_avg' => $cAssignAvg,
                'attendance_rate' => $cAttRate,
            ];
        });

        return Inertia::render('Performance/Student', [
            'summary' => [
                'enrolled_courses' => $enrolledCourses->count(),
                'quiz_avg' => $quizAvg,
                'assignment_avg' => $assignmentAvg,
                'attendance_rate' => $attendanceRate,
            ],
            'courseBreakdown' => $courseBreakdown,
            'recentQuizAttempts' => $quizAttempts->take(10)->values(),
            'recentSubmissions' => $submissions->take(10)->values(),
        ]);
    }

    public function teacherPerformance(): Response
    {
        $user = Auth::user();

        $courses = Course::query()
            ->where('user_id', $user->id)
            ->with('teacher:id,name')
            ->withCount(['students', 'quizzes', 'assignments', 'lessons'])
            ->latest()
            ->get();

        return Inertia::render('Performance/Teacher', [
            'courses' => $courses,
        ]);
    }

    public function coursePerformance(Course $course): Response
    {
        abort_unless($course->user_id === Auth::id(), 403);

        $course->load(['students', 'quizzes.attempts', 'assignments.submissions', 'attendances']);

        $studentMetrics = $course->students->map(function ($student) use ($course) {
            $quizIds = $course->quizzes->pluck('id');
            $attempts = $course->quizzes->flatMap->attempts->where('user_id', $student->id)->whereNotNull('submitted_at');
            $quizAvg = $attempts->count() > 0
                ? round($attempts->avg(fn ($a) => $a->total_score > 0 ? ($a->score / $a->total_score) * 100 : 0), 1)
                : null;

            $submissions = $course->assignments->flatMap->submissions->where('user_id', $student->id)->whereNotNull('score');
            $assignAvg = $submissions->count() > 0
                ? round($submissions->avg(function ($s) use ($course) {
                    $assignment = $course->assignments->firstWhere('id', $s->assignment_id);
                    return ($assignment && $assignment->max_score > 0) ? ($s->score / $assignment->max_score) * 100 : 0;
                }), 1)
                : null;

            $studentAtt = $course->attendances->where('user_id', $student->id);
            $totalAtt = $studentAtt->count();
            $presentAtt = $studentAtt->whereIn('status', ['present', 'late'])->count();
            $attRate = $totalAtt > 0 ? round(($presentAtt / $totalAtt) * 100, 1) : null;

            return [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'quiz_avg' => $quizAvg,
                'assignment_avg' => $assignAvg,
                'attendance_rate' => $attRate,
            ];
        });

        return Inertia::render('Performance/Course', [
            'course' => $course->only(['id', 'title', 'description']),
            'studentMetrics' => $studentMetrics,
        ]);
    }

    public function exportCourse(Course $course)
    {
        abort_unless($course->user_id === Auth::id(), 403);

        $course->load(['students', 'quizzes.attempts', 'assignments.submissions', 'attendances']);

        $studentMetrics = $course->students->map(function ($student) use ($course) {
            $attempts = $course->quizzes->flatMap->attempts->where('user_id', $student->id)->whereNotNull('submitted_at');
            $quizAvg = $attempts->count() > 0
                ? round($attempts->avg(fn ($a) => $a->total_score > 0 ? ($a->score / $a->total_score) * 100 : 0), 1)
                : '-';

            $submissions = $course->assignments->flatMap->submissions->where('user_id', $student->id)->whereNotNull('score');
            $assignAvg = $submissions->count() > 0
                ? round($submissions->avg(function ($s) use ($course) {
                    $assignment = $course->assignments->firstWhere('id', $s->assignment_id);
                    return ($assignment && $assignment->max_score > 0) ? ($s->score / $assignment->max_score) * 100 : 0;
                }), 1)
                : '-';

            $studentAtt = $course->attendances->where('user_id', $student->id);
            $totalAtt = $studentAtt->count();
            $presentAtt = $studentAtt->whereIn('status', ['present', 'late'])->count();
            $attRate = $totalAtt > 0 ? round(($presentAtt / $totalAtt) * 100, 1) . '%' : '-';

            return [
                'name' => $student->name,
                'email' => $student->email,
                'quiz_avg' => $quizAvg,
                'assignment_avg' => $assignAvg,
                'attendance_rate' => $attRate,
            ];
        });

        $filename = 'performa-kursus-' . $course->id . '.csv';

        return response()->streamDownload(function () use ($studentMetrics) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Nama Siswa', 'Email', 'Rata-rata Kuis (%)', 'Rata-rata Tugas (%)', 'Kehadiran (%)']);

            foreach ($studentMetrics as $row) {
                fputcsv($handle, [
                    $row['name'],
                    $row['email'],
                    $row['quiz_avg'],
                    $row['assignment_avg'],
                    $row['attendance_rate'],
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
