<script setup>
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ref, watch } from 'vue';

const props = defineProps({ reservations: Object, filters: Object });
const search = ref(props.filters.search || '');
const date = ref(props.filters.date || '');
const status = ref(props.filters.status || '');

let timer;
const applyFilters = () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(route('admin.reservations.index'), {
            search: search.value || undefined, date: date.value || undefined, status: status.value || undefined,
        }, { preserveState: true, replace: true });
    }, 300);
};
watch([search, date, status], applyFilters);

const statusLabels = { pending: 'Oczekująca', confirmed: 'Potwierdzona', cancelled: 'Anulowana', no_show: 'Nieobecność' };
const statusColors = { pending: 'bg-yellow-100 text-yellow-800', confirmed: 'bg-green-100 text-green-800', cancelled: 'bg-red-100 text-red-800', no_show: 'bg-gray-100 text-gray-800' };
</script>

<template>
    <AdminLayout>
        <Head title="Admin – Rezerwacje" />
        <template #header><h1 class="text-2xl font-bold text-gray-900">Wszystkie rezerwacje</h1></template>

        <div class="mb-4 flex flex-wrap gap-4">
            <input type="text" v-model="search" placeholder="Szukaj gościa lub restauracji..." class="w-64 rounded-md border-gray-300 shadow-sm" />
            <input type="date" v-model="date" class="rounded-md border-gray-300 shadow-sm" />
            <select v-model="status" class="rounded-md border-gray-300 shadow-sm">
                <option value="">Wszystkie</option>
                <option value="confirmed">Potwierdzone</option>
                <option value="pending">Oczekujące</option>
                <option value="cancelled">Anulowane</option>
                <option value="no_show">Nieobecności</option>
            </select>
        </div>

        <div class="overflow-hidden rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Data</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Restauracja</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Gość</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Osób</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="r in reservations.data" :key="r.id">
                        <td class="px-6 py-4 text-sm text-gray-900">
                            {{ new Date(r.starts_at).toLocaleDateString('pl-PL') }}
                            {{ new Date(r.starts_at).toLocaleTimeString('pl-PL', { hour: '2-digit', minute: '2-digit' }) }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ r.restaurant?.name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ r.guest_name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ r.party_size }}</td>
                        <td class="px-6 py-4">
                            <span :class="statusColors[r.status]" class="rounded-full px-2 py-1 text-xs font-semibold">{{ statusLabels[r.status] }}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
            <p v-if="!reservations.data.length" class="p-6 text-center text-sm text-gray-500">Brak rezerwacji.</p>
        </div>
    </AdminLayout>
</template>
