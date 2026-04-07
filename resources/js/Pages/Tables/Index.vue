<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { usePermissions } from '@/Composables/usePermissions';

const { can } = usePermissions();

defineProps({
    tables: Array,
    canAddTable: Boolean,
    limits: Object,
});

const deleteTable = (table) => {
    if (confirm(`Czy na pewno chcesz usunąć stolik "${table.name}"?`)) {
        router.delete(route('tables.destroy', table.id));
    }
};
</script>

<template>
    <AppLayout>
        <Head title="Stoliki" />

        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Stoliki</h2>
                <div v-if="can('tables.create')" class="flex items-center gap-4">
                    <span v-if="limits.tables_limit" class="text-sm text-gray-500">
                        {{ limits.tables_used }}/{{ limits.tables_limit }} ({{ limits.plan_name }})
                    </span>
                    <Link v-if="canAddTable" :href="route('tables.create')" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                        Dodaj stolik
                    </Link>
                    <span v-else class="rounded-md bg-gray-300 px-4 py-2 text-sm font-semibold text-gray-500 cursor-not-allowed" title="Limit stolików osiągnięty">
                        Dodaj stolik
                    </span>
                </div>
            </div>
        </template>

        <!-- Limit warning -->
        <div v-if="!canAddTable && limits.tables_limit" class="mb-4 rounded-md bg-yellow-50 border border-yellow-200 p-4">
            <p class="text-sm text-yellow-800">
                Osiągnięto limit stolików (<strong>{{ limits.tables_limit }}</strong>) w planie <strong>{{ limits.plan_name }}</strong>. Zmień plan, aby dodać więcej.
            </p>
        </div>

        <div class="overflow-hidden rounded-lg bg-white shadow">
            <table v-if="tables.length" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nazwa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Pojemność</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Akcje</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="table in tables" :key="table.id">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ table.name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ table.capacity }} os.</td>
                        <td class="px-6 py-4">
                            <span :class="table.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" class="inline-flex rounded-full px-2 text-xs font-semibold leading-5">
                                {{ table.is_active ? 'Aktywny' : 'Nieaktywny' }}
                            </span>
                        </td>
                        <td v-if="can('tables.update') || can('tables.delete')" class="px-6 py-4 text-sm">
                            <Link v-if="can('tables.update')" :href="route('tables.edit', table.id)" class="text-indigo-600 hover:underline">Edytuj</Link>
                            <button v-if="can('tables.delete')" @click="deleteTable(table)" class="ml-4 text-red-600 hover:underline">Usuń</button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <p v-else class="p-6 text-center text-sm text-gray-500">Brak stolików. Dodaj pierwszy stolik.</p>
        </div>
    </AppLayout>
</template>
