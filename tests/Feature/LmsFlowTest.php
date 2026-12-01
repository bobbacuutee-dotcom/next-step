<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LmsFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_create_course_lesson_quiz_and_assignment(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);

        $this->actingAs($teacher)
            ->post(route('courses.store'), [
                'title' => 'Laravel Lanjut',
                'description' => 'Belajar arsitektur Laravel.',
            ])
            ->assertRedirect();

        $course = Course::first();
        $this->assertNotNull($course);
        $this->assertSame('Laravel Lanjut', $course->title);

        $this->actingAs($teacher)
            ->post(route('courses.lessons.store', $course), [
                'title' => 'Pengenalan Service Container',
                'content' => 'Penjelasan dependency injection.',
                'video_url' => 'https://example.com/video',
            ])
            ->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('lessons', [
            'course_id' => $course->id,
            'title' => 'Pengenalan Service Container',
        ]);

        $this->actingAs($teacher)
            ->post(route('quizzes.store'), [
                'course_id' => $course->id,
                'title' => 'Kuis 1',
                'description' => 'Tes pemahaman',
                'duration' => 15,
                'passing_score' => 70,
            ])
            ->assertRedirect();

        $quiz = Quiz::first();
        $this->assertNotNull($quiz);

        $this->actingAs($teacher)
            ->post(route('quizzes.questions.store', $quiz), [
                'question_text' => 'Apa itu Eloquent?',
                'option_a' => 'ORM',
                'option_b' => 'CSS Framework',
                'option_c' => 'Web Server',
                'option_d' => 'Browser',
                'correct_option' => 'a',
                'score' => 100,
            ])
            ->assertRedirect(route('quizzes.show', $quiz));

        $this->actingAs($teacher)
            ->post(route('assignments.store'), [
                'course_id' => $course->id,
                'title' => 'Tugas 1',
                'description' => 'Kerjakan studi kasus.',
                'deadline' => now()->addDays(5)->toDateTimeString(),
                'max_score' => 100,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('assignments', [
            'course_id' => $course->id,
            'title' => 'Tugas 1',
        ]);
    }

    public function test_student_can_enroll_take_quiz_submit_assignment_and_view_performance(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);

        $course = Course::create([
            'user_id' => $teacher->id,
            'title' => 'Pemrograman Web',
            'description' => 'Dasar web.',
        ]);

        $quiz = Quiz::create([
            'course_id' => $course->id,
            'title' => 'Kuis HTML',
            'duration' => 20,
            'passing_score' => 70,
        ]);

        $question = $quiz->questions()->create([
            'question_text' => 'Tag untuk paragraf adalah?',
            'option_a' => '<p>',
            'option_b' => '<div>',
            'option_c' => '<span>',
            'option_d' => '<a>',
            'correct_option' => 'a',
            'score' => 100,
        ]);

        $assignment = Assignment::create([
            'course_id' => $course->id,
            'title' => 'Tugas HTML',
            'description' => 'Buat halaman profil.',
            'deadline' => now()->addDays(3),
            'max_score' => 100,
        ]);

        // Enroll
        $this->actingAs($student)
            ->post(route('courses.enroll', $course))
            ->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('enrollments', [
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);

        // Take & submit quiz
        $this->actingAs($student)
            ->post(route('quizzes.start', $quiz))
            ->assertStatus(200);

        $this->actingAs($student)
            ->post(route('quizzes.submit', $quiz), [
                'answers' => [
                    $question->id => 'a',
                ],
            ])
            ->assertRedirect(route('quizzes.show', $quiz));

        $this->assertDatabaseHas('quiz_attempts', [
            'quiz_id' => $quiz->id,
            'user_id' => $student->id,
            'score' => 100,
            'passed' => true,
        ]);

        // Submit assignment & teacher grades it
        $this->actingAs($student)
            ->post(route('assignments.submit', $assignment), [
                'content' => 'https://github.com/example/repo',
            ])
            ->assertRedirect(route('assignments.show', $assignment));

        $submission = Submission::first();
        $this->assertNotNull($submission);

        $this->actingAs($teacher)
            ->post(route('submissions.grade', $submission), [
                'score' => 90,
                'feedback' => 'Bagus sekali!',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('submissions', [
            'id' => $submission->id,
            'score' => 90,
        ]);

        // Teacher marks attendance
        $this->actingAs($teacher)
            ->post(route('attendance.mark', $course), [
                'date' => now()->toDateString(),
                'attendances' => [
                    [
                        'user_id' => $student->id,
                        'status' => 'present',
                        'note' => 'Tepat waktu',
                    ],
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('attendances', [
            'course_id' => $course->id,
            'user_id' => $student->id,
            'status' => 'present',
        ]);

        // Student views attendance & performance
        $this->actingAs($student)
            ->get(route('attendance.my'))
            ->assertStatus(200);

        $this->actingAs($student)
            ->get(route('performance.student'))
            ->assertStatus(200);

        // Teacher views course performance
        $this->actingAs($teacher)
            ->get(route('performance.course', $course))
            ->assertStatus(200);
    }
}
