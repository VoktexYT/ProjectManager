<script setup lang="ts">
/*
 * @author Ubert Guertin
 */

import { ref, onMounted } from "vue";
import { CollaboratorsRepository } from "./collaborators.repository";
import type { Collaborator } from "@/core/types";

// Composants
import AddCollaborator from "./AddCollaborator.vue";
import Tab from "@/components/ui/Tab.vue";
import Button from "@/components/ui/Button.vue";


// Events
const emit = defineEmits(['back'])

onMounted(async () => {
    await fillTableAllCollaborator();
});


const collaborators = ref<Collaborator[]>();

async function fillTableAllCollaborator() {
    try {
        const values = await CollaboratorsRepository.getAll();

        if (values.status === 200) {
            collaborators.value = values.data;
        }
    } catch (err) {
        console.error(err);
    }
}

const pageStates = ref({
    addColaborator: false
});

function refreshPage() {
    pageStates.value.addColaborator = false;
    fillTableAllCollaborator()
}

</script>

<template>
    <AddCollaborator v-if="pageStates.addColaborator" @back="refreshPage" />

    <section v-else id="collaboratorSection">
        <Tab subtitle="Collaborateurs" @back="emit('back')" />

        <table>
          <!-- JOEL> -1: Manque thead et tbody -->
            <tr>
                <th>Identifiant</th>
                <th>Prenom</th>
                <th>Nom</th>
                <th>Couriel</th>
            </tr>

            <tr v-for="collaborator in collaborators">
                <td v-for="element in Object.values(collaborator)">
                    {{ element }}
                </td>
            </tr>
        </table>

        <Button text="Nouveau collbaorateur" @click="pageStates.addColaborator = true" />
    </section>
</template>


<style scoped lan="css">
@import "./collaborator.css";
</style>
