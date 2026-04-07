<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({ plans: Array });

const formatPLN = (g) => (g / 100).toLocaleString('pl-PL', { style: 'currency', currency: 'PLN' });

const deletePlan = (p) => {
    if (confirm(`Usunąć plan "${p.name}"?`)) router.delete(route('admin.plans.destroy', p.id));
};
</script>

<template>
    <AdminLayout>
        <Head title="Admin – Plany" />
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Plany subskrypcji</h1>
                <Link :href="route('admin.plans.create')" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Nowy plan</Link>
            </div>
        </template>

        <div class="overflow-hidden rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Nazwa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Cena/mies.</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Max stolików</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">White Label</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Subskrypcje</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Akcje</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="p in plans" :key="p.id">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ p.name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ formatPLN(p.price_monthly) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ p.max_tables ?? '∞' }}</td>
                        <td class="px-6 py-4 text-sm">{{ p.white_label_enabled ? 'Tak' : 'Nie' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ p.subscriptions_count }}</td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <Link :href="route('admin.plans.edit', p.id)" class="text-indigo-600 hover:underline">Edytuj</Link>
                            <button v-if="p.subscriptions_count === 0" @click="deletePlan(p)" class="text-red-600 hover:underline">Usuń</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>
