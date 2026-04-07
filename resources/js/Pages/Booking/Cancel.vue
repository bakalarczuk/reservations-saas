<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';

const props = defineProps({
    restaurant: Object,
    reservation: Object,
});

const form = useForm({});

const submit = () => {
    form.post(route('booking.confirm-cancel', [props.restaurant.slug, props.reservation.cancellation_token]));
};
</script>

<template>
    <GuestLayout>
        <Head :title="`Anulowanie rezerwacji – ${restaurant.name}`" />

        <div class="mx-auto max-w-lg px-4 py-16">
            <div class="rounded-lg bg-white p-8 shadow">
                <h1 class="text-2xl font-bold text-gray-900">Anulowanie rezerwacji</h1>
                <p class="mt-4 text-gray-600">Czy na pewno chcesz anulować rezerwację?</p>

                <div class="mt-4 rounded-md bg-gray-50 p-4">
                    <p><strong>Gość:</strong> {{ reservation.guest_name }}</p>
                    <p><strong>Data:</strong> {{ new Date(reservation.starts_at).toLocaleDateString('pl-PL') }}</p>
                    <p><strong>Godzina:</strong> {{ new Date(reservation.starts_at).toLocaleTimeString('pl-PL', { hour: '2-digit', minute: '2-digit' }) }}</p>
                    <p><strong>Liczba osób:</strong> {{ reservation.party_size }}</p>
                </div>

                <div class="mt-6 flex gap-4">
                    <button @click="submit" :disabled="form.processing" class="flex-1 rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 disabled:opacity-50">
                        {{ form.processing ? 'Anulowanie...' : 'Tak, anuluj' }}
                    </button>
                    <a :href="route('booking.show', restaurant.slug)" class="flex-1 rounded-md bg-gray-100 px-4 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-200">
                        Nie, wróć
                    </a>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>
