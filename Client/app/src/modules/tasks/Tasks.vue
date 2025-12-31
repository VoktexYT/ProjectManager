<script setup lang="ts">
/*
 * @autor Ubert Guertin
 */

import { ref, onMounted } from "vue";

import Button from '@/components/ui/Button.vue';
import Tab from '@/components/ui/Tab.vue';

import AddTask from './AddTask.vue';
import TaskDetail from './TaskDetail.vue';

import type { Category, Project, State, Task } from '@/core/types';

import { TasksRepository } from './tasks.repository';
import { StatesRepository } from '../states/states.repository';
import { CategoriesRepository } from '../categories/categories.repository';


const { project } = defineProps<{ project: Project }>();
const emit = defineEmits(['back']);

const windowStates = ref({
    addTask: false,
    taskDetail: false
});

const title = ref<string>(`Projet ${project.name}`);
const allStates = ref<State[]>([]);
const allTasks = ref<Task[]>([]);
const allCategories = ref<Category[]>([]);
const selectedTask = ref<Task>();

onMounted(async () => {
    await renderAllTasks();
});

function refreshPage() {
    windowStates.value.addTask = false;
    windowStates.value.taskDetail = false;

    renderAllTasks();
}

async function renderAllTasks() {
    const requestStates = await StatesRepository.getAll();
    if (requestStates.status !== 200) return;
    allStates.value = requestStates.data;

    const requestTasks = await TasksRepository.getByProject(project.id!);
    if (requestTasks.status !== 200) return;
    allTasks.value = requestTasks.data;

    const requestCategories = await CategoriesRepository.getAll();
    if (requestCategories.status !== 200) return;
    allCategories.value = requestCategories.data;
}

function showTaskDetail(task: Task) {
    selectedTask.value = task;
    windowStates.value.taskDetail = true;
}
</script>

<template>
    <AddTask v-if="windowStates.addTask" :project="project" @back="refreshPage" />
    <TaskDetail v-else-if="windowStates.taskDetail" :project="project" :task="selectedTask!" @back="refreshPage" />

    <section v-else>
        <Tab :subtitle=title @back="emit('back')" />

        <Button text="Nouvelle tâche" @click="windowStates.addTask = true" />

        <table>
            <tr>
                <th v-for="state in allStates">{{ state.name }}</th>
            </tr>

            <tr>
                <td v-for="state in allStates">
                    <div class="taskRow" v-for="task in allTasks">
                        <div v-for="category in allCategories">
                            <p class="taskElement" :style="{ background: category.color }"
                                @click="() => showTaskDetail(task)"
                                v-if="task.stateId === state.id && task.categoryId === category.id">
                                {{ task.title }}
                            </p>
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </section>
</template>


<style lang="css" scoped>
@import "./tasksWindow.css";
</style>
