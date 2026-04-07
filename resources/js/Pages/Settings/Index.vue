<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import { onPhoneInput } from '@/Composables/usePhoneFormat';

const props = defineProps({
    restaurant: Object,
    canWhiteLabel: Boolean,
    whiteLabelPlanName: String,
});

const form = useForm({
    name: props.restaurant.name,
    slug: props.restaurant.slug,
    description: props.restaurant.description || '',
    address: props.restaurant.address,
    city: props.restaurant.city,
    phone: props.restaurant.phone,
    email: props.restaurant.email,
    timezone: props.restaurant.timezone,
    reservation_duration: props.restaurant.reservation_duration,
    slot_interval: props.restaurant.slot_interval,
    max_party_size: props.restaurant.max_party_size,
    primary_color: props.restaurant.primary_color || '#4f46e5',
    accent_color: props.restaurant.accent_color || '#4338ca',
    text_color: props.restaurant.text_color || '#ffffff',
    widget_heading: props.restaurant.widget_heading || '',
    hide_platform_branding: props.restaurant.hide_platform_branding || false,
    custom_branding_text: props.restaurant.custom_branding_text || '',
});

const submit = () => {
    form.put(route('settings'));
};

const logoInput = ref(null);

const uploadLogo = () => {
    const file = logoInput.value.files[0];
    if (!file) return;

    router.post(route('settings') + '/logo', { logo: file }, {
        forceFormData: true,
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Ustawienia restauracji" />

        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Ustawienia restauracji</h2>
        </template>

        <div class="mx-auto max-w-2xl space-y-6">
            <!-- Logo -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Logo</h3>
                <div class="mt-4 flex items-center gap-4">
                    <img v-if="restaurant.logo" :src="`/storage/${restaurant.logo}`" alt="Logo" class="h-16 w-16 rounded-full object-cover" />
                    <div v-else class="flex h-16 w-16 items-center justify-center rounded-full bg-gray-200 text-gray-500">?</div>
                    <div>
                        <input ref="logoInput" type="file" accept="image/*" @change="uploadLogo" class="text-sm" />
                    </div>
                </div>
            </div>

            <!-- Main form -->
            <form @submit.prevent="submit" class="space-y-6 rounded-lg bg-white p-6 shadow">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nazwa</label>
                        <input type="text" v-model="form.name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                        <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Slug (URL)</label>
                        <input type="text" v-model="form.slug" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                        <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600">{{ form.errors.slug }}</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Opis</label>
                    <textarea v-model="form.description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Adres</label>
                        <input type="text" v-model="form.address" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Miasto</label>
                        <input type="text" v-model="form.city" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Telefon</label>
                        <input type="tel" :value="form.phone" @input="onPhoneInput($event, form, 'phone')" placeholder="+48 123 456 789" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" v-model="form.email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Czas rezerwacji (min)</label>
                        <input type="number" v-model="form.reservation_duration" min="15" max="480" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Interwał slotów (min)</label>
                        <input type="number" v-model="form.slot_interval" min="5" max="120" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Max osób</label>
                        <input type="number" v-model="form.max_party_size" min="1" max="100" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    </div>
                </div>

                <!-- White Label -->
                <div class="border-t pt-6">
                    <h3 class="text-lg font-medium text-gray-900">Wygląd widgetu</h3>

                    <div class="mt-4 grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kolor główny</label>
                            <div class="mt-1 flex items-center gap-2">
                                <input type="color" v-model="form.primary_color" class="h-10 w-14 cursor-pointer rounded border-gray-300" />
                                <input type="text" v-model="form.primary_color" class="block w-full rounded-md border-gray-300 font-mono text-sm shadow-sm" />
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kolor hover</label>
                            <div class="mt-1 flex items-center gap-2">
                                <input type="color" v-model="form.accent_color" class="h-10 w-14 cursor-pointer rounded border-gray-300" />
                                <input type="text" v-model="form.accent_color" class="block w-full rounded-md border-gray-300 font-mono text-sm shadow-sm" />
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kolor tekstu</label>
                            <div class="mt-1 flex items-center gap-2">
                                <input type="color" v-model="form.text_color" class="h-10 w-14 cursor-pointer rounded border-gray-300" />
                                <input type="text" v-model="form.text_color" class="block w-full rounded-md border-gray-300 font-mono text-sm shadow-sm" />
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Nagłówek widgetu</label>
                        <input type="text" v-model="form.widget_heading" placeholder="Zarezerwuj stolik" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    </div>

                    <template v-if="canWhiteLabel">
                        <div class="mt-4 flex items-center gap-2">
                            <input type="checkbox" v-model="form.hide_platform_branding" id="hide_branding" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                            <label for="hide_branding" class="text-sm text-gray-700">Ukryj branding "Powered by RestaurantBook"</label>
                        </div>

                        <div v-if="!form.hide_platform_branding" class="mt-4">
                            <label class="block text-sm font-medium text-gray-700">Własny tekst brandingu</label>
                            <input type="text" v-model="form.custom_branding_text" placeholder="Powered by RestaurantBook" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                        </div>
                    </template>
                    <div v-else class="mt-4 rounded-md bg-gray-50 border border-gray-200 p-3">
                        <p class="text-sm text-gray-500">Opcje brandingu dostępne w planie <strong>{{ whiteLabelPlanName }}</strong> lub wyższym.</p>
                    </div>

                    <!-- Preview -->
                    <div class="mt-4 rounded-md border p-4">
                        <p class="mb-2 text-xs font-medium uppercase text-gray-400">Podgląd</p>
                        <button
                            class="rounded-md px-4 py-2 text-sm font-semibold transition-colors"
                            :style="{ backgroundColor: form.primary_color, color: form.text_color }"
                            @mouseenter="$event.target.style.backgroundColor = form.accent_color"
                            @mouseleave="$event.target.style.backgroundColor = form.primary_color"
                        >
                            {{ form.widget_heading || 'Zarezerwuj stolik' }}
                        </button>
                        <p v-if="!form.hide_platform_branding" class="mt-2 text-xs text-gray-400">{{ form.custom_branding_text || 'Powered by RestaurantBook' }}</p>
                    </div>
                </div>

                <button type="submit" :disabled="form.processing" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">
                    Zapisz ustawienia
                </button>
            </form>
        </div>
    </AppLayout>
</template>
