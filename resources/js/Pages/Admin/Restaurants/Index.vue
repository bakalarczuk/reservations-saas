<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ref, watch } from 'vue';

const props = defineProps({ restaurants: Object, filters: Object });
const search = ref(props.filters.search || '');

let timer;
watch(search, (val) => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(route('admin.restaurants.index'), { search: val || undefined }, { preserveState: true, replace: true });
    }, 300);
});

const toggleActive = (r) => router.patch(route('admin.restaurants.toggle-active', r.id));
const deleteRestaurant = (r) => {
    if (confirm(`Usunąć "${r.name}"? Tej operacji nie można cofnąć.`)) {
        router.delete(route('admin.restaurants.destroy', r.id));
    }
};
</script>

<template>
    <AdminLayout>
        <Head title="Admin – Restauracje" />
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Restauracje</h1>
                <Link :href="route('admin.restaurants.create')" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Dodaj restaurację</Link>
            </div>
        </template>

        <input type="text" v-model="search" placeholder="Szukaj..." class="mb-4 w-full max-w-sm rounded-md border-gray-300 shadow-sm" />

        <div class="overflow-hidden rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Nazwa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Miasto</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Właściciel</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Plan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Stoliki</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Rezerwacje</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Akcje</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="r in restaurants.data" :key="r.id">
                        <td class="px-6 py-4 text-sm font-medium">
                            <Link :href="route('admin.restaurants.show', r.id)" class="text-indigo-600 hover:underline">{{ r.name }}</Link>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ r.city }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ r.user?.name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ r.subscription?.plan?.name || '–' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ r.tables_count }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ r.reservations_count }}</td>
                        <td class="px-6 py-4">
                            <span :class="r.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" class="rounded-full px-2 py-1 text-xs font-semibold">
                                {{ r.is_active ? 'Aktywna' : 'Nieaktywna' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <Link :href="route('admin.impersonate.start', r.id)" method="post" as="button" class="text-green-600 hover:underline font-medium">Zarządzaj</Link>
                            <button @click="toggleActive(r)" class="text-indigo-600 hover:underline">{{ r.is_active ? 'Wyłącz' : 'Włącz' }}</button>
                            <button @click="deleteRestaurant(r)" class="text-red-600 hover:underline">Usuń</button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <p v-if="!restaurants.data.length" class="p-6 text-center text-sm text-gray-500">Brak restauracji.</p>
        </div>
    </AdminLayout>
</template>
