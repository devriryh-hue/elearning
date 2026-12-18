<!-- app/pages/dashboard/goals.vue -->
<script setup lang="ts">
const { $api } = useNuxtApp()

definePageMeta({
  layout: 'dashboard',
  middleware: ['auth']
})


const { data, pending, error } = await useAsyncData(
  'dashboard-goals',
  () => $api('/dashboard/goals'),
  { server: false },
)

// 1. états
const selectedId = ref<number | null>(null)
const categoryFilter = ref<number | null>(null)   // null = toutes, 0 = sans catégorie

// 2. objectifs filtrés
const filteredGoals = computed(() => {
  const goals = data.value?.goals ?? []
  if (categoryFilter.value === null) return goals
  return goals.filter((g: any) => (g.category?.id ?? 0) === categoryFilter.value)
})

// ce que reçoivent GoalCard et GoalCardMastered : mêmes données, objectifs filtrés
const filteredData = computed(() =>
  data.value ? { ...data.value, goals: filteredGoals.value } : null
)

// 3. sélection : garde l'objectif choisi s'il est encore visible, sinon prend le premier
watch(
  filteredGoals,
  (list) => {
    if (!list.some((g: any) => g.id === selectedId.value)) {
      selectedId.value = list[0]?.id ?? null
    }
  },
  { immediate: true },
)

const selected = computed(
  () => filteredGoals.value.find((g: any) => g.id === selectedId.value) ?? null,
)

const changeSelect = (id: number) => { selectedId.value = id }

const chipStyle = (c: any) => {
  const active = categoryFilter.value === (c.id ?? 0)
  return {
    border: `1px solid ${c.color}`,
    backgroundColor: active ? c.color : 'transparent',
    color: active ? readableTextColor(c.color) : c.color,
  }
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

        <!-- Filtres par catégorie -->
        <div class="d-flex flex-wrap gap-2 mb-4">
          <button type="button" class="btn btn-sm" :class="categoryFilter === null ? 'btn-dark' : 'btn-outline-dark'"
            @click="categoryFilter = null">
            Toutes ({{ data.goals.length }})
          </button>

          <button v-for="c in data.categories" :key="c.id ?? 0" type="button" class="btn btn-sm" :style="chipStyle(c)"
            @click="categoryFilter = c.id ?? 0">
            {{ c.name }} · {{ c.count }} · {{ c.average_progress }}%
          </button>
        </div>
        <!-- À faire aujourd'hui (toutes catégories) -->
        <GoalToday :data="data" />

        <template v-if="filteredGoals.length">
          <div>
            <div>
              <GoalCard :data="filteredData" :category="categoryFilter" :selectedId="selectedId"
                @changeSelectedId="changeSelect" />

            </div>
            <div>

              <GoalCardMastered :data="filteredData" :category="categoryFilter" :selectedId="selectedId"
                @changeSelectedId="changeSelect" />
            </div>
          </div>
        </template>
        <p v-else class="text-muted">Aucun objectif dans cette catégorie.</p>

        <!-- Détail de l'objectif sélectionné -->
        <GoalSelectedDetails v-if="selected" :selected="selected" />
      </template>
    </template>
  </div>
</template>
<style>
.containe-card-goal{
  width: 1250px;
    overflow-x: scroll;
}
</style>