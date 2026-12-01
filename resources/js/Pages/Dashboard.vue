<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    stats: {
        type: Object,
        default: () => ({}),
    },
    recentCourses: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const role = computed(() => page.props.auth?.user?.role ?? 'student');
const isAdmin = computed(() => role.value === 'admin');
const isTeacher = computed(() => role.value === 'teacher');
const isStudent = computed(() => role.value === 'student');
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">
                        Dashboard {{ isAdmin ? 'Administrator' : (isTeacher ? 'Pengajar' : 'Siswa') }}
                    </h2>
                    <p class="mt-0.5 text-sm text-gray-500">
                        Selamat datang, {{ $page.props.auth.user.name }}.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <Link
                        v-if="isAdmin"
                        :href="route('admin.users.index')"
                        class="rounded-xl bg-gray-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-700"
                    >
                        Kelola Pengguna
                    </Link>
                    <Link
                        v-if="isTeacher || isAdmin"
                        :href="route('courses.create')"
                        class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700"
                    >
                        + Buat Kursus
                    </Link>
                    <Link
                        v-if="isStudent"
                        :href="route('courses.index')"
                        class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700"
                    >
                        Jelajahi Kursus
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-6 sm:py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                <!-- Admin Stats -->
                <div v-if="isAdmin" class="grid grid-cols-1 gap-3 xs:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 lg:gap-4">
                    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5 2xl:p-6">
                        <div class="text-xs text-gray-500 sm:text-sm">Total Pengguna</div>
                        <div class="mt-1 text-2xl font-bold text-gray-900 2xl:text-3xl">{{ stats.total_users ?? 0 }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5 2xl:p-6">
                        <div class="text-xs text-gray-500 sm:text-sm">Total Siswa</div>
                        <div class="mt-1 text-2xl font-bold text-blue-600 2xl:text-3xl">{{ stats.total_students ?? 0 }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5 2xl:p-6">
                        <div class="text-xs text-gray-500 sm:text-sm">Total Guru</div>
                        <div class="mt-1 text-2xl font-bold text-emerald-600 2xl:text-3xl">{{ stats.total_teachers ?? 0 }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5 2xl:p-6">
                        <div class="text-xs text-gray-500 sm:text-sm">Total Kursus</div>
                        <div class="mt-1 text-2xl font-bold text-indigo-600 2xl:text-3xl">{{ stats.total_courses ?? 0 }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm xs:col-span-2 md:col-span-1 sm:p-5 2xl:p-6">
                        <div class="text-xs text-gray-500 sm:text-sm">Total Pendaftaran</div>
                        <div class="mt-1 text-2xl font-bold text-purple-600 2xl:text-3xl">{{ stats.total_enrollments ?? 0 }}</div>
                    </div>
                </div>

                <!-- Teacher Stats -->
                <div v-else-if="isTeacher" class="grid grid-cols-1 gap-3 xs:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 lg:gap-4">
                    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5 2xl:p-6">
                        <div class="text-xs text-gray-500 sm:text-sm">Kursus Diajar</div>
                        <div class="mt-1 text-2xl font-bold text-emerald-600 2xl:text-3xl">{{ stats.my_courses ?? 0 }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5 2xl:p-6">
                        <div class="text-xs text-gray-500 sm:text-sm">Total Siswa</div>
                        <div class="mt-1 text-2xl font-bold text-indigo-600 2xl:text-3xl">{{ stats.total_students ?? 0 }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5 2xl:p-6">
                        <div class="text-xs text-gray-500 sm:text-sm">Total Materi</div>
                        <div class="mt-1 text-2xl font-bold text-blue-600 2xl:text-3xl">{{ stats.total_lessons ?? 0 }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5 2xl:p-6">
                        <div class="text-xs text-gray-500 sm:text-sm">Total Kuis</div>
                        <div class="mt-1 text-2xl font-bold text-purple-600 2xl:text-3xl">{{ stats.total_quizzes ?? 0 }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm xs:col-span-2 md:col-span-1 sm:p-5 2xl:p-6">
                        <div class="text-xs text-gray-500 sm:text-sm">Total Tugas</div>
                        <div class="mt-1 text-2xl font-bold text-amber-600 2xl:text-3xl">{{ stats.total_assignments ?? 0 }}</div>
                    </div>
                </div>

                <!-- Student Stats -->
                <div v-else class="grid grid-cols-1 gap-3 xs:grid-cols-2 lg:grid-cols-4 lg:gap-4">
                    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5 2xl:p-6">
                        <div class="text-xs text-gray-500 sm:text-sm">Total Kursus</div>
                        <div class="mt-1 text-2xl font-bold text-gray-900 2xl:text-3xl">{{ stats.total_courses ?? 0 }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5 2xl:p-6">
                        <div class="text-xs text-gray-500 sm:text-sm">Kelas Diikuti</div>
                        <div class="mt-1 text-2xl font-bold text-indigo-600 2xl:text-3xl">{{ stats.enrolled_courses ?? 0 }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5 2xl:p-6">
                        <div class="text-xs text-gray-500 sm:text-sm">Tugas Belum Selesai</div>
                        <div class="mt-1 text-2xl font-bold text-amber-600 2xl:text-3xl">{{ stats.pending_assignments ?? 0 }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5 2xl:p-6">
                        <div class="text-xs text-gray-500 sm:text-sm">Kuis Tersedia</div>
                        <div class="mt-1 text-2xl font-bold text-purple-600 2xl:text-3xl">{{ stats.total_quizzes ?? 0 }}</div>
                    </div>
                </div>

                <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-6 2xl:p-8">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-base font-semibold text-gray-800 sm:text-lg 2xl:text-xl">
                            {{ isTeacher ? 'Kursus yang Anda Ajar' : 'Kursus Terbaru' }}
                        </h3>
                        <Link
                            :href="isTeacher ? route('courses.my') : (isAdmin ? route('admin.courses.index') : route('courses.index'))"
                            class="text-sm font-medium text-indigo-600 hover:underline"
                        >
                            Lihat Semua &rarr;
                        </Link>
                    </div>

                    <div v-if="recentCourses.length === 0" class="py-6 text-center text-sm text-gray-500">
                        Belum ada kursus tersedia.
                    </div>

                    <div v-else class="grid grid-cols-1 gap-4 md:grid-cols-2 2xl:grid-cols-4">
                        <div
                            v-for="course in recentCourses"
                            :key="course.id"
                            class="flex flex-col justify-between rounded-2xl border border-gray-200 p-5 transition hover:border-indigo-300"
                        >
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ course.title }}</h4>
                                <p class="mt-1 line-clamp-2 text-sm text-gray-600">{{ course.description }}</p>
                            </div>
                            <div class="mt-4 flex items-center justify-between text-xs text-gray-500">
                                <span>Pengajar: {{ course.teacher?.name }} ({{ course.lessons_count }} materi)</span>
                                <Link :href="route('courses.show', course.id)" class="rounded-lg bg-indigo-50 px-3 py-1.5 font-medium text-indigo-600 hover:bg-indigo-100">
                                    Buka Kursus
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
