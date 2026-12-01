<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnrollmentRequest;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class EnrollmentController extends Controller
{
    public function index(): Response
    {
        $user = Auth::user();

        $enrollments = Enrollment::with(['user', 'course.teacher'])
            ->when($user->isStudent(), fn ($q) => $q->where('user_id', $user->id))
            ->when($user->isTeacher(), fn ($q) => $q->whereHas('course', fn ($cq) => $cq->where('user_id', $user->id)))
            ->latest()
            ->get();

        return Inertia::render('Enrollments/Index', [
            'enrollments' => $enrollments,
        ]);
    }

    public function store(StoreEnrollmentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $course = Course::findOrFail($data['course_id']);
        $user = Auth::user();

        abort_unless($user->isAdmin() || $course->user_id === $user->id, 403);

        Enrollment::firstOrCreate(
            [
                'user_id' => $data['user_id'],
                'course_id' => $data['course_id'],
            ],
            [
                'status' => 'active',
                'enrolled_at' => now(),
            ]
        );

        return redirect()->back()->with('success', 'Pendaftaran kelas berhasil.');
    }

    public function update(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user->isAdmin() || $enrollment->course->user_id === $user->id, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:active,completed,dropped'],
        ]);

        $enrollment->update($validated);

        return redirect()->back()->with('success', 'Status pendaftaran diperbarui.');
    }

    public function destroy(Enrollment $enrollment): RedirectResponse
    {
        $user = Auth::user();
        abort_unless(
            $user->isAdmin() || $enrollment->user_id === $user->id || $enrollment->course->user_id === $user->id,
            403
        );

        $enrollment->delete();

        return redirect()->back()->with('success', 'Pendaftaran kelas dihapus.');
    }

    public function enroll(Course $course): RedirectResponse
    {
        Enrollment::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'course_id' => $course->id,
            ],
            [
                'status' => 'active',
                'enrolled_at' => now(),
            ]
        );

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Berhasil mendaftar ke kursus.');
    }

    public function drop(Course $course): RedirectResponse
    {
        Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Berhasil keluar dari kursus.');
    }

    public function myCourses(): Response
    {
        $courses = Auth::user()
            ->enrolledCourses()
            ->with('teacher')
            ->withCount(['lessons', 'students'])
            ->get();

        return Inertia::render('Enrollments/MyCourses', [
            'courses' => $courses,
        ]);
    }
}
