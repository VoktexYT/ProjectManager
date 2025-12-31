<script setup lang="ts">
import { ref, watch } from "vue";

// JOEL> -2: Manque type
const { label } = defineProps(['label']);
const uuid = crypto.randomUUID();
const inputValue = ref<string>("");

// JOEL> -2: Manque paramètre
const emit = defineEmits(['write']);

watch(inputValue, () => emit('write', inputValue.value));
</script>

<template>
    <div>
        <label :for="uuid">{{ label }}</label>
        <input :id="uuid" v-model="inputValue" />
    </div>
</template>

<style lang="css" scoped>
div {
    display: flex;
    flex-direction: column;
}

input {
    border: 1px solid #e0e0e0;
    padding: 10px;
    border-radius: 5px;
    font-size: 20px;
    outline: none;
}

input:focus {
    border: 1px #7FB060 solid;
}

label {
    margin-bottom: 10px;
    user-select: none;
    font-weight: bold;
    font-family: sans-serif;
}
</style>
