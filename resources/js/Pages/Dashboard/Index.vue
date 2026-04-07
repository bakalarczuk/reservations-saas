<script setup>
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { usePermissions } from '@/Composables/usePermissions';
import { computed } from 'vue';

const { can } = usePermissions();

const props = defineProps({
    stats: Object,
    todayReservations: Array,
    recentReservations: Array,
    sources: Object,
});

const groupedByHour = computed(() => {
    const groups = {};
    (props.todayReservations || []).forEach(r => {
        const hour = new Date(r.starts_at).toLocaleTimeString('pl-PL', { hour: '2-digit', minute: '2-digit' });
        if (!groups[hour]) groups[hour] = [];
        groups[hour].push(r);
    });
    return groups;
});

const quickStatus = (reservation, newStatus) => {
    router.patch(route('reservations.update-status', reservation.id), { status: newStatus });
};

const sourceLabels = { widget: 'Widget', google: 'Google', facebook: 'Facebook', admin: 'Panel', phone: 'Telefon', 'walk-in': 'Walk-in', direct: 'Bezpośredni' };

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
        <Head title="Dashboard" />

        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Dashboard</h2>
        </template>

        <!-- Stats -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg bg-white p-6 shadow">
                <p class="text-sm text-gray-500">Dziś rezerwacje</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ stats.today_count }}</p>
            </div>
            <div class="rounded-lg bg-white p-6 shadow">
                <p class="text-sm text-gray-500">Dziś gości</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ stats.today_guests }}</p>
            </div>
            <div class="rounded-lg bg-white p-6 shadow">
                <p class="text-sm text-gray-500">Jutro</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ stats.tomorrow_count }}</p>
            </div>
            <div class="rounded-lg bg-white p-6 shadow">
                <p class="text-sm text-gray-500">Ten tydzień</p>
                <p class="mt-1 text-3xl font-bold text-gray-900">{{ stats.week_count }}</p>
            </div>
        </div>

        <!-- Timeline dnia -->
        <div class="mt-8">
            <h3 class="text-lg font-semibold text-gray-900">Dzisiejsze rezerwacje</h3>
            <div v-if="todayReservations.length" class="mt-4 space-y-4">
                <div v-for="(reservations, hour) in groupedByHour" :key="hour">
                    <div class="mb-2 flex items-center gap-3">
                        <span class="shrink-0 rounded bg-gray-800 px-2 py-1 text-xs font-bold text-white">{{ hour }}</span>
                        <div class="h-px flex-1 bg-gray-200"></div>
                    </div>
                    <div class="space-y-1">
                        <div v-for="r in reservations" :key="r.id" class="flex items-center gap-3 rounded-lg bg-white px-4 py-3 shadow-sm">
                            <span :class="statusColors[r.status]" class="shrink-0 inline-flex rounded-full px-2 py-0.5 text-xs font-semibold">
                                {{ statusLabels[r.status] }}
                            </span>
                            <Link :href="route('reservations.show', r.id)" class="min-w-0 flex-1 truncate text-sm font-medium text-indigo-600 hover:underline">
                                {{ r.guest_name }}
                            </Link>
                            <span class="shrink-0 text-sm text-gray-500">{{ r.party_size }} os.</span>
                            <span class="shrink-0 text-sm text-gray-400">{{ r.table?.name ?? '' }}</span>
                            <select
                                v-if="!['cancelled', 'completed'].includes(r.status) && can('reservations.change_status')"
                                @change="quickStatus(r, $event.target.value)"
                                :value="r.status"
                                class="shrink-0 rounded border-gray-300 py-1 text-xs"
                            >
                                <option value="pending">Oczekująca</option>
                                <option value="confirmed">Potwierdzona</option>
                                <option value="seated">Przy stoliku</option>
                                <option value="completed">Zakończona</option>
                                <option value="cancelled">Anulowana</option>
                                <option value="no_show">Nieobecność</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <p v-else class="mt-4 rounded-lg bg-white p-6 text-center text-sm text-gray-500 shadow">Brak rezerwacji na dziś.</p>
        </div>

        <!-- Recent reservations -->
        <div class="mt-8">
            <h3 class="text-lg font-semibold text-gray-900">Ostatnie rezerwacje</h3>
            <div class="mt-4 overflow-hidden rounded-lg bg-white shadow">
                <table v-if="recentReservations.length" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Data</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Gość</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Osób</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr v-for="r in recentReservations" :key="r.id">
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">
                                {{ new Date(r.starts_at).toLocaleDateString('pl-PL') }}
                                {{ new Date(r.starts_at).toLocaleTimeString('pl-PL', { hour: '2-digit', minute: '2-digit' }) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <Link :href="route('reservations.show', r.id)" class="text-indigo-600 hover:underline">{{ r.guest_name }}</Link>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ r.party_size }}</td>
                            <td class="px-6 py-4">
                                <span :class="statusColors[r.status]" class="inline-flex rounded-full px-2 text-xs font-semibold leading-5">
                                    {{ statusLabels[r.status] }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Źródła rezerwacji -->
        <div v-if="sources && Object.keys(sources).length" class="mt-8">
            <h3 class="text-lg font-semibold text-gray-900">Źródła rezerwacji (ten miesiąc)</h3>
            <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-4">
                <div v-for="(count, source) in sources" :key="source" class="rounded-lg bg-white p-4 shadow">
                    <p class="text-sm text-gray-500">{{ sourceLabels[source] || source }}</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">{{ count }}</p>
                </div>
            </div>
        </div>

        <!-- Quick actions -->
        <div class="mt-8 flex gap-4">
            <Link v-if="can('reservations.create')" :href="route('reservations.create')" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                Dodaj rezerwację
            </Link>
            <Link v-if="can('reservations.view')" :href="route('reservations.index')" class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow hover:bg-gray-50">
                Wszystkie rezerwacje
            </Link>
        </div>
    </AppLayout>
</template>
