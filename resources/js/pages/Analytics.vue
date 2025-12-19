<script setup>

import BarChart from './BarChart.vue';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage()
const data = page.props.analytics.productData
const searchData = page.props.analytics.searchData
const manufacturers = data.productsPerManufacturer
const materials = data.productsPerMaterial
const rgbCycle = (len = 0, alpha = false) => {
    // helper function that returns a cycle of colors
    const coloursA = [
        'rgba(255, 99, 132, 0.2)',
        'rgba(255, 159, 64, 0.2)',
        'rgba(255, 205, 86, 0.2)',
        'rgba(75, 192, 192, 0.2)',
        'rgba(54, 162, 235, 0.2)',
        'rgba(153, 102, 255, 0.2)',
        'rgba(201, 203, 207, 0.2)'
    ]
    const colours = [
        'rgb(255, 99, 132)',
        'rgb(255, 159, 64)',
        'rgb(255, 205, 86)',
        'rgb(75, 192, 192)',
        'rgb(54, 162, 235)',
        'rgb(153, 102, 255)',
        'rgb(201, 203, 207)'
    ]
    const arr = alpha ? coloursA : colours;
    return Array.apply(null, Array(len)).map(function (x, i) { return arr[i % arr.length]; });
}

const manufacturerData = {
    labels: Object.keys(manufacturers),
    datasets: [{
        label: 'Products',
        data: Object.values(manufacturers),
        backgroundColor: rgbCycle(Object.keys(manufacturers).length, true),
        borderColor: rgbCycle(Object.keys(manufacturers).length),
        borderWidth: 1
    }]
}

const materialData = {
    labels: Object.keys(materials),
    datasets: [{
        label: 'Products',
        data: Object.values(materials),
        backgroundColor: rgbCycle(Object.keys(materials).length, true),
        borderColor: rgbCycle(Object.keys(materials).length),
        borderWidth: 1
    }]
}

const searchChartData = {
    labels: Object.keys(searchData),
    datasets: [{
        label: 'Searches',
        data: Object.values(searchData),
        backgroundColor: rgbCycle(Object.keys(searchData).length, true),
        borderColor: rgbCycle(Object.keys(searchData).length),
        borderWidth: 1
    }]
}

const searchChartOptions = {
    scales: {
        y: {
            ticks: {
                stepSize: 1
            }
        }
    },
}
</script>

<template>
    <div class="stats-body">
        <div class="manufacturer-stats">
            <h1 class="chart-title">
                Manufacturers
            </h1>
            <BarChart :chartData="manufacturerData">Chart couldn't be loaded</BarChart>
        </div>
        <div class="material-stats">
            <h1 class="chart-title">
                Materials
            </h1>
            <BarChart :chartData="materialData">Chart couldn't be loaded</BarChart>
        </div>
        <div class="search-stats">
            <h1 class="chart-title">
                Searches
            </h1>
            <BarChart :chartData="searchChartData" :chartOptions="searchChartOptions">Chart couldn't be loaded
            </BarChart>
        </div>
    </div>
</template>

<style scoped>
@import 'tailwindcss';

.chart-title {
    font-weight: bolder;
    font-size: 30pt;
}

.manufacturer-stats,
.material-stats,
.search-stats {
    @apply w-[70vw] flex flex-col items-center mt-8;
}

.material-stats {
    @apply mb-5;
}
</style>