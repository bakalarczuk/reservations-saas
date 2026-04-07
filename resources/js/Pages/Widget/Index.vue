<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';

const props = defineProps({
    restaurant: Object,
    bookingUrl: String,
});

const copied = ref('');

const embedCode = `<!-- RestaurantBook Widget -->
<div id="restaurantbook-widget"></div>
<script src="${window.location.origin}/widget.js"
        data-restaurant="${props.restaurant.slug}">
<\/script>`;

const googleUrl = props.bookingUrl + '?utm_source=google';
const facebookUrl = props.bookingUrl + '?utm_source=facebook';
const instagramUrl = props.bookingUrl + '?utm_source=instagram';

const copyToClipboard = (text, label) => {
    navigator.clipboard.writeText(text);
    copied.value = label;
    setTimeout(() => copied.value = '', 2000);
};
</script>

<template>
    <AppLayout>
        <Head title="Widget rezerwacji" />

        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Widget i linki rezerwacji</h2>
        </template>

        <div class="mx-auto max-w-2xl space-y-6">
            <!-- Direct link -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Bezpośredni link</h3>
                <p class="mt-1 text-sm text-gray-600">Udostępnij ten link swoim gościom:</p>
                <div class="mt-3 flex items-center gap-2">
                    <input type="text" :value="bookingUrl" readonly class="block w-full rounded-md border-gray-300 bg-gray-50 text-sm font-mono" />
                    <button @click="copyToClipboard(bookingUrl, 'direct')" class="shrink-0 rounded-md bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-500">
                        {{ copied === 'direct' ? 'Skopiowano!' : 'Kopiuj' }}
                    </button>
                </div>
            </div>

            <!-- Social links -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Linki do kanałów</h3>
                <p class="mt-1 text-sm text-gray-600">Użyj tych linków w poszczególnych kanałach – rezerwacje będą automatycznie oznaczone źródłem.</p>

                <div class="mt-4 space-y-3">
                    <div class="flex items-center gap-3">
                        <span class="w-24 text-sm font-medium text-gray-700">Google</span>
                        <input type="text" :value="googleUrl" readonly class="block w-full rounded-md border-gray-300 bg-gray-50 text-xs font-mono" />
                        <button @click="copyToClipboard(googleUrl, 'google')" class="shrink-0 rounded-md bg-gray-800 px-3 py-1.5 text-xs text-white hover:bg-gray-700">
                            {{ copied === 'google' ? 'OK!' : 'Kopiuj' }}
                        </button>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-24 text-sm font-medium text-gray-700">Facebook</span>
                        <input type="text" :value="facebookUrl" readonly class="block w-full rounded-md border-gray-300 bg-gray-50 text-xs font-mono" />
                        <button @click="copyToClipboard(facebookUrl, 'facebook')" class="shrink-0 rounded-md bg-blue-600 px-3 py-1.5 text-xs text-white hover:bg-blue-500">
                            {{ copied === 'facebook' ? 'OK!' : 'Kopiuj' }}
                        </button>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-24 text-sm font-medium text-gray-700">Instagram</span>
                        <input type="text" :value="instagramUrl" readonly class="block w-full rounded-md border-gray-300 bg-gray-50 text-xs font-mono" />
                        <button @click="copyToClipboard(instagramUrl, 'instagram')" class="shrink-0 rounded-md bg-pink-600 px-3 py-1.5 text-xs text-white hover:bg-pink-500">
                            {{ copied === 'instagram' ? 'OK!' : 'Kopiuj' }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Embed code -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="text-lg font-medium text-gray-900">Kod do osadzenia na stronie</h3>
                <p class="mt-1 text-sm text-gray-600">Wklej poniższy kod na swoją stronę internetową:</p>
                <pre class="mt-3 overflow-x-auto rounded-md bg-gray-900 p-4 text-sm text-green-400">{{ embedCode }}</pre>
                <button @click="copyToClipboard(embedCode, 'embed')" class="mt-3 rounded-md bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-500">
                    {{ copied === 'embed' ? 'Skopiowano!' : 'Kopiuj kod' }}
                </button>
            </div>
        </div>
    </AppLayout>
</template>
