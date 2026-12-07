<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLessonRequest;
use App\Http\Requests\UpdateLessonRequest;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonComment;
use App\Models\LessonCompletion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class LessonController extends Controller
{
    public function create(Course $course): Response
    {
        abort_unless($course->user_id === Auth::id() || Auth::user()->isAdmin(), 403);

        return Inertia::render('Lessons/Create', [
            'course' => $course,
        ]);
    }

    public function store(StoreLessonRequest $request, Course $course): RedirectResponse
    {
        abort_unless($course->user_id === Auth::id() || Auth::user()->isAdmin(), 403);

        $data = $request->validated();
        unset($data['attachment']);

        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('lessons/attachments', 'public');
        }

        $data['order'] = ($course->lessons()->max('order') ?? 0) + 1;

        $course->lessons()->create($data);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit(Course $course, Lesson $lesson): Response
    {
        abort_unless(($course->user_id === Auth::id() || Auth::user()->isAdmin()) && $lesson->course_id === $course->id, 403);

        return Inertia::render('Lessons/Edit', [
            'course' => $course,
            'lesson' => $lesson,
        ]);
    }

    public function update(UpdateLessonRequest $request, Course $course, Lesson $lesson): RedirectResponse
    {
        abort_unless(($course->user_id === Auth::id() || Auth::user()->isAdmin()) && $lesson->course_id === $course->id, 403);

        $data = $request->validated();
        unset($data['attachment']);

        if ($request->hasFile('attachment')) {
            if ($lesson->attachment_path) {
                Storage::disk('public')->delete($lesson->attachment_path);
            }
            $data['attachment_path'] = $request->file('attachment')->store('lessons/attachments', 'public');
        }

        $lesson->update($data);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Course $course, Lesson $lesson): RedirectResponse
    {
        abort_unless(($course->user_id === Auth::id() || Auth::user()->isAdmin()) && $lesson->course_id === $course->id, 403);

        if ($lesson->attachment_path) {
            Storage::disk('public')->delete($lesson->attachment_path);
        }

        $lesson->delete();

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Materi berhasil dihapus.');
    }

    public function toggleComplete(Course $course, Lesson $lesson): RedirectResponse
    {
        $user = Auth::user();
        abort_unless(
            $lesson->course_id === $course->id
            && $user->isStudent()
            && $course->enrollments()->where('user_id', $user->id)->exists(),
            403
        );

        $existing = LessonCompletion::where('user_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $message = 'Status selesai materi dibatalkan.';
        } else {
            LessonCompletion::create([
                'user_id' => $user->id,
                'lesson_id' => $lesson->id,
                'completed_at' => now(),
            ]);
            $message = 'Materi ditandai selesai.';
        }

        return redirect()->back()->with('success', $message);
    }

    public function storeComment(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $user = Auth::user();
        $isTeacherOwner = $user->isTeacher() && $course->user_id === $user->id;
        $isEnrolledStudent = $user->isStudent() && $course->enrollments()->where('user_id', $user->id)->exists();

        abort_unless($lesson->course_id === $course->id && ($isTeacherOwner || $isEnrolledStudent), 403);

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        $lesson->comments()->create([
            'user_id' => $user->id,
            'content' => $validated['content'],
        ]);

        return redirect()->back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function destroyComment(Course $course, Lesson $lesson, LessonComment $comment): RedirectResponse
    {
        $user = Auth::user();
        $isTeacherOwner = $user->isTeacher() && $course->user_id === $user->id;

        abort_unless(
            $lesson->course_id === $course->id
            && $comment->lesson_id === $lesson->id
            && ($comment->user_id === $user->id || $isTeacherOwner),
            403
        );

        $comment->delete();

        return redirect()->back()->with('success', 'Komentar berhasil dihapus.');
    }
}
