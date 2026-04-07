<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link, router } from '@inertiajs/vue3';
import { usePermissions } from '@/Composables/usePermissions';

const showingNavigationDropdown = ref(false);
const { can, hasRole } = usePermissions();

const notification = ref(null);
let pollInterval = null;

const checkNewReservations = async () => {
    try {
        const res = await fetch(route('poll.reservations'));
        const data = await res.json();
        if (data.count > 0 && data.latest) {
            notification.value = `Nowa rezerwacja: ${data.latest.guest_name} (${data.latest.party_size} os., ${data.latest.starts_at})`;
            setTimeout(() => notification.value = null, 8000);
            router.reload({ preserveState: true, preserveScroll: true });
        }
    } catch (e) {
        // ignore
    }
};

onMounted(() => {
    pollInterval = setInterval(checkNewReservations, 30000);
});

onUnmounted(() => {
    clearInterval(pollInterval);
});
</script>

<template>
    <div>
        <div class="min-h-screen bg-gray-100">
            <nav class="border-b border-gray-100 bg-white">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 justify-between">
                        <div class="flex">
                            <div class="flex shrink-0 items-center">
                                <Link :href="route('dashboard')">
                                    <ApplicationLogo class="block h-9 w-auto fill-current text-gray-800" />
                                </Link>
                            </div>

                            <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                                <NavLink :href="route('dashboard')" :active="route().current('dashboard')">
                                    Dashboard
                                </NavLink>
                                <NavLink v-if="can('reservations.view')" :href="route('reservations.index')" :active="route().current('reservations.*')">
                                    Rezerwacje
                                </NavLink>
                                <NavLink v-if="can('guests.view')" :href="route('guests.index')" :active="route().current('guests.*')">
                                    Goście
                                </NavLink>
                                <NavLink v-if="can('tables.view')" :href="route('tables.index')" :active="route().current('tables.*')">
                                    Stoliki
                                </NavLink>
                                <NavLink v-if="can('opening_hours.view')" :href="route('opening-hours.index')" :active="route().current('opening-hours.*')">
                                    Godziny
                                </NavLink>
                                <NavLink v-if="can('blocked_periods.view')" :href="route('blocked-periods.index')" :active="route().current('blocked-periods.*')">
                                    Blokady
                                </NavLink>
                                <NavLink v-if="can('staff.manage')" :href="route('staff.index')" :active="route().current('staff.*')">
                                    Personel
                                </NavLink>
                                <NavLink v-if="can('subscription.view')" :href="route('subscription')" :active="route().current('subscription*')">
                                    Subskrypcja
                                </NavLink>
                                <NavLink v-if="can('settings.view')" :href="route('settings')" :active="route().current('settings')">
                                    Ustawienia
                                </NavLink>
                                <NavLink v-if="can('widget.view')" :href="route('widget')" :active="route().current('widget')">
                                    Widget
                                </NavLink>
                                <NavLink v-if="hasRole('super_admin')" :href="route('admin.dashboard')" :active="route().current('admin.*')" class="!text-red-600">
                                    Admin
                                </NavLink>
                            </div>
                        </div>

                        <div class="hidden sm:ms-6 sm:flex sm:items-center">
                            <div class="relative ms-3">
                                <Dropdown align="right" width="48">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button type="button" class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none">
                                                {{ $page.props.auth.user.name }}
                                                <svg class="-me-0.5 ms-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>
                                    <template #content>
                                        <DropdownLink :href="route('profile.edit')">Profil</DropdownLink>
                                        <DropdownLink :href="route('logout')" method="post" as="button">Wyloguj</DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>
                        </div>

                        <div class="-me-2 flex items-center sm:hidden">
                            <button @click="showingNavigationDropdown = !showingNavigationDropdown" class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-500 focus:bg-gray-100 focus:text-gray-500 focus:outline-none">
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    <path :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }" class="sm:hidden">
                    <div class="space-y-1 pb-3 pt-2">
                        <ResponsiveNavLink :href="route('dashboard')" :active="route().current('dashboard')">Dashboard</ResponsiveNavLink>
                        <ResponsiveNavLink v-if="can('reservations.view')" :href="route('reservations.index')" :active="route().current('reservations.*')">Rezerwacje</ResponsiveNavLink>
                        <ResponsiveNavLink v-if="can('guests.view')" :href="route('guests.index')" :active="route().current('guests.*')">Goście</ResponsiveNavLink>
                        <ResponsiveNavLink v-if="can('tables.view')" :href="route('tables.index')" :active="route().current('tables.*')">Stoliki</ResponsiveNavLink>
                        <ResponsiveNavLink v-if="can('opening_hours.view')" :href="route('opening-hours.index')" :active="route().current('opening-hours.*')">Godziny</ResponsiveNavLink>
                        <ResponsiveNavLink v-if="can('blocked_periods.view')" :href="route('blocked-periods.index')" :active="route().current('blocked-periods.*')">Blokady</ResponsiveNavLink>
                        <ResponsiveNavLink v-if="can('staff.manage')" :href="route('staff.index')" :active="route().current('staff.*')">Personel</ResponsiveNavLink>
                        <ResponsiveNavLink v-if="can('subscription.view')" :href="route('subscription')" :active="route().current('subscription*')">Subskrypcja</ResponsiveNavLink>
                        <ResponsiveNavLink v-if="can('settings.view')" :href="route('settings')" :active="route().current('settings')">Ustawienia</ResponsiveNavLink>
                        <ResponsiveNavLink v-if="can('widget.view')" :href="route('widget')" :active="route().current('widget')">Widget</ResponsiveNavLink>
                    </div>
                    <div class="border-t border-gray-200 pb-1 pt-4">
                        <div class="px-4">
                            <div class="text-base font-medium text-gray-800">{{ $page.props.auth.user.name }}</div>
                            <div class="text-sm font-medium text-gray-500">{{ $page.props.auth.user.email }}</div>
                        </div>
                        <div class="mt-3 space-y-1">
                            <ResponsiveNavLink :href="route('profile.edit')">Profil</ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('logout')" method="post" as="button">Wyloguj</ResponsiveNavLink>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Impersonation banner -->
            <div v-if="$page.props.impersonating" class="bg-yellow-500 px-4 py-2 text-center text-sm font-medium text-white">
                Zarządzasz restauracją: <strong>{{ $page.props.impersonating.name }}</strong>
                <Link :href="route('admin.impersonate.stop')" method="post" as="button" class="ml-4 rounded bg-yellow-700 px-3 py-1 text-xs font-semibold hover:bg-yellow-800">
                    Zakończ
                </Link>
            </div>

            <header class="bg-white shadow" v-if="$slots.header">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <main>
                <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
                    <slot />
                </div>
            </main>

            <!-- Toast notification -->
            <Transition
                enter-active-class="transition ease-out duration-300"
                enter-from-class="translate-y-2 opacity-0"
                enter-to-class="translate-y-0 opacity-100"
                leave-active-class="transition ease-in duration-200"
                leave-from-class="translate-y-0 opacity-100"
                leave-to-class="translate-y-2 opacity-0"
            >
                <div v-if="notification" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 rounded-lg bg-indigo-600 px-5 py-3 text-white shadow-lg">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="text-sm font-medium">{{ notification }}</span>
                    <button @click="notification = null" class="ml-2 text-white/70 hover:text-white">&times;</button>
                </div>
            </Transition>
        </div>
    </div>
</template>
