<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({ user: Object });

const toggleBlock = () => router.patch(route('admin.users.toggle-block', props.user.id));
</script>

<template>
    <AdminLayout>
        <Head :title="`Admin – ${user.name}`" />
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">{{ user.name }}</h1>
                <Link :href="route('admin.users.index')" class="text-sm text-indigo-600 hover:underline">Powrót</Link>
            </div>
        </template>

        <div class="mx-auto max-w-lg rounded-lg bg-white p-6 shadow">
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Email</dt><dd>{{ user.email }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Role</dt><dd>{{ user.roles?.map(r => r.name).join(', ') || 'Brak' }}</dd></div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Restauracja</dt>
                    <dd>
                        <template v-if="user.restaurant">{{ user.restaurant.name }} <span class="text-xs text-gray-400">(właściciel)</span></template>
                        <template v-else-if="user.works_at_restaurant">{{ user.works_at_restaurant.name }} <span class="text-xs text-gray-400">(staff)</span></template>
                        <template v-else>Brak</template>
                    </dd>
                </div>
                <div class="flex justify-between"><dt class="text-gray-500">Plan</dt><dd>{{ (user.restaurant || user.works_at_restaurant)?.subscription?.plan?.name || '–' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Status</dt><dd>{{ user.is_blocked ? 'Zablokowany' : 'Aktywny' }}</dd></div>
            </dl>
            <div class="mt-6 flex gap-2 border-t pt-4">
                <Link :href="route('admin.users.edit', user.id)" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                    Edytuj uprawnienia
                </Link>
                <button @click="toggleBlock" class="rounded-md px-4 py-2 text-sm font-semibold text-white" :class="user.is_blocked ? 'bg-green-600 hover:bg-green-500' : 'bg-red-600 hover:bg-red-500'">
                    {{ user.is_blocked ? 'Odblokuj' : 'Zablokuj' }}
                </button>
            </div>
        </div>
    </AdminLayout>
</template>
