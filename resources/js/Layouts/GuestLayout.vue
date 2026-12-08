<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="flex min-h-screen bg-slate-50">
        <!-- Left Branding Panel (Desktop & Smart Display) -->
        <div class="relative hidden w-1/2 flex-col justify-between overflow-hidden bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-700 p-12 text-white lg:flex">
            <div class="relative z-10">
                <Link href="/" class="inline-flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 backdrop-blur-xs">
                        <ApplicationLogo class="h-7 w-7 fill-current text-white" />
                    </div>
                    <span class="text-2xl font-bold tracking-tight">Next Step</span>
                </Link>
            </div>

            <div class="relative z-10 max-w-md space-y-6">
                <h1 class="text-4xl font-bold leading-tight">
                    Belajar Lebih Terarah, Pantau Progres Secara Nyata.
                </h1>
                <p class="text-sm leading-relaxed text-indigo-100">
                    Platform Learning Management System modern untuk mahasiswa, dosen, dan administrator dalam satu ekosistem yang terintegrasi.
                </p>

                <div class="space-y-3 pt-2 text-sm text-indigo-50">
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-white/15 text-xs font-bold">✓</span>
                        <span>Materi, modul PDF, dan diskusi kelas interaktif</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-white/15 text-xs font-bold">✓</span>
                        <span>Kuis dengan timer otomatis &amp; pengumpulan tugas</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-white/15 text-xs font-bold">✓</span>
                        <span>Rekap absensi &amp; grafik performa belajar</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 text-xs text-indigo-200">
                &copy; {{ new Date().getFullYear() }} Next Step LMS. All rights reserved.
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="flex w-full flex-col items-center justify-center px-4 py-8 sm:px-6 lg:w-1/2 lg:px-12">
            <div class="mb-6 flex flex-col items-center lg:hidden">
                <Link href="/" class="flex items-center gap-2.5">
                    <ApplicationLogo class="h-10 w-10 fill-current text-indigo-600" />
                    <span class="text-2xl font-bold text-slate-900">Next Step</span>
                </Link>
            </div>

            <div class="w-full max-w-md rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
                <slot />
            </div>
        </div>
    </div>
</template>
