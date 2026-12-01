<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    course: Object,
    lesson: Object,
});

const form = useForm({
    title: props.lesson.title,
    content: props.lesson.content,
    video_url: props.lesson.video_url ?? '',
});

const submit = () => {
    form.put(route('courses.lessons.update', [props.course.id, props.lesson.id]));
};
</script>

<template>
    <Head title="Edit Materi" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Materi - {{ course.title }}</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <InputLabel for="title" value="Judul Materi" />
                            <TextInput id="title" v-model="form.title" type="text" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.title" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="content" value="Konten Materi" />
                            <textarea
                                id="content"
                                v-model="form.content"
                                rows="6"
                                class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            ></textarea>
                            <InputError :message="form.errors.content" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="video_url" value="URL Video (Opsional)" />
                            <TextInput id="video_url" v-model="form.video_url" type="url" class="mt-1 block w-full" />
                            <InputError :message="form.errors.video_url" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-2">
                            <Link :href="route('courses.show', course.id)" class="text-sm text-gray-600 hover:underline">Batal</Link>
                            <PrimaryButton :disabled="form.processing">Perbarui Materi</PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
