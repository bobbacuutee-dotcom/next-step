<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BarChart from '@/Components/BarChart.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    course: Object,
    studentMetrics: Array,
});

const quizChartItems = computed(() =>
    (props.studentMetrics ?? []).map((s) => ({
        label: s.name,
        value: s.quiz_avg ?? 0,
        color: 'bg-indigo-500',
    }))
);

const attendanceChartItems = computed(() =>
    (props.studentMetrics ?? []).map((s) => ({
        label: s.name,
        value: s.attendance_rate ?? 0,
        color: 'bg-emerald-500',
    }))
);
</script>

<template>
    <Head :title="`Performa - ${course.title}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Statistik Kelas: {{ course.title }}</h2>
                <div class="flex items-center gap-3">
                    <a
                        :href="route('performance.course.export', course.id)"
                        class="rounded-xl bg-emerald-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-emerald-700"
                    >
                        Export CSV
                    </a>
                    <Link :href="route('courses.show', course.id)" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke Kursus</Link>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-6xl sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Mahasiswa</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Rata-rata Kuis</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Rata-rata Tugas</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-if="studentMetrics.length === 0">
                                <td colspan="4" class="px-6 py-6 text-center text-sm text-gray-500">Belum ada peserta terdaftar.</td>
                            </tr>
                            <tr v-for="student in studentMetrics" :key="student.id">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ student.name }}</div>
                                    <div class="text-xs text-gray-500">{{ student.email }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ student.quiz_avg !== null ? `${student.quiz_avg}%` : '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ student.assignment_avg !== null ? `${student.assignment_avg}%` : '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ student.attendance_rate !== null ? `${student.attendance_rate}%` : '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
