<script setup lang="ts">
const props = defineProps({
    selected: {
        type: Object
    },
    selectedId: Number
})

const router = useRouter()
</script>
<template>
    <div v-if="selected" class="card p-3">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">{{ selected.title }}</h4>
            <NuxtLink :to="`/goals/${selected.id}`" class="btn btn-outline-secondary btn-sm">
              Détail complet
            </NuxtLink>
          </div>

          <div class="row g-4">
            <div class="col-12 col-lg-6">
              <h6>Évolution sur 8 semaines</h6>
              <ClientOnly>
                <GoalEvolutionChart :points="selected.evolution" />
              </ClientOnly>
            </div>

            <div class="col-12 col-lg-6">
              <h6>Effort contre besoin</h6>
              <ClientOnly>
                <EffortChart :items="selected.courses" />
              </ClientOnly>
            </div>
          </div>

          <h6 class="mt-4">Points faibles</h6>
          <p v-if="!selected.weak.length" class="text-muted mb-0">Rien à signaler.</p>
          <ul v-else class="list-group list-group-flush">
            <li v-for="l in selected.weak" :key="l.lesson_id"
              class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <div class="fw-bold">{{ l.title }}</div>
                <small class="text-muted">{{ l.course }} · {{ goalReason(l) }}</small>
              </div>
              <div class="forBadge">
                <div class="mb-1">
                  <span class="badge" :class="GOAL_STATUS[l.status].cls">
                    <span class="icone_back">
                      <Icon name="mdi:alarm-snooze" />{{ GOAL_STATUS[l.status].label }}
                    </span>
                  </span>
                </div>
                <div class="mb-1">
                  <span class="badge commencer" @click="commencer(l.course_id, l.lesson_id)">
                    <span class="icone_back">
                      <Icon name="solar:alarm-play-bold" />
                      Faire le test!
                    </span>
                  </span>
                </div>
                <div class="mb-1">
                  <span class="badge commencer" @click="performer(l.course_id, l.lesson_id)">
                    <span class="icone_back">
                      <Icon name="solar:alarm-play-bold" />
                      Performe!
                    </span>
                  </span>
                </div>
                <div class="mb-1">
                  <span @click="router.push(`/home/lessons/${l.lesson_id}/quiz`)" class="badge voir">
                    <span class="icone_back">
                      <Icon name="mdi:account-school-outline" />
                      Voir lessons
                    </span>
                  </span>
                </div>
              </div>
            </li>
          </ul>
        </div>
</template>