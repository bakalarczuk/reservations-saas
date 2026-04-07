<script setup>
import { Head } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';

defineProps({ restaurant: Object });
</script>

<template>
    <GuestLayout>
        <Head :title="`Potwierdzono – ${restaurant.name}`" />

        <div class="mx-auto max-w-lg px-4 py-16 text-center">
            <div class="rounded-lg bg-white p-8 shadow">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-green-100">
                    <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Dziękujemy za potwierdzenie!</h1>
                <p class="mt-4 text-gray-600">Twoja rezerwacja w <strong>{{ restaurant.name }}</strong> została potwierdzona. Do zobaczenia!</p>
            </div>
        </div>
    </GuestLayout>
</template>
