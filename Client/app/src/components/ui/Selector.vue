<script setup lang="ts">
import { ref, watch, onMounted } from "vue";


const props = defineProps(['label', 'elements']);
const emit = defineEmits(['change']);
const selectedOption = ref<string>("");

const selectFirstOption = () => {
    if (props.elements && props.elements.length > 0) {
        selectedOption.value = props.elements[0];
        emit('change', selectedOption.value);
    }
};

onMounted(() => {
    selectFirstOption();
});

watch(() => props.elements, () => {
    selectFirstOption();
});
</script>

<template>
    <div>
        <label>{{ label }}</label>
        <select v-model="selectedOption" @change="emit('change', selectedOption)">
            <option :key=element :value=element v-for="element in props.elements">{{ element }}</option>
        </select>
    </div>
</template>

<style lang="css" scoped>
div {
    display: flex;
    flex-direction: column;
}

label {
    margin-bottom: 10px;
    user-select: none;
    font-weight: bold;
    font-family: sans-serif;
}

select {
    appearance: none;
    width: 100%;
    padding: 12px 16px;
    padding-right: 40px;
    font-size: 16px;
    font-family: 'Inter', sans-serif;
    cursor: pointer;
    background-color: #fff;

    border: 1px solid #e0e0e0;
    border-radius: 5px;
    transition: border 0.3s ease;

    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%237D7ABC' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    background-size: 16px;

    outline: none;
}

select:hover {
    border-color: #b0b0d0;
}
</style>
