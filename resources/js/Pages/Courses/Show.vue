<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    course: Object,
    isEnrolled: Boolean,
    isOwner: Boolean,
    quizAttempts: Object,
});

const page = usePage();
const role = computed(() => page.props.auth?.user?.role ?? 'student');
const isStudent = computed(() => role.value === 'student');
const isTeacher = computed(() => role.value === 'teacher');
const isAdmin = computed(() => role.value === 'admin');

const enroll = () => {
    router.post(route('courses.enroll', props.course.id));
};

const dropCourse = () => {
    if (confirm('Yakin ingin keluar dari kursus ini?')) {
        router.delete(route('courses.drop', props.course.id));
    }
};

const deleteCourse = () => {
    if (confirm('Yakin ingin menghapus kursus ini?')) {
        router.delete(route('courses.destroy', props.course.id));
    }
};

const deleteLesson = (lessonId) => {
    if (confirm('Hapus materi ini?')) {
        router.delete(route('courses.lessons.destroy', [props.course.id, lessonId]));
    }
};
</script>

<template>
    <Head :title="course.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ course.title }}</h2>
                    <p class="mt-1 text-sm text-gray-500">Pengajar: {{ course.teacher?.name }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <template v-if="isTeacher">
                        <Link :href="route('courses.edit', course.id)" class="rounded-xl bg-gray-100 px-3.5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200">
                            Edit Kursus
                        </Link>
                        <Link :href="route('courses.students', course.id)" class="rounded-xl bg-blue-50 px-3.5 py-2 text-sm font-medium text-blue-700 hover:bg-blue-100">
                            Peserta ({{ course.students.length }})
                        </Link>
                        <Link :href="route('attendance.report', course.id)" class="rounded-xl bg-emerald-50 px-3.5 py-2 text-sm font-medium text-emerald-700 hover:bg-emerald-100">
                            Absensi
                        </Link>
                        <Link v-if="isTeacher" :href="route('performance.course', course.id)" class="rounded-xl bg-purple-50 px-3.5 py-2 text-sm font-medium text-purple-700 hover:bg-purple-100">
                            Statistik Kelas
                        </Link>
                        <button @click="deleteCourse" class="rounded-xl bg-red-50 px-3.5 py-2 text-sm font-medium text-red-700 hover:bg-red-100">
                            Hapus
                        </button>
                    </template>
                    <template v-if="isAdmin">
                        <Link :href="route('courses.students', course.id)" class="rounded-xl bg-blue-50 px-3.5 py-2 text-sm font-medium text-blue-700 hover:bg-blue-100">
                            Peserta ({{ course.students.length }})
                        </Link>
                        <Link :href="route('attendance.report', course.id)" class="rounded-xl bg-emerald-50 px-3.5 py-2 text-sm font-medium text-emerald-700 hover:bg-emerald-100">
                            Absensi
                        </Link>
                        <Link v-if="isTeacher" :href="route('performance.course', course.id)" class="rounded-xl bg-purple-50 px-3.5 py-2 text-sm font-medium text-purple-700 hover:bg-purple-100">
                            Statistik Kelas
                        </Link>
                        <button @click="deleteCourse" class="rounded-xl bg-red-50 px-3.5 py-2 text-sm font-medium text-red-700 hover:bg-red-100">
                            Hapus
                        </button>
                    </template>
                    <template v-else-if="isStudent">
                        <button v-if="!isEnrolled" @click="enroll" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                            Daftar Kursus
                        </button>
                        <button v-else @click="dropCourse" class="rounded-xl bg-red-50 px-3.5 py-2 text-sm font-medium text-red-700 hover:bg-red-100">
                            Keluar Kursus
                        </button>
                    </template>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500">Deskripsi</h3>
                    <p class="mt-2 whitespace-pre-line text-gray-700">{{ course.description }}</p>
                </div>

                <!-- Materi -->
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800">Materi Pembelajaran ({{ course.lessons.length }})</h3>
                        <Link
                            v-if="isTeacher"
                            :href="route('courses.lessons.create', course.id)"
                            class="rounded bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-indigo-700"
                        >
                            Tambah Materi
                        </Link>
                    </div>
                    <div v-if="course.lessons.length === 0" class="text-sm text-gray-500">Belum ada materi.</div>
                    <div v-else class="space-y-4">
                        <div v-for="(lesson, index) in course.lessons" :key="lesson.id" class="rounded-lg border border-gray-200 p-4">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ index + 1 }}. {{ lesson.title }}</h4>
                                    <p class="mt-2 whitespace-pre-line text-sm text-gray-600">{{ lesson.content }}</p>
                                    <a
                                        v-if="lesson.video_url"
                                        :href="lesson.video_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="mt-2 inline-block text-sm font-medium text-indigo-600 hover:underline"
                                    >
                                        Tonton Video &rarr;
                                    </a>
                                </div>
                                <div v-if="isTeacher" class="flex shrink-0 gap-2">
                                    <Link :href="route('courses.lessons.edit', [course.id, lesson.id])" class="text-xs font-medium text-indigo-600 hover:underline">Edit</Link>
                                    <button @click="deleteLesson(lesson.id)" class="text-xs font-medium text-red-600 hover:underline">Hapus</button>
                                </div>
                                <div v-if="isAdmin" class="flex shrink-0 gap-2">
                                    <!-- <Link :href="route('courses.lessons.edit', [course.id, lesson.id])" class="text-xs font-medium text-indigo-600 hover:underline">Edit</Link> -->
                                    <button @click="deleteLesson(lesson.id)" class="text-xs font-medium text-red-600 hover:underline">Hapus</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kuis & Tugas Grid (Hanya Guru & Siswa, Admin tidak menangani kuis/tugas) -->
                <div v-if="isTeacher || isStudent" class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <!-- Kuis -->
                    <div class="rounded-2xl bg-white p-6 shadow-sm">
                        <div class="mb-4 flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-800">Kuis ({{ course.quizzes.length }})</h3>
                            <Link
                                v-if="isOwner"
                                :href="route('quizzes.create', { course_id: course.id })"
                                class="rounded bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-indigo-700"
                            >
                                Buat Kuis
                            </Link>
                        </div>
                        <div v-if="course.quizzes.length === 0" class="text-sm text-gray-500">Belum ada kuis.</div>
                        <div v-else class="space-y-3">
                            <div v-for="quiz in course.quizzes" :key="quiz.id" class="flex items-center justify-between rounded border border-gray-200 p-3">
                                <div>
                                    <div class="font-medium text-gray-900">{{ quiz.title }}</div>
                                    <div class="text-xs text-gray-500">{{ quiz.questions_count }} soal &bull; {{ quiz.duration }} menit &bull; KKM {{ quiz.passing_score }}%</div>
                                    <div v-if="quizAttempts?.[quiz.id]" class="mt-1 text-xs font-medium" :class="quizAttempts[quiz.id].passed ? 'text-green-600' : 'text-amber-600'">
                                        Skor terakhir: {{ quizAttempts[quiz.id].score }}/{{ quizAttempts[quiz.id].total_score }}
                                    </div>
                                </div>
                                <Link :href="route('quizzes.show', quiz.id)" class="rounded bg-indigo-50 px-3 py-1.5 text-xs font-medium text-indigo-700 hover:bg-indigo-100">
                                    Buka
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- Tugas -->
                    <div class="rounded-2xl bg-white p-6 shadow-sm">
                        <div class="mb-4 flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-800">Tugas ({{ course.assignments.length }})</h3>
                            <Link
                                v-if="isOwner"
                                :href="route('assignments.create', { course_id: course.id })"
                                class="rounded bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-indigo-700"
                            >
                                Buat Tugas
                            </Link>
                        </div>
                        <div v-if="course.assignments.length === 0" class="text-sm text-gray-500">Belum ada tugas.</div>
                        <div v-else class="space-y-3">
                            <div v-for="assignment in course.assignments" :key="assignment.id" class="flex items-center justify-between rounded border border-gray-200 p-3">
                                <div>
                                    <div class="font-medium text-gray-900">{{ assignment.title }}</div>
                                    <div class="text-xs text-gray-500">Deadline: {{ new Date(assignment.deadline).toLocaleDateString('id-ID') }} &bull; Maks: {{ assignment.max_score }}</div>
                                    <div v-if="assignment.submissions?.length" class="mt-1 text-xs font-medium text-green-600">
                                        Sudah dikumpulkan
                                        <span v-if="assignment.submissions[0].score !== null"> (Nilai: {{ assignment.submissions[0].score }})</span>
                                    </div>
                                </div>
                                <Link :href="route('assignments.show', assignment.id)" class="rounded bg-indigo-50 px-3 py-1.5 text-xs font-medium text-indigo-700 hover:bg-indigo-100">
                                    Buka
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
