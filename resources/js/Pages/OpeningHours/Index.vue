<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    hours: Array,
});

const dayNames = ['Poniedziałek', 'Wtorek', 'Środa', 'Czwartek', 'Piątek', 'Sobota', 'Niedziela'];

const form = useForm({
    hours: props.hours.map(h => ({
        day_of_week: h.day_of_week,
        open_time: h.open_time?.substring(0, 5) || '10:00',
        close_time: h.close_time?.substring(0, 5) || '22:00',
        is_closed: h.is_closed,
    })),
});

const submit = () => {
    form.put(route('opening-hours.update'));
};
</script>

<template>
    <AppLayout>
        <Head title="Godziny otwarcia" />

        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Godziny otwarcia</h2>
        </template>

        <div class="mx-auto max-w-2xl">
            <form @submit.prevent="submit" class="rounded-lg bg-white p-6 shadow">
                <div class="space-y-4">
                    <div v-for="(hour, index) in form.hours" :key="hour.day_of_week" class="flex items-center gap-4 border-b pb-4 last:border-0">
                        <div class="w-32 font-medium text-gray-900">{{ dayNames[hour.day_of_week] }}</div>
                        <div class="flex items-center gap-2">
                            <input type="checkbox" :id="`closed-${index}`" v-model="hour.is_closed" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                            <label :for="`closed-${index}`" class="text-sm text-gray-600">Zamknięte</label>
                        </div>
                        <template v-if="!hour.is_closed">
                            <input type="time" v-model="hour.open_time" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                            <span class="text-gray-500">–</span>
                            <input type="time" v-model="hour.close_time" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                        </template>
                    </div>
                </div>

                <button type="submit" :disabled="form.processing" class="mt-6 w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">
                    Zapisz godziny
                </button>
            </form>
        </div>
    </AppLayout>
</template>
