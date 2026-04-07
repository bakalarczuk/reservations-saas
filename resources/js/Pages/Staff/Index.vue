<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({ staff: Array });

const deleteStaff = (s) => {
    if (confirm(`Usunąć pracownika "${s.name}"?`)) {
        router.delete(route('staff.destroy', s.id));
    }
};
</script>

<template>
    <AppLayout>
        <Head title="Personel" />
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Personel</h2>
                <Link :href="route('staff.create')" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Dodaj pracownika</Link>
            </div>
        </template>

        <div class="overflow-hidden rounded-lg bg-white shadow">
            <table v-if="staff.length" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Imię</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Rola</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Uprawnienia</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Akcje</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="s in staff" :key="s.id">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ s.name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ s.email }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ s.roles.join(', ') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ s.permissions.length }} uprawnień</td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <Link :href="route('staff.edit', s.id)" class="text-indigo-600 hover:underline">Uprawnienia</Link>
                            <button @click="deleteStaff(s)" class="text-red-600 hover:underline">Usuń</button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <p v-else class="p-6 text-center text-sm text-gray-500">Brak pracowników. Dodaj pierwszego.</p>
        </div>
    </AppLayout>
</template>
