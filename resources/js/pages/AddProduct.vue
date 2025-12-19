<script setup>
    import { useForm, usePage } from '@inertiajs/vue3';
    import { computed } from 'vue';

    const page = usePage();
    const form = useForm({
        name: null,
        manufacturer: 'Alpha',
        material: null,
        colour: null,
        size: 'M',
        price: 0,
        imageUrl: null,
    });

    const product_id = computed(() => page.props.errors.product_id)

    const submit = () => {
        form.post(route('product.new'));
        if (product_id) {
            window.alert('Product successfully added!')
        }
    };

    
</script>

<template>
    <div class="content-container">
        <h1 class="product-form-title">Add new product</h1>
        <form @submit.prevent="submit" class="product-form">
            <div class="form-section">
                <label for="productName">Product Name</label>
                <input type="text" name="name" id="productName" v-model="form.name" required>
            </div>
            <div class="form-section">
                <label for="productMaterial">Material</label>
                <input type="text" name="material" id="productMaterial" v-model="form.material" required>
            </div>
            <div class="form-section">
                <label for="productManufacturer" class="settings-label">Manufacturer</label>
                <select id="productManufacturer" name="manufacturer" class="form-select drop-down" aria-label="Manufacturer"
                    v-model="form.manufacturer">
                    <option value="Alpha" selected>Alpha</option>
                    <option value="Beta">Beta</option>
                    <option value="Gamma">Gamma</option>
                    <option value="Delta">Delta</option>
                    <option value="Epsilon">Epsilon</option>
                </select>
            </div>
            <div class="form-section">
                <label for="productColour">Colour</label>
                <input type="text" name="colour" id="productColour" v-model="form.colour" required>
            </div>
            <div class="form-section">
                <label for="productSize" class="settings-label">Size</label>
                <select id="productSize" name="size" class="form-select drop-down" aria-label="Size"
                    v-model="form.size">
                    <option value="XS">XS</option>
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                    <option value="2XL">2XL</option>
                    <option value="3XL">3XL</option>
                </select>
            </div>
            <div class="form-section">
                <label for="productPrice">Price</label>
                <input type="number" name="price" id="productPrice" v-model="form.price" required>
            </div>
            <div class="form-section">
                <label for="productImage">Image URL</label>
                <input type="text" name="imageUrl" id="productImage" v-model="form.imageUrl">
            </div>
            <div class="submission">
                <button type="submit" class="add-button">Add</button>
            </div>
        </form>
    </div>
</template>

<style scoped>
    @import 'tailwindcss';
    .content-container {
        @apply pt-10;
    }

    .product-form-title {
        @apply font-bold text-[30px];
    }

    .product-form {
        @apply flex flex-col bg-amber-200 mt-3 px-7 pt-1 pb-3 w-[40vw] rounded-[13px] min-w-[405px] shadow-md;
    }

    .form-section {
        @apply flex flex-row items-center justify-between mt-6 w-full;
    }

    .form-section input[type="text"],
    .form-section input[type="number"] {
        @apply rounded-[13px] pl-3 min-w-[250px] bg-amber-100 shadow-sm;
    }

    .form-section input[type="number"] {
        @apply text-center;
    }

    .form-select {
        @apply mr-19 pl-2 pr-3 py-2 bg-amber-100 shadow-sm rounded min-w-[100px];
    }

    .submission {
        @apply flex flex-row mt-8 items-center justify-around;
    }

    .add-button {
        @apply px-3 py-2 bg-amber-100 shadow-sm rounded;
        transition: 0.5s;
    }

    .add-button:hover {
        @apply bg-amber-300 shadow-md;
    }

    .add-button:focus {
        @apply bg-amber-400 shadow-sm;
    }
</style>