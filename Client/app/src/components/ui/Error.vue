<script setup lang="ts">
const { msg } = defineProps(['msg']);
</script>

<template>
    <div>
        <h1 style="color: red;">Erreur</h1>
        <p>{{ msg }}</p>
    </div>
</template>

<style lang="css" scoped>
div {
    font-family: sans-serif;
    text-align: center;
    background-color: #fff;
    border-radius: 12px;
    border: 1px solid #eee;
    padding: 30px;
    max-width: 500px;
    margin: 20px auto;
}

h1 {
    color: #C9302C;
    font-size: 1.5rem;
    margin-bottom: 16px;
}

p {
    color: #555;
    font-size: 1.1rem;
    line-height: 1.6;
}
</style>
