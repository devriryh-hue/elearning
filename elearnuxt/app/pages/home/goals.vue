<!-- app/pages/home/goals.vue -->
<script setup lang="ts">
const { $api } = useNuxtApp()
definePageMeta({
  layout: 'home',
  middleware: ['auth']
})
const { data, pending, error } = await useAsyncData(
  'dashboard-goals',
  () => $api('/dashboard/goals'),
  { server: false },
)

const selectedId = ref<number | null>(null)

// Sélectionne le premier objectif par défaut
watchEffect(() => {
  if (data.value?.goals?.length && selectedId.value === null) {
    selectedId.value = data.value.goals[0].id
  }
})

const selected = computed(() =>
  data.value?.goals.find((g: any) => g.id === selectedId.value),
)


const changeSelect= (gId: number)=>{
  selectedId.value = gId
  console.log("changeSelect id ic", selectedId.value)
}
</script>

<template>
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">Mes objectifs</h2>
      <NuxtLink to="/goals/new" class="btn btn-primary">Nouvel objectif</NuxtLink>
    </div>

    <p v-if="pending">Chargement…</p>
    <p v-else-if="error" class="text-danger">Impossible de charger le tableau de bord.</p>

    <template v-else-if="data">
      <p v-if="!data.goals.length" class="text-muted">
        Aucun objectif pour le moment. Crée-en un pour suivre ta progression.
      </p>

      <template v-else>
        <!-- Résumé -->
        <GoalResume :data="data">
        </GoalResume>

        <!-- À faire aujourd'hui -->
        <GoalToday :data="data"></GoalToday>

        <!-- Cartes des objectifs -->
        <GoalCard :data="data" @changeSelectedId="changeSelect" :selectedId="selectedId"></GoalCard>

        <!-- Détail de l'objectif sélectionné -->
        <GoalSelectedDetails :selected="selected" ></GoalSelectedDetails>
      </template>
    </template>
  </div>
</template>