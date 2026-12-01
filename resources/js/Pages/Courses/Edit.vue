<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    course: Object,
});

const form = useForm({
    _method: 'PUT',
    title: props.course.title,
    description: props.course.description,
    thumbnail: null,
});

const submit = () => {
    form.post(route('courses.update', props.course.id));
};
</script>

<template>
    <Head title="Edit Kursus" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Kursus</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <InputLabel for="title" value="Judul Kursus" />
                            <TextInput id="title" v-model="form.title" type="text" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.title" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="description" value="Deskripsi" />
                            <textarea
                                id="description"
                                v-model="form.description"
                                rows="4"
                                class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            ></textarea>
                            <InputError :message="form.errors.description" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="thumbnail" value="Ganti Thumbnail (Opsional)" />
                            <input
                                id="thumbnail"
                                type="file"
                                accept="image/*"
                                @input="form.thumbnail = $event.target.files[0]"
                                class="mt-1 block w-full text-sm text-gray-500"
                            />
                            <InputError :message="form.errors.thumbnail" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-2">
                            <Link :href="route('courses.show', course.id)" class="text-sm text-gray-600 hover:underline">Batal</Link>
                            <PrimaryButton :disabled="form.processing">Perbarui Kursus</PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
