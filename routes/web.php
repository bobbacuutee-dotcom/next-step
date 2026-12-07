<?php

use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\PerformanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard Utama (Role-based)
    Route::get('/dashboard', function () {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return Inertia::render('Dashboard', [
                'stats' => [
                    'total_users' => User::count(),
                    'total_students' => User::where('role', 'student')->count(),
                    'total_teachers' => User::where('role', 'teacher')->count(),
                    'total_courses' => Course::count(),
                    'total_enrollments' => Enrollment::count(),
                ],
                'recentCourses' => Course::with('teacher')
                    ->withCount(['lessons', 'students'])
                    ->latest()
                    ->take(4)
                    ->get(),
            ]);
        }

        if ($user->isTeacher()) {
            $teachingCourseIds = $user->courses()->pluck('id');

            return Inertia::render('Dashboard', [
                'stats' => [
                    'my_courses' => $teachingCourseIds->count(),
                    'total_students' => Enrollment::whereIn('course_id', $teachingCourseIds)->distinct('user_id')->count('user_id'),
                    'total_lessons' => Lesson::whereIn('course_id', $teachingCourseIds)->count(),
                    'total_quizzes' => Quiz::whereIn('course_id', $teachingCourseIds)->count(),
                    'total_assignments' => Assignment::whereIn('course_id', $teachingCourseIds)->count(),
                ],
                'recentCourses' => $user->courses()
                    ->with('teacher')
                    ->withCount(['lessons', 'students'])
                    ->latest()
                    ->take(4)
                    ->get(),
            ]);
        }

        $enrolledIds = $user->enrollments()->pluck('course_id');

        $upcomingAssignments = Assignment::with('course:id,title')
            ->whereIn('course_id', $enrolledIds)
            ->whereDoesntHave('submissions', fn ($q) => $q->where('user_id', $user->id))
            ->where('deadline', '>=', now())
            ->orderBy('deadline')
            ->take(5)
            ->get(['id', 'course_id', 'title', 'deadline']);

        return Inertia::render('Dashboard', [
            'stats' => [
                'total_courses' => Course::count(),
                'enrolled_courses' => $enrolledIds->count(),
                'pending_assignments' => Assignment::whereIn('course_id', $enrolledIds)
                    ->whereDoesntHave('submissions', fn ($q) => $q->where('user_id', $user->id))
                    ->count(),
                'total_quizzes' => Quiz::whereIn('course_id', $enrolledIds)->count(),
            ],
            'recentCourses' => Course::with('teacher')
                ->withCount(['lessons', 'students'])
                ->latest()
                ->take(4)
                ->get(),
            'upcomingAssignments' => $upcomingAssignments,
        ]);
    })->name('dashboard');

    // ==========================================
    // 0. ADMIN PANEL
    // ==========================================
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {
            Route::resource('users', AdminUserController::class)->except(['show']);
            Route::get('courses', [AdminCourseController::class, 'index'])->name('courses.index');
        });

    // ==========================================
    // 1. COURSES & LESSONS (Kursus & Materi)
    // ==========================================
    Route::middleware('role:teacher,admin')->group(function () {
        Route::get('my-courses', [CourseController::class, 'myCourses'])->name('courses.my');
        Route::get('courses/create', [CourseController::class, 'create'])->name('courses.create');
        Route::post('courses', [CourseController::class, 'store'])->name('courses.store');
        Route::get('courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
        Route::put('courses/{course}', [CourseController::class, 'update'])->name('courses.update');
        Route::patch('courses/{course}', [CourseController::class, 'update']);
        Route::delete('courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
        Route::get('courses/{course}/students', [CourseController::class, 'students'])->name('courses.students');

        // Nested Resource: Materi selalu berada di dalam Kursus
        Route::resource('courses.lessons', LessonController::class)->except(['index', 'show']);
    });

    Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('courses/{course}', [CourseController::class, 'show'])->name('courses.show');

    // Lesson completion & discussions + Course announcements
    Route::middleware('role:student')->group(function () {
        Route::post('courses/{course}/lessons/{lesson}/complete', [LessonController::class, 'toggleComplete'])->name('courses.lessons.complete');
    });

    Route::middleware('role:teacher,student')->group(function () {
        Route::post('courses/{course}/lessons/{lesson}/comments', [LessonController::class, 'storeComment'])->name('courses.lessons.comments.store');
        Route::delete('courses/{course}/lessons/{lesson}/comments/{comment}', [LessonController::class, 'destroyComment'])->name('courses.lessons.comments.destroy');
    });

    Route::middleware('role:teacher')->group(function () {
        Route::post('courses/{course}/announcements', [AnnouncementController::class, 'store'])->name('courses.announcements.store');
        Route::delete('courses/{course}/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('courses.announcements.destroy');
    });

    // ==========================================
    // 2. ENROLLMENTS (Pendaftaran Kelas)
    // ==========================================
    Route::middleware('role:student')->group(function () {
        Route::post('courses/{course}/enroll', [EnrollmentController::class, 'enroll'])->name('courses.enroll');
        Route::delete('courses/{course}/drop', [EnrollmentController::class, 'drop'])->name('courses.drop');
        Route::get('my-enrollments', [EnrollmentController::class, 'myCourses'])->name('enrollments.my');
    });

    Route::resource('enrollments', EnrollmentController::class)->except(['create', 'show', 'edit']);

    // ==========================================
    // 3. QUIZZES & QUESTIONS (Kuis & Soal) - Hanya Guru & Siswa
    // ==========================================
    Route::middleware('role:teacher')->group(function () {
        Route::get('quizzes/create', [QuizController::class, 'create'])->name('quizzes.create');
        Route::post('quizzes', [QuizController::class, 'store'])->name('quizzes.store');
        Route::get('quizzes/{quiz}/edit', [QuizController::class, 'edit'])->name('quizzes.edit');
        Route::put('quizzes/{quiz}', [QuizController::class, 'update'])->name('quizzes.update');
        Route::patch('quizzes/{quiz}', [QuizController::class, 'update']);
        Route::delete('quizzes/{quiz}', [QuizController::class, 'destroy'])->name('quizzes.destroy');

        // Nested Resource: Soal berada di dalam Kuis
        Route::resource('quizzes.questions', QuestionController::class)->except(['index', 'show']);
    });

    Route::middleware('role:student')->group(function () {
        Route::post('quizzes/{quiz}/start', [QuizController::class, 'start'])->name('quizzes.start');
        Route::post('quizzes/{quiz}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');
    });

    Route::middleware('role:teacher,student')->group(function () {
        Route::get('quizzes', [QuizController::class, 'index'])->name('quizzes.index');
        Route::get('quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    });

    // ==========================================
    // 4. ASSIGNMENTS (Tugas) - Hanya Guru & Siswa
    // ==========================================
    Route::middleware('role:teacher')->group(function () {
        Route::get('assignments/create', [AssignmentController::class, 'create'])->name('assignments.create');
        Route::post('assignments', [AssignmentController::class, 'store'])->name('assignments.store');
        Route::get('assignments/{assignment}/edit', [AssignmentController::class, 'edit'])->name('assignments.edit');
        Route::put('assignments/{assignment}', [AssignmentController::class, 'update'])->name('assignments.update');
        Route::patch('assignments/{assignment}', [AssignmentController::class, 'update']);
        Route::delete('assignments/{assignment}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');
        Route::get('assignments/{assignment}/submissions', [AssignmentController::class, 'submissions'])->name('assignments.submissions');
        Route::post('submissions/{submission}/grade', [AssignmentController::class, 'grade'])->name('submissions.grade');
    });

    Route::middleware('role:student')->group(function () {
        Route::post('assignments/{assignment}/submit', [AssignmentController::class, 'submit'])->name('assignments.submit');
        Route::get('my-assignments', [AssignmentController::class, 'myAssignments'])->name('assignments.my');
    });

    Route::middleware('role:teacher,student')->group(function () {
        Route::get('assignments', [AssignmentController::class, 'index'])->name('assignments.index');
        Route::get('assignments/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');
    });

    // ==========================================
    // 5. ATTENDANCES (Absensi)
    // ==========================================
    Route::middleware('role:teacher,admin')->group(function () {
        Route::post('courses/{course}/attendance', [AttendanceController::class, 'markAttendance'])->name('attendance.mark');
        Route::get('courses/{course}/attendance-report', [AttendanceController::class, 'courseReport'])->name('attendance.report');
        Route::get('courses/{course}/attendance-export', [AttendanceController::class, 'export'])->name('attendance.export');
    });

    Route::middleware('role:student')->group(function () {
        Route::get('my-attendance', [AttendanceController::class, 'myAttendance'])->name('attendance.my');
    });

    Route::resource('attendances', AttendanceController::class)->except(['create', 'show', 'edit']);

    // ==========================================
    // 6. PERFORMANCE (Grafik Performa)
    // ==========================================
    Route::middleware('role:student')->group(function () {
        Route::get('performance/student', [PerformanceController::class, 'studentPerformance'])->name('performance.student');
    });

    Route::middleware('role:teacher')->group(function () {
        Route::get('performance/teacher', [PerformanceController::class, 'teacherPerformance'])->name('performance.teacher');
        Route::get('performance/course/{course}', [PerformanceController::class, 'coursePerformance'])->name('performance.course');
        Route::get('performance/course/{course}/export', [PerformanceController::class, 'exportCourse'])->name('performance.course.export');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
