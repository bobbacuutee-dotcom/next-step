<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RealisticDataSeeder extends Seeder
{
    /**
     * Seed 25 realistic courses, 25 users (5 teachers + 20 students),
     * along with lessons, enrollments, assignments, and quizzes.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        $teachersData = [
            ['name' => 'Dr. Budi Santoso, M.Kom.', 'email' => 'budi.santoso@kampus.ac.id'],
            ['name' => 'Siti Aminah, S.T., M.T.', 'email' => 'siti.aminah@kampus.ac.id'],
            ['name' => 'Ahmad Fauzi, M.Sc.', 'email' => 'ahmad.fauzi@kampus.ac.id'],
            ['name' => 'Rina Kusuma, M.Kom.', 'email' => 'rina.kusuma@kampus.ac.id'],
            ['name' => 'Hendra Wijaya, Ph.D.', 'email' => 'hendra.wijaya@kampus.ac.id'],
        ];

        $teachers = [];
        foreach ($teachersData as $t) {
            $teachers[] = User::firstOrCreate(
                ['email' => $t['email']],
                [
                    'name' => $t['name'],
                    'password' => $password,
                    'role' => 'teacher',
                    'email_verified_at' => now(),
                ]
            );
        }

        $studentsData = [
            ['name' => 'Andi Pratama', 'email' => 'andi.pratama@mhs.ac.id'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi.lestari@mhs.ac.id'],
            ['name' => 'Rizky Ramadhan', 'email' => 'rizky.ramadhan@mhs.ac.id'],
            ['name' => 'Putri Maharani', 'email' => 'putri.maharani@mhs.ac.id'],
            ['name' => 'Fajar Nugroho', 'email' => 'fajar.nugroho@mhs.ac.id'],
            ['name' => 'Nadia Salsabila', 'email' => 'nadia.salsabila@mhs.ac.id'],
            ['name' => 'Dimas Saputra', 'email' => 'dimas.saputra@mhs.ac.id'],
            ['name' => 'Aulia Rahmawati', 'email' => 'aulia.rahmawati@mhs.ac.id'],
            ['name' => 'Bagas Setiawan', 'email' => 'bagas.setiawan@mhs.ac.id'],
            ['name' => 'Citra Wulandari', 'email' => 'citra.wulandari@mhs.ac.id'],
            ['name' => 'Eko Prasetyo', 'email' => 'eko.prasetyo@mhs.ac.id'],
            ['name' => 'Fitriani Hidayah', 'email' => 'fitriani.hidayah@mhs.ac.id'],
            ['name' => 'Gilang Permana', 'email' => 'gilang.permana@mhs.ac.id'],
            ['name' => 'Hana Pertiwi', 'email' => 'hana.pertiwi@mhs.ac.id'],
            ['name' => 'Ilham Akbar', 'email' => 'ilham.akbar@mhs.ac.id'],
            ['name' => 'Kartika Sari', 'email' => 'kartika.sari@mhs.ac.id'],
            ['name' => 'Lukman Hakim', 'email' => 'lukman.hakim@mhs.ac.id'],
            ['name' => 'Maya Anggraini', 'email' => 'maya.anggraini@mhs.ac.id'],
            ['name' => 'Naufal Azhar', 'email' => 'naufal.azhar@mhs.ac.id'],
            ['name' => 'Olivia Putri', 'email' => 'olivia.putri@mhs.ac.id'],
        ];

        $students = [];
        foreach ($studentsData as $s) {
            $students[] = User::firstOrCreate(
                ['email' => $s['email']],
                [
                    'name' => $s['name'],
                    'password' => $password,
                    'role' => 'student',
                    'email_verified_at' => now(),
                ]
            );
        }

        $coursesData = [
            ['title' => 'Algoritma dan Struktur Data', 'description' => 'Mempelajari array, linked list, stack, queue, tree, graph, serta analisis kompleksitas waktu dan ruang.'],
            ['title' => 'Pemrograman Web Modern', 'description' => 'Pengembangan aplikasi web interaktif menggunakan HTML5, CSS3, JavaScript ES6+, dan framework modern.'],
            ['title' => 'Rekayasa Perangkat Lunak', 'description' => 'Metodologi pengembangan perangkat lunak Agile, Scrum, analisis kebutuhan, desain sistem, dan pengujian.'],
            ['title' => 'Sistem Operasi', 'description' => 'Konsep manajemen proses, thread, penjadwalan CPU, manajemen memori, dan sistem berkas.'],
            ['title' => 'Jaringan Komputer', 'description' => 'Arsitektur jaringan OSI dan TCP/IP, routing, switching, subnetting, serta protokol jaringan.'],
            ['title' => 'Kecerdasan Buatan', 'description' => 'Pengenalan AI, algoritma pencarian heuristik, representasi pengetahuan, dan sistem pakar.'],
            ['title' => 'Pembelajaran Mesin (Machine Learning)', 'description' => 'Supervised dan unsupervised learning, regresi, klasifikasi, clustering, dan evaluasi model.'],
            ['title' => 'Keamanan Siber (Cyber Security)', 'description' => 'Prinsip keamanan informasi, kriptografi dasar, analisis kerentanan web, dan pertahanan jaringan.'],
            ['title' => 'Pemrograman Berorientasi Objek', 'description' => 'Konsep enkapsulasi, pewarisan, polimorfisme, abstraksi, serta design patterns menggunakan Java/PHP.'],
            ['title' => 'Arsitektur dan Organisasi Komputer', 'description' => 'Struktur CPU, set instruksi, pipelining, hierarki memori cache, dan sistem input/output.'],
            ['title' => 'Interaksi Manusia dan Komputer', 'description' => 'Prinsip desain UI/UX, usability testing, prototyping, dan aksesibilitas antarmuka pengguna.'],
            ['title' => 'Komputasi Awan (Cloud Computing)', 'description' => 'Layanan IaaS, PaaS, SaaS, virtualisasi, containerization dengan Docker, dan deployment aplikasi.'],
            ['title' => 'Pemrograman Mobile Android', 'description' => 'Membangun aplikasi Android native menggunakan Kotlin, Jetpack Compose, dan integrasi REST API.'],
            ['title' => 'Sistem Terdistribusi', 'description' => 'Komunikasi antar proses, konsistensi data, replikasi, fault tolerance, dan arsitektur microservices.'],
            ['title' => 'Analisis dan Desain Sistem', 'description' => 'Pemodelan proses bisnis dengan UML, use case diagram, class diagram, dan sequence diagram.'],
            ['title' => 'Data Mining dan Big Data', 'description' => 'Ekstraksi pola dari dataset besar, asosiasi, klasifikasi, serta pengenalan ekosistem Hadoop dan Spark.'],
            ['title' => 'Pengolahan Citra Digital', 'description' => 'Teknik filtering, segmentasi citra, deteksi tepi, transformasi warna, dan pengenalan pola visual.'],
            ['title' => 'Internet of Things (IoT)', 'description' => 'Integrasi sensor, mikrokontroler ESP32, protokol MQTT, dan dashboard monitoring berbasis web.'],
            ['title' => 'Pengujian dan Penjaminan Mutu Perangkat Lunak', 'description' => 'Unit testing, integration testing, automated testing, dan manajemen bug dalam siklus rilis.'],
            ['title' => 'Manajemen Proyek Teknologi Informasi', 'description' => 'Perencanaan ruang lingkup, estimasi biaya, manajemen risiko, dan penjadwalan proyek TI.'],
            ['title' => 'Pemrograman Fungsional', 'description' => 'Paradigma pemrograman deklaratif, pure functions, immutability, dan higher-order functions.'],
            ['title' => 'Grafika Komputer', 'description' => 'Transformasi geometri 2D/3D, rendering pipeline, pencahayaan, dan pemodelan objek tiga dimensi.'],
            ['title' => 'Sistem Informasi Geografis (SIG)', 'description' => 'Pengolahan data spasial, pemetaan digital, analisis layer, dan visualisasi berbasis peta.'],
            ['title' => 'Etika Profesi dan Hukum Siber', 'description' => 'Tanggung jawab profesional engineer TI, hak kekayaan intelektual, privasi data, dan UU ITE.'],
            ['title' => 'DevOps dan Continuous Integration', 'description' => 'Otomatisasi build, CI/CD pipeline, Infrastructure as Code, serta monitoring performa aplikasi.'],
        ];

        foreach ($coursesData as $index => $courseItem) {
            $teacher = $teachers[$index % count($teachers)];

            $course = Course::firstOrCreate(
                ['title' => $courseItem['title']],
                [
                    'user_id' => $teacher->id,
                    'description' => $courseItem['description'],
                ]
            );

            if ($course->lessons()->count() === 0) {
                Lesson::create([
                    'course_id' => $course->id,
                    'title' => 'Pertemuan 1: Pengenalan ' . $courseItem['title'],
                    'content' => 'Materi pengantar mengenai konsep dasar, tujuan pembelajaran, dan ruang lingkup ' . $courseItem['title'] . '.',
                    'order' => 1,
                ]);
                Lesson::create([
                    'course_id' => $course->id,
                    'title' => 'Pertemuan 2: Studi Kasus & Praktikum',
                    'content' => 'Pembahasan studi kasus nyata serta latihan implementasi konsep ' . $courseItem['title'] . '.',
                    'order' => 2,
                ]);
            }

            if ($course->assignments()->count() === 0) {
                Assignment::create([
                    'course_id' => $course->id,
                    'title' => 'Tugas 1: Analisis ' . $courseItem['title'],
                    'description' => 'Buatlah ringkasan dan implementasi sederhana terkait materi pertemuan 1 dan 2.',
                    'deadline' => now()->addDays(7 + ($index % 14)),
                ]);
            }

            if ($course->quizzes()->count() === 0) {
                Quiz::create([
                    'course_id' => $course->id,
                    'title' => 'Kuis Evaluasi: ' . $courseItem['title'],
                    'description' => 'Kuis singkat untuk mengukur pemahaman konsep dasar.',
                ]);
            }

            // Enroll 4 students per course
            for ($s = 0; $s < 4; $s++) {
                $student = $students[($index + $s) % count($students)];
                Enrollment::firstOrCreate(
                    [
                        'user_id' => $student->id,
                        'course_id' => $course->id,
                    ],
                    [
                        'status' => 'active',
                        'enrolled_at' => now()->subDays(rand(1, 30)),
                    ]
                );
            }
        }
    }
}
