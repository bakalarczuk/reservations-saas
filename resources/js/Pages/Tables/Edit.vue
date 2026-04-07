<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    table: Object,
});

const form = useForm({
    name: props.table.name,
    capacity: props.table.capacity,
    is_active: props.table.is_active,
    sort_order: props.table.sort_order,
});

const submit = () => {
    form.put(route('tables.update', props.table.id));
};
</script>

<template>
    <AppLayout>
        <Head title="Edycja stolika" />

        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Edycja stolika</h2>
        </template>

        <div class="mx-auto max-w-lg">
            <form @submit.prevent="submit" class="space-y-6 rounded-lg bg-white p-6 shadow">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nazwa</label>
                    <input type="text" v-model="form.name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Pojemność (osób)</label>
                    <input type="number" v-model="form.capacity" min="1" max="50" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    <p v-if="form.errors.capacity" class="mt-1 text-sm text-red-600">{{ form.errors.capacity }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kolejność</label>
                    <input type="number" v-model="form.sort_order" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" v-model="form.is_active" id="is_active" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                    <label for="is_active" class="text-sm text-gray-700">Aktywny</label>
                </div>
                <button type="submit" :disabled="form.processing" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">
                    Zapisz
                </button>
            </form>
        </div>
    </AppLayout>
</template>
