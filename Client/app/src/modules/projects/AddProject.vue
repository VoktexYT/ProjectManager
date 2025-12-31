<script setup lang="ts">
/**
 * @author Ubert Guertin
 */

// Imports
import { ref } from "vue";

import Tab from "@/components/ui/Tab.vue";
import Button from "@/components/ui/Button.vue";
import Input from "@/components/ui/Input.vue";
import Error from "@/components/ui/Error.vue";

import { ProjectsRepository } from "./projects.repository";
import { ERROR_TIMEOUT_DURATION, HttpStatus } from "@/core/contants";

// Events
const emit = defineEmits(['back']);
const displayError = ref<boolean>(false);

// Input values
const name = ref<string>("");
const desc = ref<string>("");
const collbaoratorId = ref<number>(0);

const changeName = (text: string) => name.value = text;
const changeDesc = (text: string) => desc.value = text;
const changeCollaboratorId = (text: string) => collbaoratorId.value = parseInt(text);


async function createProject() {
    let request;
    try {
        request = await ProjectsRepository.create({
            name: name.value,
            description: desc.value,
            collaboratorId: collbaoratorId.value
        });
    }

    catch (err) {
        console.error(err);
        return;
    }

    if (request.status === HttpStatus.BAD_REQUEST) {
        displayError.value = true;
        setTimeout(() => {
            displayError.value = false;
            emit('back');
        }, ERROR_TIMEOUT_DURATION);
    } else {
        emit('back');
    }
}
</script>

<template>
    <Tab subtitle="Nouveau Pojet" @back="emit('back')" />

    <Error v-if="displayError" msg="Impossible d'ajouter le projet [400]" />

    <section v-else>
        <Input label="Nom" @write="changeName" />
        <Input label="Description" @write="changeDesc" />
        <Input label="Identifiant du collaborater" @write="changeCollaboratorId" />
        <Button scale="1" text="Ajouter" @click="createProject" />
    </section>
</template>


<style lang="css" scoped>
@import "./addProjects.css";
</style>
