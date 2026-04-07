<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({ restaurant: Object });

const form = useForm({
    name: props.restaurant.name,
    is_active: props.restaurant.is_active,
});

const submit = () => form.put(route('admin.restaurants.update', props.restaurant.id));
</script>

<template>
    <AdminLayout>
        <Head title="Admin – Edycja restauracji" />
        <template #header><h1 class="text-2xl font-bold text-gray-900">Edycja: {{ restaurant.name }}</h1></template>

        <div class="mx-auto max-w-lg">
            <form @submit.prevent="submit" class="space-y-6 rounded-lg bg-white p-6 shadow">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nazwa</label>
                    <input type="text" v-model="form.name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" v-model="form.is_active" id="active" class="rounded border-gray-300 text-indigo-600" />
                    <label for="active" class="text-sm text-gray-700">Aktywna</label>
                </div>
                <button type="submit" :disabled="form.processing" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">Zapisz</button>
            </form>
        </div>
    </AdminLayout>
</template>
