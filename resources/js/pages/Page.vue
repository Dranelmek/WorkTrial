<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const page = usePage()
const images = ref(computed(() => page.props.images))
function asc() {
    page.props.images.sort()
    images.value = page.props.images
}

function desc() {
    page.props.images.sort()
    page.props.images.reverse()
    images.value = page.props.images
}

function rand() {
    shuffle(page.props.images)
    images.value = page.props.images
}

// copied from https://stackoverflow.com/questions/2450954/how-to-randomize-shuffle-a-javascript-array
function shuffle(array) {
  let currentIndex = array.length;

  // While there remain elements to shuffle...
  while (currentIndex != 0) {

    // Pick a remaining element...
    let randomIndex = Math.floor(Math.random() * currentIndex);
    currentIndex--;

    // And swap it with the current element.
    [array[currentIndex], array[randomIndex]] = [
      array[randomIndex], array[currentIndex]];
  }
}

</script>

<template>
    <!-- no styling add if needed -->
    <div>
        <div class="content-container">
            <button :onclick="asc">Asc</button>
            <button :onclick="desc">Desc</button>
            <button :onclick="rand">Random</button>
        </div>
        <div v-for="(image, index) in images" :key="index">
            <p>
                URL: {{image}}
            </p>
            <img class="image" :src="image" :alt="'image '+index">
        </div v-for>
    </div>
</template>

<style scoped>
    .image {
        max-width: 300px;
    }

    button {
    background-color: rgb(177, 172, 172);
    border: none;
    color: white;
    padding: 15px 32px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    cursor: pointer;
    transition: 0.5s;
    border-radius: 12px;
    margin: 3px;
    }

    button:hover {
        background-color: rgb(134, 130, 130);
    }

    .content-container {
        display: flex;
        flex-direction: row;
    }
</style>