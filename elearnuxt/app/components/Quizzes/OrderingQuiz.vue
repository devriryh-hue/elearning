<!-- components/Quizzes/OrderingQuiz.vue -->
<script setup lang="ts">
import OrderingQuestion from './OrderingQuestion.vue'
import { useQuiz } from '~/composables/useQuiz'

const props = defineProps<{ quiz: any; attemptId: number }>()
const emit = defineEmits<{ (e: 'submit', payload: any): void }>()

const { saveOrdering } = useQuiz()

const order = ref<string[]>([])
const result = ref<any>(null)
const alreadyAnswered = ref(false)
const errorMsg = ref('')
const sending = ref(false)

// Réinitialise l'état quand on passe à une autre question
watch(
  () => props.quiz?.id,
  () => {
    order.value = (props.quiz?.items ?? []).map((i: any) => i.id)
    result.value = null
    alreadyAnswered.value = false
    errorMsg.value = ''
  },
  { immediate: true },
)

const validate = async () => {
  errorMsg.value = ''
  sending.value = true
  try {
    result.value = await saveOrdering(props.attemptId, props.quiz.id, order.value)
  } catch (e: any) {
    const status = e?.response?.status ?? e?.statusCode
    errorMsg.value = e?.data?.message ?? 'Impossible d\'enregistrer la réponse.'
    if (status === 409) alreadyAnswered.value = true
  } finally {
    sending.value = false
  }
}

const next = () => emit('submit', { type: 'ordering' })
</script>

<template>
  <div>
    <h5 class="mb-3">{{ quiz.question }}</h5>

    <OrderingQuestion
      v-model="order"
      :items="quiz.items"
      :disabled="!!result || alreadyAnswered"
      :result="result?.details"
    />

    <p v-if="errorMsg" class="text-danger mt-2">{{ errorMsg }}</p>

    <div v-if="result" class="mt-3">
      <strong>{{ result.correct }} / {{ result.total }} étapes bien placées</strong>
      <p class="mb-1 mt-2 small text-muted">Bon ordre :</p>
      <ol class="mb-0">
        <li v-for="(s, i) in result.solution" :key="i">{{ s }}</li>
      </ol>
    </div>

    <div class="mt-3">
      <button
        v-if="!result && !alreadyAnswered"
        class="btn btn-primary" :disabled="sending" @click="validate"
      >
        {{ sending ? 'Envoi…' : 'Valider' }}
      </button>
      <button v-else class="btn btn-primary" @click="next">Suivant</button>
    </div>
  </div>
</template>