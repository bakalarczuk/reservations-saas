<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import TopicPicker from '@/Components/TopicPicker.vue';

defineProps({ allPermissions: Object });

const form = useForm({ name: '', permissions: [] });
const submit = () => form.post(route('admin.roles.store'));
</script>

<template>
    <AdminLayout>
        <Head title="Admin – Nowa rola" />
        <template #header><h1 class="text-2xl font-bold text-gray-900">Nowa rola</h1></template>

        <div class="mx-auto max-w-2xl">
            <form @submit.prevent="submit" class="space-y-6 rounded-lg bg-white p-6 shadow">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nazwa roli</label>
                    <input type="text" v-model="form.name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                    <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Dostęp do</label>
                    <TopicPicker :allPermissions="allPermissions" v-model="form.permissions" />
                </div>

                <button type="submit" :disabled="form.processing" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">
                    Utwórz rolę
                </button>
            </form>
        </div>
    </AdminLayout>
</template>
