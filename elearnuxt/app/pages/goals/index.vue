<!-- app/pages/goals/index.vue -->
<script setup lang="ts">
const { list } = useGoals()
const {router} = useRoute()
const { data: goals, pending } = await useAsyncData('goals', () => list(), { server: false })
definePageMeta({
  layout: 'dashboard',
  middleware: ['auth']
})

const updateObjectif=(id:number)=>{
router.push(`/goals/${id}/edit`)
}
</script>

<template>
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">Mes objectifs</h2>
      <NuxtLink to="/goals/new" class="btn btn-primary">Nouvel objectif</NuxtLink>
    </div>

    <p v-if="pending">Chargement…</p>
    <p v-else-if="!goals?.length" class="text-muted">Aucun objectif pour le moment.</p>

    <div class="row g-3">
      <div v-for="g in goals" :key="g.id" class="col-12 col-md-6">
        
          <div class="card p-3 h-100">
            <div class="mb-2"><CategoryBadge :category="g.category" />
            
            </div>
            <h5 class="d-flex justify-content-between">
              {{ g.title }}
              <span v-if="g.mastered" class="badge bg-success">Maîtrisé</span>
              
            </h5>
            <div class="progress mb-2">
              <div class="progress-bar" :style="{ width: g.progress + '%' }">{{ g.progress }}%</div>
            </div>
            <div>
              <small :class="g.days_left !== null && g.days_left < 0 && g.progress < 100 ? 'text-danger' : 'text-muted'">
                            {{ goalDeadlineByDevRiryh(g.days_left, g.progress) }}
              </small>
            </div>
            <div class="realtive">
              <span class="update badge bg-warning">
                <NuxtLink :to="`/goals/${g.id}/edit`" class="text-decoration-none text-reset"><Icon name="tabler:edit" /></NuxtLink>
              </span>
              <span class="update badge see">
                <NuxtLink :to="`/goals/${g.id}/`" class="text-decoration-none text-reset"><Icon name="mdi:eye-check" /></NuxtLink>
              </span>
            </div>
            

          </div>
      </div>
    </div>
  </div>
</template>
<style>
.update {
  float: right;
  margin: 2px;
}
.realtive{
  position:relative;
}
.see{
  background-color: var(--couleur-secondaire);
}
</style>