<script>
import { Head } from '@inertiajs/vue3';
import { useCartStore } from '@/Stores/cart';
import Welcome from "./Welcome.vue"
import Toast from '@/Components/Toast.vue';
import { Link } from '@inertiajs/vue3';

export default {
    components: {
        Head,
        Welcome,
        Toast,
        Link
    },
    props: {
        products: Array,
        pagination: Object,
        filters: Object,
    },
    data() {
        return {
            sort: 'latest',
            filter: 'all',
            showQuantityModal: false,
            selectedProduct: null,
            selectedQuantity: 1,
            cartStore: useCartStore(),
            toast: {
                show: false,
                message: '',
                type: 'success',
            },
        };
    },

    async mounted() {
        await this.cartStore.fetchCart();
        // Initialize filters from backend
        if (this.filters) {
            this.sort = this.filters.current_sort || 'latest';
            this.filter = this.filters.current_filter || 'all';
        }
    },

    computed: {
        filteredProducts() {
            // Since filtering is now done server-side, just return the products
            return this.products || [];
        }
    },


    methods: {
        formatPrice(price) {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD'
            }).format(price);
        },
        openQuantityModal(product) {
            if (product.stock <= 0) return;
            this.selectedProduct = product;
            this.selectedQuantity = 1;
            this.showQuantityModal = true;
        },
        closeQuantityModal() {
            this.showQuantityModal = false;
            this.selectedProduct = null;
            this.selectedQuantity = 1;
        },
        async addToCart() {
            if (!this.selectedProduct) return;

            const result = await this.cartStore.addToCart(this.selectedProduct.id, this.selectedQuantity);

            if (result.success) {
                this.selectedProduct.stock -= this.selectedQuantity;
                this.closeQuantityModal();
                this.toast.message = result.message;
                this.toast.type = 'success';
                this.toast.show = true;
            } else {
                this.toast.message = result.message;
                this.toast.type = 'error';
                this.toast.show = true;
            }
        },
        isInCart(productId) {
            return this.cartStore?.getItemById?.(productId) || false;
        },
        goToPage(page) {
            if (page >= 1 && page <= this.pagination.last_page) {
                this.$inertia.visit('/', {
                    data: { page: page },
                    preserveState: true,
                    preserveScroll: true
                });
            }
        },
        changePerPage(perPage) {
            this.$inertia.visit('/', {
                data: { per_page: perPage, page: 1 },
                preserveState: true,
                preserveScroll: true
            });
        },
        
        updateFilters() {
            // Reset to first page when filters change
            this.$inertia.visit('/', {
                data: { 
                    filter: this.filter, 
                    sort: this.sort, 
                    page: 1,
                    per_page: this.pagination?.per_page || 5
                },
                preserveState: true,
                preserveScroll: true
            });
        },
        getPageNumbers() {
            const totalPages = this.pagination.last_page;
            const currentPage = this.pagination.current_page;
            const delta = 2; // Number of pages to show on each side

            const pages = [];
            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || (i >= currentPage - delta && i <= currentPage + delta)) {
                    pages.push(i);
                } else if (i === currentPage - delta - 1 || i === currentPage + delta + 1) {
                    pages.push('...');
                }
            }
            return pages;
        }
    },
};
</script>

