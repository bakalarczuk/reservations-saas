<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({ restaurant: Object, recentReservations: Array, plans: Array });

const cancelPlan = () => {
    if (confirm('Anulować subskrypcję? Usługa będzie aktywna do końca okresu rozliczeniowego.')) {
        router.post(route('admin.restaurants.cancel-plan', props.restaurant.id));
    }
};

const removePlan = () => {
    if (confirm('Usunąć plan natychmiast? Restauracja natychmiast straci dostęp do systemu.')) {
        router.delete(route('admin.restaurants.remove-plan', props.restaurant.id), {
            onSuccess: () => { planForm.plan_id = ''; },
        });
    }
};

const statusLabels = { pending: 'Oczekująca', confirmed: 'Potwierdzona', cancelled: 'Anulowana', no_show: 'Nieobecność' };

const planForm = useForm({
    plan_id: props.restaurant.subscription?.plan?.id || '',
});

const assignPlan = () => planForm.post(route('admin.restaurants.assign-plan', props.restaurant.id));

const formatPLN = (g) => (g / 100).toLocaleString('pl-PL', { style: 'currency', currency: 'PLN' });
</script>

<template>
    <AdminLayout>
        <Head :title="`Admin – ${restaurant.name}`" />
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">{{ restaurant.name }}</h1>
                <Link :href="route('admin.restaurants.index')" class="text-sm text-indigo-600 hover:underline">Powrót</Link>
            </div>
        </template>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-semibold text-gray-900">Dane restauracji</h3>
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-500">Właściciel</dt><dd>{{ restaurant.user?.name }} ({{ restaurant.user?.email }})</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Adres</dt><dd>{{ restaurant.address }}, {{ restaurant.city }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Telefon</dt><dd>{{ restaurant.phone }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Email</dt><dd>{{ restaurant.email }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Stoliki</dt><dd>{{ restaurant.tables?.length || 0 }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Rezerwacje</dt><dd>{{ restaurant.reservations_count }}</dd></div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Plan</dt>
                        <dd>
                            <span v-if="restaurant.subscription?.plan" class="font-medium">{{ restaurant.subscription.plan.name }}</span>
                            <span v-else class="text-red-600 font-medium">Brak planu</span>
                        </dd>
                    </div>
                    <div class="flex justify-between"><dt class="text-gray-500">Status</dt><dd>{{ restaurant.is_active ? 'Aktywna' : 'Nieaktywna' }}</dd></div>
                </dl>
            </div>

            <!-- Plan subskrypcji -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-semibold text-gray-900">Plan subskrypcji</h3>

                <!-- Aktywny plan -->
                <div v-if="restaurant.subscription && ['active', 'trialing', 'pending_cancellation'].includes(restaurant.subscription.status)" class="mt-4 rounded-md border border-green-200 bg-green-50 p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-green-800">{{ restaurant.subscription.plan?.name }}</p>
                            <p class="text-xs text-green-600">{{ formatPLN(restaurant.subscription.plan?.price_monthly) }}/mies.</p>
                        </div>
                        <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-semibold text-green-800">
                            {{ restaurant.subscription.status === 'active' ? 'Aktywny' : restaurant.subscription.status === 'pending_cancellation' ? 'Do anulowania' : 'Trial' }}
                        </span>
                    </div>
                    <div class="mt-2 text-xs text-green-700">
                        <span v-if="restaurant.subscription.starts_at">Od: {{ new Date(restaurant.subscription.starts_at).toLocaleDateString('pl-PL') }}</span>
                        <span v-if="restaurant.subscription.ends_at" class="ml-3">Do: {{ new Date(restaurant.subscription.ends_at).toLocaleDateString('pl-PL') }}</span>
                    </div>
                </div>
                <div v-else class="mt-4 rounded-md border border-red-200 bg-red-50 p-4">
                    <p class="text-sm font-semibold text-red-800">Brak aktywnego planu</p>
                </div>

                <!-- Zmień / przypisz plan -->
                <form @submit.prevent="assignPlan" class="mt-4 space-y-3">
                    <label class="block text-sm font-medium text-gray-700">Zmień plan</label>
                    <div class="flex gap-2">
                        <select v-model="planForm.plan_id" class="block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="" disabled>Wybierz plan...</option>
                            <option v-for="plan in plans" :key="plan.id" :value="plan.id">
                                {{ plan.name }} ({{ formatPLN(plan.price_monthly) }}/mies.)
                            </option>
                        </select>
                        <button type="submit" :disabled="planForm.processing || !planForm.plan_id" class="shrink-0 rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">
                            Przypisz
                        </button>
                    </div>
                </form>

                <div v-if="restaurant.subscription" class="mt-4 flex gap-2 border-t pt-4">
                    <button v-if="restaurant.subscription.status === 'active'" @click="cancelPlan" class="rounded-md bg-orange-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-orange-500">
                        Anuluj (koniec okresu)
                    </button>
                    <button @click="removePlan" class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-500">
                        Usuń natychmiast
                    </button>
                </div>
            </div>

            <!-- Rezerwacje -->
            <div class="lg:col-span-2 rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-semibold text-gray-900">Ostatnie rezerwacje</h3>
                <table v-if="recentReservations.length" class="mt-4 min-w-full text-sm">
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="r in recentReservations" :key="r.id">
                            <td class="py-2">{{ r.guest_name }}</td>
                            <td class="py-2 text-gray-500">{{ new Date(r.starts_at).toLocaleDateString('pl-PL') }}</td>
                            <td class="py-2 text-gray-500">{{ r.party_size }} os.</td>
                            <td class="py-2 text-gray-500">{{ statusLabels[r.status] }}</td>
                        </tr>
                    </tbody>
                </table>
                <p v-else class="mt-4 text-sm text-gray-500">Brak rezerwacji.</p>
            </div>
        </div>
    </AdminLayout>
</template>
