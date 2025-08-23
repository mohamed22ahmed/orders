<script>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from "@inertiajs/vue3";
import "@fortawesome/fontawesome-free/css/all.css";
import axios from 'axios';
import ShowProductModal from "@/Pages/admin/products/ShowProductModal.vue";
import AddProductModal from "@/Pages/admin/products/AddProductModal.vue";
import EditProductModal from "@/Pages/admin/products/EditProductModal.vue";
import DeleteProductModal from "@/Pages/admin/products/DeleteProductModal.vue";

export default {
    components: {
        AuthenticatedLayout,
        Head,
        ShowProductModal,
        AddProductModal,
        EditProductModal,
        DeleteProductModal,
    },

    props: {
        products: Array,
        pagination: Object
    },

    data() {
        return {
            selectedProduct: {},
            isModalOpen: false,
            isAddProductOpen: false,
            isEditProductOpen: false,
            isDeleteProductOpen: false,
            message: '',
            localProducts: [],
            currentPage: 1,
            perPage: 10,
        };
    },

    mounted() {
        this.localProducts = this.products;
        this.currentPage = this.pagination?.current_page || 1;
        this.perPage = this.pagination?.per_page || 10;
    },

    methods: {
        showProductModal(product) {
            this.selectedProduct = product;
            this.isModalOpen = true;
        },

        editProductModal(product) {
            this.selectedProduct = product;
            this.isEditProductOpen = true;
        },

        deleteProductModal(product) {
            this.selectedProduct = product;
            this.isDeleteProductOpen = true;
        },

        closeModal() {
            this.isModalOpen = false;
            this.isEditProductOpen = false;
            this.isAddProductOpen = false;
            this.isDeleteProductOpen = false;
            this.selectedProduct = {};
            this.message = '';
        },

        addProductModal() {
            this.closeModal();
            this.isAddProductOpen = true;
        },

        getProducts(){
            axios.get('/admin/products/get-products')
                .then(response => {
                    this.localProducts = response.data.data;
                })
                .catch(error => {
                    console.error(error);
                });
        },

        handleProductCreated() {
            try {
                this.getProducts();
                this.message = 'تمت إضافة المنتج بنجاح';
                this.isAddProductOpen = false;
                setTimeout(() => {
                    this.message = '';
                }, 3000);
            } catch (error) {
                this.message = 'حدث خطأ أثناء التحديث';
                console.error(error);
            }
        },

        handleProductUpdated(updatedProduct) {
            try {
                this.getProducts();
                this.message = 'تم تحديث المنتج بنجاح';
                this.isEditProductOpen = false;
                setTimeout(() => { this.message = ''; }, 3000);
            } catch (error) {
                this.message = 'حدث خطأ أثناء التحديث';
                console.error(error);
            }
        },

        goToPage(page) {
            if (page >= 1 && page <= this.pagination.last_page) {
                this.$inertia.visit('/admin/products', {
                    data: { page: page },
                    preserveState: true,
                    preserveScroll: true
                });
            }
        },

        changePerPage(perPage) {
            this.$inertia.visit('/admin/products', {
                data: { per_page: perPage, page: 1 },
                preserveState: true,
                preserveScroll: true
            });
        },

        getPageNumbers() {
            const totalPages = this.pagination?.last_page || 1;
            const currentPage = this.pagination?.current_page || 1;
            const delta = 2;

            const pages = [];
            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || (i >= currentPage - delta && i <= currentPage + delta)) {
                    pages.push(i);
                } else if (i === currentPage - delta - 1 || i === currentPage + delta + 1) {
                    pages.push('...');
                }
            }
            return pages;
        },

        handleProductDeleted(productId) {
            try {
                this.getProducts();
                this.message = 'تم حذف المنتج بنجاح';
                this.isDeleteProductOpen = false;
                setTimeout(() => { this.message = ''; }, 3000);
            } catch (error) {
                this.message = 'حدث خطأ أثناء الحذف';
                console.error(error);
            }
        },
    },
};
</script>

<template>
    <Head title="المنتجات" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 text-right">
                قائمة المنتجات
            </h2>
        </template>

        <div v-if="message" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-center">
            {{ message }}
        </div>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div class="float-right mb-2">
                    <button
                        type="button"
                        @click="addProductModal()"
                        class="pl-3 text-blue-700 text-lg hover:text-gray-500"
                        style="font-size: 22px"
                    >
                        اضافة منتج
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>
                <table style="direction: rtl">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>القسم</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">السعر</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">المخزون</th>
                        <th>الوزن</th>
                        <th>المباع</th>
                        <th>الصورة</th>
                        <th>الاجراءات</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="product in localProducts" :key="product.id">
                        <td>{{ product.id }}</td>
                        <td>{{ product.name }}</td>
                        <td>{{ product.category?.name || 'غير محدد' }}</td>
                        <td>{{ product.price }}</td>
                        <td>{{ product.stock }}</td>
                        <td>{{ product.weight }}</td>
                        <td>{{ product.sold }}</td>
                        <td style="justify-items: center;">
                            <img
                                :src="product.image"
                                alt="Product Image"
                                loading="lazy"
                                decoding="async"
                                class="block w-[120px] h-[100px] object-contain"
                            />
                        </td>
                        <td>
                            <button
                                type="button"
                                @click="showProductModal(product)"
                                class="pl-3 text-green-500 text-lg hover:text-gray-500"
                            >
                                <i class="fa-solid fa-eye"></i>
                            </button>
                            <button
                                type="button"
                                @click="editProductModal(product)"
                                class="pl-3 text-blue-500 text-lg hover:text-gray-500"
                            >
                                <i class="fa-solid fa-pencil"></i>
                            </button>
                            <button
                                type="button"
                                @click="deleteProductModal(product)"
                                class="pl-3 text-red-500 text-lg hover:text-gray-500"
                            >
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="pagination && pagination.last_page > 1" class="mt-6 flex items-center justify-between">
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
                                        ? 'bg-blue-600 text-white'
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

        <!-- Show Product Modal -->
        <ShowProductModal
            :show="isModalOpen"
            :product="selectedProduct"
            @close="closeModal"
        />

        <!-- Add Product Modal -->
        <AddProductModal
            :show="isAddProductOpen"
            @close="closeModal"
            @created="handleProductCreated"
        />

        <!-- Edit Product Modal -->
        <EditProductModal
            :show="isEditProductOpen"
            :product="selectedProduct"
            @close="closeModal"
            @updated="handleProductUpdated"
        />

        <!-- Delete Product Modal -->
        <DeleteProductModal
            :show="isDeleteProductOpen"
            :product="selectedProduct"
            @close="closeModal"
            @deleted="handleProductDeleted"
        />
    </AuthenticatedLayout>
</template>


<style scoped>
table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: center;

}

th {
    background-color: #4a5568;
    color: white;
}
</style>
