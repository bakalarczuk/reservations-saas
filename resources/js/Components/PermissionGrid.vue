<script setup>
const props = defineProps({
    allPermissions: Object,
    modelValue: Array,
});

const emit = defineEmits(['update:modelValue']);

const groupLabels = {
    reservations: 'Rezerwacje',
    tables: 'Stoliki',
    opening_hours: 'Godziny otwarcia',
    blocked_periods: 'Blokady',
    settings: 'Ustawienia',
    subscription: 'Subskrypcja',
    widget: 'Widget',
    staff: 'Personel',
};

const permLabel = (perm) => {
    const action = perm.split('.').pop();
    const labels = { view: 'Podgląd', create: 'Tworzenie', update: 'Edycja', delete: 'Usuwanie', manage: 'Zarządzanie', change_status: 'Zmiana statusu' };
    return labels[action] || action;
};

const toggle = (perm) => {
    const current = [...props.modelValue];
    const idx = current.indexOf(perm);
    if (idx >= 0) {
        current.splice(idx, 1);
    } else {
        current.push(perm);
    }
    emit('update:modelValue', current);
};

const toggleGroup = (perms) => {
    const current = [...props.modelValue];
    const allSelected = perms.every(p => current.includes(p));
    if (allSelected) {
        emit('update:modelValue', current.filter(p => !perms.includes(p)));
    } else {
        const merged = [...new Set([...current, ...perms])];
        emit('update:modelValue', merged);
    }
};
</script>

<template>
    <div class="space-y-4">
        <div v-for="(perms, group) in allPermissions" :key="group" class="rounded-md border p-4">
            <div class="flex items-center justify-between">
                <h4 class="text-sm font-semibold text-gray-900">{{ groupLabels[group] || group }}</h4>
                <button type="button" @click="toggleGroup(perms)" class="text-xs text-indigo-600 hover:underline">
                    {{ perms.every(p => modelValue.includes(p)) ? 'Odznacz' : 'Zaznacz' }} wszystkie
                </button>
            </div>
            <div class="mt-2 flex flex-wrap gap-3">
                <label v-for="perm in perms" :key="perm" class="flex items-center gap-1.5">
                    <input
                        type="checkbox"
                        :checked="modelValue.includes(perm)"
                        @change="toggle(perm)"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                    />
                    <span class="text-sm text-gray-700">{{ permLabel(perm) }}</span>
                </label>
            </div>
        </div>
    </div>
</template>
