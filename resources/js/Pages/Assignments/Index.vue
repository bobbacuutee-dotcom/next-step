<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    assignments: Array,
});

const page = usePage();
const role = computed(() => page.props.auth?.user?.role ?? 'student');
const isStudent = computed(() => role.value === 'student');
const canCreateAssignment = computed(() => role.value === 'teacher' || role.value === 'admin');
</script>

<template>
    <Head title="Daftar Tugas" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Daftar Tugas</h2>
                <div class="flex gap-2">
                    <Link v-if="isStudent" :href="route('assignments.my')" class="rounded-xl bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200">
                        Tugas Saya
                    </Link>
                    <Link v-if="canCreateAssignment" :href="route('assignments.create')" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                        + Buat Tugas
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                <div v-if="assignments.length === 0" class="rounded-2xl bg-white p-8 text-center text-gray-500 shadow-sm">
                    Belum ada tugas tersedia.
                </div>

                <div v-else class="grid grid-cols-1 gap-4 xs:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">
                    <div v-for="assignment in assignments" :key="assignment.id" class="flex flex-col justify-between rounded-2xl bg-white p-6 shadow-sm">
                        <div>
                            <div class="text-xs font-medium text-indigo-600">{{ assignment.course?.title }}</div>
                            <h3 class="mt-1 text-lg font-semibold text-gray-900">{{ assignment.title }}</h3>
                            <p class="mt-2 line-clamp-2 text-sm text-gray-600">{{ assignment.description }}</p>
                            <div class="mt-3 text-xs text-gray-500">
                                Deadline: {{ new Date(assignment.deadline).toLocaleDateString('id-ID') }} &bull; Maks: {{ assignment.max_score }}
                            </div>
                        </div>
                        <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3">
                            <Link :href="route('assignments.show', assignment.id)" class="rounded-lg bg-indigo-50 px-3 py-1.5 text-sm font-medium text-indigo-600 hover:bg-indigo-100">
                                Buka Tugas &rarr;
                            </Link>
                            <span v-if="isStudent && assignment.submissions?.length" class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                                Dikumpulkan
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
