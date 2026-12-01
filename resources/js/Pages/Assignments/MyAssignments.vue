<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    assignments: Array,
});
</script>

<template>
    <Head title="Tugas Saya" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Tugas Saya</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-6xl sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Tugas</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Kursus</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Deadline</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Status / Nilai</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-if="assignments.length === 0">
                                <td colspan="5" class="px-6 py-6 text-center text-sm text-gray-500">Belum ada tugas pada kelas yang diikuti.</td>
                            </tr>
                            <tr v-for="assignment in assignments" :key="assignment.id">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ assignment.title }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ assignment.course?.title }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ new Date(assignment.deadline).toLocaleDateString('id-ID') }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <template v-if="assignment.submissions?.length">
                                        <span class="rounded bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">
                                            {{ assignment.submissions[0].score !== null ? `Nilai: ${assignment.submissions[0].score}/${assignment.max_score}` : 'Menunggu Penilaian' }}
                                        </span>
                                    </template>
                                    <span v-else class="rounded bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">Belum Dikumpulkan</span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm">
                                    <Link :href="route('assignments.show', assignment.id)" class="text-indigo-600 hover:underline">Detail</Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
