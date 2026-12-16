<script setup lang="ts">
import { useRoute } from 'vue-router'

definePageMeta({
  layout: 'home',
  middleware: ['auth']
})

const route = useRoute()

const attemptId = Number(route.params.id)

if (!Number.isInteger(attemptId) || attemptId <= 0) {
  await navigateTo('/competence/ind')
}
</script>

<template>
  <QuizzesAttemptResult
    v-if="Number.isInteger(attemptId) && attemptId > 0"
    :attempt-id="attemptId"
  />
</template>