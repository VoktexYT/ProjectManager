<script setup lang="ts">
/*
 * @author Ubert Guertin
 */

// Imports
import { ref } from "vue";

import { CollaboratorsRepository } from "./collaborators.repository";

import Tab from "@/components/ui/Tab.vue";
import Button from "@/components/ui/Button.vue";
import Error from "@/components/ui/Error.vue";
import Input from "@/components/ui/Input.vue";

import { HttpStatus, ERROR_TIMEOUT_DURATION } from "@/core/contants";

// Events
const emit = defineEmits(['back']);
const displayError = ref<boolean>(false);

// Input values
const firstName = ref<string>("");
const lastName = ref<string>("");
const email = ref<string>("");

const updateFirstName = (text: string) => firstName.value = text;
const updateLastName = (text: string) => lastName.value = text;
const updateEmail = (text: string) => email.value = text;


async function addCollaborator() {
    let result;

    try {
        result = await CollaboratorsRepository.create({
            firstName: firstName.value,
            lastName: lastName.value,
            email: email.value
        });
    } catch (err) {
      // JOEL> -1: Pas de message d'erreur
        console.error(err);
        return;
    }

    if (result.status === HttpStatus.BAD_REQUEST) {
        displayError.value = true;
        setTimeout(() => {
            displayError.value = false;
            emit('back');
        }, ERROR_TIMEOUT_DURATION);
    } else {
        emit('back');
    }
};
</script>

<template>
    <Tab subtitle="Ajouter un collaborateurs" @back="emit('back')" />

    <Error v-if="displayError" msg="Impossible d'ajouter un collaborateur [400]" />

    <section v-else>
        <Input label="Prénom" @write="updateFirstName" />
        <Input label="Nom" @write="updateLastName" />
        <Input label="Couriel" @write="updateEmail" />
        <Button text="Ajouter" @click="addCollaborator" />
    </section>

</template>


<style scoped lan="css">
@import "./addCollaborator.css";
</style>
