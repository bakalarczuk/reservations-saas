<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    blockedPeriod: Object,
});

const form = useForm({
    starts_at: props.blockedPeriod.starts_at?.substring(0, 16) || '',
    ends_at: props.blockedPeriod.ends_at?.substring(0, 16) || '',
    reason: props.blockedPeriod.reason || '',
});

const submit = () => {
    form.put(route('blocked-periods.update', props.blockedPeriod.id));
};
</script>

<template>
    <AppLayout>
        <Head title="Edycja blokady" />

        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Edycja blokady</h2>
        </template>

        <div class="mx-auto max-w-lg">
            <form @submit.prevent="submit" class="space-y-6 rounded-lg bg-white p-6 shadow">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Od</label>
                    <input type="datetime-local" v-model="form.starts_at" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    <p v-if="form.errors.starts_at" class="mt-1 text-sm text-red-600">{{ form.errors.starts_at }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Do</label>
                    <input type="datetime-local" v-model="form.ends_at" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    <p v-if="form.errors.ends_at" class="mt-1 text-sm text-red-600">{{ form.errors.ends_at }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Powód</label>
                    <input type="text" v-model="form.reason" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                </div>
                <button type="submit" :disabled="form.processing" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">
                    Zapisz
                </button>
            </form>
        </div>
    </AppLayout>
</template>
