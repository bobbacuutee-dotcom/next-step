<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    courses: Array,
    filters: Object,
});

const search = ref(props.filters?.search ?? '');

const applySearch = () => {
    router.get(route('admin.courses.index'), {
        search: search.value || undefined,
    }, {
        preserveState: true,
        replace: true,
    });
};

const deleteCourse = (course) => {
    if (confirm(`Yakin ingin menghapus kursus "${course.title}"?`)) {
        router.delete(route('courses.destroy', course.id));
    }
};
</script>

<template>
    <Head title="Kelola Kursus" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">Kelola Semua Kursus</h2>
                    <p class="mt-1 text-sm text-gray-500">Pantau dan kelola seluruh kursus yang ada di platform.</p>
                </div>
                <!-- <Link
                    :href="route('courses.create')"
                    class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700"
                >
                    + Buat Kursus
                </Link> -->
            </div>
        </template>

        <div class="py-6 sm:py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5">
                    <form @submit.prevent="applySearch" class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Cari judul kursus"
                            class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:w-80"
                        />
                        <button
                            type="submit"
                            class="w-full rounded-xl bg-gray-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-700 sm:w-auto"
                        >
                            Cari
                        </button>
                    </form>
                </div>

                <!-- Mobile & Foldable Card View -->
                <div class="space-y-3 md:hidden">
                    <div v-if="courses.length === 0" class="rounded-2xl bg-white p-6 text-center text-sm text-gray-500 shadow-sm">
                        Belum ada kursus tersedia.
                    </div>
                    <div v-for="course in courses" :key="`card-${course.id}`" class="rounded-2xl bg-white p-4 shadow-sm space-y-3">
                        <div>
                            <div class="font-semibold text-gray-900">{{ course.title }}</div>
                            <div class="text-xs text-gray-500">Pengajar: {{ course.teacher?.name }}</div>
                        </div>
                        <div class="flex flex-wrap gap-1.5 text-xs">
                            <span class="rounded-full bg-blue-50 px-2.5 py-0.5 font-medium text-blue-700">{{ course.lessons_count }} materi</span>
                            <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 font-medium text-emerald-700">{{ course.students_count }} siswa</span>
                            <span class="rounded-full bg-purple-50 px-2.5 py-0.5 font-medium text-purple-700">{{ course.quizzes_count }} kuis</span>
                            <span class="rounded-full bg-amber-50 px-2.5 py-0.5 font-medium text-amber-700">{{ course.assignments_count }} tugas</span>
                        </div>
                        <div class="flex flex-wrap justify-end gap-2 border-t border-gray-100 pt-3">
                            <Link :href="route('courses.show', course.id)" class="rounded-xl bg-gray-100 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-200">Detail</Link>
                            <Link :href="route('courses.edit', course.id)" class="rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-medium text-indigo-700 hover:bg-indigo-100">Edit</Link>
                            <button @click="deleteCourse(course)" class="rounded-xl bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100">Hapus</button>
                        </div>
                    </div>
                </div>

                <!-- Tablet, Desktop & Smart Display Table View -->
                <div class="hidden overflow-hidden rounded-2xl bg-white shadow-sm md:block">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <tr>
                                    <th class="px-6 py-3.5">Kursus</th>
                                    <th class="px-6 py-3.5">Pengajar</th>
                                    <th class="px-6 py-3.5">Statistik</th>
                                    <th class="px-6 py-3.5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                <tr v-if="courses.length === 0">
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                        Belum ada kursus tersedia.
                                    </td>
                                </tr>
                                <tr v-for="course in courses" :key="course.id" class="hover:bg-gray-50/70">
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900">{{ course.title }}</div>
                                        <div class="line-clamp-1 text-xs text-gray-500">{{ course.description }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">{{ course.teacher?.name }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-1.5 text-xs">
                                            <span class="rounded-full bg-blue-50 px-2.5 py-0.5 font-medium text-blue-700">{{ course.lessons_count }} materi</span>
                                            <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 font-medium text-emerald-700">{{ course.students_count }} siswa</span>
                                            <span class="rounded-full bg-purple-50 px-2.5 py-0.5 font-medium text-purple-700">{{ course.quizzes_count }} kuis</span>
                                            <span class="rounded-full bg-amber-50 px-2.5 py-0.5 font-medium text-amber-700">{{ course.assignments_count }} tugas</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <Link
                                                :href="route('courses.show', course.id)"
                                                class="rounded-xl bg-gray-100 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-200"
                                            >
                                                Detail
                                            </Link>
                                            <!-- <Link
                                                :href="route('courses.edit', course.id)"
                                                class="rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-medium text-indigo-700 hover:bg-indigo-100"
                                            >
                                                Edit
                                            </Link> -->
                                            <button
                                                @click="deleteCourse(course)"
                                                class="rounded-xl bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
