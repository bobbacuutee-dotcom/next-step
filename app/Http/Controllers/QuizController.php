<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuizRequest;
use App\Http\Requests\UpdateQuizRequest;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class QuizController extends Controller
{
    public function index(): Response
    {
        $user = Auth::user();

        $quizzes = Quiz::with('course.teacher')
            ->withCount('questions')
            ->when($user->isTeacher(), fn ($q) => $q->whereHas('course', fn ($cq) => $cq->where('user_id', $user->id)))
            ->when($user->isStudent(), function ($q) use ($user) {
                $enrolledIds = $user->enrollments()->pluck('course_id');
                $q->whereIn('course_id', $enrolledIds);
            })
            ->latest()
            ->get();

        return Inertia::render('Quizzes/Index', [
            'quizzes' => $quizzes,
        ]);
    }

    public function create(Request $request): Response
    {
        $courses = Auth::user()->courses()->select('id', 'title')->get();

        return Inertia::render('Quizzes/Create', [
            'courses' => $courses,
            'selectedCourseId' => $request->integer('course_id') ?: null,
        ]);
    }

    public function store(StoreQuizRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $course = Course::findOrFail($data['course_id']);
        abort_unless($course->user_id === Auth::id(), 403);

        $quiz = $course->quizzes()->create($data);

        return redirect()
            ->route('quizzes.show', $quiz)
            ->with('success', 'Kuis berhasil dibuat.');
    }

    public function show(Quiz $quiz): Response
    {
        $user = Auth::user();
        $quiz->load(['course.teacher', 'questions']);

        if ($user->isTeacher()) {
            abort_unless($quiz->course->user_id === $user->id, 403);
        }

        $isOwner = $user->isTeacher() && $quiz->course->user_id === $user->id;

        if (! $isOwner) {
            $quiz->questions->makeHidden('correct_option');
        }

        $isEnrolled = $user->isStudent()
            ? $user->enrollments()->where('course_id', $quiz->course_id)->exists()
            : false;

        $attempts = $user->isStudent()
            ? $quiz->attempts()
                ->where('user_id', $user->id)
                ->whereNotNull('submitted_at')
                ->latest()
                ->get()
            : collect();

        $remainingAttempts = $quiz->max_attempts !== null
            ? max(0, $quiz->max_attempts - $attempts->count())
            : null;

        $canAttempt = $user->isStudent()
            && $isEnrolled
            && ($quiz->max_attempts === null || $attempts->count() < $quiz->max_attempts);

        return Inertia::render('Quizzes/Show', [
            'quiz' => $quiz,
            'isOwner' => $isOwner,
            'isEnrolled' => $isEnrolled,
            'attempts' => $attempts,
            'canAttempt' => $canAttempt,
            'remainingAttempts' => $remainingAttempts,
        ]);
    }

    public function edit(Quiz $quiz): Response
    {
        abort_unless($quiz->course->user_id === Auth::id(), 403);

        return Inertia::render('Quizzes/Edit', [
            'quiz' => $quiz->load('course'),
        ]);
    }

    public function update(UpdateQuizRequest $request, Quiz $quiz): RedirectResponse
    {
        abort_unless($quiz->course->user_id === Auth::id(), 403);

        $quiz->update($request->validated());

        return redirect()
            ->route('quizzes.show', $quiz)
            ->with('success', 'Kuis berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        abort_unless($quiz->course->user_id === Auth::id(), 403);

        $courseId = $quiz->course_id;
        $quiz->delete();

        return redirect()
            ->route('courses.show', $courseId)
            ->with('success', 'Kuis berhasil dihapus.');
    }

    public function start(Quiz $quiz): Response
    {
        $user = Auth::user();
        abort_unless(
            $user->isStudent() && $user->enrollments()->where('course_id', $quiz->course_id)->exists(),
            403
        );

        if ($quiz->max_attempts !== null) {
            $submittedCount = $quiz->attempts()
                ->where('user_id', $user->id)
                ->whereNotNull('submitted_at')
                ->count();

            abort_if($submittedCount >= $quiz->max_attempts, 403, 'Batas percobaan kuis telah tercapai.');
        }
        $quiz->load(['course', 'questions']);
        $quiz->questions->makeHidden('correct_option');

        $attempt = QuizAttempt::firstOrCreate(
            [
                'quiz_id' => $quiz->id,
                'user_id' => $user->id,
                'submitted_at' => null,
            ],
            [
                'started_at' => now(),
                'total_score' => $quiz->questions->sum('score'),
            ]
        );

        return Inertia::render('Quizzes/Take', [
            'quiz' => $quiz,
            'attempt' => $attempt,
        ]);
    }

    public function submit(Request $request, Quiz $quiz): RedirectResponse
    {
        $user = Auth::user();
        abort_unless(
            $user->isStudent() && $user->enrollments()->where('course_id', $quiz->course_id)->exists(),
            403
        );

        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['nullable', 'in:a,b,c,d'],
        ]);

        $quiz->load('questions');
        $answers = $validated['answers'];

        $score = 0;
        $totalScore = 0;

        foreach ($quiz->questions as $question) {
            $totalScore += $question->score;
            $given = $answers[$question->id] ?? $answers[(string) $question->id] ?? null;
            if ($given !== null && $given === $question->correct_option) {
                $score += $question->score;
            }
        }

        $percentage = $totalScore > 0 ? ($score / $totalScore) * 100 : 0;
        $passed = $percentage >= $quiz->passing_score;

        $attempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', Auth::id())
            ->whereNull('submitted_at')
            ->latest()
            ->first();

        if ($attempt) {
            $attempt->update([
                'answers' => $answers,
                'score' => $score,
                'total_score' => $totalScore,
                'passed' => $passed,
                'submitted_at' => now(),
            ]);
        } else {
            QuizAttempt::create([
                'quiz_id' => $quiz->id,
                'user_id' => Auth::id(),
                'answers' => $answers,
                'score' => $score,
                'total_score' => $totalScore,
                'passed' => $passed,
                'started_at' => now(),
                'submitted_at' => now(),
            ]);
        }

        return redirect()
            ->route('quizzes.show', $quiz)
            ->with('success', "Kuis selesai! Skor Anda: {$score}/{$totalScore}.");
    }
}
