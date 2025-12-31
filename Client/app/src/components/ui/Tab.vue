<script setup lang="ts">
const { subtitle } = defineProps(['subtitle']);
const emit = defineEmits(['back']);

const handleBack = () => {
    emit('back');
};
</script>

<template>
    <div>
        <h1>{{ subtitle }}</h1>
        <img @click="handleBack" src="/close.svg" alt="close button" width="30" height="30">
    </div>
</template>


<style scoped lan="css">
h1 {
    font-size: 25px;
    color: #000;
}

h1::before {
    content: '> '
}

div {
    user-select: none;
    width: 100%;
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    font-family: sans-serif;

    margin-top: 40px;
    margin-bottom: 20px;
}

img {
    cursor: pointer;
    transition: 0.3s;
}

img:hover {
    transform: scale(1.3);
}
</style>
