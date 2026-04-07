<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({ subscription: Object, plans: Array });

const form = useForm({ plan_id: props.subscription.plan_id });
const changePlan = () => form.put(route('admin.subscriptions.update', props.subscription.id));
</script>

<template>
    <AdminLayout>
        <Head title="Admin – Subskrypcja" />
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Subskrypcja #{{ subscription.id }}</h1>
                <Link :href="route('admin.subscriptions.index')" class="text-sm text-indigo-600 hover:underline">Powrót</Link>
            </div>
        </template>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-lg bg-white p-6 shadow">
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-500">Restauracja</dt><dd>{{ subscription.restaurant?.name }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Plan</dt><dd>{{ subscription.plan?.name }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Status</dt><dd>{{ subscription.status }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Cykl</dt><dd>{{ subscription.billing_cycle }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Od</dt><dd>{{ new Date(subscription.starts_at).toLocaleDateString('pl-PL') }}</dd></div>
                </dl>
            </div>

            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-semibold text-gray-900">Zmień plan</h3>
                <form @submit.prevent="changePlan" class="mt-4 space-y-4">
                    <select v-model="form.plan_id" class="block w-full rounded-md border-gray-300 shadow-sm">
                        <option v-for="p in plans" :key="p.id" :value="p.id">{{ p.name }}</option>
                    </select>
                    <button type="submit" :disabled="form.processing" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">Zmień</button>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
