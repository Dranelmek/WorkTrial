<script setup>
    import { usePage, router } from '@inertiajs/vue3';
    import { computed, ref, defineProps } from 'vue';

    const page = usePage()
    const props = defineProps(['product'])
    const product = props.product

    const size = (size) => {
        let out = ''
        switch (size) {
            case 'XS':
                out = 'very small';
                break;
            case 'S':
                out = 'small';
                break;
            case 'M':
                out = 'average size';
                break;
            case 'L':
                out = 'big';
                break;
            case 'XL':
                out = 'very big';
                break;
            case '2XL':
                out = 'huge';
                break;
            case '3XL':
                out = 'massive';
                break;
            default:
                out = 'an unkown size';
        }
        return out;
    }
</script>

<template>
    <div class="item-container" v-on:click="router.visit(route('product', product.id))">
        <p class="item-name">
            {{ product.name }}
        </p>
        <div class="item-description">
            <p class="item-desc-1">
                This product is made from {{ product.colour.toLowerCase() }} {{ product.material.name.toLowerCase() }}.
            </p>
            <p class="item-desc-2">
                It is {{ size(product.size) }} and costs £{{ product.price }}.
            </p>
            <p class="item-desc-2">
                This product was produced by: Company {{ product.manufacturer.name }}
            </p>
        </div>
    </div>
</template>

<style scoped>
    @import 'tailwindcss';
    .item-container {
        @apply bg-amber-200 flex flex-col flex-1 mx-3 my-3 px-4 pb-5 pt-2 rounded-[13px];
        transition: 0.3s;
    }

    .item-container:hover {
        @apply bg-amber-300;
    }

    .item-name {
        @apply font-extrabold;
        font-size: x-large;
    }
</style>