<template>
    <Head title="Products" />
    <div class="flex justify-center items-center pt-4">
        <Link href="/login" class="bg-[#a31f10] text-white px-4 py-2 rounded-lg hover:bg-[#8a1a0e]">Login</Link>
    </div>
    <Welcome>
        <div class="bg-gray-50 min-h-screen flex flex-col">
            <div class="w-[90%] mx-auto">
                <!-- Filter & Sort Bar -->
                <div class="flex flex-col md:flex-row md:items-center md:justify-between py-6 gap-4">
                    <div class="text-gray-600 text-lg font-medium">
                        Found <span class="text-cyan-600 font-bold">{{ filteredProducts.length }}</span> products
                    </div>
                    <div class="flex flex-wrap gap-3 items-center rtl:flex-row-reverse">
                        <div class="flex gap-2 items-center">
                            <select id="sort" v-model="sort" @change="updateFilters" class="px-4 py-2 rounded border border-gray-300 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 bg-white text-gray-700">
                                <option value="latest">Latest</option>
                                <option value="price_asc">Lowest price</option>
                                <option value="price_desc">Highest price</option>
                            </select>
                            <label for="sort" class="text-gray-500">Sort by</label>
                        </div>
                        <div class="flex gap-2 items-center">
                            <select id="filter" v-model="filter" @change="updateFilters" class="px-4 py-2 rounded border border-gray-300 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 bg-white text-gray-700">
                                <option value="all">All</option>
                                <option value="available">Available</option>
                                <option value="out">Out of stock</option>
                            </select>
                            <label for="filter" class="text-gray-500">Filter</label>
                        </div>
                    </div>
                </div>
                <!-- Products Grid -->
                <section class="pb-12">
                    <div v-if="filteredProducts.length > 0" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-7">
                        <Link
                            v-for="product in filteredProducts"
                            :key="product.id"
                            :href="`/product/${product.id}`"
                            class="bg-white rounded-2xl shadow group flex flex-col relative overflow-hidden border border-gray-100 hover:shadow-lg transition-all duration-300 block"
                        >
                            <!-- Product Image -->
                            <div class="relative w-full bg-gray-50 overflow-hidden">
                                <div class="w-full aspect-square sm:aspect-[4/3]"></div>
                                <img :src="product.image" :alt="product.name" loading="lazy" decoding="async" class="absolute inset-0 object-contain w-full h-full group-hover:scale-105 transition-transform duration-300" />
                            </div>
                            <!-- Product Info -->
                            <div class="flex-1 flex flex-col p-4">
                                <h3 class="text-base font-bold text-gray-900 mb-2 text-center">{{ product.name }}</h3>
                                <!-- Price Section -->
                                <div class="flex flex-col items-center mb-2">
                                    <div class="flex items-center gap-2">
                                        <span class="text-lg font-bold text-cyan-700">{{ formatPrice(product.price) }}</span>
                                    </div>
                                </div>
                                <!-- Availability -->
                                <div class="flex items-center justify-center gap-2 mb-3">
                                    <span v-if="product.stock > 0" class="text-green-600 text-xs font-semibold">Available</span>
                                    <span v-else class="text-gray-400 text-xs font-semibold flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-12.728 12.728M5.636 5.636l12.728 12.728"/></svg>
                                        Out of stock
                                    </span>
                                </div>
                                <!-- Add to Cart Button -->
                                <button
                                    @click.prevent="product.stock > 0 ? openQuantityModal(product) : null"
                                    :disabled="product.stock === 0 || cartStore?.loading"
                                    class="w-full py-2 rounded-lg font-bold text-white transition-colors duration-200 mt-auto"
                                    :class="product.stock > 0 ? 'bg-[#a31f10] hover:bg-[#8a1a0e]' : 'bg-gray-300 text-gray-500 cursor-not-allowed'"
                                >
                                    <span v-if="product.stock > 0">
                                        <span v-if="isInCart(product.id)" class="flex items-center justify-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Added to cart
                                        </span>
                                        <span v-else>Add to cart</span>
                                    </span>
                                    <span v-else>Out of stock</span>
                                </button>
                            </div>
                        </Link>
                    </div>
                    <!-- Empty State -->
                    <div v-else class="text-center py-16">
                        <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No products found</h3>
                        <p class="text-gray-600">No products available currently</p>
                    </div>
                </section>

                <!-- Pagination -->
                <div v-if="pagination && pagination.last_page > 1" class="mt-8 flex items-center justify-between">
                    <div class="flex items-center text-sm text-gray-700">
                        <span>
                            Showing {{ pagination.from }} to {{ pagination.to }} of {{ pagination.total }} results
                        </span>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <!-- Per Page Selector -->
                        <div class="flex items-center space-x-2">
                            <label class="text-sm text-gray-700">Show:</label>
                            <select 
                                @change="changePerPage($event.target.value)" 
                                :value="pagination.per_page"
                                class="border border-gray-300 rounded-md px-2 py-1 text-sm"
                            >
                                <option value="5">5</option>
                                <option value="10">10</option>
                                <option value="20">20</option>
                                <option value="50">50</option>
                            </select>
                        </div>

                        <!-- Pagination Controls -->
                        <div class="flex items-center space-x-1">
                            <!-- Previous Page -->
                            <button
                                @click="goToPage(pagination.current_page - 1)"
                                :disabled="!pagination.prev_page_url"
                                class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                Previous
                            </button>

                            <!-- Page Numbers -->
                            <template v-for="page in getPageNumbers()" :key="page">
                                <button
                                    v-if="page !== '...'"
                                    @click="goToPage(page)"
                                    :class="[
                                        'px-3 py-2 text-sm font-medium rounded-md',
                                        page === pagination.current_page
                                            ? 'bg-cyan-600 text-white'
                                            : 'text-gray-500 bg-white border border-gray-300 hover:bg-gray-50'
                                    ]"
                                >
                                    {{ page }}
                                </button>
                                <span v-else class="px-3 py-2 text-sm text-gray-500">...</span>
                            </template>

                            <!-- Next Page -->
                            <button
                                @click="goToPage(pagination.current_page + 1)"
                                :disabled="!pagination.next_page_url"
                                class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                Next
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quantity Selection Modal -->
        <div v-if="showQuantityModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-96 max-w-md mx-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-900">Select quantity</h3>
                    <button @click="closeQuantityModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="mb-4">
                    <div class="flex items-center gap-3 mb-3">
                        <img :src="selectedProduct?.image" :alt="selectedProduct?.name" loading="lazy" decoding="async" class="w-16 h-16 object-contain rounded bg-gray-50">
                        <div>
                            <h4 class="font-semibold text-gray-900">{{ selectedProduct?.name }}</h4>
                            <p class="text-cyan-600 font-bold">{{ formatPrice(selectedProduct?.price) }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="text-gray-700 font-medium">Quantity:</label>
                        <div class="flex items-center gap-2">
                            <button
                                @click="selectedQuantity < selectedProduct?.stock ? selectedQuantity-- : null"
                                :disabled="selectedQuantity <= 1"
                                class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100 disabled:opacity-50"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"/>
                                </svg>
                            </button>
                            <span class="w-12 text-center font-semibold">{{ selectedQuantity }}</span>
                            <button
                                @click="selectedQuantity < selectedProduct?.stock ? selectedQuantity++ : null"
                                :disabled="selectedQuantity >= selectedProduct?.stock"
                                class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100 disabled:opacity-50"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <p class="text-sm text-gray-500 mt-2">Available: {{ selectedProduct?.stock }} pieces</p>
                </div>

                <div class="flex gap-3">
                    <button
                        @click="closeQuantityModal"
                        class="flex-1 py-2 px-4 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50"
                    >
                        Cancel
                    </button>
                    <button
                        @click="addToCart"
                        :disabled="cartStore?.loading || selectedProduct?.stock === 0"
                        class="flex-1 py-2 px-4 rounded-lg disabled:opacity-50"
                        :class="selectedProduct?.stock === 0 ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-[#a31f10] text-white hover:bg-[#8a1a0e]'"
                    >
                        <span v-if="cartStore?.loading">Adding...</span>
                        <span v-else-if="selectedProduct?.stock === 0">Out of stock</span>
                        <span v-else>Add to cart</span>
                    </button>
                </div>
            </div>
        </div>
        <Toast v-if="toast.show" :message="toast.message" :type="toast.type" @close="toast.show = false" />
    </Welcome>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
