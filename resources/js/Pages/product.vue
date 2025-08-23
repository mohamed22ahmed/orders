<script>
import { Head } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import Toast from '@/Components/Toast.vue';
import { useNotificationStore } from '@/Stores/notificationStore';
import { useCartStore } from '@/Stores/cart';

export default {
    components: {
        Head,
        Toast
    },
    props: {
        product: Object
    },
    setup() {
        const notificationStore = useNotificationStore();
        const cartStore = useCartStore();
        const page = usePage();
        return {
            notificationStore,
            cartStore,
            page
        };
    },
    data() {
        return {
            selectedProduct: null,
            quantity: 1,
            showQuantityModal: false,
            showFullDescription: false
        };
    },
    mounted() {
        this.cartStore.fetchCart();
        this.selectedProduct = this.product.data;
    },
    methods: {
        formatPrice(price) {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD'
            }).format(price);
        },
        openQuantityModal() {
            if (this.selectedProduct.quantity <= 0) return;
            this.quantity = 1;
            this.showQuantityModal = true;
        },
        closeQuantityModal() {
            this.showQuantityModal = false;
            this.quantity = 1;
        },
        async addToCart() {
            if (this.selectedProduct.quantity <= 0) return;

            try {
                await this.cartStore.addToCart(this.selectedProduct.id, this.quantity);
                this.closeQuantityModal();
                this.notificationStore.show('Product added to cart successfully', 'success');
            } catch (error) {
                this.notificationStore.show('Error adding product to cart', 'error');
            }
        },
        isInCart() {
            return this.cartStore?.getItemById?.(this.selectedProduct.id) || false;
        },
        toggleDescription() {
            this.showFullDescription = !this.showFullDescription;
        }
    }
}
</script>

<template>
    <Head :title="selectedProduct?.name" />
    <div class="bg-gray-50 min-h-screen flex flex-col">
        <div class="flex-1 w-[90%] mx-auto py-8">
            <div v-if="!selectedProduct" class="flex items-center justify-center h-64">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-red-600"></div>
            </div>

            <div v-else>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-8">
                        <div class="relative">
                            <img :src="selectedProduct.image" :alt="selectedProduct.name" class="w-full h-96 object-cover rounded-lg">
                        </div>

                        <div class="space-y-6">
                            <h1 class="text-3xl font-bold text-gray-900">{{ selectedProduct.name }}</h1>
                            <div class="space-y-2">
                                <div class="text-3xl font-bold text-cyan-700">
                                    {{ formatPrice(selectedProduct.price) }}
                                </div>

                                <div class="text-gray-600 mt-4">
                                    <span class="font-semibold">Available quantity:</span>
                                    <span :class="selectedProduct.stock > 0 ? 'text-green-600' : 'text-red-600'">
                                        {{ selectedProduct.stock > 0 ? selectedProduct.stock : 'Out of stock' }}
                                    </span>
                                </div>
                            </div>

                            <div v-if="selectedProduct.description" class="space-y-2">
                                <h3 class="text-lg font-semibold text-gray-900">Description:</h3>
                                <div class="text-gray-600 leading-relaxed">
                                    <div v-html="selectedProduct.description"></div>
                                </div>
                            </div>

                            <div class="border-t pt-6 space-y-4">
                                <div v-if="selectedProduct.quantity > 0" class="flex items-center space-x-4 rtl:space-x-reverse">
                                    <button
                                        @click="openQuantityModal"
                                        class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-lg transition-colors duration-200 flex items-center space-x-2 space-x-reverse"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"/>
                                        </svg>
                                        <span>Add to cart</span>
                                    </button>

                                    <div v-if="isInCart()" class="text-green-600 font-semibold">
                                        ✓ Product added to cart successfully
                                    </div>
                                </div>

                                <div v-else class="text-red-600 font-semibold">
                                    Out of stock
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <Toast />
        <div v-if="showQuantityModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-96 max-w-sm mx-4">
                <h3 class="text-lg font-bold mb-4">Select quantity</h3>

                <div class="space-y-4">
                    <div class="flex items-center justify-center space-x-4 rtl:space-x-reverse">
                        <button
                            @click="quantity > 1 ? quantity-- : null"
                            class="w-10 h-10 bg-gray-200 hover:bg-gray-300 rounded-full flex items-center justify-center transition-colors"
                            :disabled="quantity <= 1"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                            </svg>
                        </button>

                        <span class="text-2xl font-bold w-16 text-center">{{ quantity }}</span>

                        <button
                            @click="quantity < selectedProduct.quantity ? quantity++ : null"
                            class="w-10 h-10 bg-gray-200 hover:bg-gray-300 rounded-full flex items-center justify-center transition-colors"
                            :disabled="quantity >= selectedProduct.quantity"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    </div>

                    <div class="text-center text-gray-600">
                        Total price: {{ formatPrice(selectedProduct.price * quantity) }}
                    </div>
                </div>

                <div class="flex space-x-3 rtl:space-x-reverse mt-6">
                    <button
                        @click="closeQuantityModal"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition-colors"
                    >
                        Cancel
                    </button>
                    <button
                        @click="addToCart"
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition-colors"
                    >
                        Add to cart
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
