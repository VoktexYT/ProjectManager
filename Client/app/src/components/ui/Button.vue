<script lang="ts" setup>
const { text } = defineProps(['text', 'scale']);
</script>

<template>
    <button>{{ text }}</button>
</template>

<style lang="css" scoped>
button {
    user-select: none;
    background: #F08A24;
    box-shadow: 4px 4px 0px 0px #333333;
    font-size: 20px;
    color: white;
    outline: none;
    border: none;
    padding: 10px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    margin: 20px;
    border-radius: 5px;
}

button:hover {
    background: #e07b16;
    transform: translate(4px, 4px);
    box-shadow: none;
}
</style>
