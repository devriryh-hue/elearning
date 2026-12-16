<script setup lang="ts">
import { useAttemptStore } from '~/stores/attempt'

definePageMeta({
  layout: 'home',
  middleware: ['auth']
})

const attemptStore = useAttemptStore()

const attemptId = attemptStore.attempt.id

if (attemptId == null) {
  await navigateTo('/competence/ind')
}
</script>

<template>
  <QuizzesAttemptResult
    v-if="attemptId != null"
    :attempt-id="Number(attemptId)"
  />
</template>