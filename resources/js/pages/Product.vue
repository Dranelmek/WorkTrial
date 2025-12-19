<script setup>
    import { usePage } from '@inertiajs/vue3';
    import { computed, ref } from 'vue';

    const page = usePage()
    const product = ref(computed(() => page.props.product))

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
    <!-- no styling add if needed -->
    <div class="product-container">
        <div class="product-header">
            <h1 class="product-name">
                {{ product.name }}
            </h1>
        </div>
        <div class="product-container-group">
            <div class="product-body">
                <div class="product-description">
                    This versatile {{ product.name.toLowerCase() }} offers the perfect blend of aesthetic appeal and robust functionality for any modern living space. 
                    Designed with a minimalist philosophy, its structure emphasizes clean lines and timeless appeal. The product is crafted entirely from high-quality, 
                    sustainable {{ product.material.name.toLowerCase() }}, ensuring both longevity and an environmentally conscious choice. Measuring a convenient size (it is {{ size(product.size) }}), 
                    this item is substantial enough to make an impression yet compact enough to fit seamlessly into diverse layouts without overwhelming existing decor. 
                    The smooth, matte finish of the {{ product.material.name.toLowerCase() }} is easy to maintain. 
                    Currently, this elegantly simple yet durable {{ product.name.toLowerCase() }} is competitively priced at just £{{ product.price }}, offering exceptional value.
                </div>
                <p class="product-company"> Made by Company {{ product.manufacturer.name }}</p>
            </div>
            <div v-if="product.imageUrl">
                <img class="product-image" :src="product.imageUrl" alt="product.name">
            </div>
        </div>
        <div class="buy-product">
            <span class="order-button">Buy</span>
        </div>
    </div>
</template>

<style scoped>
    @import 'tailwindcss';
    
    .product-container {
        @apply bg-amber-200 px-10 pt-3 mt-7 w-[90vw] h-[80vh] flex flex-col rounded-[13px];
        overflow-y: scroll;
    }

    .product-name {
        @apply font-extrabold;
        font-size: 50pt;
    }

    .product-container-group {
        @apply flex flex-row justify-between;
    }

    .product-image {
        width: 25vw;
        min-width: 200px;
        border-radius: 13px;
    }

    .product-body {
        @apply w-[50vw];
    }

    .product-description {
        @apply ml-2 mt-6 px-3;
        font-size: 14pt;
    }

    .product-company {
        @apply mt-18 text-sm;
    }

    .buy-product {
        @apply bg-amber-300 self-end mt-3 mb-3 mr-16 px-6 py-4 shadow-sm;
        border-radius: 13px;
        transition: 0.3s;
    }

    .buy-product:hover {
        @apply bg-amber-400 shadow-md cursor-pointer;
    }

</style>