<script setup lang="ts">
const props = defineProps({
  selected: {
    type: Object
  },
  selectedId: Number
})
console.log("selected", props.selected)
const router = useRouter()

const showMastered = ref(false)   // false = les leçons maîtrisées sont masquées

// Pour chaque cours, on prépare la liste des leçons à afficher,
// et on retire les cours qui n'ont plus rien à montrer.
const coursesToShow = computed(() =>
  (props.selected?.courses ?? [])
    .map((c: any) => ({
      ...c,
      visibleLessons: showMastered.value
        ? c.lessons
        : c.lessons.filter((l: any) => l.status !== 'mastered'),
    }))
    .filter((c: any) => c.visibleLessons.length > 0),
)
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

    <div>
      <h6 class="mt-4 pointfaibles">Points faibles</h6>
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
    <div>
      <div class="form-check form-switch mt-3 boutonaffichetout">
        <input id="showMastered" v-model="showMastered" class="form-check-input" type="checkbox" role="switch">
        <label class="form-check-label" for="showMastered">Afficher aussi les leçons maîtrisées</label>
      </div>

      <p v-if="!coursesToShow.length" class="text-muted mt-3">
        Tout est maîtrisé, rien à travailler ici 🎉
      </p>

      <div v-for="cor in coursesToShow" :key="cor.course_id">
        <h6 class="mt-4 coursepointfaible">Cours: {{ cor.title }}</h6>
        <ul class="list-group list-group-flush">
          <li v-for="les in cor.visibleLessons" :key="les.lesson_id"
            class="list-group-item d-flex justify-content-between align-items-center">
            <div>
              <div class="fw-bold">{{ les.title }}</div>
              <small class="text-muted">{{ goalReason(les) }}</small>
            </div>

            <div class="forBadge">
              <div class="mb-1">
                <span class="badge" :class="GOAL_STATUS[les.status].cls">
                  <span class="icone_back">
                    <Icon name="mdi:alarm-snooze" />{{ GOAL_STATUS[les.status].label }}
                  </span>
                </span>
              </div>
              <div class="mb-1">
                <span class="badge commencer" @click="commencer(cor.course_id, les.lesson_id)">
                  <span class="icone_back">
                    <Icon name="solar:alarm-play-bold" />
                    Faire le test!
                  </span>
                </span>
              </div>
              <div class="mb-1">
                <span class="badge commencer" @click="performer(cor.course_id, les.lesson_id)">
                  <span class="icone_back">
                    <Icon name="solar:alarm-play-bold" />
                    Performe!
                  </span>
                </span>
              </div>
              <div class="mb-1">
                <span @click="router.push(`/home/lessons/${les.lesson_id}/quiz`)" class="badge voir">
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
    </div>
  </div>
</template>
<style scoped>
.pointfaibles,.coursepointfaible {
  padding: 5px;
}
.coursepointfaible {
  background-color:var(--couleur-secondaire);
}
.pointfaibles {
  background-color:var(--couleur-principale);
}
.boutonaffichetout{
      border-top: 3px solid var(--couleur-principale);
    border-bottom: 3px solid var(--couleur-principale);
}
.boutonaffichetout>label{
  color: var(--couleur-principale);
}
</style>
