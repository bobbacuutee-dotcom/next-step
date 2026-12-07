<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, reactive, watch } from 'vue';

const props = defineProps({
    course: Object,
    date: String,
    attendancesForDate: Object,
    history: Array,
});

const page = usePage();
const isAdmin = computed(() => (page.props.auth?.user?.role ?? 'student') === 'admin');

const form = useForm({
    date: props.date,
    attendances: props.course.students.map((student) => ({
        user_id: student.id,
        name: student.name,
        status: props.attendancesForDate?.[student.id]?.status ?? 'present',
        note: props.attendancesForDate?.[student.id]?.note ?? '',
        locked: Boolean(props.attendancesForDate?.[student.id]),
    })),
});

const hasUnmarkedStudents = computed(() => form.attendances.some((item) => !item.locked));

const rowEdits = reactive({});

const syncRowEdits = (rows) => {
    (rows ?? []).forEach((row) => {
        rowEdits[row.id] = {
            status: row.status,
            note: row.note ?? '',
        };
    });
};

syncRowEdits(props.history);
watch(() => props.history, (newHistory) => syncRowEdits(newHistory), { deep: true });

const changeDate = (newDate) => {
    router.get(route('attendance.report', props.course.id), { date: newDate });
};

const submit = () => {
    form.post(route('attendance.mark', props.course.id));
};

const updateRow = (rowId) => {
    const payload = rowEdits[rowId];
    if (!payload) return;

    router.patch(route('attendances.update', rowId), {
        status: payload.status,
        note: payload.note || null,
    }, {
        preserveScroll: true,
    });
};

const deleteRow = (rowId) => {
    if (confirm('Hapus data absensi ini?')) {
        router.delete(route('attendances.destroy', rowId), {
            preserveScroll: true,
        });
    }
};

const statusLabel = (status) => {
    const map = {
        present: 'Hadir',
        late: 'Terlambat',
        excused: 'Izin',
        absent: 'Alpa',
    };
    return map[status] ?? status;
};
</script>

<template>
    <Head :title="`Absensi - ${course.title}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Absensi: {{ course.title }}</h2>
                <div class="flex flex-wrap items-center gap-3">
                    <a
                        :href="route('attendance.export', course.id)"
                        class="rounded-xl bg-emerald-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-emerald-700"
                    >
                        Export CSV
                    </a>
                    <Link :href="route('attendances.index')" class="rounded-xl bg-gray-100 px-3.5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200">
                        Daftar Absensi
                    </Link>
                    <Link :href="route('courses.show', course.id)" class="text-sm font-medium text-indigo-600 hover:underline">
                        &larr; Kembali ke Kursus
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-6xl space-y-6 px-3 sm:px-6 lg:px-8 3xl:max-w-[1500px]">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">
                                {{ isAdmin ? 'Input & Edit Kehadiran Per Tanggal' : 'Input Kehadiran Per Tanggal' }}
                            </h3>
                            <p v-if="!isAdmin" class="mt-0.5 text-xs text-gray-500">
                                Status kehadiran yang sudah tercatat hanya dapat diubah oleh Admin.
                            </p>
                        </div>
                        <input
                            type="date"
                            :value="date"
                            @change="changeDate($event.target.value)"
                            class="rounded-xl border-gray-300 text-sm shadow-sm"
                        />
                    </div>

                    <div v-if="course.students.length === 0" class="text-sm text-gray-500">
                        Belum ada peserta terdaftar di kursus ini.
                    </div>

                    <form v-else @submit.prevent="submit" class="space-y-4">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500">Mahasiswa</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500">Catatan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    <tr v-for="item in form.attendances" :key="item.user_id">
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                            <span>{{ item.name }}</span>
                                            <span
                                                v-if="!isAdmin && item.locked"
                                                class="ms-2 rounded-full bg-gray-100 px-2 py-0.5 text-xs font-normal text-gray-600"
                                            >
                                                Tercatat
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm">
                                            <select
                                                v-model="item.status"
                                                :disabled="!isAdmin && item.locked"
                                                class="rounded-xl border-gray-300 text-sm shadow-sm disabled:bg-gray-100 disabled:text-gray-500"
                                            >
                                                <option value="present">Hadir</option>
                                                <option value="late">Terlambat</option>
                                                <option value="excused">Izin</option>
                                                <option value="absent">Alpa</option>
                                            </select>
                                        </td>
                                        <td class="px-4 py-3 text-sm">
                                            <input
                                                type="text"
                                                v-model="item.note"
                                                :disabled="!isAdmin && item.locked"
                                                placeholder="Opsional"
                                                class="w-full rounded-xl border-gray-300 text-sm shadow-sm disabled:bg-gray-100 disabled:text-gray-500"
                                            />
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div v-if="isAdmin || hasUnmarkedStudents" class="flex justify-end">
                            <PrimaryButton :disabled="form.processing">Simpan Absensi</PrimaryButton>
                        </div>
                    </form>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-lg font-semibold text-gray-800">
                        {{ isAdmin ? 'Riwayat & Edit Status Kehadiran Siswa' : 'Riwayat Absensi Kelas' }}
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2.5 text-left text-xs font-medium uppercase text-gray-500">Tanggal</th>
                                    <th class="px-4 py-2.5 text-left text-xs font-medium uppercase text-gray-500">Mahasiswa</th>
                                    <th class="px-4 py-2.5 text-left text-xs font-medium uppercase text-gray-500">Status Kehadiran</th>
                                    <th class="px-4 py-2.5 text-left text-xs font-medium uppercase text-gray-500">Catatan</th>
                                    <th v-if="isAdmin" class="px-4 py-2.5 text-right text-xs font-medium uppercase text-gray-500">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                <tr v-if="history.length === 0">
                                    <td :colspan="isAdmin ? 5 : 4" class="px-4 py-4 text-center text-sm text-gray-500">Belum ada riwayat absensi.</td>
                                </tr>
                                <tr v-for="row in history" :key="row.id">
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ new Date(row.date).toLocaleDateString('id-ID') }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ row.user?.name }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <select
                                            v-if="isAdmin && rowEdits[row.id]"
                                            v-model="rowEdits[row.id].status"
                                            class="rounded-xl border-gray-300 text-xs shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        >
                                            <option value="present">Hadir</option>
                                            <option value="late">Terlambat</option>
                                            <option value="excused">Izin</option>
                                            <option value="absent">Alpa</option>
                                        </select>
                                        <span v-else class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700">
                                            {{ statusLabel(row.status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <input
                                            v-if="isAdmin && rowEdits[row.id]"
                                            v-model="rowEdits[row.id].note"
                                            type="text"
                                            placeholder="Catatan..."
                                            class="w-full rounded-xl border-gray-300 text-xs shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        />
                                        <span v-else class="text-gray-500">{{ row.note || '-' }}</span>
                                    </td>
                                    <td v-if="isAdmin" class="px-4 py-3 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <button
                                                type="button"
                                                @click="updateRow(row.id)"
                                                class="rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-medium text-indigo-700 hover:bg-indigo-100"
                                            >
                                                Simpan
                                            </button>
                                            <button
                                                type="button"
                                                @click="deleteRow(row.id)"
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
