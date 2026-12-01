<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div
        class="flex min-h-screen flex-col items-center justify-center bg-gray-100 px-4 py-6 sm:px-6"
    >
        <div>
            <Link href="/">
                <ApplicationLogo class="h-16 w-16 fill-current text-gray-500 sm:h-20 sm:w-20" />
            </Link>
        </div>

        <div
            class="mt-6 w-full overflow-hidden rounded-2xl bg-white px-5 py-6 shadow-md sm:max-w-md sm:px-6 2xl:max-w-lg"
        >
            <slot />
        </div>
    </div>
</template>
