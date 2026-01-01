<script setup lang="ts">
    import { router, usePage } from '@inertiajs/vue3';

    // Access global Inertia page props
    const page = usePage();
    // Logged-in user (null for guest)
    const user = (page.props as any).auth?.user;

    // Props coming from ProductController
    defineProps<{
        products: any[];
        cartCount: number;
    }>();

    /**
     * Add product to cart
     * - Guest users are redirected to login/signup
     * - Authenticated users can directly add item to cart
    */

    function addToCart(product: any) {
        if (!user) {
            router.get('/login', { redirect: '/products' });
            return;
        }

        router.post('/cart', {
            product_id: product.id,
            quantity: 1,
        });
    }

    /**
     * Returns a placeholder product image
     * Uses product id to rotate between demo images
    */
    function productImage(productId: number) {
        const n = (productId % 5) + 1;
        return `/images/${n}.jpg`;
    }

    /**
     * Navigate to cart page
     * Guest users are redirected to login
    */
    function goToCart() {
        if (!user) {
            router.get('/login', { redirect: '/products' });
            return;
        }
        router.get('/cart');
    }
</script>

<template>
    <div class="max-w-7xl mx-auto p-6">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold">Products</h1>
            <!-- Cart button -->
            <button
                type="button"
                @click="user && goToCart()"
                :disabled="!user"
                class="relative inline-flex items-center justify-center w-11 h-11 rounded-full border transition"
                :class="user
                    ? 'bg-white shadow-sm hover:shadow-md cursor-pointer'
                    : 'bg-gray-100 text-gray-400 cursor-not-allowed opacity-60'"
                title="View Cart"
            >
                <!-- Cart Icon -->
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-6 h-6"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <circle cx="9" cy="21" r="1" />
                    <circle cx="20" cy="21" r="1" />
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                </svg>

                <!-- Cart item count (only for authenticated users) -->
                <span
                    v-if="user && cartCount > 0"
                    class="absolute -top-1 -right-1 bg-red-600 text-white text-xs min-w-[18px] h-[18px] flex items-center justify-center rounded-full px-1 font-semibold"
                >
                    {{ cartCount }}
                </span>
            </button>
        </div>

        <!-- Product listing -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
            <div
                v-for="product in products"
                :key="product.id"
                class="group border rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 bg-white"
            >
                <!-- Product image -->
                <div class="relative overflow-hidden cursor-pointer">
                    <img
                        :src="productImage(product.id)"
                        alt="Product image"
                        class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-110"
                    />
                    <!-- Hover overlay -->
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition"></div>
                    <!-- Out of stock badge -->
                    <span
                        v-if="product.stock_quantity === 0"
                        class="absolute top-3 left-3 bg-red-600 text-white text-xs px-2 py-1 rounded"
                    >
                        Out of Stock
                    </span>
                </div>

                <!-- Product details -->
                <div class="p-4">
                    <h2 class="font-semibold text-lg mb-1"> {{ product.name }}</h2>
                    <p class="text-gray-700 mb-1"><strong>${{ product.price }}</strong></p>
                    <p
                        class="text-sm mb-4"
                        :class="product.stock_quantity <= product.low_stock_threshold
                            ? 'text-red-600'
                            : 'text-green-600'"
                    >
                        Stock: {{ product.stock_quantity }}
                    </p>

                    <!-- Add to cart button -->
                    <button
                        class="w-full py-2 rounded-lg text-white font-medium transition bg-black hover:bg-gray-800 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                        :disabled="product.stock_quantity === 0"
                        @click="addToCart(product)"
                        >
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
