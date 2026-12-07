<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExtendedLmsFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_toggle_lesson_completion_and_comment(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);

        $course = Course::create([
            'user_id' => $teacher->id,
            'title' => 'Laravel Lanjut',
            'description' => 'Deskripsi',
        ]);

        $lesson = Lesson::create([
            'course_id' => $course->id,
            'title' => 'Materi 1',
            'content' => 'Isi materi',
            'order' => 1,
        ]);

        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'status' => 'active',
            'enrolled_at' => now(),
        ]);

        // Toggle complete ON
        $this->actingAs($student)
            ->post(route('courses.lessons.complete', [$course, $lesson]))
            ->assertRedirect();

        $this->assertDatabaseHas('lesson_completions', [
            'user_id' => $student->id,
            'lesson_id' => $lesson->id,
        ]);

        // Toggle complete OFF
        $this->actingAs($student)
            ->post(route('courses.lessons.complete', [$course, $lesson]))
            ->assertRedirect();

        $this->assertDatabaseMissing('lesson_completions', [
            'user_id' => $student->id,
            'lesson_id' => $lesson->id,
        ]);

        // Post comment
        $this->actingAs($student)
            ->post(route('courses.lessons.comments.store', [$course, $lesson]), [
                'content' => 'Izin bertanya tentang materi ini.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('lesson_comments', [
            'lesson_id' => $lesson->id,
            'user_id' => $student->id,
            'content' => 'Izin bertanya tentang materi ini.',
        ]);
    }

    public function test_teacher_can_upload_lesson_attachment_and_post_announcement(): void
    {
        Storage::fake('public');

        $teacher = User::factory()->create(['role' => 'teacher']);
        $course = Course::create([
            'user_id' => $teacher->id,
            'title' => 'Pemrograman Web',
            'description' => 'Deskripsi',
        ]);

        $file = UploadedFile::fake()->create('modul.pdf', 100, 'application/pdf');

        $this->actingAs($teacher)
            ->post(route('courses.lessons.store', $course), [
                'title' => 'Materi Modul',
                'content' => 'Silakan unduh modul.',
                'attachment' => $file,
            ])
            ->assertRedirect(route('courses.show', $course));

        $lesson = Lesson::first();
        $this->assertNotNull($lesson->attachment_path);
        Storage::disk('public')->assertExists($lesson->attachment_path);

        $this->actingAs($teacher)
            ->post(route('courses.announcements.store', $course), [
                'title' => 'Pengumuman UTS',
                'content' => 'UTS dilaksanakan minggu depan.',
            ])
            ->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('announcements', [
            'course_id' => $course->id,
            'title' => 'Pengumuman UTS',
        ]);
    }

    public function test_quiz_max_attempts_blocks_student_after_limit(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);

        $course = Course::create([
            'user_id' => $teacher->id,
            'title' => 'Basis Data',
            'description' => 'Deskripsi',
        ]);

        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'status' => 'active',
            'enrolled_at' => now(),
        ]);

        $quiz = Quiz::create([
            'course_id' => $course->id,
            'title' => 'Kuis Terbatas',
            'duration' => 15,
            'passing_score' => 70,
            'max_attempts' => 1,
        ]);

        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $student->id,
            'score' => 80,
            'total_score' => 100,
            'passed' => true,
            'started_at' => now()->subMinutes(10),
            'submitted_at' => now(),
        ]);

        $this->actingAs($student)
            ->post(route('quizzes.start', $quiz))
            ->assertStatus(403);
    }

    public function test_teacher_and_admin_can_export_csv_reports(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $teacher = User::factory()->create(['role' => 'teacher']);

        $course = Course::create([
            'user_id' => $teacher->id,
            'title' => 'Jaringan Komputer',
            'description' => 'Deskripsi',
        ]);

        $this->actingAs($teacher)
            ->get(route('attendance.export', $course))
            ->assertStatus(200)
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->actingAs($admin)
            ->get(route('attendance.export', $course))
            ->assertStatus(200);

        $this->actingAs($teacher)
            ->get(route('performance.course.export', $course))
            ->assertStatus(200)
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
