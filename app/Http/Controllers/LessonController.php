<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLessonRequest;
use App\Http\Requests\UpdateLessonRequest;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class LessonController extends Controller
{
    public function create(Course $course): Response
    {
        abort_unless($course->user_id === Auth::id(), 403); // || Auth::user()->isAdmin()

        return Inertia::render('Lessons/Create', [
            'course' => $course,
        ]);
    }

    public function store(StoreLessonRequest $request, Course $course): RedirectResponse
    {
        abort_unless($course->user_id === Auth::id() || Auth::user()->isAdmin(), 403);

        $data = $request->validated();
        $data['order'] = ($course->lessons()->max('order') ?? 0) + 1;

        $course->lessons()->create($data);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit(Course $course, Lesson $lesson): Response
    {
        abort_unless(($course->user_id === Auth::id()) && $lesson->course_id === $course->id, 403); // || Auth::user()->isAdmin() 

        return Inertia::render('Lessons/Edit', [
            'course' => $course,
            'lesson' => $lesson,
        ]);
    }

    public function update(UpdateLessonRequest $request, Course $course, Lesson $lesson): RedirectResponse
    {
        abort_unless(($course->user_id === Auth::id() || Auth::user()->isAdmin()) && $lesson->course_id === $course->id, 403);

        $lesson->update($request->validated());

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Course $course, Lesson $lesson): RedirectResponse
    {
        abort_unless(($course->user_id === Auth::id() || Auth::user()->isAdmin()) && $lesson->course_id === $course->id, 403);

        $lesson->delete();

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Materi berhasil dihapus.');
    }
}
