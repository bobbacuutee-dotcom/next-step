<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    enrollments: Array,
});

const removeEnrollment = (id) => {
    if (confirm('Hapus pendaftaran ini?')) {
        router.delete(route('enrollments.destroy', id));
    }
};
</script>

<template>
    <Head title="Daftar Pendaftaran" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Daftar Pendaftaran Kelas</h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-6xl sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Peserta</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Kursus</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase text-gray-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-if="enrollments.length === 0">
                                <td colspan="4" class="px-6 py-6 text-center text-sm text-gray-500">Belum ada data pendaftaran.</td>
                            </tr>
                            <tr v-for="enrollment in enrollments" :key="enrollment.id">
                                <td class="px-6 py-4 text-sm text-gray-900">{{ enrollment.user?.name }}</td>
                                <td class="px-6 py-4 text-sm text-indigo-600">
                                    <Link :href="route('courses.show', enrollment.course_id)" class="hover:underline">
                                        {{ enrollment.course?.title }}
                                    </Link>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="rounded bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">{{ enrollment.status }}</span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm">
                                    <button @click="removeEnrollment(enrollment.id)" class="text-red-600 hover:underline">Hapus</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
