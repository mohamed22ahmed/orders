<script>
import { Head } from '@inertiajs/vue3';
import Toast from '@/Components/Toast.vue';
import { useNotificationStore } from '@/Stores/notificationStore';

export default {
    components: {
        Head,
        Toast
    },
    props: {
        links: Array
    },
    setup() {
        const notificationStore = useNotificationStore();
        return { notificationStore };
    },
};
</script>

<template>
    <Head />
    <div class="bg-gray-50 min-h-screen flex flex-col">
        <div class="flex-1 w-[80%] mx-auto">
            <slot />
        </div>
        <Toast v-if="notificationStore.show" :message="notificationStore.message" :type="notificationStore.type" :duration="notificationStore.duration" @close="notificationStore.close()" />
    </div>
</template>
