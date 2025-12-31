<script setup lang="ts">
/*
 * @author Ubert Guertin
 */
import { ref, onMounted } from 'vue';

import Tab from '@/components/ui/Tab.vue';
import Button from '@/components/ui/Button.vue';
import Input from '@/components/ui/Input.vue';
import Selector from '@/components/ui/Selector.vue';
import Error from '@/components/ui/Error.vue';

import type { Category, Project } from '@/core/types';

import { CategoriesRepository } from '../categories/categories.repository';
import { TasksRepository } from './tasks.repository';


const emit = defineEmits(['back']);

const { project } = defineProps<{ project: Project }>();
const projectTitle = ref<string>(`Nouvelle tâche pour le projet ${project.name}`);
const allCategory = ref<Category[]>([]);
const allEfforts = ref([1, 2, 3, 5, 8, 13]);

onMounted(async () => {
    const requestCategories = await CategoriesRepository.getAll();
    if (requestCategories.status !== 200) return;
    allCategory.value = requestCategories.data;
});

const error = ref<boolean>(false);
const taskTitle = ref<string>("");
const taskDesc = ref<string>("");
const taskCollaboratorId = ref<number>(0);
const taskCategoryId = ref<number>(0);
const taskEffort = ref<number>(0);

const changeTitle = (text: string) => taskTitle.value = text;
const changeDesc = (text: string) => taskDesc.value = text;
const changeCollaboratorId = (id: number) => taskCollaboratorId.value = id;
const changeEffort = (val: number) => taskEffort.value = val;
const changeCategory = (name: string) => {
    const category = allCategory.value.find((c) => c.name == name)
    taskCategoryId.value = category?.id!;
}

async function createTasks() {
    const requestTasks = await TasksRepository.create({
        projectId: project.id!,
        title: taskTitle.value,
        description: taskDesc.value,
        categoryId: taskCategoryId.value,
        collaboratorId: taskCollaboratorId.value,
        effort: taskEffort.value,
    });

    if (requestTasks.status === 400) {
        error.value = true;
        setTimeout(() => {
            error.value = false;
            emit('back');
        }, 1000);
    } else {
        emit('back');
    }
}

</script>


<template>
    <Tab :subtitle=projectTitle @back="emit('back')" />

    <section v-if="!error">
        <Input label="Titre" @write="changeTitle" />
        <Input label="Description" @write="changeDesc" />
        <Selector label="Categorie" :elements="allCategory.map(c => c.name)" @change="changeCategory" />
        <Selector label="Effort" :elements="allEfforts" @change="changeEffort" />
        <Input label="Idantifiant du collaborateur" @write="changeCollaboratorId" />
        <Button text="Ajouter" @click="createTasks" />
    </section>

    <Error v-else msg="Impossible d'ajouter la tâche [400]" />
</template>


<style lang="css" scoped>
@import "./addTask.css";
</style>
