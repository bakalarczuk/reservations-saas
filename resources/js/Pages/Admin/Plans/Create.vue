<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

import { ref } from 'vue';

const priceMonthly = ref(0);
const priceYearly = ref(0);

const form = useForm({
    name: '', slug: '', description: '', price_monthly: 0, price_yearly: 0,
    max_tables: null, max_reservations_per_month: null,
    white_label_enabled: false, is_active: true, sort_order: 0,
});

const submit = () => {
    form.price_monthly = Math.round(priceMonthly.value * 100);
    form.price_yearly = Math.round(priceYearly.value * 100);
    form.post(route('admin.plans.store'));
};
</script>

<template>
    <AdminLayout>
        <Head title="Admin – Nowy plan" />
        <template #header><h1 class="text-2xl font-bold text-gray-900">Nowy plan</h1></template>
        <div class="mx-auto max-w-lg">
            <form @submit.prevent="submit" class="space-y-4 rounded-lg bg-white p-6 shadow">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nazwa</label>
                    <input type="text" v-model="form.name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                    <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Slug</label>
                    <input type="text" v-model="form.slug" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                    <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600">{{ form.errors.slug }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Opis</label>
                    <textarea v-model="form.description" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Cena miesięczna (PLN)</label>
                        <input type="number" v-model="priceMonthly" min="0" step="0.01" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Cena roczna (PLN)</label>
                        <input type="number" v-model="priceYearly" min="0" step="0.01" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Max stolików</label>
                        <input type="number" v-model="form.max_tables" min="1" placeholder="∞" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Max rezerwacji/mies.</label>
                        <input type="number" v-model="form.max_reservations_per_month" min="1" placeholder="∞" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2"><input type="checkbox" v-model="form.white_label_enabled" class="rounded border-gray-300 text-indigo-600" /> White Label</label>
                    <label class="flex items-center gap-2"><input type="checkbox" v-model="form.is_active" class="rounded border-gray-300 text-indigo-600" /> Aktywny</label>
                </div>
                <button type="submit" :disabled="form.processing" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">Utwórz plan</button>
            </form>
        </div>
    </AdminLayout>
</template>
