<script setup>
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    subscription: Object,
    limits: Object,
});

const cancelConfirm = () => {
    if (confirm('Czy na pewno chcesz zrezygnować z subskrypcji? Usługa będzie dostępna do końca bieżącego okresu rozliczeniowego.')) {
        router.post(route('subscription.cancel'));
    }
};
</script>

<template>
    <AppLayout>
        <Head title="Subskrypcja" />

        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Subskrypcja</h2>
        </template>

        <div class="mx-auto max-w-2xl space-y-6">
            <!-- Plan i status -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Twój plan</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Plan</dt>
                        <dd class="font-semibold text-gray-900">{{ subscription?.plan_name ?? 'Brak' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Cena</dt>
                        <dd class="text-gray-900">{{ subscription?.plan_price ?? '–' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Cykl</dt>
                        <dd class="text-gray-900">{{ subscription?.billing_cycle === 'yearly' ? 'Roczny' : 'Miesięczny' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Status</dt>
                        <dd>
                            <span v-if="subscription?.status === 'active'" class="rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">Aktywna</span>
                            <span v-else-if="subscription?.status === 'pending_cancellation'" class="rounded-full bg-orange-100 px-2 py-1 text-xs font-semibold text-orange-800">Rezygnacja na {{ subscription.ends_at }}</span>
                            <span v-else-if="subscription?.status === 'past_due'" class="rounded-full bg-red-100 px-2 py-1 text-xs font-semibold text-red-800">Zaległa płatność</span>
                            <span v-else class="rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-800">{{ subscription?.status ?? 'Brak' }}</span>
                        </dd>
                    </div>
                    <div v-if="subscription?.starts_at" class="flex justify-between">
                        <dt class="text-gray-500">Aktywna od</dt>
                        <dd class="text-gray-900">{{ subscription.starts_at }}</dd>
                    </div>
                    <div v-if="subscription?.ends_at" class="flex justify-between">
                        <dt class="text-gray-500">Następne odnowienie</dt>
                        <dd class="text-gray-900">{{ subscription.ends_at }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Wykorzystanie limitów -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Wykorzystanie</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Stoliki</dt>
                        <dd class="text-gray-900">{{ limits.tables_used }} / {{ limits.tables_limit ?? '∞' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Rezerwacje (ten miesiąc)</dt>
                        <dd class="text-gray-900">{{ limits.reservations_used }} / {{ limits.reservations_limit ?? '∞' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">White Label</dt>
                        <dd class="text-gray-900">{{ limits.white_label ? 'Dostępny' : 'Niedostępny' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Akcje -->
            <div class="rounded-lg bg-white p-6 shadow">
                <div v-if="subscription?.status === 'active'">
                    <button
                        @click="cancelConfirm"
                        class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500"
                    >
                        Zrezygnuj z subskrypcji
                    </button>
                    <p class="mt-2 text-xs text-gray-500">Usługa będzie aktywna do końca bieżącego okresu rozliczeniowego.</p>
                </div>

                <div v-else-if="subscription?.status === 'pending_cancellation'">
                    <div class="rounded-md border border-orange-200 bg-orange-50 p-4">
                        <p class="text-sm text-orange-800">
                            Subskrypcja zostanie zamknięta <strong>{{ subscription.ends_at }}</strong>. Po tej dacie widget i rezerwacje zostaną wyłączone.
                        </p>
                    </div>
                    <button
                        @click="router.post(route('subscription.reactivate'))"
                        class="mt-4 rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-500"
                    >
                        Cofnij rezygnację
                    </button>
                </div>

                <div v-else-if="subscription?.status === 'past_due'">
                    <div class="rounded-md border border-red-200 bg-red-50 p-4">
                        <p class="text-sm text-red-800">Masz zaległą płatność. Ureguluj ją, aby kontynuować korzystanie z usługi.</p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
