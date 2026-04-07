<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { computed } from 'vue';

const props = defineProps({ staffUser: Object, roles: Array });

const form = useForm({
    role: props.staffUser.role,
    denied_permissions: [...props.staffUser.denied_permissions],
});

const selectedRole = computed(() => props.roles.find(r => r.name === form.role));

const togglePermission = (perm) => {
    const idx = form.denied_permissions.indexOf(perm);
    if (idx >= 0) {
        form.denied_permissions.splice(idx, 1);
    } else {
        form.denied_permissions.push(perm);
    }
};

const isEnabled = (perm) => !form.denied_permissions.includes(perm);

const permLabel = (perm) => {
    const action = perm.split('.').pop();
    const labels = { view: 'Podgląd', create: 'Tworzenie', update: 'Edycja', delete: 'Usuwanie', manage: 'Zarządzanie', change_status: 'Zmiana statusu' };
    return labels[action] || action;
};

const groupLabel = (perm) => {
    const group = perm.split('.')[0];
    const labels = { reservations: 'Rezerwacje', tables: 'Stoliki', opening_hours: 'Godziny', blocked_periods: 'Blokady', settings: 'Ustawienia', subscription: 'Subskrypcja', widget: 'Widget', staff: 'Personel' };
    return labels[group] || group;
};

const groupedPermissions = computed(() => {
    const perms = selectedRole.value?.permissions || [];
    const groups = {};
    perms.forEach(p => {
        const group = p.split('.')[0];
        if (!groups[group]) groups[group] = [];
        groups[group].push(p);
    });
    return groups;
});

const submit = () => form.put(route('staff.update', props.staffUser.id));
</script>

<template>
    <AppLayout>
        <Head :title="`Uprawnienia – ${staffUser.name}`" />
        <template #header><h2 class="text-xl font-semibold leading-tight text-gray-800">Uprawnienia: {{ staffUser.name }}</h2></template>

        <div class="mx-auto max-w-2xl">
            <div class="mb-4 rounded-md bg-gray-50 p-4 text-sm text-gray-600">
                <strong>{{ staffUser.name }}</strong> ({{ staffUser.email }})
            </div>

            <form @submit.prevent="submit" class="space-y-6 rounded-lg bg-white p-6 shadow">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Rola</label>
                    <select v-model="form.role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option v-for="role in roles" :key="role.id" :value="role.name">{{ role.name }}</option>
                    </select>
                </div>

                <div v-if="Object.keys(groupedPermissions).length">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Uprawnienia</label>
                    <div class="space-y-4">
                        <div v-for="(perms, group) in groupedPermissions" :key="group" class="rounded-md border p-4">
                            <h4 class="text-sm font-semibold text-gray-900 mb-2">{{ groupLabel(perms[0]) }}</h4>
                            <div class="flex flex-wrap gap-3">
                                <label v-for="perm in perms" :key="perm" class="flex items-center gap-1.5 cursor-pointer">
                                    <input
                                        type="checkbox"
                                        :checked="isEnabled(perm)"
                                        @change="togglePermission(perm)"
                                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                    />
                                    <span class="text-sm" :class="isEnabled(perm) ? 'text-gray-700' : 'text-gray-400 line-through'">{{ permLabel(perm) }}</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" :disabled="form.processing" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">
                    Zapisz
                </button>
            </form>
        </div>
    </AppLayout>
</template>
