<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    blockedPeriods: Array,
});

const deletePeriod = (period) => {
    if (confirm('Czy na pewno chcesz usunąć tę blokadę?')) {
        router.delete(route('blocked-periods.destroy', period.id));
    }
};
</script>

<template>
    <AppLayout>
        <Head title="Zablokowane okresy" />

        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Zablokowane okresy</h2>
                <Link :href="route('blocked-periods.create')" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                    Dodaj blokadę
                </Link>
            </div>
        </template>

        <div class="overflow-hidden rounded-lg bg-white shadow">
            <table v-if="blockedPeriods.length" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Od</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Do</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Powód</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Akcje</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="period in blockedPeriods" :key="period.id">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ new Date(period.starts_at).toLocaleString('pl-PL') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ new Date(period.ends_at).toLocaleString('pl-PL') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ period.reason || '–' }}</td>
                        <td class="px-6 py-4 text-sm">
                            <Link :href="route('blocked-periods.edit', period.id)" class="text-indigo-600 hover:underline">Edytuj</Link>
                            <button @click="deletePeriod(period)" class="ml-4 text-red-600 hover:underline">Usuń</button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <p v-else class="p-6 text-center text-sm text-gray-500">Brak zablokowanych okresów.</p>
        </div>
    </AppLayout>
</template>
