<script setup lang="ts">
const props = defineProps({
  data: {
    type: Object
  },
  selectedId: Number
})
</script>
<template>
    <div class="row g-3 mb-4">
          <div class="col-6 col-md-3">
            <div class="card text-center p-3">
              <div class="fs-3 fw-bold">{{ data.summary.active }}</div>
              <small>Objectifs actifs</small>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="card text-center p-3">
              <div class="fs-3 fw-bold">{{ data.summary.average_progress }}%</div>
              <small>Progression moyenne</small>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="card text-center p-3">
              <div class="fs-3 fw-bold">{{ data.summary.mastered }}</div>
              <small>Maîtrisés</small>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="card text-center p-3" :class="{ 'border-danger': data.summary.late > 0 }">
              <div class="fs-3 fw-bold" :class="{ 'text-danger': data.summary.late > 0 }">
                {{ data.summary.late }}
              </div>
              <small>En retard </small>
            </div>
          </div>
        </div>
</template>