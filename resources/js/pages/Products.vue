<script setup>
import {  useForm, usePage, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import ProductItem from './ProductItem.vue';

const page = usePage();
const products = computed(() => page.props.products);

const form = useForm({
    search : null,
});

const submit = () => {
        if (form.search) {
            form.get(route('products'))
        } else {
            router.visit(route('products'))
        }
    };
</script>

<template>
    <!-- no styling add if needed -->
    <div class="list-container">
        <div v-if="products.length > 0">
            <div class="search">
                <form @submit.prevent="submit" class="search-form">
                    <label for="productSearch" @click="submit">Search</label>
                    <input type="text" name="search" id="productSearch" v-model="form.search">
                </form>
            </div>
            <div v-for="(product, index) in products" :key="index">
                <ProductItem :product="product"/>
            </div v-for>
        </div>
        <div v-else>
            No products found
        </div>
    </div>
</template>

<style scoped>
    @import 'tailwindcss';

    .list-container {
        @apply flex flex-col w-[90vw];
    }

    .search {
        @apply flex flex-col items-center mt-4 min-h-[30px];
    }

    .search-form {
        @apply bg-amber-100 w-[60vw] h-full px-5 py-3 flex flex-row justify-between shadow-sm;
        border-radius: 13px;
    }

    .search-form input {
        @apply flex-1 ml-3;
    }

    .search-form input:focus {
        @apply outline-none;
    }
    
    .search-form label:hover {
        @apply cursor-pointer
    }
</style>
