<script setup lang="ts">
/*
 * @autor Ubert Guertin
 */
import { ref, onMounted } from "vue";

import Button from "@/components/ui/Button.vue";
import Tab from "@/components/ui/Tab.vue";

import LinkCollaborator from "../collaborators/LinkCollaborator.vue";
import AddProject from "./AddProject.vue";
import Tasks from "../tasks/Tasks.vue";

import type { Project } from "@/core/types";

import { ProjectsRepository } from "./projects.repository";


const selectedProject = ref<Project>();
const projects = ref<Project[]>([]);

async function renderAllProjects() {
    const allProjects = await ProjectsRepository.getAll();

    if (allProjects.status === 200) {
        projects.value = allProjects.data;
    }
}

onMounted(async () => await renderAllProjects());

const windowStates = ref({
    linkCollbaorator: false,
    addProject: false,
    addTask: false
});

function refreshPage() {
    windowStates.value.addTask = false;
    windowStates.value.addProject = false;
    windowStates.value.linkCollbaorator = false;

    renderAllProjects();
}

function linkCollaborator(project: Project) {
    selectedProject.value = project;
    windowStates.value.linkCollbaorator = true;
}

const emit = defineEmits(['back']);

</script>

<template>
    <Tasks v-if="windowStates.addTask" :project=selectedProject! @back="refreshPage" />

    <AddProject v-else-if="windowStates.addProject" @back="refreshPage" />

    <LinkCollaborator v-else-if="windowStates.linkCollbaorator" :project=selectedProject! @back="refreshPage" />

    <section v-else>
        <Tab subtitle="Projets" @back="emit('back')" />

        <ul id="listOfProjects">
            <li v-for="project in projects" class="project">
                <div>
                    <h1 @click="selectedProject = project; windowStates.addTask = true;">{{ project.name }}</h1>
                    <p>{{ project.description }}</p>
                    <h3>Collaborateurs :</h3>
                    <ul>
                        <li v-for="collaboratorName in project.collaborators">
                            <p>
                                {{ collaboratorName }}
                            </p>
                        </li>
                    </ul>
                    <Button style="margin: 0; font-size: 15px;" text="Associer un colaborateur"
                        @click="linkCollaborator(project)" />
                </div>
            </li>
        </ul>

        <Button text="Ajouter un nouveau projet" @click="windowStates.addProject = true;" />
    </section>
</template>


<style scoped lang="css">
@import "./projects.css";
</style>
