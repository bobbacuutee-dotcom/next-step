<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    assignment: Object,
    isOwner: Boolean,
    isEnrolled: Boolean,
    mySubmission: Object,
});

const page = usePage();
const isStudent = computed(() => (page.props.auth?.user?.role ?? 'student') === 'student');

const form = useForm({
    content: props.mySubmission?.content ?? '',
    file: null,
});

const submitAssignment = () => {
    form.post(route('assignments.submit', props.assignment.id));
};

const deleteAssignment = () => {
    if (confirm('Hapus tugas ini?')) {
        router.delete(route('assignments.destroy', props.assignment.id));
    }
};
</script>

<template>
    <Head :title="assignment.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="text-xs font-medium text-indigo-600">{{ assignment.course?.title }}</div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ assignment.title }}</h2>
                </div>
                <div v-if="isOwner" class="flex gap-2">
                    <Link :href="route('assignments.submissions', assignment.id)" class="rounded-xl bg-indigo-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                        Lihat Pengumpulan
                    </Link>
                    <Link :href="route('assignments.edit', assignment.id)" class="rounded-xl bg-gray-100 px-3.5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200">
                        Edit
                    </Link>
                    <button @click="deleteAssignment" class="rounded-xl bg-red-50 px-3.5 py-2 text-sm font-medium text-red-700 hover:bg-red-100">
                        Hapus
                    </button>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-4xl space-y-6 px-3 sm:px-6 lg:px-8 2xl:max-w-5xl">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <div class="mb-3 text-sm text-gray-500">
                        Deadline: <strong>{{ new Date(assignment.deadline).toLocaleString('id-ID') }}</strong> &bull;
                        Nilai Maksimal: <strong>{{ assignment.max_score }}</strong>
                    </div>
                    <p class="whitespace-pre-line text-gray-700">{{ assignment.description }}</p>
                </div>

                <!-- Form Pengumpulan (Hanya Siswa Terdaftar) -->
                <div v-if="isStudent && isEnrolled" class="rounded-2xl bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-lg font-semibold text-gray-800">Pengumpulan Tugas</h3>

                    <div v-if="mySubmission" class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-900">
                        <div><strong>Status:</strong> Dikumpulkan pada {{ new Date(mySubmission.submitted_at).toLocaleString('id-ID') }}</div>
                        <div v-if="mySubmission.score !== null" class="mt-1">
                            <strong>Nilai:</strong> {{ mySubmission.score }} / {{ assignment.max_score }}
                        </div>
                        <div v-if="mySubmission.feedback" class="mt-1">
                            <strong>Catatan Pengajar:</strong> {{ mySubmission.feedback }}
                        </div>
                    </div>

                    <form @submit.prevent="submitAssignment" class="space-y-4">
                        <div>
                            <InputLabel for="content" value="Jawaban / Catatan Pengumpulan" />
                            <textarea
                                id="content"
                                v-model="form.content"
                                rows="4"
                                class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Tuliskan jawaban atau tautan tugas Anda..."
                            ></textarea>
                            <InputError :message="form.errors.content" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="file" value="Lampiran File (PDF, DOC, DOCX, ZIP - Maks 5MB)" />
                            <input
                                id="file"
                                type="file"
                                accept=".pdf,.doc,.docx,.zip"
                                @input="form.file = $event.target.files[0]"
                                class="mt-1 block w-full text-sm text-gray-500"
                            />
                            <InputError :message="form.errors.file" class="mt-2" />
                        </div>

                        <div class="flex justify-end">
                            <PrimaryButton :disabled="form.processing">
                                {{ mySubmission ? 'Perbarui Pengumpulan' : 'Kumpulkan Tugas' }}
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
