<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAndAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_users_and_courses(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertStatus(200);

        $this->actingAs($admin)
            ->get(route('admin.courses.index'))
            ->assertStatus(200);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Guru Baru',
                'email' => 'gurubaru@example.com',
                'role' => 'teacher',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $created = User::where('email', 'gurubaru@example.com')->first();
        $this->assertNotNull($created);
        $this->assertSame('teacher', $created->role);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $created), [
                'name' => 'Guru Diubah',
                'email' => 'gurubaru@example.com',
                'role' => 'student',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $created->id,
            'name' => 'Guru Diubah',
            'role' => 'student',
        ]);

        // Admin cannot delete self
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Admin can delete other user
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $created))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($teacher)->get(route('admin.users.index'))->assertStatus(403);
        $this->actingAs($teacher)->get(route('admin.courses.index'))->assertStatus(403);

        $this->actingAs($student)->get(route('admin.users.index'))->assertStatus(403);
        $this->actingAs($student)->get(route('admin.courses.index'))->assertStatus(403);
    }

    public function test_student_cannot_access_teacher_features(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)->get(route('courses.create'))->assertStatus(403);
        $this->actingAs($student)->post(route('courses.store'), [
            'title' => 'Ilegal',
            'description' => 'Test',
        ])->assertStatus(403);
        $this->actingAs($student)->get(route('courses.my'))->assertStatus(403);
        $this->actingAs($student)->get(route('quizzes.create'))->assertStatus(403);
        $this->actingAs($student)->get(route('assignments.create'))->assertStatus(403);
        $this->actingAs($student)->get(route('performance.teacher'))->assertStatus(403);
    }

    public function test_teacher_cannot_access_student_features(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $otherTeacher = User::factory()->create(['role' => 'teacher']);

        $course = Course::create([
            'user_id' => $otherTeacher->id,
            'title' => 'Kursus Lain',
            'description' => 'Deskripsi',
        ]);

        $quiz = Quiz::create([
            'course_id' => $course->id,
            'title' => 'Kuis',
            'duration' => 10,
            'passing_score' => 70,
        ]);

        $assignment = Assignment::create([
            'course_id' => $course->id,
            'title' => 'Tugas',
            'description' => 'Desc',
            'deadline' => now()->addDay(),
            'max_score' => 100,
        ]);

        $this->actingAs($teacher)->post(route('courses.enroll', $course))->assertStatus(403);
        $this->actingAs($teacher)->get(route('enrollments.my'))->assertStatus(403);
        $this->actingAs($teacher)->post(route('quizzes.start', $quiz))->assertStatus(403);
        $this->actingAs($teacher)->post(route('assignments.submit', $assignment), ['content' => 'test'])->assertStatus(403);
        $this->actingAs($teacher)->get(route('assignments.my'))->assertStatus(403);
        $this->actingAs($teacher)->get(route('attendance.my'))->assertStatus(403);
        $this->actingAs($teacher)->get(route('performance.student'))->assertStatus(403);
    }

    public function test_unenrolled_student_cannot_take_quiz_or_submit_assignment(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);

        $course = Course::create([
            'user_id' => $teacher->id,
            'title' => 'Kursus Tertutup',
            'description' => 'Deskripsi',
        ]);

        $quiz = Quiz::create([
            'course_id' => $course->id,
            'title' => 'Kuis',
            'duration' => 10,
            'passing_score' => 70,
        ]);

        $assignment = Assignment::create([
            'course_id' => $course->id,
            'title' => 'Tugas',
            'description' => 'Desc',
            'deadline' => now()->addDay(),
            'max_score' => 100,
        ]);

        $this->actingAs($student)->post(route('quizzes.start', $quiz))->assertStatus(403);
        $this->actingAs($student)->post(route('assignments.submit', $assignment), ['content' => 'test'])->assertStatus(403);
    }

    public function test_teacher_can_only_view_own_courses_quizzes_and_assignments(): void
    {
        $teacherA = User::factory()->create(['role' => 'teacher']);
        $teacherB = User::factory()->create(['role' => 'teacher']);

        $courseB = Course::create([
            'user_id' => $teacherB->id,
            'title' => 'Kursus B',
            'description' => 'Milik Dosen B',
        ]);

        $quizB = Quiz::create([
            'course_id' => $courseB->id,
            'title' => 'Kuis B',
            'duration' => 15,
            'passing_score' => 70,
        ]);

        $assignmentB = Assignment::create([
            'course_id' => $courseB->id,
            'title' => 'Tugas B',
            'description' => 'Desc',
            'deadline' => now()->addDays(2),
            'max_score' => 100,
        ]);

        $this->actingAs($teacherA)->get(route('courses.show', $courseB))->assertStatus(403);
        $this->actingAs($teacherA)->get(route('quizzes.show', $quizB))->assertStatus(403);
        $this->actingAs($teacherA)->get(route('assignments.show', $assignmentB))->assertStatus(403);
    }

    public function test_admin_cannot_access_quizzes_assignments_or_performance(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $teacher = User::factory()->create(['role' => 'teacher']);

        $course = Course::create([
            'user_id' => $teacher->id,
            'title' => 'Kursus Guru',
            'description' => 'Deskripsi',
        ]);

        $quiz = Quiz::create([
            'course_id' => $course->id,
            'title' => 'Kuis',
            'duration' => 10,
            'passing_score' => 70,
        ]);

        $assignment = Assignment::create([
            'course_id' => $course->id,
            'title' => 'Tugas',
            'description' => 'Desc',
            'deadline' => now()->addDay(),
            'max_score' => 100,
        ]);

        $this->actingAs($admin)->get(route('quizzes.index'))->assertStatus(403);
        $this->actingAs($admin)->get(route('quizzes.create'))->assertStatus(403);
        $this->actingAs($admin)->get(route('quizzes.show', $quiz))->assertStatus(403);

        $this->actingAs($admin)->get(route('assignments.index'))->assertStatus(403);
        $this->actingAs($admin)->get(route('assignments.create'))->assertStatus(403);
        $this->actingAs($admin)->get(route('assignments.show', $assignment))->assertStatus(403);

        $this->actingAs($admin)->get(route('performance.teacher'))->assertStatus(403);
        $this->actingAs($admin)->get(route('performance.course', $course))->assertStatus(403);
    }

    public function test_admin_can_edit_and_update_student_attendance(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);

        $course = Course::create([
            'user_id' => $teacher->id,
            'title' => 'Kursus Absensi',
            'description' => 'Deskripsi',
        ]);

        $attendance = Attendance::create([
            'course_id' => $course->id,
            'user_id' => $student->id,
            'date' => now()->toDateString(),
            'status' => 'absent',
            'note' => 'Awalnya alpa',
        ]);

        $this->actingAs($admin)
            ->get(route('attendance.report', $course))
            ->assertStatus(200);

        $this->actingAs($admin)
            ->patch(route('attendances.update', $attendance), [
                'status' => 'excused',
                'note' => 'Surat izin diterima admin',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('attendances', [
            'id' => $attendance->id,
            'status' => 'excused',
            'note' => 'Surat izin diterima admin',
        ]);

        // Teacher cannot update, delete, or overwrite existing attendance
        $this->actingAs($teacher)
            ->patch(route('attendances.update', $attendance), [
                'status' => 'present',
                'note' => 'Diubah dosen',
            ])
            ->assertStatus(403);

        $this->actingAs($teacher)
            ->delete(route('attendances.destroy', $attendance))
            ->assertStatus(403);

        $this->actingAs($teacher)
            ->post(route('attendance.mark', $course), [
                'date' => now()->toDateString(),
                'attendances' => [
                    [
                        'user_id' => $student->id,
                        'status' => 'present',
                        'note' => 'Coba timpa',
                    ],
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('attendances', [
            'id' => $attendance->id,
            'status' => 'excused',
            'note' => 'Surat izin diterima admin',
        ]);
    }
}
