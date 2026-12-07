<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class CourseController extends Controller
{
    public function index(): Response
    {
        $user = Auth::user();

        $courses = Course::with('teacher')
            ->withCount(['lessons', 'students'])
            ->when($user->isTeacher(), fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->get();

        $enrolledCourseIds = $user->isStudent()
            ? $user->enrollments()->pluck('course_id')->all()
            : [];

        return Inertia::render('Courses/Index', [
            'courses' => $courses,
            'enrolledCourseIds' => $enrolledCourseIds,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Courses/Create');
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('courses/thumbnails', 'public');
        }

        $course = Auth::user()->courses()->create($data);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Kursus berhasil dibuat.');
    }

    public function show(Course $course): Response
    {
        $user = Auth::user();

        if ($user->isTeacher()) {
            abort_unless($course->user_id === $user->id, 403);
        }

        $course->load([
            'teacher',
            'lessons.comments.user:id,name,role',
            'announcements.user:id,name',
            'quizzes' => function ($query) {
                $query->withCount('questions');
            },
            'assignments' => function ($query) use ($user) {
                $query->with([
                    'submissions' => function ($subQuery) use ($user) {
                        $subQuery->where('user_id', $user->id);
                    },
                ])->withCount('submissions');
            },
            'students',
        ]);

        $isEnrolled = $user->isStudent()
            ? $course->enrollments()->where('user_id', $user->id)->exists()
            : false;

        $quizAttempts = $user->isStudent()
            ? $user->quizAttempts()
                ->whereIn('quiz_id', $course->quizzes->pluck('id'))
                ->latest()
                ->get()
                ->groupBy('quiz_id')
                ->map(fn ($attempts) => $attempts->first())
            : collect();

        $completedLessonIds = $user->isStudent()
            ? $user->lessonCompletions()
                ->whereIn('lesson_id', $course->lessons->pluck('id'))
                ->pluck('lesson_id')
                ->all()
            : [];

        $totalLessons = $course->lessons->count();
        $progressPercentage = ($user->isStudent() && $totalLessons > 0)
            ? (int) round((count($completedLessonIds) / $totalLessons) * 100)
            : 0;

        return Inertia::render('Courses/Show', [
            'course' => $course,
            'isEnrolled' => $isEnrolled,
            'isOwner' => $course->user_id === $user->id || $user->isAdmin(),
            'quizAttempts' => $quizAttempts,
            'completedLessonIds' => $completedLessonIds,
            'progressPercentage' => $progressPercentage,
        ]);
    }

    public function edit(Course $course): Response
    {
        abort_unless($course->user_id === Auth::id(), 403); // || Auth::user()->isAdmin()

        return Inertia::render('Courses/Edit', [
            'course' => $course,
        ]);
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        abort_unless($course->user_id === Auth::id() || Auth::user()->isAdmin(), 403);

        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('courses/thumbnails', 'public');
        } else {
            unset($data['thumbnail']);
        }

        $course->update($data);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        abort_unless($course->user_id === Auth::id() || Auth::user()->isAdmin(), 403);

        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }

    public function myCourses(): Response
    {
        $user = Auth::user();

        $courses = Course::query()
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->withCount(['lessons', 'students'])
            ->latest()
            ->get();

        return Inertia::render('Courses/MyCourses', [
            'courses' => $courses,
        ]);
    }

    public function students(Course $course): Response
    {
        abort_unless($course->user_id === Auth::id() || Auth::user()->isAdmin(), 403);

        $course->load(['students', 'teacher']);

        return Inertia::render('Courses/Students', [
            'course' => $course,
        ]);
    }
}
