<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ref, watch } from 'vue';

const props = defineProps({ users: Object, filters: Object });
const search = ref(props.filters.search || '');

let timer;
watch(search, (val) => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(route('admin.users.index'), { search: val || undefined }, { preserveState: true, replace: true });
    }, 300);
});

const toggleBlock = (u) => router.patch(route('admin.users.toggle-block', u.id));
</script>

<template>
    <AdminLayout>
        <Head title="Admin – Użytkownicy" />
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Użytkownicy</h1>
                <Link :href="route('admin.users.create')" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Dodaj użytkownika</Link>
            </div>
        </template>

        <input type="text" v-model="search" placeholder="Szukaj..." class="mb-4 w-full max-w-sm rounded-md border-gray-300 shadow-sm" />

        <div class="overflow-hidden rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Imię</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Rola</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Restauracja</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Akcje</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="u in users.data" :key="u.id">
                        <td class="px-6 py-4 text-sm font-medium">
                            <Link :href="route('admin.users.show', u.id)" class="text-indigo-600 hover:underline">{{ u.name }}</Link>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ u.email }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ u.roles?.map(r => r.name).join(', ') || '–' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            <template v-if="u.restaurant">{{ u.restaurant.name }} <span class="text-xs text-gray-400">(właściciel)</span></template>
                            <template v-else-if="u.works_at_restaurant">{{ u.works_at_restaurant.name }} <span class="text-xs text-gray-400">(staff)</span></template>
                            <template v-else>–</template>
                        </td>
                        <td class="px-6 py-4">
                            <span :class="u.is_blocked ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'" class="rounded-full px-2 py-1 text-xs font-semibold">
                                {{ u.is_blocked ? 'Zablokowany' : 'Aktywny' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <Link :href="route('admin.users.edit', u.id)" class="text-indigo-600 hover:underline">Uprawnienia</Link>
                            <button @click="toggleBlock(u)" class="text-indigo-600 hover:underline">
                                {{ u.is_blocked ? 'Odblokuj' : 'Zablokuj' }}
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>
