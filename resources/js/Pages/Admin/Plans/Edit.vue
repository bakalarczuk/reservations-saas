<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ref } from 'vue';

const props = defineProps({ plan: Object });

const priceMonthly = ref(props.plan.price_monthly / 100);
const priceYearly = ref((props.plan.price_yearly || 0) / 100);

const form = useForm({
    name: props.plan.name, description: props.plan.description || '',
    price_monthly: props.plan.price_monthly, price_yearly: props.plan.price_yearly || 0,
    max_tables: props.plan.max_tables, max_reservations_per_month: props.plan.max_reservations_per_month,
    white_label_enabled: props.plan.white_label_enabled, is_active: props.plan.is_active,
});

const submit = () => {
    form.price_monthly = Math.round(priceMonthly.value * 100);
    form.price_yearly = Math.round(priceYearly.value * 100);
    form.put(route('admin.plans.update', props.plan.id));
};
</script>

<template>
    <AdminLayout>
        <Head :title="`Admin – Edycja: ${plan.name}`" />
        <template #header><h1 class="text-2xl font-bold text-gray-900">Edycja: {{ plan.name }}</h1></template>
        <div class="mx-auto max-w-lg">
            <form @submit.prevent="submit" class="space-y-4 rounded-lg bg-white p-6 shadow">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nazwa</label>
                    <input type="text" v-model="form.name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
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
                <button type="submit" :disabled="form.processing" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">Zapisz</button>
            </form>
        </div>
    </AdminLayout>
</template>
