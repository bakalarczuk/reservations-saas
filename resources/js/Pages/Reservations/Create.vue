<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { onPhoneInput } from '@/Composables/usePhoneFormat';

const props = defineProps({
    tables: Array,
    maxPartySize: Number,
});

const form = useForm({
    date: '',
    time: '',
    party_size: 2,
    guest_name: '',
    guest_email: '',
    guest_phone: '',
    notes: '',
    internal_notes: '',
    source: 'admin',
});

const today = new Date().toISOString().split('T')[0];

const submit = () => {
    form.post(route('reservations.store'));
};
</script>

<template>
    <AppLayout>
        <Head title="Nowa rezerwacja" />

        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Nowa rezerwacja</h2>
        </template>

        <div class="mx-auto max-w-2xl">
            <form @submit.prevent="submit" class="space-y-6 rounded-lg bg-white p-6 shadow">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Data</label>
                        <input type="date" v-model="form.date" :min="today" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                        <p v-if="form.errors.date" class="mt-1 text-sm text-red-600">{{ form.errors.date }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Godzina</label>
                        <input type="time" v-model="form.time" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                        <p v-if="form.errors.time" class="mt-1 text-sm text-red-600">{{ form.errors.time }}</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Liczba osób</label>
                    <select v-model="form.party_size" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option v-for="n in maxPartySize" :key="n" :value="n">{{ n }}</option>
                    </select>
                </div>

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
                    <label class="block text-sm font-medium text-gray-700">Źródło</label>
                    <select v-model="form.source" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="admin">Panel</option>
                        <option value="phone">Telefon</option>
                        <option value="walk-in">Walk-in</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Notatka od gościa</label>
                    <textarea v-model="form.notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Notatka wewnętrzna</label>
                    <textarea v-model="form.internal_notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>

                <button type="submit" :disabled="form.processing" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">
                    {{ form.processing ? 'Tworzenie...' : 'Utwórz rezerwację' }}
                </button>
            </form>
        </div>
    </AppLayout>
</template>
