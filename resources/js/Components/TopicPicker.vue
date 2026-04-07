<script setup>
const props = defineProps({
    allPermissions: Object,
    modelValue: Array,
});

const emit = defineEmits(['update:modelValue']);

const topicLabels = {
    reservations: 'Rezerwacje',
    tables: 'Stoliki',
    opening_hours: 'Godziny otwarcia',
    blocked_periods: 'Blokady',
    settings: 'Ustawienia',
    subscription: 'Subskrypcja',
    widget: 'Widget',
    staff: 'Personel',
};

const isTopicSelected = (group) => {
    const perms = props.allPermissions[group] || [];
    return perms.some(p => props.modelValue.includes(p));
};

const toggleTopic = (group) => {
    const perms = props.allPermissions[group] || [];
    const current = [...props.modelValue];

    if (isTopicSelected(group)) {
        emit('update:modelValue', current.filter(p => !perms.includes(p)));
    } else {
        emit('update:modelValue', [...new Set([...current, ...perms])]);
    }
};
</script>

<template>
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
        <label
            v-for="(perms, group) in allPermissions"
            :key="group"
            class="flex cursor-pointer items-center gap-3 rounded-lg border p-4 transition"
            :class="isTopicSelected(group) ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200 hover:border-gray-300'"
        >
            <input
                type="checkbox"
                :checked="isTopicSelected(group)"
                @change="toggleTopic(group)"
                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
            />
            <div>
                <p class="text-sm font-medium text-gray-900">{{ topicLabels[group] || group }}</p>
                <p class="text-xs text-gray-500">{{ perms.length }} uprawnień</p>
            </div>
        </label>
    </div>
</template>
