<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const form = useForm({
    starts_at: '',
    ends_at: '',
    reason: '',
});

const submit = () => {
    form.post(route('blocked-periods.store'));
};
</script>

<template>
    <AppLayout>
        <Head title="Nowa blokada" />

        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Nowa blokada</h2>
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
                    <label class="block text-sm font-medium text-gray-700">Powód (opcjonalnie)</label>
                    <input type="text" v-model="form.reason" placeholder="np. Święta, remont, wydarzenie prywatne" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                </div>
                <button type="submit" :disabled="form.processing" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">
                    Zablokuj okres
                </button>
            </form>
        </div>
    </AppLayout>
</template>
