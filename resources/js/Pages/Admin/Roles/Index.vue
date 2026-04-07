<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({ roles: Array });

const topicLabels = {
    reservations: 'Rezerwacje', tables: 'Stoliki', opening_hours: 'Godziny',
    blocked_periods: 'Blokady', settings: 'Ustawienia', subscription: 'Subskrypcja',
    widget: 'Widget', staff: 'Personel',
};

const getTopics = (permissions) => {
    const topics = new Set();
    permissions.forEach(p => topics.add(p.split('.')[0]));
    return [...topics].map(t => topicLabels[t] || t);
};

const deleteRole = (role) => {
    if (confirm(`Usunąć rolę "${role.name}"?`)) {
        router.delete(route('admin.roles.destroy', role.id));
    }
};
</script>

<template>
    <AdminLayout>
        <Head title="Admin – Role" />
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Role i uprawnienia</h1>
                <Link :href="route('admin.roles.create')" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Nowa rola</Link>
            </div>
        </template>

        <div class="overflow-hidden rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Nazwa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Typ</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Użytkownicy</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Dostęp</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Akcje</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="role in roles" :key="role.id">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ role.name }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span v-if="role.is_system" class="rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-800">Systemowa</span>
                            <span v-else class="rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-800">Własna</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ role.users_count }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ getTopics(role.permissions).join(', ') || '–' }}</td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <Link :href="route('admin.roles.edit', role.id)" class="text-indigo-600 hover:underline">Edytuj</Link>
                            <button v-if="!role.is_system && role.users_count === 0" @click="deleteRole(role)" class="text-red-600 hover:underline">Usuń</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>
