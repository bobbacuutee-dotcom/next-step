<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $teacher = User::factory()->create([
            'name' => 'Dosen Pengampu',
            'email' => 'teacher@example.com',
            'role' => 'teacher',
        ]);

        $student = User::factory()->create([
            'name' => 'Mahasiswa Demo',
            'email' => 'student@example.com',
            'role' => 'student',
        ]);

        $student2 = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'student',
        ]);

        $course1 = Course::create([
            'user_id' => $teacher->id,
            'title' => 'Pemrograman Framework Laravel',
            'description' => 'Mempelajari arsitektur MVC, Eloquent ORM, Inertia.js, dan Vue 3 untuk membangun aplikasi web modern.',
        ]);

        $course2 = Course::create([
            'user_id' => $teacher->id,
            'title' => 'Basis Data Lanjut',
            'description' => 'Desain skema relasional, optimasi query, indexing, dan transaksi basis data.',
        ]);

        Lesson::create([
            'course_id' => $course1->id,
            'title' => 'Pengenalan Laravel & Routing',
            'content' => 'Laravel adalah framework PHP modern dengan sintaks ekspresif. Pada materi ini kita membahas routing, controller, dan middleware.',
            'order' => 1,
        ]);

        Lesson::create([
            'course_id' => $course1->id,
            'title' => 'Eloquent ORM & Relasi',
            'content' => 'Eloquent menyediakan ActiveRecord implementation yang memudahkan interaksi dengan database menggunakan model dan relasi.',
            'order' => 2,
        ]);

        Lesson::create([
            'course_id' => $course2->id,
            'title' => 'Normalisasi & Desain Skema',
            'content' => 'Membahas bentuk normal 1NF, 2NF, 3NF, serta BCNF untuk mencegah anomali data.',
            'order' => 1,
        ]);

        foreach ([$student, $student2] as $s) {
            Enrollment::create([
                'user_id' => $s->id,
                'course_id' => $course1->id,
                'status' => 'active',
                'enrolled_at' => now(),
            ]);
        }

        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course2->id,
            'status' => 'active',
            'enrolled_at' => now(),
        ]);

        $quiz = Quiz::create([
            'course_id' => $course1->id,
            'title' => 'Kuis 1: Dasar Laravel',
            'description' => 'Evaluasi pemahaman routing, controller, dan Eloquent.',
            'duration' => 30,
            'passing_score' => 70,
        ]);

        Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Perintah artisan untuk menjalankan migrasi database adalah?',
            'option_a' => 'php artisan migrate',
            'option_b' => 'php artisan db:run',
            'option_c' => 'php artisan make:table',
            'option_d' => 'php artisan schema:sync',
            'correct_option' => 'a',
            'score' => 50,
        ]);

        Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Method Eloquent untuk mendefinisikan relasi one-to-many adalah?',
            'option_a' => 'belongsTo',
            'option_b' => 'hasMany',
            'option_c' => 'hasOne',
            'option_d' => 'morphTo',
            'correct_option' => 'b',
            'score' => 50,
        ]);

        Assignment::create([
            'course_id' => $course1->id,
            'title' => 'Tugas 1: Membuat CRUD Produk',
            'description' => 'Buatlah fitur CRUD lengkap menggunakan Resource Controller dan Form Request Validation.',
            'deadline' => now()->addDays(7),
            'max_score' => 100,
        ]);

        Attendance::create([
            'course_id' => $course1->id,
            'user_id' => $student->id,
            'date' => now()->toDateString(),
            'status' => 'present',
            'note' => 'Hadir tepat waktu',
        ]);
    }
}
