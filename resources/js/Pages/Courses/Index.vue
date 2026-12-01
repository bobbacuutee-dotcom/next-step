<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    courses: Array,
    enrolledCourseIds: Array,
});

const page = usePage();
const role = computed(() => page.props.auth?.user?.role ?? 'student');
const canCreateCourse = computed(() => role.value === 'teacher' || role.value === 'admin');
const isStudent = computed(() => role.value === 'student');

const enroll = (courseId) => {
    router.post(route('courses.enroll', courseId));
};
</script>

<template>
    <Head title="Daftar Kursus" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Daftar Kursus</h2>
                <Link
                    v-if="canCreateCourse"
                    :href="route('courses.create')"
                    class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700"
                >
                    + Buat Kursus
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                <div v-if="courses.length === 0" class="rounded-2xl bg-white p-8 text-center text-gray-500 shadow-sm">
                    Belum ada kursus tersedia.
                </div>

                <div v-else class="grid grid-cols-1 gap-4 xs:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 lg:gap-6">
                    <div
                        v-for="course in courses"
                        :key="course.id"
                        class="flex flex-col justify-between overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
                    >
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-900">{{ course.title }}</h3>
                            <p class="mt-2 line-clamp-3 text-sm text-gray-600">{{ course.description }}</p>
                            <div class="mt-4 flex flex-wrap gap-2 text-xs text-gray-500">
                                <span class="rounded-full bg-gray-100 px-2.5 py-1">Pengajar: {{ course.teacher?.name }}</span>
                                <span class="rounded-full bg-blue-50 px-2.5 py-1 text-blue-700">{{ course.lessons_count }} Materi</span>
                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-emerald-700">{{ course.students_count }} Peserta</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between border-t border-gray-100 bg-gray-50 px-6 py-3">
                            <Link :href="route('courses.show', course.id)" class="text-sm font-medium text-indigo-600 hover:underline">
                                Detail Kursus
                            </Link>
                            <template v-if="isStudent">
                                <button
                                    v-if="!enrolledCourseIds.includes(course.id)"
                                    @click="enroll(course.id)"
                                    class="rounded-xl bg-indigo-600 px-3.5 py-1.5 text-xs font-medium text-white transition hover:bg-indigo-700"
                                >
                                    Daftar
                                </button>
                                <span
                                    v-else
                                    class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800"
                                >
                                    Terdaftar
                                </span>
                            </template>
                            <span
                                v-else-if="course.user_id === $page.props.auth.user.id"
                                class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-800"
                            >
                                Pengajar
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
