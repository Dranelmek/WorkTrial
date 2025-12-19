<script setup>
    
</script>

<template>
    <div class="home-container">
        <div class="home">
        <h1>
            Work Trial
        </h1>
        <p>
            Kem Ibodi
        </p>
        </div>
    </div>
</template>

<style scoped>
    @import 'tailwindcss';
    .home-container {
        @apply flex flex-col w-full items-center h-[70vh] justify-around align-middle;
    }

    .home {
        @apply bg-amber-200 w-[40vw] h-[40vh] flex flex-col items-center align-middle;
    }

    .home h1 {
        @apply mt-15;
        font-family: monospace;
        font-weight: 1000;
        font-size: 40pt;
    }
</style>