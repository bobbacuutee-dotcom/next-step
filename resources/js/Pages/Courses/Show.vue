<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, reactive } from 'vue';

const props = defineProps({
    course: Object,
    isEnrolled: Boolean,
    isOwner: Boolean,
    quizAttempts: Object,
    completedLessonIds: {
        type: Array,
        default: () => [],
    },
    progressPercentage: {
        type: Number,
        default: 0,
    },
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

const toggleComplete = (lessonId) => {
    router.post(route('courses.lessons.complete', [props.course.id, lessonId]), {}, { preserveScroll: true });
};

const announcementForm = useForm({
    title: '',
    content: '',
});

const submitAnnouncement = () => {
    announcementForm.post(route('courses.announcements.store', props.course.id), {
        preserveScroll: true,
        onSuccess: () => announcementForm.reset(),
    });
};

const deleteAnnouncement = (announcementId) => {
    if (confirm('Hapus pengumuman ini?')) {
        router.delete(route('courses.announcements.destroy', [props.course.id, announcementId]), { preserveScroll: true });
    }
};

const commentInputs = reactive({});

const submitComment = (lessonId) => {
    const content = (commentInputs[lessonId] ?? '').trim();
    if (!content) return;

    router.post(route('courses.lessons.comments.store', [props.course.id, lessonId]), { content }, {
        preserveScroll: true,
        onSuccess: () => {
            commentInputs[lessonId] = '';
        },
    });
};

const deleteComment = (lessonId, commentId) => {
    if (confirm('Hapus komentar ini?')) {
        router.delete(route('courses.lessons.comments.destroy', [props.course.id, commentId]), { preserveScroll: true });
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

                    <div v-if="isStudent && isEnrolled && course.lessons.length > 0" class="mt-5 border-t border-gray-100 pt-4">
                        <div class="mb-1.5 flex items-center justify-between text-xs font-medium text-gray-600">
                            <span>Progress Belajar Anda</span>
                            <span>{{ completedLessonIds.length }} / {{ course.lessons.length }} materi ({{ progressPercentage }}%)</span>
                        </div>
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-gray-100">
                            <div
                                class="h-full rounded-full bg-emerald-500 transition-all duration-300"
                                :style="{ width: `${progressPercentage}%` }"
                            ></div>
                        </div>
                    </div>
                </div>

                <!-- Pengumuman Kelas -->
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-lg font-semibold text-gray-800">Pengumuman Kelas</h3>

                    <form v-if="isTeacher" @submit.prevent="submitAnnouncement" class="mb-5 space-y-3 rounded-xl border border-gray-200 bg-gray-50 p-4">
                        <input
                            v-model="announcementForm.title"
                            type="text"
                            placeholder="Judul pengumuman..."
                            class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        />
                        <textarea
                            v-model="announcementForm.content"
                            rows="2"
                            placeholder="Isi pengumuman untuk siswa..."
                            class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        ></textarea>
                        <div class="flex justify-end">
                            <button
                                type="submit"
                                :disabled="announcementForm.processing"
                                class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-medium text-white hover:bg-indigo-700 disabled:opacity-50"
                            >
                                Publikasikan Pengumuman
                            </button>
                        </div>
                    </form>

                    <div v-if="!course.announcements?.length" class="text-sm text-gray-500">Belum ada pengumuman.</div>
                    <div v-else class="space-y-3">
                        <div v-for="ann in course.announcements" :key="ann.id" class="rounded-xl border border-indigo-100 bg-indigo-50/40 p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ ann.title }}</h4>
                                    <div class="text-xs text-gray-500">
                                        {{ ann.user?.name }} &bull; {{ new Date(ann.created_at).toLocaleDateString('id-ID') }}
                                    </div>
                                </div>
                                <button
                                    v-if="isTeacher"
                                    @click="deleteAnnouncement(ann.id)"
                                    class="text-xs font-medium text-red-600 hover:underline"
                                >
                                    Hapus
                                </button>
                            </div>
                            <p class="mt-2 whitespace-pre-line text-sm text-gray-700">{{ ann.content }}</p>
                        </div>
                    </div>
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
                                    <div class="mt-2 flex flex-wrap items-center gap-3">
                                        <a
                                            v-if="lesson.video_url"
                                            :href="lesson.video_url"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-block text-sm font-medium text-indigo-600 hover:underline"
                                        >
                                            Tonton Video &rarr;
                                        </a>
                                        <a
                                            v-if="lesson.attachment_path"
                                            :href="`/storage/${lesson.attachment_path}`"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-block rounded-lg bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700 hover:bg-gray-200"
                                        >
                                            Unduh Modul
                                        </a>
                                    </div>
                                </div>
                                <div class="flex shrink-0 items-center gap-2">
                                    <button
                                        v-if="isStudent && isEnrolled"
                                        @click="toggleComplete(lesson.id)"
                                        class="rounded-xl px-3 py-1.5 text-xs font-medium transition"
                                        :class="completedLessonIds.includes(lesson.id)
                                            ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200'
                                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                                    >
                                        {{ completedLessonIds.includes(lesson.id) ? '✓ Selesai' : 'Tandai Selesai' }}
                                    </button>
                                    <div v-if="isTeacher" class="flex shrink-0 gap-2">
                                        <Link :href="route('courses.lessons.edit', [course.id, lesson.id])" class="text-xs font-medium text-indigo-600 hover:underline">Edit</Link>
                                        <button @click="deleteLesson(lesson.id)" class="text-xs font-medium text-red-600 hover:underline">Hapus</button>
                                    </div>
                                    <div v-if="isAdmin" class="flex shrink-0 gap-2">
                                        <button @click="deleteLesson(lesson.id)" class="text-xs font-medium text-red-600 hover:underline">Hapus</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Diskusi Materi -->
                            <div v-if="isTeacher || (isStudent && isEnrolled)" class="mt-4 border-t border-gray-100 pt-3">
                                <div class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Diskusi ({{ lesson.comments?.length ?? 0 }})
                                </div>
                                <div v-if="lesson.comments?.length" class="mb-3 space-y-2">
                                    <div
                                        v-for="comment in lesson.comments"
                                        :key="comment.id"
                                        class="flex items-start justify-between gap-2 rounded-xl bg-gray-50 px-3 py-2 text-xs"
                                    >
                                        <div>
                                            <span class="font-semibold text-gray-900">{{ comment.user?.name }}</span>
                                            <span class="ms-1 text-gray-400">({{ comment.user?.role === 'teacher' ? 'Dosen' : 'Siswa' }})</span>
                                            <p class="mt-0.5 text-gray-700">{{ comment.content }}</p>
                                        </div>
                                        <button
                                            v-if="isTeacher || comment.user_id === $page.props.auth.user.id"
                                            @click="deleteComment(lesson.id, comment.id)"
                                            class="shrink-0 text-red-600 hover:underline"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                                <form @submit.prevent="submitComment(lesson.id)" class="flex gap-2">
                                    <input
                                        v-model="commentInputs[lesson.id]"
                                        type="text"
                                        placeholder="Tulis pertanyaan atau komentar..."
                                        class="w-full rounded-xl border-gray-300 text-xs shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    />
                                    <button
                                        type="submit"
                                        class="shrink-0 rounded-xl bg-gray-800 px-3 py-1.5 text-xs font-medium text-white hover:bg-gray-700"
                                    >
                                        Kirim
                                    </button>
                                </form>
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
