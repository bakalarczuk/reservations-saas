<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    reservation: Object,
    tables: Array,
});

const form = useForm({
    table_id: props.reservation.table_id || '',
    internal_notes: props.reservation.internal_notes || '',
});

const submit = () => {
    form.put(route('reservations.update', props.reservation.id));
};
</script>

<template>
    <AppLayout>
        <Head title="Edycja rezerwacji" />

        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Edycja rezerwacji #{{ reservation.id }}</h2>
        </template>

        <div class="mx-auto max-w-2xl">
            <div class="mb-4 rounded-lg bg-gray-50 p-4">
                <p><strong>{{ reservation.guest_name }}</strong> – {{ reservation.party_size }} os.</p>
                <p class="text-sm text-gray-600">
                    {{ new Date(reservation.starts_at).toLocaleDateString('pl-PL') }}
                    {{ new Date(reservation.starts_at).toLocaleTimeString('pl-PL', { hour: '2-digit', minute: '2-digit' }) }}
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-6 rounded-lg bg-white p-6 shadow">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Stolik</label>
                    <select v-model="form.table_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Nieprzypisany</option>
                        <option v-for="table in tables" :key="table.id" :value="table.id">{{ table.name }} ({{ table.capacity }} os.)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Notatka wewnętrzna</label>
                    <textarea v-model="form.internal_notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>

                <button type="submit" :disabled="form.processing" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">
                    Zapisz
                </button>
            </form>
        </div>
    </AppLayout>
</template>
