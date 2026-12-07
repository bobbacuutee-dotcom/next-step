<script setup>
import { computed } from 'vue';

const props = defineProps({
    title: {
        type: String,
        default: '',
    },
    subtitle: {
        type: String,
        default: '',
    },
    items: {
        type: Array,
        default: () => [],
    },
    maxValue: {
        type: Number,
        default: null,
    },
    unit: {
        type: String,
        default: '',
    },
});

const computedMax = computed(() => {
    if (props.maxValue !== null && props.maxValue > 0) {
        return props.maxValue;
    }
    const vals = props.items.map((i) => Number(i.value) || 0);
    const max = Math.max(...vals, 1);
    return max;
});

const barWidth = (val) => {
    const num = Number(val) || 0;
    return Math.min(100, Math.max(0, (num / computedMax.value) * 100));
};
</script>

<template>
    <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-2xs sm:p-6">
        <div v-if="title || subtitle" class="mb-4">
            <h3 v-if="title" class="text-base font-bold text-slate-900">{{ title }}</h3>
            <p v-if="subtitle" class="text-xs text-slate-500">{{ subtitle }}</p>
        </div>

        <div v-if="items.length === 0" class="py-6 text-center text-sm text-slate-400">
            Belum ada data untuk ditampilkan.
        </div>

        <div v-else class="space-y-3.5">
            <div v-for="(item, idx) in items" :key="idx" class="space-y-1.5">
                <div class="flex items-center justify-between text-xs font-medium">
                    <span class="truncate pr-2 text-slate-700">{{ item.label }}</span>
                    <span class="shrink-0 font-bold text-slate-900">{{ item.value }}{{ unit }}</span>
                </div>
                <div class="h-3 w-full overflow-hidden rounded-full bg-slate-100">
                    <div
                        class="h-full rounded-full transition-all duration-500"
                        :class="item.color || 'bg-indigo-600'"
                        :style="{ width: `${barWidth(item.value)}%` }"
                    ></div>
                </div>
            </div>
        </div>
    </div>
</template>
