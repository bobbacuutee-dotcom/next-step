<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BarChart from '@/Components/BarChart.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({}),
    },
    recentCourses: {
        type: Array,
        default: () => [],
    },
    upcomingAssignments: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const role = computed(() => page.props.auth?.user?.role ?? 'student');
const isAdmin = computed(() => role.value === 'admin');
const isTeacher = computed(() => role.value === 'teacher');
const isStudent = computed(() => role.value === 'student');

const bannerGradients = [
    'from-indigo-500 to-blue-600',
    'from-emerald-500 to-teal-600',
    'from-violet-500 to-purple-600',
    'from-amber-500 to-orange-600',
];

const dashboardChartItems = computed(() => {
    if (isAdmin.value) {
        return [
            { label: 'Siswa', value: props.stats.total_students ?? 0, color: 'bg-blue-500' },
            { label: 'Dosen', value: props.stats.total_teachers ?? 0, color: 'bg-emerald-500' },
            { label: 'Kursus', value: props.stats.total_courses ?? 0, color: 'bg-indigo-500' },
            { label: 'Pendaftaran', value: props.stats.total_enrollments ?? 0, color: 'bg-purple-500' },
        ];
    }
    if (isTeacher.value) {
        return [
            { label: 'Kursus Diajar', value: props.stats.my_courses ?? 0, color: 'bg-emerald-500' },
            { label: 'Total Siswa', value: props.stats.total_students ?? 0, color: 'bg-indigo-500' },
            { label: 'Total Materi', value: props.stats.total_lessons ?? 0, color: 'bg-blue-500' },
            { label: 'Total Kuis', value: props.stats.total_quizzes ?? 0, color: 'bg-purple-500' },
            { label: 'Total Tugas', value: props.stats.total_assignments ?? 0, color: 'bg-amber-500' },
        ];
    }
    return [
        { label: 'Kelas Diikuti', value: props.stats.enrolled_courses ?? 0, color: 'bg-indigo-500' },
        { label: 'Kuis Tersedia', value: props.stats.total_quizzes ?? 0, color: 'bg-purple-500' },
        { label: 'Tugas Belum Selesai', value: props.stats.pending_assignments ?? 0, color: 'bg-amber-500' },
        { label: 'Total Kursus', value: props.stats.total_courses ?? 0, color: 'bg-emerald-500' },
    ];
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="py-6 sm:py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                <!-- Welcome Hero Banner -->
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-600 via-indigo-600 to-violet-600 p-6 text-white shadow-md sm:p-8">
                    <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <span class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-indigo-100">
                                Panel {{ isAdmin ? 'Administrator' : (isTeacher ? 'Dosen / Pengajar' : 'Siswa / Mahasiswa') }}
                            </span>
                            <h1 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">
                                Selamat datang, {{ $page.props.auth.user.name }}!
                            </h1>
                            <p class="mt-1 max-w-2xl text-sm text-indigo-100">
                                <template v-if="isAdmin">Kelola pengguna, pantau seluruh kursus, dan perbarui status kehadiran siswa dengan mudah.</template>
                                <template v-else-if="isTeacher">Kelola materi, kuis, tugas, absensi, dan pantau performa mahasiswa di kelas Anda.</template>
                                <template v-else>Lanjutkan perjalanan belajar Anda, selesaikan materi, dan pantau perkembangan nilai Anda.</template>
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <Link
                                v-if="isAdmin"
                                :href="route('admin.users.index')"
                                class="rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-indigo-700 shadow-sm transition hover:bg-indigo-50"
                            >
                                Kelola Pengguna
                            </Link>
                            <Link
                                v-if="isTeacher"
                                :href="route('courses.create')"
                                class="rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-indigo-700 shadow-sm transition hover:bg-indigo-50"
                            >
                                + Buat Kursus Baru
                            </Link>
                            <Link
                                v-if="isStudent"
                                :href="route('courses.index')"
                                class="rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-indigo-700 shadow-sm transition hover:bg-indigo-50"
                            >
                                Jelajahi Kursus
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Admin Stats -->
                <div v-if="isAdmin" class="grid grid-cols-1 gap-3 xs:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 lg:gap-4">
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 bg-white p-4 shadow-2xs sm:p-5">
                        <div>
                            <div class="text-xs font-medium text-slate-500">Total Pengguna</div>
                            <div class="mt-1 text-2xl font-bold text-slate-900">{{ stats.total_users ?? 0 }}</div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 bg-white p-4 shadow-2xs sm:p-5">
                        <div>
                            <div class="text-xs font-medium text-slate-500">Total Siswa</div>
                            <div class="mt-1 text-2xl font-bold text-blue-600">{{ stats.total_students ?? 0 }}</div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l9-5-9-5-9 5 9 5z" /></svg>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 bg-white p-4 shadow-2xs sm:p-5">
                        <div>
                            <div class="text-xs font-medium text-slate-500">Total Dosen</div>
                            <div class="mt-1 text-2xl font-bold text-emerald-600">{{ stats.total_teachers ?? 0 }}</div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 bg-white p-4 shadow-2xs sm:p-5">
                        <div>
                            <div class="text-xs font-medium text-slate-500">Total Kursus</div>
                            <div class="mt-1 text-2xl font-bold text-indigo-600">{{ stats.total_courses ?? 0 }}</div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 bg-white p-4 shadow-2xs xs:col-span-2 md:col-span-1 sm:p-5">
                        <div>
                            <div class="text-xs font-medium text-slate-500">Pendaftaran</div>
                            <div class="mt-1 text-2xl font-bold text-purple-600">{{ stats.total_enrollments ?? 0 }}</div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                    </div>
                </div>

                <!-- Teacher Stats -->
                <div v-else-if="isTeacher" class="grid grid-cols-1 gap-3 xs:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 lg:gap-4">
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 bg-white p-4 shadow-2xs sm:p-5">
                        <div>
                            <div class="text-xs font-medium text-slate-500">Kursus Diajar</div>
                            <div class="mt-1 text-2xl font-bold text-emerald-600">{{ stats.my_courses ?? 0 }}</div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 bg-white p-4 shadow-2xs sm:p-5">
                        <div>
                            <div class="text-xs font-medium text-slate-500">Total Siswa</div>
                            <div class="mt-1 text-2xl font-bold text-indigo-600">{{ stats.total_students ?? 0 }}</div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 bg-white p-4 shadow-2xs sm:p-5">
                        <div>
                            <div class="text-xs font-medium text-slate-500">Total Materi</div>
                            <div class="mt-1 text-2xl font-bold text-blue-600">{{ stats.total_lessons ?? 0 }}</div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 bg-white p-4 shadow-2xs sm:p-5">
                        <div>
                            <div class="text-xs font-medium text-slate-500">Total Kuis</div>
                            <div class="mt-1 text-2xl font-bold text-purple-600">{{ stats.total_quizzes ?? 0 }}</div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 bg-white p-4 shadow-2xs xs:col-span-2 md:col-span-1 sm:p-5">
                        <div>
                            <div class="text-xs font-medium text-slate-500">Total Tugas</div>
                            <div class="mt-1 text-2xl font-bold text-amber-600">{{ stats.total_assignments ?? 0 }}</div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                        </div>
                    </div>
                </div>

                <!-- Student Stats -->
                <div v-else class="grid grid-cols-1 gap-3 xs:grid-cols-2 lg:grid-cols-4 lg:gap-4">
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 bg-white p-4 shadow-2xs sm:p-5">
                        <div>
                            <div class="text-xs font-medium text-slate-500">Total Kursus</div>
                            <div class="mt-1 text-2xl font-bold text-slate-900">{{ stats.total_courses ?? 0 }}</div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 bg-white p-4 shadow-2xs sm:p-5">
                        <div>
                            <div class="text-xs font-medium text-slate-500">Kelas Diikuti</div>
                            <div class="mt-1 text-2xl font-bold text-indigo-600">{{ stats.enrolled_courses ?? 0 }}</div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l9-5-9-5-9 5 9 5z" /></svg>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 bg-white p-4 shadow-2xs sm:p-5">
                        <div>
                            <div class="text-xs font-medium text-slate-500">Tugas Belum Selesai</div>
                            <div class="mt-1 text-2xl font-bold text-amber-600">{{ stats.pending_assignments ?? 0 }}</div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 bg-white p-4 shadow-2xs sm:p-5">
                        <div>
                            <div class="text-xs font-medium text-slate-500">Kuis Tersedia</div>
                            <div class="mt-1 text-2xl font-bold text-purple-600">{{ stats.total_quizzes ?? 0 }}</div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                    </div>
                </div>

                <!-- Pengingat Deadline Tugas (Khusus Siswa) -->
                <div v-if="isStudent && upcomingAssignments.length > 0" class="rounded-2xl border border-amber-200 bg-amber-50/80 p-4 shadow-2xs sm:p-5">
                    <div class="mb-3 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-amber-900 sm:text-base">Pengingat Deadline Tugas Mendatang</h3>
                        <Link :href="route('assignments.my')" class="text-xs font-semibold text-amber-800 hover:underline">
                            Lihat Semua Tugas &rarr;
                        </Link>
                    </div>
                    <div class="space-y-2">
                        <div
                            v-for="item in upcomingAssignments"
                            :key="item.id"
                            class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-white px-4 py-2.5 text-sm shadow-2xs"
                        >
                            <div>
                                <div class="font-medium text-slate-900">{{ item.title }}</div>
                                <div class="text-xs text-slate-500">{{ item.course?.title }}</div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800">
                                    Deadline: {{ new Date(item.deadline).toLocaleDateString('id-ID') }}
                                </span>
                                <Link :href="route('assignments.show', item.id)" class="text-xs font-semibold text-indigo-600 hover:underline">
                                    Kerjakan
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grafik Ringkasan -->
                <BarChart
                    title="Grafik Ringkasan Aktivitas"
                    subtitle="Visualisasi statistik utama pada akun Anda"
                    :items="dashboardChartItems"
                />

                <!-- Eduport-style Course Cards -->
                <div class="rounded-2xl border border-slate-200/70 bg-white p-4 shadow-2xs sm:p-6">
                    <div class="mb-5 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="text-base font-bold text-slate-900 sm:text-lg">
                                {{ isTeacher ? 'Kursus yang Anda Ajar' : 'Kursus Terbaru' }}
                            </h3>
                            <p class="text-xs text-slate-500">Pilih kursus untuk mulai belajar atau mengelola kelas.</p>
                        </div>
                        <Link
                            :href="isTeacher ? route('courses.my') : (isAdmin ? route('admin.courses.index') : route('courses.index'))"
                            class="rounded-xl bg-indigo-50 px-3.5 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"
                        >
                            Lihat Semua &rarr;
                        </Link>
                    </div>

                    <div v-if="recentCourses.length === 0" class="py-8 text-center text-sm text-slate-500">
                        Belum ada kursus tersedia.
                    </div>

                    <div v-else class="grid grid-cols-1 gap-5 xs:grid-cols-2 lg:grid-cols-4">
                        <div
                            v-for="(course, idx) in recentCourses"
                            :key="course.id"
                            class="group flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-2xs transition duration-200 hover:-translate-y-0.5 hover:shadow-md"
                        >
                            <div>
                                <div class="relative flex h-28 items-end bg-gradient-to-br p-4 text-white" :class="bannerGradients[idx % bannerGradients.length]">
                                    <span class="rounded-full bg-white/20 px-2.5 py-0.5 text-[11px] font-semibold backdrop-blur-xs">
                                        {{ course.lessons_count }} Materi
                                    </span>
                                </div>
                                <div class="p-4">
                                    <h4 class="line-clamp-1 font-bold text-slate-900 group-hover:text-indigo-600">{{ course.title }}</h4>
                                    <p class="mt-1.5 line-clamp-2 text-xs text-slate-600">{{ course.description }}</p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/60 px-4 py-3 text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-indigo-100 text-[11px] font-bold text-indigo-700">
                                        {{ course.teacher?.name?.charAt(0)?.toUpperCase() ?? 'D' }}
                                    </span>
                                    <span class="max-w-[100px] truncate font-medium text-slate-600">{{ course.teacher?.name }}</span>
                                </div>
                                <Link :href="route('courses.show', course.id)" class="font-semibold text-indigo-600 hover:underline">
                                    Buka &rarr;
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
