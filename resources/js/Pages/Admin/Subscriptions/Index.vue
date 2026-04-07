<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({ subscriptions: Object, filters: Object });

const statusLabels = { active: 'Aktywna', past_due: 'Zaległa', cancelled: 'Anulowana', trialing: 'Trial' };
const statusColors = { active: 'bg-green-100 text-green-800', past_due: 'bg-orange-100 text-orange-800', cancelled: 'bg-red-100 text-red-800', trialing: 'bg-blue-100 text-blue-800' };
</script>

<template>
    <AdminLayout>
        <Head title="Admin – Subskrypcje" />
        <template #header><h1 class="text-2xl font-bold text-gray-900">Subskrypcje</h1></template>

        <div class="overflow-hidden rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Restauracja</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Plan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Cykl</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Od</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Akcje</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="s in subscriptions.data" :key="s.id">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ s.restaurant?.name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ s.plan?.name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ s.billing_cycle === 'yearly' ? 'Roczny' : 'Miesięczny' }}</td>
                        <td class="px-6 py-4">
                            <span :class="statusColors[s.status]" class="rounded-full px-2 py-1 text-xs font-semibold">{{ statusLabels[s.status] }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ new Date(s.starts_at).toLocaleDateString('pl-PL') }}</td>
                        <td class="px-6 py-4 text-sm">
                            <Link :href="route('admin.subscriptions.show', s.id)" class="text-indigo-600 hover:underline">Szczegóły</Link>
                        </td>
                    </tr>
                </tbody>
            </table>
            <p v-if="!subscriptions.data.length" class="p-6 text-center text-sm text-gray-500">Brak subskrypcji.</p>
        </div>
    </AdminLayout>
</template>
