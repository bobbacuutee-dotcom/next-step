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

const bannerGradients = [
    'from-indigo-500 to-blue-600',
    'from-emerald-500 to-teal-600',
    'from-violet-500 to-purple-600',
    'from-amber-500 to-orange-600',
];

const enroll = (courseId) => {
    router.post(route('courses.enroll', courseId));
};
</script>

<template>
    <Head title="Daftar Kursus" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold leading-tight text-slate-900">Daftar Kursus</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Temukan dan ikuti kursus yang tersedia.</p>
                </div>
                <Link
                    v-if="canCreateCourse"
                    :href="route('courses.create')"
                    class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-2xs transition hover:bg-indigo-700"
                >
                    + Buat Kursus
                </Link>
            </div>
        </template>

        <div class="py-6 sm:py-8">
            <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                <div v-if="courses.length === 0" class="rounded-2xl border border-slate-200/70 bg-white p-8 text-center text-slate-500 shadow-2xs">
                    Belum ada kursus tersedia.
                </div>

                <div v-else class="grid grid-cols-1 gap-5 xs:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">
                    <div
                        v-for="(course, idx) in courses"
                        :key="course.id"
                        class="group flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs transition duration-200 hover:-translate-y-0.5 hover:shadow-md"
                    >
                        <div>
                            <div class="flex h-32 items-end justify-between bg-gradient-to-br p-4 text-white" :class="bannerGradients[idx % bannerGradients.length]">
                                <span class="rounded-full bg-white/20 px-2.5 py-0.5 text-xs font-semibold backdrop-blur-xs">
                                    {{ course.lessons_count }} Materi
                                </span>
                                <span class="rounded-full bg-white/20 px-2.5 py-0.5 text-xs font-semibold backdrop-blur-xs">
                                    {{ course.students_count }} Peserta
                                </span>
                            </div>
                            <div class="p-5">
                                <h3 class="line-clamp-1 text-lg font-bold text-slate-900 group-hover:text-indigo-600">{{ course.title }}</h3>
                                <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ course.description }}</p>
                                <div class="mt-4 flex items-center gap-2 text-xs text-slate-600">
                                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-indigo-100 text-[11px] font-bold text-indigo-700">
                                        {{ course.teacher?.name?.charAt(0)?.toUpperCase() ?? 'D' }}
                                    </span>
                                    <span class="font-medium">{{ course.teacher?.name }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/70 px-5 py-3">
                            <Link :href="route('courses.show', course.id)" class="text-sm font-semibold text-indigo-600 hover:underline">
                                Detail Kursus &rarr;
                            </Link>
                            <template v-if="isStudent">
                                <button
                                    v-if="!enrolledCourseIds.includes(course.id)"
                                    @click="enroll(course.id)"
                                    class="rounded-xl bg-indigo-600 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-indigo-700"
                                >
                                    Daftar
                                </button>
                                <span
                                    v-else
                                    class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800"
                                >
                                    Terdaftar
                                </span>
                            </template>
                            <span
                                v-else-if="course.user_id === $page.props.auth.user.id"
                                class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800"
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
