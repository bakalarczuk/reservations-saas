<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import TopicPicker from '@/Components/TopicPicker.vue';

const props = defineProps({ role: Object, allPermissions: Object });

const form = useForm({
    name: props.role.name,
    permissions: [...props.role.permissions],
});

const submit = () => form.put(route('admin.roles.update', props.role.id));
</script>

<template>
    <AdminLayout>
        <Head :title="`Admin – Edycja: ${role.name}`" />
        <template #header>
            <h1 class="text-2xl font-bold text-gray-900">
                Edycja roli: {{ role.name }}
                <span v-if="role.is_system" class="ml-2 rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-800">Systemowa</span>
            </h1>
        </template>

        <div class="mx-auto max-w-2xl">
            <form @submit.prevent="submit" class="space-y-6 rounded-lg bg-white p-6 shadow">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nazwa roli</label>
                    <input type="text" v-model="form.name" :disabled="role.is_system" :class="role.is_system ? 'bg-gray-100' : ''" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                    <p v-if="role.is_system" class="mt-1 text-xs text-gray-500">Nazwy ról systemowych nie można zmieniać.</p>
                    <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Dostęp do</label>
                    <TopicPicker :allPermissions="allPermissions" v-model="form.permissions" />
                </div>

                <button type="submit" :disabled="form.processing" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">
                    Zapisz
                </button>
            </form>
        </div>
    </AdminLayout>
</template>
