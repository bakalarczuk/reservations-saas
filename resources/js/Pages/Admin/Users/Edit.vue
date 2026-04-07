<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { computed } from 'vue';

const props = defineProps({
    editUser: Object,
    allRoles: Array,
});

const form = useForm({
    roles: [...props.editUser.roles],
    denied_permissions: [...props.editUser.denied_permissions],
});

const toggleRole = (roleName) => {
    const idx = form.roles.indexOf(roleName);
    if (idx >= 0) {
        form.roles.splice(idx, 1);
    } else {
        form.roles.push(roleName);
    }
};

const groupedRolePermissions = computed(() => {
    const perms = new Set();
    form.roles.forEach(roleName => {
        const role = props.allRoles.find(r => r.name === roleName);
        role?.permissions.forEach(p => perms.add(p));
    });
    const groups = {};
    [...perms].forEach(p => {
        const group = p.split('.')[0];
        if (!groups[group]) groups[group] = [];
        groups[group].push(p);
    });
    return groups;
});

const togglePermission = (perm) => {
    const idx = form.denied_permissions.indexOf(perm);
    if (idx >= 0) {
        form.denied_permissions.splice(idx, 1);
    } else {
        form.denied_permissions.push(perm);
    }
};

const isEnabled = (perm) => !form.denied_permissions.includes(perm);

const groupLabel = (group) => {
    const labels = { reservations: 'Rezerwacje', tables: 'Stoliki', opening_hours: 'Godziny', blocked_periods: 'Blokady', settings: 'Ustawienia', subscription: 'Subskrypcja', widget: 'Widget', staff: 'Personel' };
    return labels[group] || group;
};

const permLabel = (perm) => {
    const action = perm.split('.').pop();
    const labels = { view: 'Podgląd', create: 'Tworzenie', update: 'Edycja', delete: 'Usuwanie', manage: 'Zarządzanie', change_status: 'Zmiana statusu' };
    return labels[action] || action;
};

const submit = () => form.put(route('admin.users.update', props.editUser.id));
</script>

<template>
    <AdminLayout>
        <Head :title="`Admin – Edycja: ${editUser.name}`" />
        <template #header>
            <h1 class="text-2xl font-bold text-gray-900">Edycja uprawnień: {{ editUser.name }}</h1>
        </template>

        <div class="mx-auto max-w-2xl">
            <div class="mb-4 rounded-md bg-gray-50 p-4 text-sm text-gray-600">
                <strong>{{ editUser.name }}</strong> ({{ editUser.email }})
            </div>

            <form @submit.prevent="submit" class="space-y-6 rounded-lg bg-white p-6 shadow">
                <!-- Role -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                    <div class="flex flex-wrap gap-3">
                        <label v-for="role in allRoles" :key="role.name" class="flex items-center gap-1.5">
                            <input
                                type="checkbox"
                                :checked="form.roles.includes(role.name)"
                                @change="toggleRole(role.name)"
                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                            />
                            <span class="text-sm text-gray-700">{{ role.name }} <span class="text-xs text-gray-400">({{ role.permissions.length }})</span></span>
                        </label>
                    </div>
                </div>

                <!-- Uprawnienia z ról z możliwością ograniczania -->
                <div v-if="Object.keys(groupedRolePermissions).length">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Uprawnienia</label>
                    <div class="space-y-4">
                        <div v-for="(perms, group) in groupedRolePermissions" :key="group" class="rounded-md border p-4">
                            <h4 class="text-sm font-semibold text-gray-900 mb-2">{{ groupLabel(group) }}</h4>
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
                    Zapisz uprawnienia
                </button>
            </form>
        </div>
    </AdminLayout>
</template>
