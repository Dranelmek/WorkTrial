<script setup>
    
</script>

<template>
    <div class="page-body">
        <header>
            <div class="head-container">
                <nav>
                    <div class="nav-element">
                        <Link :href="route('home')"
                        class="nav-link">Home</Link>
                    </div>
                    <div class="nav-element">
                        <Link :href="route('products')"
                        class="nav-link">Products</Link>
                    </div>
                    <div class="nav-element">
                        <Link :href="route('stats')"
                        class="nav-link">Analytics</Link>
                    </div>
                    <div class="nav-element">
                        <Link :href="route('product.new')"
                        class="nav-link">Add Product</Link>
                    </div>
                    <div class="nav-element">
                        <Link :href="route('ascending')"
                        class="nav-link">Asc Images</Link>
                    </div>
                    <div class="nav-element">
                        <Link :href="route('descending')"
                        class="nav-link">Desc Images</Link>
                    </div>
                    <div class="nav-element">
                        <Link :href="route('random')"
                        class="nav-link">Rand Images</Link>
                    </div>
                </nav>
            </div>
        </header>

        <main class="main-page">
            <slot />
        </main>
        <footer>
            <div class="footer-container">
                <p>Kem Ibodi - Work Trial</p>
                <p>
                    Built by Kem Ibodi • 
                    <a href="https://github.com/Dranelmek" target="_blank" rel="noopener noreferrer" class="underline">GitHub</a>
                </p>
            </div>
        </footer>
    </div>
</template>

<style scoped>
    @import 'tailwindcss';
    .page-body {
        @apply h-screen flex flex-col;
    }
    header {
        @apply flex-1 bg-amber-200 flex flex-col max-h-[65px];
    }

    .head-container {
        @apply flex-1 flex flex-col;
    }

    nav {
        @apply flex-1 flex flex-row py-2 justify-around items-center align-middle;
    }

    .nav-element {
        @apply py-3 px-5 rounded-[10px] ;
    }

    .nav-element:hover {
        @apply bg-amber-300;
        transition: 0.5s;
    }

    main {
        @apply w-full mb-auto flex flex-col items-center;
    }

    footer {
        @apply bg-amber-100 text-xs text-center;
    }
</style>