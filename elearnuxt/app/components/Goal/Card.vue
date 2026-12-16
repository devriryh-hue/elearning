<script setup lang="ts">
const props = defineProps({
  data: { type: Object, default: null },
  selectedId: { type: Number, default: null },
})

const emit = defineEmits(['changeSelectedId'])

// Se recalcule tout seul à chaque changement du filtre (pas besoin de watch)
const goals = computed(() =>
  (props.data?.goals ?? []).filter((g: any) => !g.mastered),
)

const changeSelectedId = (id: number) => emit('changeSelectedId', id)
</script>

<template>
  <div v-if="goals.length" class="goal-card">
    <div class="containe-card-goal">
      <div class="row g-3 mb-4 flex-nowrap">
        <div v-for="g in goals" :key="g.id" class="col-12 col-md-6 col-lg-4 item-goal-card">
          <div class="card p-3 h-100" role="button"
            :class="g.id === selectedId ? 'border-2 border-primary' : ''"
            @click="changeSelectedId(g.id)">
            <h6 class="d-flex justify-content-between align-items-start gap-2">
              {{ g.title }}
              <CategoryBadge :category="g.category" />
            </h6>

            <div class="progress mb-2">
              <div class="progress-bar" :style="{ width: g.progress + '%' }">{{ g.progress }}%</div>
            </div>

            <ClientOnly>
              <GoalSparkline :points="g.evolution" />
            </ClientOnly>

            <div class="d-flex justify-content-between small mt-2">
              <span :class="trendClass(g.trend)">{{ trendText(g.trend) }} sur 7 j</span>
              <span :class="g.days_left !== null && g.days_left < 0 ? 'text-danger' : 'text-muted'">
                {{ goalDeadlineByDevRiryh(g.days_left, g.progress) }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>