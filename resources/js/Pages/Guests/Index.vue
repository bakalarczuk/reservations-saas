<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, watch } from 'vue';

const props = defineProps({ guests: Object, filters: Object, canManage: Boolean });

const search = ref(props.filters.search || '');
const tag = ref(props.filters.tag || '');

let timer;
const applyFilters = () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(route('guests.index'), {
            search: search.value || undefined,
            tag: tag.value || undefined,
        }, { preserveState: true, replace: true });
    }, 300);
};
watch([search, tag], applyFilters);
</script>

<template>
    <AppLayout>
        <Head title="Goście" />
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Goście</h2>
        </template>

        <div class="mb-4 flex flex-wrap gap-4">
            <input type="text" v-model="search" placeholder="Szukaj gościa..." class="w-64 rounded-md border-gray-300 shadow-sm" />
            <select v-model="tag" class="rounded-md border-gray-300 shadow-sm">
                <option value="">Wszystkie tagi</option>
                <option value="vip">VIP</option>
                <option value="blacklist">Blacklista</option>
                <option value="regular">Stały gość</option>
            </select>
        </div>

        <div class="overflow-hidden rounded-lg bg-white shadow">
            <table v-if="guests.data.length" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Imię</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Telefon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Wizyty</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">No-shows</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Ostatnia wizyta</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Tagi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="g in guests.data" :key="g.id">
                        <td class="px-6 py-4 text-sm font-medium">
                            <Link :href="route('guests.show', g.id)" class="text-indigo-600 hover:underline">
                                {{ g.name }}
                            </Link>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ g.email || '–' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ g.phone || '–' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ g.visit_count }}</td>
                        <td class="px-6 py-4 text-sm" :class="g.no_show_count > 0 ? 'text-red-600 font-medium' : 'text-gray-700'">{{ g.no_show_count }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ g.last_visit_at ? new Date(g.last_visit_at).toLocaleDateString('pl-PL') : '–' }}</td>
                        <td class="px-6 py-4">
                            <div class="flex gap-1">
                                <span v-if="g.tags?.includes('vip')" class="rounded-full bg-yellow-100 px-2 py-0.5 text-xs font-semibold text-yellow-800">VIP</span>
                                <span v-if="g.tags?.includes('blacklist')" class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-800">Blacklista</span>
                                <span v-if="g.tags?.includes('regular')" class="rounded-full bg-blue-100 px-2 py-0.5 text-xs font-semibold text-blue-800">Stały</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <p v-else class="p-6 text-center text-sm text-gray-500">Brak gości. Pojawią się po pierwszej rezerwacji.</p>
        </div>

        <div v-if="guests.links.length > 3" class="mt-4 flex gap-1">
            <Link v-for="link in guests.links" :key="link.label" :href="link.url || '#'" v-html="link.label"
                class="rounded px-3 py-1 text-sm" :class="link.active ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'" />
        </div>
    </AppLayout>
</template>
