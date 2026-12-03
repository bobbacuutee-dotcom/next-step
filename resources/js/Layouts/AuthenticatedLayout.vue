<script setup>
import { computed, ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link, usePage } from '@inertiajs/vue3';

const showingNavigationDropdown = ref(false);
const page = usePage();

const user = computed(() => page.props.auth?.user);
const role = computed(() => user.value?.role ?? 'student');
const isAdmin = computed(() => role.value === 'admin');
const isTeacher = computed(() => role.value === 'teacher');
const isStudent = computed(() => role.value === 'student');

const roleLabel = computed(() => {
    if (isAdmin.value) return 'Admin';
    if (isTeacher.value) return 'Guru';
    return 'Siswa';
});

const roleBadgeClass = computed(() => {
    if (isAdmin.value) return 'bg-purple-100 text-purple-800';
    if (isTeacher.value) return 'bg-emerald-100 text-emerald-800';
    return 'bg-blue-100 text-blue-800';
});
</script>

<template>
    <div>
        <div class="min-h-screen bg-gray-100">
            <nav class="sticky top-0 z-30 border-b border-gray-100 bg-white/95 backdrop-blur">
                <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                    <div class="flex h-16 justify-between">
                        <div class="flex">
                            <div class="flex shrink-0 items-center">
                                <Link :href="route('dashboard')">
                                    <ApplicationLogo class="block h-9 w-auto fill-current text-gray-800" />
                                </Link>
                            </div>

                            <div class="hidden space-x-4 lg:-my-px lg:ms-8 lg:flex xl:space-x-6">
                                <NavLink :href="route('dashboard')" :active="route().current('dashboard')">
                                    Dashboard
                                </NavLink>

                                <!-- Admin Navigation -->
                                <template v-if="isAdmin">
                                    <NavLink :href="route('admin.users.index')" :active="route().current('admin.users.*')">
                                        Pengguna
                                    </NavLink>
                                    <NavLink :href="route('admin.courses.index')" :active="route().current('admin.courses.*')">
                                        Kelola Kursus
                                    </NavLink>
                                    <NavLink :href="route('attendances.index')" :active="route().current('attendances.*') || route().current('attendance.*')">
                                        Absensi
                                    </NavLink>
                                </template>

                                <!-- Teacher Navigation -->
                                <template v-else-if="isTeacher">
                                    <NavLink :href="route('courses.my')" :active="route().current('courses.*')">
                                        Kursus Saya
                                    </NavLink>
                                    <NavLink :href="route('quizzes.index')" :active="route().current('quizzes.*')">
                                        Kuis
                                    </NavLink>
                                    <NavLink :href="route('assignments.index')" :active="route().current('assignments.*')">
                                        Tugas
                                    </NavLink>
                                    <NavLink :href="route('attendances.index')" :active="route().current('attendances.*') || route().current('attendance.*')">
                                        Absensi
                                    </NavLink>
                                    <NavLink :href="route('performance.teacher')" :active="route().current('performance.*')">
                                        Statistik
                                    </NavLink>
                                </template>

                                <!-- Student Navigation -->
                                <template v-else-if="isStudent">
                                    <NavLink :href="route('courses.index')" :active="route().current('courses.*')">
                                        Kursus
                                    </NavLink>
                                    <NavLink :href="route('enrollments.my')" :active="route().current('enrollments.*')">
                                        Kelas Saya
                                    </NavLink>
                                    <NavLink :href="route('quizzes.index')" :active="route().current('quizzes.*')">
                                        Kuis
                                    </NavLink>
                                    <NavLink :href="route('assignments.my')" :active="route().current('assignments.*')">
                                        Tugas
                                    </NavLink>
                                    <NavLink :href="route('attendance.my')" :active="route().current('attendance.*') || route().current('attendances.*')">
                                        Absensi
                                    </NavLink>
                                    <NavLink :href="route('performance.student')" :active="route().current('performance.*')">
                                        Statistik
                                    </NavLink>
                                </template>
                            </div>
                        </div>

                        <div class="hidden lg:ms-6 lg:flex lg:items-center">
                            <div class="relative ms-3">
                                <Dropdown align="right" width="48">
                                    <template #trigger>
                                        <span class="inline-flex rounded-xl">
                                            <button
                                                type="button"
                                                class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-1.5 text-sm font-medium leading-4 text-gray-600 transition duration-150 ease-in-out hover:bg-gray-50 hover:text-gray-800 focus:outline-none"
                                            >
                                                <span class="rounded-full px-2 py-0.5 text-xs font-semibold" :class="roleBadgeClass">
                                                    {{ roleLabel }}
                                                </span>
                                                <span>{{ user?.name }}</span>
                                                <svg class="-me-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>

                                    <template #content>
                                        <DropdownLink v-if="isAdmin" :href="route('admin.users.index')">
                                            Panel Admin
                                        </DropdownLink>
                                        <DropdownLink :href="route('profile.edit')">
                                            Profile
                                        </DropdownLink>
                                        <DropdownLink :href="route('logout')" method="post" as="button">
                                            Log Out
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>
                        </div>

                        <div class="-me-2 flex items-center lg:hidden">
                            <button
                                @click="showingNavigationDropdown = !showingNavigationDropdown"
                                aria-label="Toggle Menu"
                                class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-xl p-2 text-gray-400 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-500 focus:bg-gray-100 focus:text-gray-500 focus:outline-none"
                            >
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    <path :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }" class="border-t border-gray-100 lg:hidden">
                    <div class="space-y-1 pb-3 pt-2">
                        <ResponsiveNavLink :href="route('dashboard')" :active="route().current('dashboard')">Dashboard</ResponsiveNavLink>

                        <template v-if="isAdmin">
                            <ResponsiveNavLink :href="route('admin.users.index')" :active="route().current('admin.users.*')">Pengguna</ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('admin.courses.index')" :active="route().current('admin.courses.*')">Kelola Kursus</ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('attendances.index')" :active="route().current('attendances.*')">Absensi</ResponsiveNavLink>
                        </template>

                        <template v-else-if="isTeacher">
                            <ResponsiveNavLink :href="route('courses.my')" :active="route().current('courses.*')">Kursus Saya</ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('quizzes.index')" :active="route().current('quizzes.*')">Kuis</ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('assignments.index')" :active="route().current('assignments.*')">Tugas</ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('attendances.index')" :active="route().current('attendances.*')">Absensi</ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('performance.teacher')" :active="route().current('performance.*')">Statistik</ResponsiveNavLink>
                        </template>

                        <template v-else-if="isStudent">
                            <ResponsiveNavLink :href="route('courses.index')" :active="route().current('courses.*')">Kursus</ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('enrollments.my')" :active="route().current('enrollments.*')">Kelas Saya</ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('quizzes.index')" :active="route().current('quizzes.*')">Kuis</ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('assignments.my')" :active="route().current('assignments.*')">Tugas</ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('attendance.my')" :active="route().current('attendance.*')">Absensi</ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('performance.student')" :active="route().current('performance.*')">Statistik</ResponsiveNavLink>
                        </template>
                    </div>

                    <div class="border-t border-gray-200 pb-1 pt-4">
                        <div class="px-4">
                            <div class="flex items-center gap-2 text-base font-medium text-gray-800">
                                <span>{{ user?.name }}</span>
                                <span class="rounded-full px-2 py-0.5 text-xs font-semibold" :class="roleBadgeClass">{{ roleLabel }}</span>
                            </div>
                            <div class="text-sm font-medium text-gray-500">{{ user?.email }}</div>
                        </div>

                        <div class="mt-3 space-y-1">
                            <ResponsiveNavLink :href="route('profile.edit')">Profile</ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('logout')" method="post" as="button">Log Out</ResponsiveNavLink>
                        </div>
                    </div>
                </div>
            </nav>

            <header class="bg-white shadow" v-if="$slots.header">
                <div class="mx-auto max-w-7xl px-3 py-5 sm:px-6 sm:py-6 lg:px-8 3xl:max-w-[1600px]">
                    <slot name="header" />
                </div>
            </header>

            <main>
                <div v-if="$page.props.flash?.success" class="mx-auto mt-4 max-w-7xl px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                    <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                        {{ $page.props.flash.success }}
                    </div>
                </div>
                <div v-if="$page.props.flash?.error" class="mx-auto mt-4 max-w-7xl px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                    <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                        {{ $page.props.flash.error }}
                    </div>
                </div>
                <slot />
            </main>
        </div>
    </div>
</template>
