<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function store(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:3000'],
        ]);

        $course->announcements()->create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'content' => $validated['content'],
        ]);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function destroy(Course $course, Announcement $announcement): RedirectResponse
    {
        abort_unless($course->user_id === Auth::id() && $announcement->course_id === $course->id, 403);

        $announcement->delete();

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}
