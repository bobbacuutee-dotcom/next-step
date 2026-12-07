<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    quiz: Object,
    isOwner: Boolean,
    isEnrolled: Boolean,
    attempts: Array,
    canAttempt: {
        type: Boolean,
        default: true,
    },
    remainingAttempts: {
        type: Number,
        default: null,
    },
});

const page = usePage();
const isStudent = computed(() => (page.props.auth?.user?.role ?? 'student') === 'student');

const startQuiz = () => {
    router.post(route('quizzes.start', props.quiz.id));
};

const deleteQuiz = () => {
    if (confirm('Hapus kuis ini?')) {
        router.delete(route('quizzes.destroy', props.quiz.id));
    }
};

const deleteQuestion = (questionId) => {
    if (confirm('Hapus soal ini?')) {
        router.delete(route('quizzes.questions.destroy', [props.quiz.id, questionId]));
    }
};
</script>

<template>
    <Head :title="quiz.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="text-xs font-medium text-indigo-600">{{ quiz.course?.title }}</div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ quiz.title }}</h2>
                </div>
                <div class="flex items-center gap-2">
                    <template v-if="isOwner">
                        <Link :href="route('quizzes.edit', quiz.id)" class="rounded-xl bg-gray-100 px-3.5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200">Edit Kuis</Link>
                        <button @click="deleteQuiz" class="rounded-xl bg-red-50 px-3.5 py-2 text-sm font-medium text-red-700 hover:bg-red-100">Hapus</button>
                    </template>
                    <button
                        v-if="isStudent && isEnrolled && quiz.questions.length > 0 && canAttempt"
                        @click="startQuiz"
                        class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                    >
                        Mulai Kuis
                    </button>
                    <span
                        v-else-if="isStudent && isEnrolled && !canAttempt"
                        class="rounded-full bg-red-100 px-3 py-1.5 text-xs font-medium text-red-700"
                    >
                        Batas Percobaan Tercapai
                    </span>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-5xl space-y-6 px-3 sm:px-6 lg:px-8 2xl:max-w-6xl">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <p v-if="quiz.description" class="text-gray-700">{{ quiz.description }}</p>
                    <div class="mt-4 flex flex-wrap gap-4 text-sm text-gray-600">
                        <span>Jumlah Soal: <strong>{{ quiz.questions.length }}</strong></span>
                        <span>Durasi: <strong>{{ quiz.duration }} menit</strong></span>
                        <span>Nilai Lulus: <strong>{{ quiz.passing_score }}%</strong></span>
                    </div>
                </div>

                <!-- Riwayat Percobaan (Hanya Siswa) -->
                <div v-if="isStudent" class="rounded-2xl bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-lg font-semibold text-gray-800">Riwayat Nilai Anda</h3>
                    <div v-if="attempts.length === 0" class="text-sm text-gray-500">Anda belum mengerjakan kuis ini.</div>
                    <div v-else class="space-y-2">
                        <div v-for="attempt in attempts" :key="attempt.id" class="flex items-center justify-between rounded-xl border border-gray-200 p-3 text-sm">
                            <span>{{ new Date(attempt.submitted_at).toLocaleString('id-ID') }}</span>
                            <div class="flex items-center gap-3">
                                <span class="font-semibold">{{ attempt.score }} / {{ attempt.total_score }}</span>
                                <span
                                    class="rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="attempt.passed ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                                >
                                    {{ attempt.passed ? 'Lulus' : 'Belum Lulus' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daftar Soal (Pengajar / Admin) -->
                <div v-if="isOwner" class="rounded-2xl bg-white p-6 shadow-sm">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800">Daftar Soal ({{ quiz.questions.length }})</h3>
                        <Link :href="route('quizzes.questions.create', quiz.id)" class="rounded-xl bg-indigo-600 px-3.5 py-1.5 text-sm font-medium text-white hover:bg-indigo-700">
                            + Tambah Soal
                        </Link>
                    </div>
                    <div v-if="quiz.questions.length === 0" class="text-sm text-gray-500">Belum ada soal.</div>
                    <div v-else class="space-y-4">
                        <div v-for="(q, idx) in quiz.questions" :key="q.id" class="rounded-xl border border-gray-200 p-4">
                            <div class="flex items-start justify-between">
                                <div class="font-medium text-gray-900">{{ idx + 1 }}. {{ q.question_text }} <span class="text-xs text-gray-500">({{ q.score }} poin)</span></div>
                                <div class="flex gap-2 text-xs">
                                    <Link :href="route('quizzes.questions.edit', [quiz.id, q.id])" class="text-indigo-600 hover:underline">Edit</Link>
                                    <button @click="deleteQuestion(q.id)" class="text-red-600 hover:underline">Hapus</button>
                                </div>
                            </div>
                            <ul class="mt-2 grid grid-cols-1 gap-1 text-sm text-gray-600 sm:grid-cols-2">
                                <li :class="{ 'font-semibold text-green-700': q.correct_option === 'a' }">A. {{ q.option_a }}</li>
                                <li :class="{ 'font-semibold text-green-700': q.correct_option === 'b' }">B. {{ q.option_b }}</li>
                                <li :class="{ 'font-semibold text-green-700': q.correct_option === 'c' }">C. {{ q.option_c }}</li>
                                <li :class="{ 'font-semibold text-green-700': q.correct_option === 'd' }">D. {{ q.option_d }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
