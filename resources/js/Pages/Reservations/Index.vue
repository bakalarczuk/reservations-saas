<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref, watch } from 'vue';
import { usePermissions } from '@/Composables/usePermissions';

const { can } = usePermissions();

const props = defineProps({
    reservations: Object,
    filters: Object,
});

const search = ref(props.filters.search || '');
const date = ref(props.filters.date || '');
const status = ref(props.filters.status || '');

let debounceTimer;
const applyFilters = () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        router.get(route('reservations.index'), {
            search: search.value || undefined,
            date: date.value || undefined,
            status: status.value || undefined,
        }, { preserveState: true, replace: true });
    }, 300);
};

watch([search, date, status], applyFilters);

const updateStatus = (reservation, newStatus) => {
    router.patch(route('reservations.update-status', reservation.id), { status: newStatus });
};

const statusLabels = {
    pending: 'Oczekująca',
    confirmed: 'Potwierdzona',
    seated: 'Przy stoliku',
    completed: 'Zakończona',
    cancelled: 'Anulowana',
    no_show: 'Nieobecność',
};

const statusColors = {
    pending: 'bg-yellow-100 text-yellow-800',
    confirmed: 'bg-green-100 text-green-800',
    seated: 'bg-blue-100 text-blue-800',
    completed: 'bg-purple-100 text-purple-800',
    cancelled: 'bg-red-100 text-red-800',
    no_show: 'bg-gray-100 text-gray-800',
};
</script>

<template>
    <AppLayout>
        <Head title="Rezerwacje" />

        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Rezerwacje</h2>
                <Link v-if="can('reservations.create')" :href="route('reservations.create')" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                    Dodaj
                </Link>
            </div>
        </template>

        <!-- Filters -->
        <div class="mb-6 flex flex-wrap gap-4">
            <input type="text" v-model="search" placeholder="Szukaj gościa..." class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
            <input type="date" v-model="date" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
            <select v-model="status" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Wszystkie statusy</option>
                <option value="pending">Oczekujące</option>
                <option value="confirmed">Potwierdzone</option>
                <option value="seated">Przy stoliku</option>
                <option value="completed">Zakończone</option>
                <option value="cancelled">Anulowane</option>
                <option value="no_show">Nieobecności</option>
            </select>
        </div>

        <!-- Table -->
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Data</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Gość</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Telefon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Osób</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Stolik</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Akcje</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="r in reservations.data" :key="r.id">
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">
                            {{ new Date(r.starts_at).toLocaleDateString('pl-PL') }}
                            {{ new Date(r.starts_at).toLocaleTimeString('pl-PL', { hour: '2-digit', minute: '2-digit' }) }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <Link :href="route('reservations.show', r.id)" class="text-indigo-600 hover:underline">{{ r.guest_name }}</Link>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ r.guest_phone }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ r.party_size }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ r.table?.name ?? '–' }}</td>
                        <td class="px-6 py-4">
                            <span :class="statusColors[r.status]" class="inline-flex rounded-full px-2 text-xs font-semibold leading-5">
                                {{ statusLabels[r.status] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <select v-if="!['cancelled', 'completed'].includes(r.status) && can('reservations.change_status')" @change="updateStatus(r, $event.target.value)" :value="r.status" class="rounded border-gray-300 text-xs">
                                <option value="pending">Oczekująca</option>
                                <option value="confirmed">Potwierdzona</option>
                                <option value="seated">Przy stoliku</option>
                                <option value="completed">Zakończona</option>
                                <option value="cancelled">Anulowana</option>
                                <option value="no_show">Nieobecność</option>
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>
            <p v-if="!reservations.data.length" class="p-6 text-center text-sm text-gray-500">Brak rezerwacji.</p>
        </div>

        <!-- Pagination -->
        <div v-if="reservations.links.length > 3" class="mt-4 flex gap-1">
            <Link
                v-for="link in reservations.links"
                :key="link.label"
                :href="link.url || '#'"
                v-html="link.label"
                class="rounded px-3 py-1 text-sm"
                :class="link.active ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'"
            />
        </div>
    </AppLayout>
</template>
