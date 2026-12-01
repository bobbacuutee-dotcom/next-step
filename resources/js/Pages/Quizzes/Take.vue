<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { onMounted, onUnmounted, ref } from 'vue';

const props = defineProps({
    quiz: Object,
    attempt: Object,
});

const initialAnswers = {};
props.quiz.questions.forEach((q) => {
    initialAnswers[q.id] = null;
});

const form = useForm({
    answers: initialAnswers,
});

const remainingSeconds = ref(props.quiz.duration * 60);
let timer = null;

const formatTime = (secs) => {
    const m = Math.floor(secs / 60);
    const s = secs % 60;
    return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
};

const submitQuiz = () => {
    form.post(route('quizzes.submit', props.quiz.id));
};

onMounted(() => {
    timer = setInterval(() => {
        if (remainingSeconds.value > 0) {
            remainingSeconds.value -= 1;
        } else {
            clearInterval(timer);
            submitQuiz();
        }
    }, 1000);
});

onUnmounted(() => {
    if (timer) clearInterval(timer);
});
</script>

<template>
    <Head :title="`Kerjakan: ${quiz.title}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ quiz.title }}</h2>
                <div class="rounded-md bg-indigo-50 px-3 py-1.5 text-sm font-semibold text-indigo-700">
                    Sisa Waktu: {{ formatTime(remainingSeconds) }}
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <form @submit.prevent="submitQuiz" class="space-y-6">
                    <div v-for="(question, idx) in quiz.questions" :key="question.id" class="rounded-2xl bg-white p-6 shadow-sm">
                        <div class="font-medium text-gray-900">
                            {{ idx + 1 }}. {{ question.question_text }}
                            <span class="ms-2 text-xs text-gray-500">({{ question.score }} poin)</span>
                        </div>
                        <div class="mt-4 space-y-2">
                            <label
                                v-for="opt in ['a', 'b', 'c', 'd']"
                                :key="opt"
                                class="flex cursor-pointer items-center gap-3 rounded border border-gray-200 p-3 hover:bg-gray-50"
                            >
                                <input
                                    type="radio"
                                    :name="`question_${question.id}`"
                                    :value="opt"
                                    v-model="form.answers[question.id]"
                                    class="text-indigo-600 focus:ring-indigo-500"
                                />
                                <span class="text-sm text-gray-800">
                                    <strong class="uppercase">{{ opt }}.</strong> {{ question[`option_${opt}`] }}
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <PrimaryButton :disabled="form.processing">Kumpulkan Jawaban</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
