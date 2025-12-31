<script setup lang="ts">
import { ref } from "vue";

import Collaborators from "@/modules/collaborators/Collaborators.vue";
import Projects from "@/modules/projects/Projects.vue";

import Button from "../ui/Button.vue";

const windowStates = ref({
    collaborator: false,
    project: false
});

function refreshPage() {
    windowStates.value.collaborator = false;
    windowStates.value.project = false;
}
</script>

<template>
    <main>
        <Collaborators v-if="windowStates.collaborator" @back="refreshPage" />
        <Projects v-else-if="windowStates.project" @back="refreshPage" />

        <nav v-else>
            <Button text="Collbaorateurs" @click="windowStates.collaborator = true" />
            <Button text="Projets" @click="windowStates.project = true" />
        </nav>
    </main>
</template>


<style lan="css" scoped>
main {
    width: 70%;
    margin: auto;
}

nav {
    display: flex;
    justify-content: center;
    align-items: center;

    margin-left: auto;
    margin-right: auto;
    margin-top: 50px;

    width: 500px;
}
</style>
