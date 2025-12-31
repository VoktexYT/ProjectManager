<script setup lang="ts">
/*
 * @author Ubert Guertin
 */
import { ref } from 'vue';

import Tab from '@/components/ui/Tab.vue';
import Button from '@/components/ui/Button.vue';
import Error from '@/components/ui/Error.vue';
import Input from '@/components/ui/Input.vue';

import { ProjectsRepository } from '../projects/projects.repository';
import type { Project } from '@/core/types';
import { ERROR_TIMEOUT_DURATION, HttpStatus } from '@/core/contants';


// Props + Events
const { project } = defineProps<{
    project: Project
}>();

const emit = defineEmits(['back']);
const dispayError = ref<boolean>(false);

const title = ref<string>("Associer collaborateur au pojet " + project.name);

// Manage Collaborator
const collaboratorId = ref<number>();
const changeCollaboratorId = (text: string) => collaboratorId.value = parseInt(text);

async function createLink() {
    try {
        const data = await ProjectsRepository.addCollaborator(project.id!, collaboratorId.value!);

        if (data.status === HttpStatus.BAD_REQUEST) {
            dispayError.value = true;

            setTimeout(() => {
                dispayError.value = false
                emit('back');
            }, ERROR_TIMEOUT_DURATION);
        } else {
            emit('back');
        }
    } catch (err) {
        console.error(err);
    }
}
</script>

<template>
    <Tab :subtitle=title @back="emit('back')" />

    <Error v-if="dispayError" msg="Impossible d'associer un collaborateur [400]" />

    <section v-else id="form">
        <Input label="Identifiant du collaborateur" @write="changeCollaboratorId" />
        <Button text="Ajouter" @click="createLink" />
    </section>
</template>

<style lang="css" scoped>
@import "./linkCollaborator.css";
</style>
