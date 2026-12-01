<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    teachingCourses: Array,
    enrolledCourses: Array,
});

const page = usePage();
const role = computed(() => page.props.auth?.user?.role ?? 'student');
const isStudent = computed(() => role.value === 'student');
const isAdmin = computed(() => role.value === 'admin');
const canManageAttendance = computed(() => role.value === 'teacher' || role.value === 'admin');
</script>

<template>
    <Head title="Absensi" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Manajemen Absensi</h2>
                <Link
                    v-if="isStudent"
                    :href="route('attendance.my')"
                    class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                >
                    Riwayat Absensi Saya
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-6xl space-y-6 px-3 sm:px-6 lg:px-8 3xl:max-w-[1500px]">
                <div v-if="canManageAttendance" class="rounded-2xl bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-lg font-semibold text-gray-800">
                        {{ isAdmin ? 'Kelola & Edit Absensi Siswa (Semua Kursus)' : 'Catat Absensi Kelas (Pengajar)' }}
                    </h3>
                    <div v-if="teachingCourses.length === 0" class="text-sm text-gray-500">Belum ada kursus tersedia.</div>
                    <div v-else class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div v-for="course in teachingCourses" :key="course.id" class="flex items-center justify-between rounded-xl border border-gray-200 p-4">
                            <div>
                                <div class="font-medium text-gray-900">{{ course.title }}</div>
                                <div class="text-xs text-gray-500">
                                    <span v-if="isAdmin && course.teacher">Pengajar: {{ course.teacher.name }} &bull; </span>
                                    {{ course.students_count }} peserta
                                </div>
                            </div>
                            <Link :href="route('attendance.report', course.id)" class="rounded-xl bg-emerald-600 px-3.5 py-1.5 text-xs font-medium text-white hover:bg-emerald-700">
                                {{ isAdmin ? 'Edit Absensi' : 'Kelola Absensi' }}
                            </Link>
                        </div>
                    </div>
                </div>

                <div v-if="isStudent" class="rounded-2xl bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-lg font-semibold text-gray-800">Kelas yang Diikuti</h3>
                    <div v-if="enrolledCourses.length === 0" class="text-sm text-gray-500">Anda belum terdaftar di kursus mana pun.</div>
                    <div v-else class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div v-for="course in enrolledCourses" :key="course.id" class="flex items-center justify-between rounded-xl border border-gray-200 p-4">
                            <div>
                                <div class="font-medium text-gray-900">{{ course.title }}</div>
                                <div class="text-xs text-gray-500">Pengajar: {{ course.teacher?.name }}</div>
                            </div>
                            <Link :href="route('attendance.my')" class="rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-medium text-indigo-600 hover:bg-indigo-100">
                                Lihat Kehadiran
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
