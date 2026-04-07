<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { onPhoneInput } from '@/Composables/usePhoneFormat';

const props = defineProps({
    users: Array,
    plans: Array,
});

const form = useForm({
    user_id: '',
    name: '',
    slug: '',
    address: '',
    city: '',
    phone: '',
    email: '',
    plan_id: props.plans[0]?.id || '',
});

const generateSlug = () => {
    form.slug = form.name
        .toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim();
};

const submit = () => form.post(route('admin.restaurants.store'));
</script>

<template>
    <AdminLayout>
        <Head title="Admin – Nowa restauracja" />
        <template #header><h1 class="text-2xl font-bold text-gray-900">Nowa restauracja</h1></template>

        <div class="mx-auto max-w-lg">
            <form @submit.prevent="submit" class="space-y-4 rounded-lg bg-white p-6 shadow">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Właściciel (użytkownik)</label>
                    <select v-model="form.user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option value="" disabled>Wybierz użytkownika...</option>
                        <option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }} ({{ u.email }})</option>
                    </select>
                    <p v-if="form.errors.user_id" class="mt-1 text-sm text-red-600">{{ form.errors.user_id }}</p>
                    <p v-if="!users.length" class="mt-1 text-sm text-orange-600">Brak użytkowników bez restauracji. Najpierw utwórz użytkownika.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nazwa restauracji</label>
                    <input type="text" v-model="form.name" @input="generateSlug" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                    <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Slug (URL)</label>
                    <input type="text" v-model="form.slug" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm font-mono" />
                    <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600">{{ form.errors.slug }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Adres</label>
                        <input type="text" v-model="form.address" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                        <p v-if="form.errors.address" class="mt-1 text-sm text-red-600">{{ form.errors.address }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Miasto</label>
                        <input type="text" v-model="form.city" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                        <p v-if="form.errors.city" class="mt-1 text-sm text-red-600">{{ form.errors.city }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Telefon</label>
                        <input type="tel" :value="form.phone" @input="onPhoneInput($event, form, 'phone')" placeholder="+48 123 456 789" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                        <p v-if="form.errors.phone" class="mt-1 text-sm text-red-600">{{ form.errors.phone }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" v-model="form.email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                        <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Plan subskrypcji</label>
                    <select v-model="form.plan_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option v-for="p in plans" :key="p.id" :value="p.id">{{ p.name }}</option>
                    </select>
                </div>

                <button type="submit" :disabled="form.processing" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50">
                    Utwórz restaurację
                </button>
            </form>
        </div>
    </AdminLayout>
</template>
