<script setup lang="ts">
/*
 * @author Ubert Guertin
 */
import { ref, onMounted } from "vue";

import Tab from '@/components/ui/Tab.vue';
import Button from '@/components/ui/Button.vue';
import Selector from '@/components/ui/Selector.vue';

import type { Project, Task, State } from '@/core/types';

import { CollaboratorsRepository } from '../collaborators/collaborators.repository';
import { StatesRepository } from '../states/states.repository';
import { TasksRepository } from './tasks.repository';
import { CategoriesRepository } from '../categories/categories.repository';


const emit = defineEmits(['back']);

const { task, project } = defineProps<{
    task: Task,
    project: Project
}>();

const category = ref<string>("");
const collaborator = ref<string>("");
const allStates = ref<State[]>([]);
const allStateNames = ref<string[]>([]);
const title = ref<string>(`[${project.name}] ${task.title.toUpperCase()}`);
const selectedState = ref<string>();

onMounted(async () => {
    const requestCategories = await CategoriesRepository.getAll();
    if (requestCategories.status === 200) {
        for (const c of requestCategories.data) {
            if (c.id === task.categoryId) {
                category.value = c.name;
                break;
            }
        }
    }

    const requestCollaborator = await CollaboratorsRepository.getAll();
    if (requestCollaborator.status === 200) {
        for (const c of requestCollaborator.data) {
            if (c.id === task.collaboratorId) {
                collaborator.value = `${c.firstName} ${c.lastName}`;
                break;
            }
        }
    }

    const requestStates = await StatesRepository.getAll();
    if (requestStates.status === 200) {
        for (const state of requestStates.data) {
            if (state.id === task.stateId) {
                allStates.value = [state, ...allStates.value];
            } else {
                allStates.value.push(state);
            }
        }
        allStateNames.value = allStates.value.map(s => s.name);
    }
});

async function updateTask() {
    let statesId = 0;
    for (const state of allStates.value) {
        if (state.name === selectedState.value) {
            statesId = state.id!;
            break;
        }
    }
    await TasksRepository.updateState(task.id!, statesId);
    emit('back');
}

</script>

<template>
    <section>
        <Tab :subtitle="title" @back="emit('back')" />
        <p>{{ task.description }}</p>

        <table>
            <tr>
                <td>Catégorie</td>
                <td>{{ category }}</td>
            </tr>

            <tr>
                <td>Effort</td>
                <td>{{ task.effort }}</td>
            </tr>

            <tr>
                <td>Collaborator</td>
                <td>{{ collaborator }}</td>
            </tr>
        </table>

        <Selector id="updateState" :elements="allStateNames" @change="(state) => selectedState = state"></Selector>
        <Button text="Mettre à jour" @click="updateTask" />
    </section>
</template>


<style lang="css" scoped>
@import "./taskDetail.css";
</style>
