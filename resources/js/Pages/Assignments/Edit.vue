<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    assignment: Object,
});

const formatForInput = (dateStr) => {
    if (!dateStr) return '';
    return new Date(dateStr).toISOString().slice(0, 16);
};

const form = useForm({
    title: props.assignment.title,
    description: props.assignment.description,
    deadline: formatForInput(props.assignment.deadline),
    max_score: props.assignment.max_score,
});

const submit = () => {
    form.put(route('assignments.update', props.assignment.id));
};
</script>

<template>
    <Head title="Edit Tugas" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Tugas - {{ assignment.title }}</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <InputLabel for="title" value="Judul Tugas" />
                            <TextInput id="title" v-model="form.title" type="text" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.title" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="description" value="Instruksi Tugas" />
                            <textarea id="description" v-model="form.description" rows="4" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required></textarea>
                            <InputError :message="form.errors.description" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <InputLabel for="deadline" value="Deadline" />
                                <TextInput id="deadline" v-model="form.deadline" type="datetime-local" class="mt-1 block w-full" required />
                                <InputError :message="form.errors.deadline" class="mt-2" />
                            </div>
                            <div>
                                <InputLabel for="max_score" value="Nilai Maksimal" />
                                <TextInput id="max_score" v-model="form.max_score" type="number" min="1" max="100" class="mt-1 block w-full" required />
                                <InputError :message="form.errors.max_score" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-2">
                            <Link :href="route('assignments.show', assignment.id)" class="text-sm text-gray-600 hover:underline">Batal</Link>
                            <PrimaryButton :disabled="form.processing">Perbarui Tugas</PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
