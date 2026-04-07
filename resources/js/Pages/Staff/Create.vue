<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { computed } from 'vue';

const props = defineProps({ roles: Array });

const form = useForm({
    name: '',
    email: '',
    password: '',
    role: 'restaurant_staff',
});

const selectedRole = computed(() => props.roles.find(r => r.name === form.role));

const submit = () => form.post(route('staff.store'));
</script>

<template>
    <AppLayout>
        <Head title="Nowy pracownik" />
        <template #header><h2 class="text-xl font-semibold leading-tight text-gray-800">Nowy pracownik</h2></template>

        <div class="mx-auto max-w-2xl">
            <form @submit.prevent="submit" class="space-y-6 rounded-lg bg-white p-6 shadow">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Imię i nazwisko</label>
                        <input type="text" v-model="form.name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                        <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" v-model="form.email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                        <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Hasło</label>
                    <input type="password" v-model="form.password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                    <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Rola</label>
                    <select v-model="form.role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option v-for="role in roles" :key="role.id" :value="role.name">{{ role.name }}</option>
                    </select>
                </div>

                <div v-if="selectedRole?.permissions.length" class="rounded-md bg-gray-50 border border-gray-200 p-4">
                    <p class="text-sm font-medium text-gray-700 mb-1">Uprawnienia roli <strong>{{ form.role }}</strong>:</p>
                    <div class="flex flex-wrap gap-1">
                        <span v-for="perm in selectedRole.permissions" :key="perm" class="rounded bg-indigo-100 px-2 py-0.5 text-xs text-indigo-700">{{ perm }}</span>
                    </div>
                </div>

                <button type="submit" :disabled="form.processing" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">
                    Dodaj pracownika
                </button>
            </form>
        </div>
    </AppLayout>
</template>
