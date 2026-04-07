<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({ invoices: Object, filters: Object });

const deleteInvoice = (inv) => {
    if (confirm(`Usunąć fakturę ${inv.number}?`)) {
        router.delete(route('admin.invoices.destroy', inv.id));
    }
};

const formatPLN = (g) => (g / 100).toLocaleString('pl-PL', { style: 'currency', currency: 'PLN' });
const statusLabels = { draft: 'Szkic', sent: 'Wysłana', paid: 'Opłacona', overdue: 'Zaległa', cancelled: 'Anulowana' };
const statusColors = { draft: 'bg-gray-100 text-gray-800', sent: 'bg-blue-100 text-blue-800', paid: 'bg-green-100 text-green-800', overdue: 'bg-red-100 text-red-800', cancelled: 'bg-gray-100 text-gray-600' };
</script>

<template>
    <AdminLayout>
        <Head title="Admin – Faktury" />
        <template #header><h1 class="text-2xl font-bold text-gray-900">Faktury</h1></template>

        <div class="overflow-hidden rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Numer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Restauracja</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Kwota</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Wystawiona</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Akcje</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="inv in invoices.data" :key="inv.id">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ inv.number }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ inv.restaurant?.name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ formatPLN(inv.amount) }}</td>
                        <td class="px-6 py-4">
                            <span :class="statusColors[inv.status]" class="rounded-full px-2 py-1 text-xs font-semibold">{{ statusLabels[inv.status] }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ new Date(inv.issued_at).toLocaleDateString('pl-PL') }}</td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <Link :href="route('admin.invoices.show', inv.id)" class="text-indigo-600 hover:underline">Szczegóły</Link>
                            <button @click="deleteInvoice(inv)" class="text-red-600 hover:underline">Usuń</button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <p v-if="!invoices.data.length" class="p-6 text-center text-sm text-gray-500">Brak faktur.</p>
        </div>
    </AdminLayout>
</template>
