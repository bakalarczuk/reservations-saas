<script setup>
import { ref, watch, computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { onPhoneInput } from '@/Composables/usePhoneFormat';

const props = defineProps({
    restaurant: Object,
    source: { type: String, default: 'widget' },
});

const primaryColor = computed(() => props.restaurant.primary_color || '#4f46e5');
const accentColor = computed(() => props.restaurant.accent_color || '#4338ca');
const textColor = computed(() => props.restaurant.text_color || '#ffffff');
const heading = computed(() => props.restaurant.widget_heading || 'Zarezerwuj stolik');

const form = useForm({
    date: '',
    time: '',
    party_size: 2,
    guest_name: '',
    guest_email: '',
    guest_phone: '',
    notes: '',
    source: props.source,
});

const slots = ref([]);
const loadingSlots = ref(false);

watch(() => [form.date, form.party_size], async ([date, partySize]) => {
    if (!date || !partySize) return;
    slots.value = [];
    form.time = '';
    loadingSlots.value = true;

    try {
        const response = await fetch(
            route('booking.slots', props.restaurant.slug) + `?date=${date}&party_size=${partySize}`
        );
        const data = await response.json();
        slots.value = data.slots;
    } catch (e) {
        // ignore
    } finally {
        loadingSlots.value = false;
    }
});

const submit = () => {
    form.post(route('booking.store', props.restaurant.slug));
};

const today = new Date().toISOString().split('T')[0];
</script>

<template>
    <GuestLayout>
        <Head :title="`Rezerwacja – ${restaurant.name}`" />

        <div class="mx-auto max-w-2xl px-4 py-8" :style="{ '--color-primary': primaryColor, '--color-accent': accentColor }">
            <div class="mb-8 text-center">
                <img v-if="restaurant.logo" :src="`/storage/${restaurant.logo}`" :alt="restaurant.name" class="mx-auto mb-4 h-16 w-auto" />
                <h1 class="text-3xl font-bold text-gray-900">{{ restaurant.name }}</h1>
                <p v-if="restaurant.description" class="mt-2 text-gray-600">{{ restaurant.description }}</p>
                <p class="mt-1 text-sm text-gray-500">{{ restaurant.address }}, {{ restaurant.city }}</p>
            </div>

            <form @submit.prevent="submit" class="space-y-6 rounded-lg bg-white p-6 shadow">
                <h2 class="text-xl font-semibold text-gray-900">{{ heading }}</h2>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Data</label>
                        <input type="date" v-model="form.date" :min="today" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                        <p v-if="form.errors.date" class="mt-1 text-sm text-red-600">{{ form.errors.date }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Liczba osób</label>
                        <select v-model="form.party_size" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option v-for="n in restaurant.max_party_size" :key="n" :value="n">{{ n }}</option>
                        </select>
                        <p v-if="form.errors.party_size" class="mt-1 text-sm text-red-600">{{ form.errors.party_size }}</p>
                    </div>
                </div>

                <div v-if="form.date">
                    <label class="block text-sm font-medium text-gray-700">Godzina</label>
                    <div v-if="loadingSlots" class="mt-2 text-sm text-gray-500">Ładowanie dostępnych godzin...</div>
                    <div v-else-if="slots.length === 0 && form.date" class="mt-2 text-sm text-gray-500">Brak dostępnych terminów w wybranym dniu.</div>
                    <div v-else class="mt-2 grid grid-cols-4 gap-2 sm:grid-cols-6">
                        <button
                            v-for="slot in slots"
                            :key="slot"
                            type="button"
                            @click="form.time = slot"
                            class="h-10 rounded-md text-sm font-medium transition"
                            :style="form.time === slot
                                ? { backgroundColor: primaryColor, color: textColor }
                                : { backgroundColor: '#f3f4f6', color: '#374151' }"
                        >
                            {{ slot }}
                        </button>
                    </div>
                    <p v-if="form.errors.time" class="mt-1 text-sm text-red-600">{{ form.errors.time }}</p>
                </div>

                <div v-if="form.time" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Imię i nazwisko</label>
                        <input type="text" v-model="form.guest_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                        <p v-if="form.errors.guest_name" class="mt-1 text-sm text-red-600">{{ form.errors.guest_name }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" v-model="form.guest_email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                            <p v-if="form.errors.guest_email" class="mt-1 text-sm text-red-600">{{ form.errors.guest_email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Telefon</label>
                            <input type="tel" :value="form.guest_phone" @input="onPhoneInput($event, form)" placeholder="+48 123 456 789" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                            <p v-if="form.errors.guest_phone" class="mt-1 text-sm text-red-600">{{ form.errors.guest_phone }}</p>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Uwagi (opcjonalnie)</label>
                        <textarea v-model="form.notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full rounded-md px-4 py-3 text-sm font-semibold shadow-sm disabled:opacity-50"
                        :style="{ backgroundColor: primaryColor, color: textColor }"
                        @mouseenter="$event.target.style.backgroundColor = accentColor"
                        @mouseleave="$event.target.style.backgroundColor = primaryColor"
                    >
                        {{ form.processing ? 'Rezerwuję...' : 'Zarezerwuj stolik' }}
                    </button>
                </div>
            </form>

            <p v-if="!restaurant.hide_platform_branding" class="mt-6 text-center text-xs text-gray-400">
                {{ restaurant.custom_branding_text || 'Powered by RestaurantBook' }}
            </p>
        </div>
    </GuestLayout>
</template>
