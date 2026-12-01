<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    courses: Array,
    selectedCourseId: Number,
});

const form = useForm({
    course_id: props.selectedCourseId || (props.courses[0]?.id ?? ''),
    title: '',
    description: '',
    duration: 30,
    passing_score: 70,
});

const submit = () => {
    form.post(route('quizzes.store'));
};
</script>

<template>
    <Head title="Buat Kuis" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Buat Kuis Baru</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <div v-if="courses.length === 0" class="text-sm text-gray-600">
                        Anda harus membuat kursus terlebih dahulu sebelum membuat kuis.
                    </div>
                    <form v-else @submit.prevent="submit" class="space-y-4">
                        <div>
                            <InputLabel for="course_id" value="Kursus" />
                            <select id="course_id" v-model="form.course_id" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option v-for="course in courses" :key="course.id" :value="course.id">{{ course.title }}</option>
                            </select>
                            <InputError :message="form.errors.course_id" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="title" value="Judul Kuis" />
                            <TextInput id="title" v-model="form.title" type="text" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.title" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="description" value="Deskripsi (Opsional)" />
                            <textarea id="description" v-model="form.description" rows="3" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                            <InputError :message="form.errors.description" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <InputLabel for="duration" value="Durasi (Menit)" />
                                <TextInput id="duration" v-model="form.duration" type="number" min="1" class="mt-1 block w-full" required />
                                <InputError :message="form.errors.duration" class="mt-2" />
                            </div>
                            <div>
                                <InputLabel for="passing_score" value="Nilai Lulus (%)" />
                                <TextInput id="passing_score" v-model="form.passing_score" type="number" min="0" max="100" class="mt-1 block w-full" required />
                                <InputError :message="form.errors.passing_score" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-2">
                            <Link :href="route('quizzes.index')" class="text-sm text-gray-600 hover:underline">Batal</Link>
                            <PrimaryButton :disabled="form.processing">Simpan Kuis</PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
