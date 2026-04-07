<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    reservation: Object,
});

const statusLabels = {
    pending: 'Oczekująca',
    confirmed: 'Potwierdzona',
    cancelled: 'Anulowana',
    no_show: 'Nieobecność',
};

const updateStatus = (newStatus) => {
    router.patch(route('reservations.update-status', props.reservation.id), { status: newStatus });
};
</script>

<template>
    <AppLayout>
        <Head title="Szczegóły rezerwacji" />

        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Rezerwacja #{{ reservation.id }}</h2>
                <Link :href="route('reservations.index')" class="text-sm text-indigo-600 hover:underline">Powrót</Link>
            </div>
        </template>

        <div class="mx-auto max-w-2xl">
            <div class="rounded-lg bg-white p-6 shadow">
                <dl class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Gość</dt>
                        <dd class="mt-1 text-gray-900">{{ reservation.guest_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1 text-gray-900">{{ statusLabels[reservation.status] }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="mt-1 text-gray-900">{{ reservation.guest_email }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Telefon</dt>
                        <dd class="mt-1 text-gray-900">{{ reservation.guest_phone }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Data</dt>
                        <dd class="mt-1 text-gray-900">{{ new Date(reservation.starts_at).toLocaleDateString('pl-PL') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Godzina</dt>
                        <dd class="mt-1 text-gray-900">
                            {{ new Date(reservation.starts_at).toLocaleTimeString('pl-PL', { hour: '2-digit', minute: '2-digit' }) }}
                            – {{ new Date(reservation.ends_at).toLocaleTimeString('pl-PL', { hour: '2-digit', minute: '2-digit' }) }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Liczba osób</dt>
                        <dd class="mt-1 text-gray-900">{{ reservation.party_size }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Stolik</dt>
                        <dd class="mt-1 text-gray-900">{{ reservation.table?.name ?? 'Nieprzypisany' }}</dd>
                    </div>
                    <div v-if="reservation.notes" class="col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Notatka gościa</dt>
                        <dd class="mt-1 text-gray-900">{{ reservation.notes }}</dd>
                    </div>
                    <div v-if="reservation.internal_notes" class="col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Notatka wewnętrzna</dt>
                        <dd class="mt-1 text-gray-900">{{ reservation.internal_notes }}</dd>
                    </div>
                </dl>

                <div v-if="reservation.status !== 'cancelled'" class="mt-6 flex gap-2 border-t pt-4">
                    <button v-if="reservation.status !== 'confirmed'" @click="updateStatus('confirmed')" class="rounded-md bg-green-600 px-3 py-1.5 text-sm text-white hover:bg-green-500">Potwierdź</button>
                    <button @click="updateStatus('cancelled')" class="rounded-md bg-red-600 px-3 py-1.5 text-sm text-white hover:bg-red-500">Anuluj</button>
                    <button v-if="reservation.status !== 'no_show'" @click="updateStatus('no_show')" class="rounded-md bg-gray-600 px-3 py-1.5 text-sm text-white hover:bg-gray-500">Nieobecność</button>
                    <Link :href="route('reservations.edit', reservation.id)" class="rounded-md bg-indigo-600 px-3 py-1.5 text-sm text-white hover:bg-indigo-500">Edytuj</Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
