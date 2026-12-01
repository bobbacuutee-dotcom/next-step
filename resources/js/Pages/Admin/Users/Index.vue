<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    users: Array,
    filters: Object,
});

const search = ref(props.filters?.search ?? '');
const role = ref(props.filters?.role ?? '');

const applyFilters = () => {
    router.get(route('admin.users.index'), {
        search: search.value || undefined,
        role: role.value || undefined,
    }, {
        preserveState: true,
        replace: true,
    });
};

const deleteUser = (user) => {
    if (confirm(`Yakin ingin menghapus pengguna "${user.name}"?`)) {
        router.delete(route('admin.users.destroy', user.id));
    }
};

const roleBadgeClass = (userRole) => {
    if (userRole === 'admin') return 'bg-purple-100 text-purple-800';
    if (userRole === 'teacher') return 'bg-emerald-100 text-emerald-800';
    return 'bg-blue-100 text-blue-800';
};

const roleLabel = (userRole) => {
    if (userRole === 'admin') return 'Admin';
    if (userRole === 'teacher') return 'Guru';
    return 'Siswa';
};
</script>

<template>
    <Head title="Kelola Pengguna" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800">Kelola Pengguna</h2>
                    <p class="mt-1 text-sm text-gray-500">Tambah, ubah peran, atau hapus akun admin, guru, dan siswa.</p>
                </div>
                <Link
                    :href="route('admin.users.create')"
                    class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700"
                >
                    + Tambah Pengguna
                </Link>
            </div>
        </template>

        <div class="py-6 sm:py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5">
                    <form @submit.prevent="applyFilters" class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Cari nama atau email..."
                            class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:w-72"
                        />
                        <select
                            v-model="role"
                            @change="applyFilters"
                            class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:w-auto"
                        >
                            <option value="">Semua Peran</option>
                            <option value="admin">Admin</option>
                            <option value="teacher">Guru</option>
                            <option value="student">Siswa</option>
                        </select>
                        <button
                            type="submit"
                            class="w-full rounded-xl bg-gray-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-700 sm:w-auto"
                        >
                            Filter
                        </button>
                    </form>
                </div>

                <!-- Mobile & Foldable Card View -->
                <div class="space-y-3 md:hidden">
                    <div v-if="users.length === 0" class="rounded-2xl bg-white p-6 text-center text-sm text-gray-500 shadow-sm">
                        Tidak ada pengguna ditemukan.
                    </div>
                    <div v-for="user in users" :key="`card-${user.id}`" class="rounded-2xl bg-white p-4 shadow-sm space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="truncate font-semibold text-gray-900">{{ user.name }}</div>
                                <div class="truncate text-xs text-gray-500">{{ user.email }}</div>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold" :class="roleBadgeClass(user.role)">
                                {{ roleLabel(user.role) }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between border-t border-gray-100 pt-3">
                            <span class="text-xs text-gray-500">
                                <template v-if="user.role === 'teacher'">{{ user.courses_count }} kursus diajar</template>
                                <template v-else-if="user.role === 'student'">{{ user.enrollments_count }} kelas diikuti</template>
                                <template v-else>Administrator Sistem</template>
                            </span>
                            <div class="flex items-center gap-2">
                                <Link
                                    :href="route('admin.users.edit', user.id)"
                                    class="rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-medium text-indigo-700 hover:bg-indigo-100"
                                >
                                    Edit
                                </Link>
                                <button
                                    v-if="user.id !== $page.props.auth.user.id"
                                    @click="deleteUser(user)"
                                    class="rounded-xl bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tablet, Desktop & Smart Display Table View -->
                <div class="hidden overflow-hidden rounded-2xl bg-white shadow-sm md:block">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <tr>
                                    <th class="px-6 py-3.5">Nama</th>
                                    <th class="px-6 py-3.5">Email</th>
                                    <th class="px-6 py-3.5">Peran</th>
                                    <th class="px-6 py-3.5">Aktivitas</th>
                                    <th class="px-6 py-3.5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                <tr v-if="users.length === 0">
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        Tidak ada pengguna ditemukan.
                                    </td>
                                </tr>
                                <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50/70">
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ user.name }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ user.email }}</td>
                                    <td class="px-6 py-4">
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold" :class="roleBadgeClass(user.role)">
                                            {{ roleLabel(user.role) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-xs text-gray-500">
                                        <span v-if="user.role === 'teacher'">{{ user.courses_count }} kursus diajar</span>
                                        <span v-else-if="user.role === 'student'">{{ user.enrollments_count }} kelas diikuti</span>
                                        <span v-else>Administrator Sistem</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <Link
                                                :href="route('admin.users.edit', user.id)"
                                                class="rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-medium text-indigo-700 hover:bg-indigo-100"
                                            >
                                                Edit
                                            </Link>
                                            <button
                                                v-if="user.id !== $page.props.auth.user.id"
                                                @click="deleteUser(user)"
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
