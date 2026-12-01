<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { reactive } from 'vue';

const props = defineProps({
    assignment: Object,
});

const gradeForms = reactive({});
props.assignment.submissions.forEach((sub) => {
    gradeForms[sub.id] = useForm({
        score: sub.score ?? '',
        feedback: sub.feedback ?? '',
    });
});

const submitGrade = (submissionId) => {
    gradeForms[submissionId].post(route('submissions.grade', submissionId), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="`Pengumpulan - ${assignment.title}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-medium text-indigo-600">{{ assignment.course?.title }}</div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">Pengumpulan: {{ assignment.title }}</h2>
                </div>
                <Link :href="route('assignments.show', assignment.id)" class="text-sm text-indigo-600 hover:underline">&larr; Kembali</Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-6xl space-y-4 sm:px-6 lg:px-8">
                <div v-if="assignment.submissions.length === 0" class="rounded-2xl bg-white p-8 text-center text-gray-500 shadow-sm">
                    Belum ada mahasiswa yang mengumpulkan tugas ini.
                </div>

                <div v-for="sub in assignment.submissions" :key="sub.id" class="rounded-2xl bg-white p-6 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ sub.user?.name }}</h3>
                            <p class="text-xs text-gray-500">{{ sub.user?.email }} &bull; Dikumpulkan {{ new Date(sub.submitted_at).toLocaleString('id-ID') }}</p>
                            <p v-if="sub.content" class="mt-3 whitespace-pre-line text-sm text-gray-700">{{ sub.content }}</p>
                            <a
                                v-if="sub.file_path"
                                :href="`/storage/${sub.file_path}`"
                                target="_blank"
                                class="mt-2 inline-block text-sm font-medium text-indigo-600 hover:underline"
                            >
                                Unduh Lampiran &rarr;
                            </a>
                        </div>

                        <form @submit.prevent="submitGrade(sub.id)" class="flex flex-col gap-2 sm:w-72">
                            <div>
                                <label class="text-xs font-medium text-gray-600">Nilai (Maks {{ assignment.max_score }})</label>
                                <input
                                    type="number"
                                    min="0"
                                    :max="assignment.max_score"
                                    v-model="gradeForms[sub.id].score"
                                    class="mt-1 block w-full rounded-xl border-gray-300 text-sm shadow-sm"
                                    required
                                />
                            </div>
                            <div>
                                <label class="text-xs font-medium text-gray-600">Feedback</label>
                                <input
                                    type="text"
                                    v-model="gradeForms[sub.id].feedback"
                                    class="mt-1 block w-full rounded-xl border-gray-300 text-sm shadow-sm"
                                    placeholder="Catatan opsional"
                                />
                            </div>
                            <PrimaryButton :disabled="gradeForms[sub.id].processing" class="justify-center">
                                Simpan Nilai
                            </PrimaryButton>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
