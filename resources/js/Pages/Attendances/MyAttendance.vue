<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    attendances: Array,
    summary: Object,
});

const statusLabel = {
    present: 'Hadir',
    late: 'Terlambat',
    excused: 'Izin',
    absent: 'Alpa',
};

const statusClass = {
    present: 'bg-green-100 text-green-800',
    late: 'bg-amber-100 text-amber-800',
    excused: 'bg-blue-100 text-blue-800',
    absent: 'bg-red-100 text-red-800',
};
</script>

<template>
    <Head title="Absensi Saya" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Riwayat Absensi Saya</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-6xl space-y-6 px-3 sm:px-6 lg:px-8 3xl:max-w-[1500px]">
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                    <div class="rounded-2xl bg-white p-4 shadow-sm">
                        <div class="text-xs text-gray-500">Hadir</div>
                        <div class="text-2xl font-bold text-green-600">{{ summary.present }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm">
                        <div class="text-xs text-gray-500">Terlambat</div>
                        <div class="text-2xl font-bold text-amber-600">{{ summary.late }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm">
                        <div class="text-xs text-gray-500">Izin</div>
                        <div class="text-2xl font-bold text-blue-600">{{ summary.excused }}</div>
                    </div>
                    <div class="rounded-2xl bg-white p-4 shadow-sm">
                        <div class="text-xs text-gray-500">Alpa</div>
                        <div class="text-2xl font-bold text-red-600">{{ summary.absent }}</div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Kursus</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-if="attendances.length === 0">
                                <td colspan="4" class="px-6 py-6 text-center text-sm text-gray-500">Belum ada data absensi.</td>
                            </tr>
                            <tr v-for="att in attendances" :key="att.id">
                                <td class="px-6 py-4 text-sm text-gray-600">{{ new Date(att.date).toLocaleDateString('id-ID') }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ att.course?.title }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="rounded px-2 py-0.5 text-xs font-medium" :class="statusClass[att.status] || 'bg-gray-100'">
                                        {{ statusLabel[att.status] || att.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ att.note || '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
