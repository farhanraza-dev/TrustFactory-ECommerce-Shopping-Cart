<script setup lang="ts">
    import { router } from '@inertiajs/vue3';
    // Cart items passed from CartController
    defineProps<{ items: any[] }>();

    /**
     * Increase quantity of cart item
     * Prevents exceeding available product stock
     * Uses PATCH request to keep DB as source of truth
    */
    function increment(item: any) {
        if (item.quantity >= item.product.stock_quantity) return;

        router.patch(`/cart/${item.id}`, { quantity: item.quantity + 1,}, { preserveScroll: true });
    }

    /**
     * Decrease quantity of cart item
     * Minimum quantity allowed is 1
    */
    function decrement(item: any) {
        if (item.quantity <= 1) return;

        router.patch(`/cart/${item.id}`, { quantity: item.quantity - 1,}, { preserveScroll: true });
    }

    /**
     * Remove item from cart completely
    */
    function removeItem(item: any) {
        router.delete(`/cart/${item.id}`, { preserveScroll: true, });
    }
</script>
<template>
    <div class="max-w-5xl mx-auto p-6">
        <!-- Page header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold">Your Cart</h1>
            <a href="/products" class="text-sm underline">Continue shopping</a>
        </div>

        <!-- Empty cart message -->
        <div v-if="items.length === 0" class="text-gray-600"> Your cart is empty.</div>

         <!-- Cart items -->
        <div v-else class="space-y-4">
            <div
                v-for="item in items"
                :key="item.id"
                class="border rounded-xl p-4 flex items-center justify-between gap-4 bg-white shadow-sm"
            >
                <!-- Product info -->
                <div>
                    <div class="font-semibold text-lg">{{ item.product.name }}</div>
                    <div class="text-sm text-gray-600">Price: ${{ item.product.price }}</div>
                </div>

                <!-- Quantity controls -->
                <div class="flex items-center gap-2">
                    <!-- Decrease quantity -->
                    <button
                        class="w-9 h-9 rounded border text-lg font-bold transition disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                        :disabled="item.quantity <= 1"
                        @click="decrement(item)"
                    >
                        −
                    </button>
                    <!-- Current quantity -->
                    <span class="w-8 text-center font-semibold">{{ item.quantity }}</span>
                    <!-- Increase quantity -->
                    <button
                        class="w-9 h-9 rounded border text-lg font-bold transition disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                        :disabled="item.quantity >= item.product.stock_quantity"
                        @click="increment(item)"
                    >
                        +
                    </button>
                    <!-- Remove item -->
                    <button
                        class="ml-4 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition"
                        @click="removeItem(item)"
                    >
                        Remove
                    </button>
                </div>
            </div>
        </div>
        <!-- Cart total -->
        <div v-if="items.length" class="mt-8 text-right">
            <p class="text-lg font-semibold">Total:${{items.reduce((sum, i) => sum + Number(i.product.price) * i.quantity,0).toFixed(2)}}</p>
        </div>
    </div>
</template>
