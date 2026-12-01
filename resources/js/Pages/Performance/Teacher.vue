<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    courses: Array,
});
</script>

<template>
    <Head title="Performa Kelas" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Performa Kelas (Pengajar)</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                <div v-if="courses.length === 0" class="rounded-2xl bg-white p-8 text-center text-sm text-gray-500 shadow-sm">
                    Belum ada kursus yang Anda ajar.
                </div>

                <div v-else class="grid grid-cols-1 gap-4 xs:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 lg:gap-6">
                    <div
                        v-for="course in courses"
                        :key="course.id"
                        class="flex flex-col justify-between rounded-2xl border border-gray-100 bg-white p-6 shadow-sm"
                    >
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ course.title }}</h3>
                            <p v-if="course.teacher" class="mt-1 text-xs text-gray-500">Pengajar: {{ course.teacher.name }}</p>
                            <div class="mt-4 flex flex-wrap gap-2 text-xs">
                                <span class="rounded-full bg-emerald-50 px-3 py-1 font-medium text-emerald-700">
                                    {{ course.students_count }} Siswa
                                </span>
                                <span class="rounded-full bg-purple-50 px-3 py-1 font-medium text-purple-700">
                                    {{ course.quizzes_count }} Kuis
                                </span>
                                <span class="rounded-full bg-amber-50 px-3 py-1 font-medium text-amber-700">
                                    {{ course.assignments_count }} Tugas
                                </span>
                            </div>
                        </div>
                        <div class="mt-5 border-t border-gray-100 pt-4">
                            <Link
                                :href="route('performance.course', course.id)"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700"
                            >
                                Lihat Performa Siswa &rarr;
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
