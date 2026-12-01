<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssignmentRequest;
use App\Http\Requests\StoreSubmissionRequest;
use App\Http\Requests\UpdateAssignmentRequest;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class AssignmentController extends Controller
{
    public function index(): Response
    {
        $user = Auth::user();

        $assignments = Assignment::with([
            'course.teacher',
            'submissions' => fn ($q) => $q->where('user_id', $user->id),
        ])
            ->when($user->isTeacher(), fn ($q) => $q->whereHas('course', fn ($cq) => $cq->where('user_id', $user->id)))
            ->when($user->isStudent(), function ($q) use ($user) {
                $enrolledIds = $user->enrollments()->pluck('course_id');
                $q->whereIn('course_id', $enrolledIds);
            })
            ->latest()
            ->get();

        return Inertia::render('Assignments/Index', [
            'assignments' => $assignments,
        ]);
    }

    public function create(Request $request): Response
    {
        $courses = Auth::user()->courses()->select('id', 'title')->get();

        return Inertia::render('Assignments/Create', [
            'courses' => $courses,
            'selectedCourseId' => $request->integer('course_id') ?: null,
        ]);
    }

    public function store(StoreAssignmentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $course = Course::findOrFail($data['course_id']);
        abort_unless($course->user_id === Auth::id(), 403);

        $assignment = $course->assignments()->create($data);

        return redirect()
            ->route('assignments.show', $assignment)
            ->with('success', 'Tugas berhasil dibuat.');
    }

    public function show(Assignment $assignment): Response
    {
        $user = Auth::user();
        $assignment->load('course.teacher');

        if ($user->isTeacher()) {
            abort_unless($assignment->course->user_id === $user->id, 403);
        }

        $isOwner = $user->isTeacher() && $assignment->course->user_id === $user->id;

        $isEnrolled = $user->isStudent()
            ? $user->enrollments()->where('course_id', $assignment->course_id)->exists()
            : false;

        $mySubmission = $user->isStudent()
            ? $assignment->submissions()->where('user_id', $user->id)->first()
            : null;

        return Inertia::render('Assignments/Show', [
            'assignment' => $assignment,
            'isOwner' => $isOwner,
            'isEnrolled' => $isEnrolled,
            'mySubmission' => $mySubmission,
        ]);
    }

    public function edit(Assignment $assignment): Response
    {
        abort_unless($assignment->course->user_id === Auth::id(), 403);

        return Inertia::render('Assignments/Edit', [
            'assignment' => $assignment->load('course'),
        ]);
    }

    public function update(UpdateAssignmentRequest $request, Assignment $assignment): RedirectResponse
    {
        abort_unless($assignment->course->user_id === Auth::id(), 403);

        $assignment->update($request->validated());

        return redirect()
            ->route('assignments.show', $assignment)
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        abort_unless($assignment->course->user_id === Auth::id(), 403);

        $courseId = $assignment->course_id;
        $assignment->delete();

        return redirect()
            ->route('courses.show', $courseId)
            ->with('success', 'Tugas berhasil dihapus.');
    }

    public function submit(StoreSubmissionRequest $request, Assignment $assignment): RedirectResponse
    {
        $user = Auth::user();
        abort_unless(
            $user->isStudent() && $user->enrollments()->where('course_id', $assignment->course_id)->exists(),
            403
        );

        $data = $request->validated();
        $filePath = null;

        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('assignments/submissions', 'public');
        }

        Submission::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'user_id' => Auth::id(),
            ],
            [
                'content' => $data['content'] ?? null,
                'file_path' => $filePath ?? Submission::where('assignment_id', $assignment->id)->where('user_id', Auth::id())->value('file_path'),
                'submitted_at' => now(),
            ]
        );

        return redirect()
            ->route('assignments.show', $assignment)
            ->with('success', 'Tugas berhasil dikumpulkan.');
    }

    public function submissions(Assignment $assignment): Response
    {
        abort_unless($assignment->course->user_id === Auth::id(), 403);

        $assignment->load(['course', 'submissions.user']);

        return Inertia::render('Assignments/Submissions', [
            'assignment' => $assignment,
        ]);
    }

    public function grade(Request $request, Submission $submission): RedirectResponse
    {
        $submission->load('assignment.course');
        abort_unless($submission->assignment->course->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'score' => ['required', 'integer', 'min:0', 'max:' . $submission->assignment->max_score],
            'feedback' => ['nullable', 'string'],
        ]);

        $submission->update([
            'score' => $validated['score'],
            'feedback' => $validated['feedback'] ?? null,
            'graded_at' => now(),
        ]);

        return redirect()
            ->back()
            ->with('success', 'Nilai tugas berhasil disimpan.');
    }

    public function myAssignments(): Response
    {
        $user = Auth::user();
        $enrolledIds = $user->enrollments()->pluck('course_id');

        $assignments = Assignment::with([
            'course.teacher',
            'submissions' => fn ($q) => $q->where('user_id', $user->id),
        ])
            ->whereIn('course_id', $enrolledIds)
            ->orderBy('deadline')
            ->get();

        return Inertia::render('Assignments/MyAssignments', [
            'assignments' => $assignments,
        ]);
    }
}
