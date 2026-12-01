<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    quiz: Object,
    question: Object,
});

const form = useForm({
    question_text: props.question.question_text,
    option_a: props.question.option_a,
    option_b: props.question.option_b,
    option_c: props.question.option_c,
    option_d: props.question.option_d,
    correct_option: props.question.correct_option,
    score: props.question.score,
});

const submit = () => {
    form.put(route('quizzes.questions.update', [props.quiz.id, props.question.id]));
};
</script>

<template>
    <Head title="Edit Soal" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Soal - {{ quiz.title }}</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <InputLabel for="question_text" value="Pertanyaan" />
                            <textarea id="question_text" v-model="form.question_text" rows="3" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required></textarea>
                            <InputError :message="form.errors.question_text" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <InputLabel for="option_a" value="Opsi A" />
                                <TextInput id="option_a" v-model="form.option_a" type="text" class="mt-1 block w-full" required />
                                <InputError :message="form.errors.option_a" class="mt-2" />
                            </div>
                            <div>
                                <InputLabel for="option_b" value="Opsi B" />
                                <TextInput id="option_b" v-model="form.option_b" type="text" class="mt-1 block w-full" required />
                                <InputError :message="form.errors.option_b" class="mt-2" />
                            </div>
                            <div>
                                <InputLabel for="option_c" value="Opsi C" />
                                <TextInput id="option_c" v-model="form.option_c" type="text" class="mt-1 block w-full" required />
                                <InputError :message="form.errors.option_c" class="mt-2" />
                            </div>
                            <div>
                                <InputLabel for="option_d" value="Opsi D" />
                                <TextInput id="option_d" v-model="form.option_d" type="text" class="mt-1 block w-full" required />
                                <InputError :message="form.errors.option_d" class="mt-2" />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <InputLabel for="correct_option" value="Jawaban Benar" />
                                <select id="correct_option" v-model="form.correct_option" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="a">A</option>
                                    <option value="b">B</option>
                                    <option value="c">C</option>
                                    <option value="d">D</option>
                                </select>
                                <InputError :message="form.errors.correct_option" class="mt-2" />
                            </div>
                            <div>
                                <InputLabel for="score" value="Bobot Poin" />
                                <TextInput id="score" v-model="form.score" type="number" min="1" class="mt-1 block w-full" required />
                                <InputError :message="form.errors.score" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-2">
                            <Link :href="route('quizzes.show', quiz.id)" class="text-sm text-gray-600 hover:underline">Batal</Link>
                            <PrimaryButton :disabled="form.processing">Perbarui Soal</PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
