<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BarChart from '@/Components/BarChart.vue';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    summary: Object,
    courseBreakdown: Array,
    recentQuizAttempts: Array,
    recentSubmissions: Array,
});

const summaryChartItems = computed(() => [
    { label: 'Rata-rata Kuis', value: props.summary?.quiz_avg ?? 0, color: 'bg-indigo-500' },
    { label: 'Rata-rata Tugas', value: props.summary?.assignment_avg ?? 0, color: 'bg-amber-500' },
    { label: 'Tingkat Kehadiran', value: props.summary?.attendance_rate ?? 0, color: 'bg-emerald-500' },
]);
</script>

<template>
    <Head title="Performa Belajar" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Grafik & Ringkasan Statistik</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-2xl bg-white p-5 shadow-sm">
                        <div class="text-sm text-gray-500">Kelas Diikuti</div>
                        <div class="mt-1 text-2xl font-bold text-gray-900">{{ summary.enrolled_courses }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-5 shadow-sm">
                        <div class="text-sm text-gray-500">Rata-rata Kuis</div>
                        <div class="mt-1 text-2xl font-bold text-indigo-600">{{ summary.quiz_avg }}%</div>
                    </div>
                    <div class="rounded-2xl bg-white p-5 shadow-sm">
                        <div class="text-sm text-gray-500">Rata-rata Tugas</div>
                        <div class="mt-1 text-2xl font-bold text-purple-600">{{ summary.assignment_avg }}%</div>
                    </div>
                    <div class="rounded-2xl bg-white p-5 shadow-sm">
                        <div class="text-sm text-gray-500">Tingkat Kehadiran</div>
                        <div class="mt-1 text-2xl font-bold text-emerald-600">{{ summary.attendance_rate }}%</div>
                    </div>
                </div>

                <!-- Per-Course Progress Bars -->
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-lg font-semibold text-gray-800">Statistik per Kursus</h3>
                    <div v-if="courseBreakdown.length === 0" class="text-sm text-gray-500">Belum ada kursus yang diikuti.</div>
                    <div v-else class="space-y-6">
                        <div v-for="course in courseBreakdown" :key="course.id" class="rounded-lg border border-gray-200 p-4">
                            <div class="mb-3 flex items-center justify-between">
                                <h4 class="font-semibold text-gray-900">{{ course.title }}</h4>
                                <span class="text-xs text-gray-500">Pengajar: {{ course.teacher_name }}</span>
                            </div>
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                <div>
                                    <div class="mb-1 flex justify-between text-xs text-gray-600">
                                        <span>Kuis</span>
                                        <span>{{ course.quiz_avg !== null ? `${course.quiz_avg}%` : 'Belum ada' }}</span>
                                    </div>
                                    <div class="h-2.5 w-full rounded-full bg-gray-200">
                                        <div class="h-2.5 rounded-full bg-indigo-600" :style="{ width: `${course.quiz_avg ?? 0}%` }"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="mb-1 flex justify-between text-xs text-gray-600">
                                        <span>Tugas</span>
                                        <span>{{ course.assignment_avg !== null ? `${course.assignment_avg}%` : 'Belum ada' }}</span>
                                    </div>
                                    <div class="h-2.5 w-full rounded-full bg-gray-200">
                                        <div class="h-2.5 rounded-full bg-purple-600" :style="{ width: `${course.assignment_avg ?? 0}%` }"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="mb-1 flex justify-between text-xs text-gray-600">
                                        <span>Kehadiran</span>
                                        <span>{{ course.attendance_rate !== null ? `${course.attendance_rate}%` : 'Belum ada' }}</span>
                                    </div>
                                    <div class="h-2.5 w-full rounded-full bg-gray-200">
                                        <div class="h-2.5 rounded-full bg-emerald-600" :style="{ width: `${course.attendance_rate ?? 0}%` }"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <div class="rounded-2xl bg-white p-6 shadow-sm">
                        <h3 class="mb-4 text-lg font-semibold text-gray-800">Nilai Kuis Terbaru</h3>
                        <div v-if="recentQuizAttempts.length === 0" class="text-sm text-gray-500">Belum ada riwayat kuis.</div>
                        <div v-else class="space-y-2">
                            <div v-for="att in recentQuizAttempts" :key="att.id" class="flex items-center justify-between border-b pb-2 text-sm">
                                <div>
                                    <div class="font-medium text-gray-900">{{ att.quiz?.title }}</div>
                                    <div class="text-xs text-gray-500">{{ att.quiz?.course?.title }}</div>
                                </div>
                                <span class="font-semibold text-indigo-600">{{ att.score }} / {{ att.total_score }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white p-6 shadow-sm">
                        <h3 class="mb-4 text-lg font-semibold text-gray-800">Nilai Tugas Terbaru</h3>
                        <div v-if="recentSubmissions.length === 0" class="text-sm text-gray-500">Belum ada tugas yang dinilai.</div>
                        <div v-else class="space-y-2">
                            <div v-for="sub in recentSubmissions" :key="sub.id" class="flex items-center justify-between border-b pb-2 text-sm">
                                <div>
                                    <div class="font-medium text-gray-900">{{ sub.assignment?.title }}</div>
                                    <div class="text-xs text-gray-500">{{ sub.assignment?.course?.title }}</div>
                                </div>
                                <span class="font-semibold text-purple-600">{{ sub.score }} / {{ sub.assignment?.max_score }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
