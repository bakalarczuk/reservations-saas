<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({ guest: Object, reservations: Array, canManage: Boolean });

const form = useForm({
    tags: [...(props.guest.tags || [])],
    notes: props.guest.notes || '',
});

const toggleTag = (tag) => {
    const idx = form.tags.indexOf(tag);
    if (idx >= 0) form.tags.splice(idx, 1);
    else form.tags.push(tag);
};

const save = () => form.put(route('guests.update', props.guest.id));

const statusLabels = { pending: 'Oczekująca', confirmed: 'Potwierdzona', cancelled: 'Anulowana', no_show: 'Nieobecność' };
const statusColors = { pending: 'bg-yellow-100 text-yellow-800', confirmed: 'bg-green-100 text-green-800', cancelled: 'bg-red-100 text-red-800', no_show: 'bg-gray-100 text-gray-800' };
</script>

<template>
    <AppLayout>
        <Head :title="`Gość – ${guest.name}`" />
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ guest.name }}
                    <span v-if="guest.tags?.includes('vip')" class="ml-2 rounded-full bg-yellow-100 px-2 py-0.5 text-xs font-semibold text-yellow-800">VIP</span>
                    <span v-if="guest.tags?.includes('blacklist')" class="ml-2 rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-800">Blacklista</span>
                </h2>
                <Link :href="route('guests.index')" class="text-sm text-indigo-600 hover:underline">Powrót</Link>
            </div>
        </template>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Profil -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Profil</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-500">Email</dt><dd>{{ guest.email || '–' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Telefon</dt><dd>{{ guest.phone || '–' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Wizyty</dt><dd class="font-medium">{{ guest.visit_count }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Nieobecności</dt><dd :class="guest.no_show_count > 0 ? 'text-red-600 font-medium' : ''">{{ guest.no_show_count }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Śr. osób</dt><dd>{{ guest.average_party_size || '–' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Ostatnia wizyta</dt><dd>{{ guest.last_visit_at ? new Date(guest.last_visit_at).toLocaleDateString('pl-PL') : '–' }}</dd></div>
                </dl>

                <!-- Tagi i notatki (tylko Pro) -->
                <template v-if="canManage">
                    <div class="mt-6 border-t pt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tagi</label>
                        <div class="flex gap-2">
                            <button v-for="t in ['vip', 'blacklist', 'regular']" :key="t" @click="toggleTag(t)" type="button"
                                class="rounded-full px-3 py-1 text-xs font-semibold transition"
                                :class="form.tags.includes(t)
                                    ? (t === 'vip' ? 'bg-yellow-500 text-white' : t === 'blacklist' ? 'bg-red-500 text-white' : 'bg-blue-500 text-white')
                                    : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                            >
                                {{ t === 'vip' ? 'VIP' : t === 'blacklist' ? 'Blacklista' : 'Stały gość' }}
                            </button>
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Notatki</label>
                        <textarea v-model="form.notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm"></textarea>
                    </div>
                    <button @click="save" :disabled="form.processing" class="mt-3 w-full rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">
                        Zapisz
                    </button>
                </template>
                <div v-else class="mt-6 rounded-md bg-gray-50 border border-gray-200 p-3">
                    <p class="text-sm text-gray-500">Zarządzanie gośćmi dostępne w planie Pro.</p>
                </div>
            </div>

            <!-- Historia rezerwacji -->
            <div class="lg:col-span-2 rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Historia rezerwacji</h3>
                <table v-if="reservations.length" class="mt-4 min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500">Data</th>
                            <th class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500">Osób</th>
                            <th class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500">Stolik</th>
                            <th class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="r in reservations" :key="r.id">
                            <td class="px-4 py-2 text-sm text-gray-900">
                                {{ new Date(r.starts_at).toLocaleDateString('pl-PL') }}
                                {{ new Date(r.starts_at).toLocaleTimeString('pl-PL', { hour: '2-digit', minute: '2-digit' }) }}
                            </td>
                            <td class="px-4 py-2 text-sm text-gray-700">{{ r.party_size }}</td>
                            <td class="px-4 py-2 text-sm text-gray-700">{{ r.table?.name || '–' }}</td>
                            <td class="px-4 py-2">
                                <span :class="statusColors[r.status]" class="rounded-full px-2 py-0.5 text-xs font-semibold">{{ statusLabels[r.status] }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <p v-else class="mt-4 text-sm text-gray-500">Brak historii.</p>
            </div>
        </div>
    </AppLayout>
</template>
