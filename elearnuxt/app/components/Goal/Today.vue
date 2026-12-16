<script setup lang="ts">
const props = defineProps({
  data: {
    type: Object
  },
  selectedId: Number
})
const router = useRouter()
</script>
<template>
    <div class="card p-3 mb-4">
          <h5>À faire aujourd'hui</h5>
          <p v-if="!data.today.length" class="text-muted mb-0">Rien d'urgent, bravo !</p>
          <ul v-else class="list-group list-group-flush">
            <li v-for="l in data.today" :key="l.lesson_id"
              class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <div class="fw-bold">{{ l.title }}</div>
                <small class="text-muted">
                  {{ l.course }} · {{ l.goal }} · {{ goalReason(l) }}
                </small>
              </div>
              <div class="forBadge">
                <div class="mb-1">
                  <span class="badge" :class="GOAL_STATUS[l.status].cls">
                    <span class="icone_back" >
                      <Icon name="mdi:alarm-snooze" />{{ GOAL_STATUS[l.status].label }}
                    </span>
                  </span>
                </div>
                <div class="mb-1">
                  <span class="badge commencer" @click="commencer(l.course_id, l.lesson_id)">
                    <span class="icone_back" >
                      <Icon name="solar:alarm-play-bold" /> 
                    Faire le test
                    </span>
                  </span>
                </div>
                <div class="mb-1">
                  <span class="badge commencer" @click="performer(l.course_id, l.lesson_id)">
                    <span class="icone_back" >
                      <Icon name="solar:alarm-play-bold" /> 
                    Performe!
                    </span>
                  </span>
                </div>
                <div class="mb-1">
                  <span @click="router.push(`/home/lessons/${l.lesson_id}/quiz`)" class="badge voir">
                     <span class="icone_back" >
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