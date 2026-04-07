<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';

const props = defineProps({
    restaurant: Object,
    bookingUrl: String,
    googleBookingUrl: String,
});

const copied = ref(false);

const copy = (text) => {
    navigator.clipboard.writeText(text);
    copied.value = true;
    setTimeout(() => copied.value = false, 2000);
};
</script>

<template>
    <AppLayout>
        <Head title="Integracja z Google" />
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Integracja z Google</h2>
        </template>

        <div class="mx-auto max-w-2xl space-y-6">
            <!-- Google Booking URL -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Link do rezerwacji dla Google</h3>
                <p class="mt-1 text-sm text-gray-600">Użyj tego linku w wizytówce Google Business Profile. Rezerwacje z tego linku będą oznaczone jako źródło "Google".</p>
                <div class="mt-4 flex items-center gap-2">
                    <input type="text" :value="googleBookingUrl" readonly class="block w-full rounded-md border-gray-300 bg-gray-50 text-sm font-mono" />
                    <button @click="copy(googleBookingUrl)" class="shrink-0 rounded-md bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-500">
                        {{ copied ? 'Skopiowano!' : 'Kopiuj' }}
                    </button>
                </div>
            </div>

            <!-- Instrukcje -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Jak dodać link w Google Business Profile</h3>
                <ol class="mt-4 space-y-4 text-sm text-gray-700">
                    <li class="flex gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">1</span>
                        <span>Zaloguj się na <strong>business.google.com</strong> i wybierz swoją restaurację.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">2</span>
                        <span>Przejdź do <strong>Edytuj profil</strong> (ikona ołówka).</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">3</span>
                        <span>W sekcji <strong>Linki rezerwacji</strong> (lub "Booking URL") wklej skopiowany link.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700">4</span>
                        <span>Zapisz zmiany. Goście zobaczą przycisk <strong>"Zarezerwuj stolik"</strong> bezpośrednio w wynikach wyszukiwania Google i w Google Maps.</span>
                    </li>
                </ol>
            </div>

            <!-- Google Place ID -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Google Place ID</h3>
                <p class="mt-1 text-sm text-gray-600">
                    Opcjonalnie – identyfikator Twojej restauracji w Google. Przyda się w przyszłości do integracji Reserve with Google.
                </p>
                <p class="mt-2 text-xs text-gray-500">Aktualnie: <strong>{{ restaurant.google_place_id || 'Nie ustawiono' }}</strong>. Możesz go zmienić w Ustawieniach.</p>
            </div>
        </div>
    </AppLayout>
</template>
