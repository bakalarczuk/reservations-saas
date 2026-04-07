<script setup>
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    stats: Object,
    revenue: Object,
});

const formatPLN = (grosze) => {
    return (grosze / 100).toLocaleString('pl-PL', { style: 'currency', currency: 'PLN' });
};
</script>

<template>
    <AdminLayout>
        <Head title="Admin – Dashboard" />

        <template #header>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard platformy</h1>
        </template>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-lg bg-white p-6 shadow">
                <p class="text-sm text-gray-500">Restauracje</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ stats.total_restaurants }}</p>
                <p class="mt-1 text-xs text-green-600">+{{ stats.new_restaurants_this_month }} w tym miesiącu</p>
            </div>
            <div class="rounded-lg bg-white p-6 shadow">
                <p class="text-sm text-gray-500">Użytkownicy</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ stats.total_users }}</p>
            </div>
            <div class="rounded-lg bg-white p-6 shadow">
                <p class="text-sm text-gray-500">Rezerwacje łącznie</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ stats.total_reservations }}</p>
            </div>
            <div class="rounded-lg bg-white p-6 shadow">
                <p class="text-sm text-gray-500">Aktywne subskrypcje</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ stats.active_subscriptions }}</p>
            </div>
            <div class="rounded-lg bg-white p-6 shadow">
                <p class="text-sm text-gray-500">Rezerwacje dziś</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ stats.reservations_today }}</p>
            </div>
            <div class="rounded-lg bg-white p-6 shadow">
                <p class="text-sm text-gray-500">MRR</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ formatPLN(revenue.mrr) }}</p>
            </div>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-4 lg:grid-cols-2">
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-semibold text-gray-900">Przychody</h3>
                <dl class="mt-4 space-y-3">
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Łączny przychód</dt>
                        <dd class="font-medium text-gray-900">{{ formatPLN(revenue.total_revenue) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Ten miesiąc</dt>
                        <dd class="font-medium text-gray-900">{{ formatPLN(revenue.revenue_this_month) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm text-gray-500">Oczekujące płatności</dt>
                        <dd class="font-medium text-orange-600">{{ formatPLN(revenue.pending_invoices) }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </AdminLayout>
</template>
