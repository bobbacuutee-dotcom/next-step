<script setup>
import { computed, ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { Link, usePage } from '@inertiajs/vue3';

const showingSidebar = ref(false);
const page = usePage();

const user = computed(() => page.props.auth?.user);
const role = computed(() => user.value?.role ?? 'student');
const isAdmin = computed(() => role.value === 'admin');
const isTeacher = computed(() => role.value === 'teacher');
const isStudent = computed(() => role.value === 'student');

const roleLabel = computed(() => {
    if (isAdmin.value) return 'Admin';
    if (isTeacher.value) return 'Dosen';
    return 'Siswa';
});

const roleBadgeClass = computed(() => {
    if (isAdmin.value) return 'bg-purple-100 text-purple-700';
    if (isTeacher.value) return 'bg-emerald-100 text-emerald-700';
    return 'bg-blue-100 text-blue-700';
});

const navItems = computed(() => {
    const items = [
        { label: 'Dashboard', href: route('dashboard'), active: route().current('dashboard'), icon: 'home' },
    ];

    if (isAdmin.value) {
        items.push(
            { label: 'Pengguna', href: route('admin.users.index'), active: route().current('admin.users.*'), icon: 'users' },
            { label: 'Kelola Kursus', href: route('admin.courses.index'), active: route().current('admin.courses.*'), icon: 'book' },
            { label: 'Absensi', href: route('attendances.index'), active: route().current('attendances.*') || route().current('attendance.*'), icon: 'calendar' },
        );
    } else if (isTeacher.value) {
        items.push(
            { label: 'Kursus Saya', href: route('courses.my'), active: route().current('courses.*'), icon: 'book' },
            { label: 'Kuis', href: route('quizzes.index'), active: route().current('quizzes.*'), icon: 'quiz' },
            { label: 'Tugas', href: route('assignments.index'), active: route().current('assignments.*'), icon: 'clipboard' },
            { label: 'Absensi', href: route('attendances.index'), active: route().current('attendances.*') || route().current('attendance.*'), icon: 'calendar' },
            { label: 'Performa', href: route('performance.teacher'), active: route().current('performance.*'), icon: 'chart' },
        );
    } else if (isStudent.value) {
        items.push(
            { label: 'Jelajahi Kursus', href: route('courses.index'), active: route().current('courses.*'), icon: 'book' },
            { label: 'Kelas Saya', href: route('enrollments.my'), active: route().current('enrollments.*'), icon: 'academic' },
            { label: 'Kuis', href: route('quizzes.index'), active: route().current('quizzes.*'), icon: 'quiz' },
            { label: 'Tugas', href: route('assignments.my'), active: route().current('assignments.*'), icon: 'clipboard' },
            { label: 'Absensi', href: route('attendance.my'), active: route().current('attendance.*') || route().current('attendances.*'), icon: 'calendar' },
            { label: 'Performa', href: route('performance.student'), active: route().current('performance.*'), icon: 'chart' },
        );
    }

    return items;
});
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800">
        <!-- Mobile / Tablet Backdrop -->
        <div
            v-if="showingSidebar"
            @click="showingSidebar = false"
            class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-xs lg:hidden"
        ></div>

        <!-- Sidebar -->
        <aside
            :class="showingSidebar ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-slate-200/80 bg-white transition-transform duration-200 ease-out lg:translate-x-0"
        >
            <!-- Brand -->
            <div class="flex h-16 items-center justify-between border-b border-slate-100 px-5">
                <Link :href="route('dashboard')" class="flex items-center gap-2.5">
                    <ApplicationLogo class="h-8 w-8 fill-current text-indigo-600" />
                    <span class="text-lg font-bold tracking-tight text-slate-900">Next Step</span>
                </Link>
                <button
                    @click="showingSidebar = false"
                    class="rounded-xl p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600 lg:hidden"
                    aria-label="Tutup Menu"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                <Link
                    v-for="item in navItems"
                    :key="item.label"
                    :href="item.href"
                    @click="showingSidebar = false"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition"
                    :class="item.active
                        ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs'
                        : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900'"
                >
                    <!-- Icons -->
                    <svg v-if="item.icon === 'home'" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <svg v-else-if="item.icon === 'users'" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <svg v-else-if="item.icon === 'book'" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <svg v-else-if="item.icon === 'academic'" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                    <svg v-else-if="item.icon === 'quiz'" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <svg v-else-if="item.icon === 'clipboard'" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <svg v-else-if="item.icon === 'calendar'" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <svg v-else-if="item.icon === 'chart'" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span>{{ item.label }}</span>
                </Link>
            </nav>

            <!-- Sidebar Footer User Card -->
            <div class="border-t border-slate-100 p-3">
                <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-2.5">
                    <img
                        v-if="user?.avatar_path"
                        :src="`/storage/${user.avatar_path}`"
                        :alt="user?.name"
                        class="h-9 w-9 shrink-0 rounded-full object-cover ring-2 ring-indigo-100"
                    />
                    <div
                        v-else
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-600 text-sm font-bold text-white"
                    >
                        {{ user?.name?.charAt(0)?.toUpperCase() ?? 'U' }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="truncate text-sm font-semibold text-slate-900">{{ user?.name }}</div>
                        <span class="inline-block rounded-full px-2 py-0.5 text-[11px] font-semibold" :class="roleBadgeClass">
                            {{ roleLabel }}
                        </span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex min-h-screen flex-col lg:pl-64">
            <!-- Topbar -->
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200/80 bg-white/95 px-3 backdrop-blur sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button
                        @click="showingSidebar = true"
                        aria-label="Buka Menu"
                        class="inline-flex min-h-[40px] min-w-[40px] items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 lg:hidden"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <span class="text-sm font-semibold text-slate-700 lg:hidden">Next Step</span>
                </div>

                <div class="flex items-center gap-3">
                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <button
                                type="button"
                                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none"
                            >
                                <img
                                    v-if="user?.avatar_path"
                                    :src="`/storage/${user.avatar_path}`"
                                    :alt="user?.name"
                                    class="h-6 w-6 rounded-full object-cover"
                                />
                                <span class="rounded-full px-2 py-0.5 text-xs font-semibold" :class="roleBadgeClass">
                                    {{ roleLabel }}
                                </span>
                                <span class="hidden sm:inline">{{ user?.name }}</span>
                                <svg class="h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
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
            </header>

            <!-- Page Header -->
            <div v-if="$slots.header" class="border-b border-slate-200/70 bg-white">
                <div class="mx-auto max-w-7xl px-3 py-5 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                    <slot name="header" />
                </div>
            </div>

            <!-- Flash Messages & Page Slot -->
            <main class="flex-1">
                <div v-if="$page.props.flash?.success" class="mx-auto mt-4 max-w-7xl px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
                        {{ $page.props.flash.success }}
                    </div>
                </div>
                <div v-if="$page.props.flash?.error" class="mx-auto mt-4 max-w-7xl px-3 sm:px-6 lg:px-8 3xl:max-w-[1600px]">
                    <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-800">
                        {{ $page.props.flash.error }}
                    </div>
                </div>
                <slot />
            </main>
        </div>
    </div>
</template>
