<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuestionRequest;
use App\Http\Requests\UpdateQuestionRequest;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class QuestionController extends Controller
{
    public function create(Quiz $quiz): Response
    {
        abort_unless($quiz->course->user_id === Auth::id(), 403);

        return Inertia::render('Questions/Create', [
            'quiz' => $quiz->load('course'),
        ]);
    }

    public function store(StoreQuestionRequest $request, Quiz $quiz): RedirectResponse
    {
        abort_unless($quiz->course->user_id === Auth::id(), 403);

        $quiz->questions()->create($request->validated());

        return redirect()
            ->route('quizzes.show', $quiz)
            ->with('success', 'Soal berhasil ditambahkan.');
    }

    public function edit(Quiz $quiz, Question $question): Response
    {
        abort_unless($quiz->course->user_id === Auth::id() && $question->quiz_id === $quiz->id, 403);

        return Inertia::render('Questions/Edit', [
            'quiz' => $quiz->load('course'),
            'question' => $question,
        ]);
    }

    public function update(UpdateQuestionRequest $request, Quiz $quiz, Question $question): RedirectResponse
    {
        abort_unless($quiz->course->user_id === Auth::id() && $question->quiz_id === $quiz->id, 403);

        $question->update($request->validated());

        return redirect()
            ->route('quizzes.show', $quiz)
            ->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz, Question $question): RedirectResponse
    {
        abort_unless($quiz->course->user_id === Auth::id() && $question->quiz_id === $quiz->id, 403);

        $question->delete();

        return redirect()
            ->route('quizzes.show', $quiz)
            ->with('success', 'Soal berhasil dihapus.');
    }
}
