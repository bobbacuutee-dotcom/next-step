<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    courses: Array,
});
</script>

<template>
    <Head title="Kursus Saya (Pengajar)" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Kursus yang Saya Ajar</h2>
                <Link :href="route('courses.create')" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                    + Buat Kursus
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                <div v-if="courses.length === 0" class="rounded-2xl bg-white p-8 text-center text-gray-500 shadow-sm">
                    Anda belum membuat kursus.
                </div>

                <div v-else class="grid grid-cols-1 gap-4 xs:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 lg:gap-6">
                    <div v-for="course in courses" :key="course.id" class="flex flex-col justify-between rounded-2xl bg-white p-6 shadow-sm">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ course.title }}</h3>
                            <p class="mt-2 line-clamp-3 text-sm text-gray-600">{{ course.description }}</p>
                            <div class="mt-4 flex gap-2 text-xs text-gray-500">
                                <span class="rounded bg-blue-50 px-2 py-1 text-blue-700">{{ course.lessons_count }} Materi</span>
                                <span class="rounded bg-emerald-50 px-2 py-1 text-emerald-700">{{ course.students_count }} Peserta</span>
                            </div>
                        </div>
                        <div class="mt-5 flex flex-wrap gap-2 border-t pt-4 text-xs">
                            <Link :href="route('courses.show', course.id)" class="rounded bg-indigo-50 px-3 py-1.5 font-medium text-indigo-700 hover:bg-indigo-100">Kelola</Link>
                            <Link :href="route('attendance.report', course.id)" class="rounded bg-emerald-50 px-3 py-1.5 font-medium text-emerald-700 hover:bg-emerald-100">Absensi</Link>
                            <Link :href="route('performance.course', course.id)" class="rounded bg-purple-50 px-3 py-1.5 font-medium text-purple-700 hover:bg-purple-100">Performa</Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
