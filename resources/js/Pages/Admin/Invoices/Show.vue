<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({ invoice: Object });

const formatPLN = (g) => (g / 100).toLocaleString('pl-PL', { style: 'currency', currency: 'PLN' });

const markAsPaid = () => router.put(route('admin.invoices.update', props.invoice.id), { status: 'paid' });

const deleteInvoice = () => {
    if (confirm(`Usunąć fakturę ${props.invoice.number}?`)) {
        router.delete(route('admin.invoices.destroy', props.invoice.id));
    }
};
</script>

<template>
    <AdminLayout>
        <Head :title="`Admin – Faktura ${invoice.number}`" />
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">{{ invoice.number }}</h1>
                <Link :href="route('admin.invoices.index')" class="text-sm text-indigo-600 hover:underline">Powrót</Link>
            </div>
        </template>

        <div class="mx-auto max-w-lg rounded-lg bg-white p-6 shadow">
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Restauracja</dt><dd>{{ invoice.restaurant?.name }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Plan</dt><dd>{{ invoice.subscription?.plan?.name }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Kwota</dt><dd class="font-semibold">{{ formatPLN(invoice.amount) }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Status</dt><dd>{{ invoice.status }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Wystawiona</dt><dd>{{ new Date(invoice.issued_at).toLocaleDateString('pl-PL') }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Termin</dt><dd>{{ new Date(invoice.due_at).toLocaleDateString('pl-PL') }}</dd></div>
                <div v-if="invoice.paid_at" class="flex justify-between"><dt class="text-gray-500">Opłacona</dt><dd>{{ new Date(invoice.paid_at).toLocaleDateString('pl-PL') }}</dd></div>
            </dl>
            <div class="mt-6 flex gap-2 border-t pt-4">
                <button v-if="invoice.status !== 'paid'" @click="markAsPaid" class="rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-500">Oznacz jako opłaconą</button>
                <button @click="deleteInvoice" class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500">Usuń fakturę</button>
            </div>
        </div>
    </AdminLayout>
</template>
