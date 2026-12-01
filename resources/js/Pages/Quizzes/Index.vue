<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    quizzes: Array,
});

const page = usePage();
const canCreateQuiz = computed(() => ['teacher', 'admin'].includes(page.props.auth?.user?.role));
</script>

<template>
    <Head title="Daftar Kuis" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Daftar Kuis</h2>
                <Link
                    v-if="canCreateQuiz"
                    :href="route('quizzes.create')"
                    class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700"
                >
                    + Buat Kuis
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                <div v-if="quizzes.length === 0" class="rounded-2xl bg-white p-8 text-center text-gray-500 shadow-sm">
                    Belum ada kuis tersedia.
                </div>

                <div v-else class="grid grid-cols-1 gap-4 xs:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">
                    <div v-for="quiz in quizzes" :key="quiz.id" class="flex flex-col justify-between rounded-2xl bg-white p-6 shadow-sm">
                        <div>
                            <div class="text-xs font-medium text-indigo-600">{{ quiz.course?.title }}</div>
                            <h3 class="mt-1 text-lg font-semibold text-gray-900">{{ quiz.title }}</h3>
                            <p v-if="quiz.description" class="mt-2 line-clamp-2 text-sm text-gray-600">{{ quiz.description }}</p>
                            <div class="mt-3 text-xs text-gray-500">
                                {{ quiz.questions_count }} soal &bull; {{ quiz.duration }} menit &bull; KKM {{ quiz.passing_score }}%
                            </div>
                        </div>
                        <div class="mt-4 border-t border-gray-100 pt-3">
                            <Link :href="route('quizzes.show', quiz.id)" class="inline-block rounded-lg bg-indigo-50 px-3 py-1.5 text-sm font-medium text-indigo-600 hover:bg-indigo-100">
                                Buka Kuis &rarr;
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
