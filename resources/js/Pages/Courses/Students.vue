<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    course: Object,
});
</script>

<template>
    <Head :title="`Peserta - ${course.title}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Peserta: {{ course.title }}</h2>
                <Link :href="route('courses.show', course.id)" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke Kursus</Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr v-if="course.students.length === 0">
                                <td colspan="3" class="px-6 py-6 text-center text-sm text-gray-500">Belum ada peserta terdaftar.</td>
                            </tr>
                            <tr v-for="student in course.students" :key="student.id">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ student.name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ student.email }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="rounded bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">
                                        {{ student.pivot?.status ?? 'active' }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
