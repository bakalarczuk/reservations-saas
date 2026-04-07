<script setup>
import { Head } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';

defineProps({
    restaurant: Object,
});
</script>

<template>
    <GuestLayout>
        <Head :title="`${restaurant.name} – niedostępne`" />

        <div class="mx-auto max-w-lg px-4 py-16 text-center">
            <div class="rounded-lg bg-white p-8 shadow">
                <h1 class="text-2xl font-bold text-gray-900">{{ restaurant.name }}</h1>
                <p class="mt-4 text-gray-600">Rezerwacje tymczasowo niedostępne.</p>
                <p class="mt-2 text-sm text-gray-500">Prosimy spróbować później lub skontaktować się telefonicznie.</p>
            </div>
        </div>
    </GuestLayout>
</template>
