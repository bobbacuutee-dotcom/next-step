<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    courses: Array,
});

const dropCourse = (courseId) => {
    if (confirm('Yakin ingin keluar dari kelas ini?')) {
        router.delete(route('courses.drop', courseId));
    }
};
</script>

<template>
    <Head title="Kelas Saya" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Kelas yang Saya Ikuti</h2>
                <Link :href="route('courses.index')" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                    Cari Kursus
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                <div v-if="courses.length === 0" class="rounded-2xl bg-white p-8 text-center text-gray-500 shadow-sm">
                    Anda belum terdaftar di kursus mana pun.
                </div>

                <div v-else class="grid grid-cols-1 gap-4 xs:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 lg:gap-6">
                    <div v-for="course in courses" :key="course.id" class="flex flex-col justify-between rounded-2xl bg-white p-6 shadow-sm">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ course.title }}</h3>
                            <p class="mt-2 line-clamp-3 text-sm text-gray-600">{{ course.description }}</p>
                            <div class="mt-4 text-xs text-gray-500">
                                Pengajar: {{ course.teacher?.name }} &bull; {{ course.lessons_count }} Materi
                            </div>
                        </div>
                        <div class="mt-5 flex items-center justify-between border-t pt-4">
                            <Link :href="route('courses.show', course.id)" class="text-sm font-medium text-indigo-600 hover:underline">
                                Masuk Kelas &rarr;
                            </Link>
                            <button @click="dropCourse(course.id)" class="text-xs text-red-600 hover:underline">Keluar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
