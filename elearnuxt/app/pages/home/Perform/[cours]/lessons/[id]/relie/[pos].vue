<script setup lang="ts">
const { $api } = useNuxtApp()
const props = defineProps<{ quiz: any }>()   // le payload de matchingPayload()

const answers = ref<Record<string, string>>({})
const result = ref<any>(null)

const complete = computed(() => Object.keys(answers.value).length === props.quiz.lefts.length)

const submit = async () => {
  result.value = await $api(`/quizzes/${props.quiz.id}/matching/check`, {
    method: 'POST',
    body: { pairs: answers.value },
  })
}
</script>

<template>
  <h5>{{ quiz.question }}</h5>
  <MatchingQuestion
    v-model="answers"
    :lefts="quiz.lefts" :rights="quiz.rights"
    :disabled="!!result" :result="result?.details"
  />

  <button v-if="!result" class="btn btn-primary mt-3" :disabled="!complete" @click="submit">
    Valider
  </button>

  <div v-else class="mt-3">
    <strong>{{ result.correct }} / {{ result.total }} paires correctes</strong>
    <ul class="mt-2 mb-0">
      <li v-for="s in result.solution" :key="s.left_id">{{ s.left }} → {{ s.right }}</li>
    </ul>
  </div>
</template>