<!-- components/Quizzes/MatchingQuiz.vue -->
<script setup lang="ts">
import MatchingQuestion from './MatchingQuestion.vue'
import { useQuiz } from '~/composables/useQuiz'

const props = defineProps<{ quiz: any; attemptId: number }>()
const emit = defineEmits<{ (e: 'submit', payload: any): void }>()

const { saveMatching } = useQuiz()

const answers = ref<Record<string, string>>({})
const result = ref<any>(null)
const alreadyAnswered = ref(false)
const errorMsg = ref('')
const sending = ref(false)

const complete = computed(
  () => Object.keys(answers.value).length === props.quiz.lefts.length,
)

const validate = async () => {
  errorMsg.value = ''
  sending.value = true
  //console.log("props.quiz", props.quiz)
  //console.log("answers.value", answers.value)
  //NE PAS EFFACER
  try {
    result.value = await saveMatching(props.attemptId, props.quiz.id, answers.value)
  } catch (e: any) {
    const status = e?.response?.status ?? e?.statusCode
    errorMsg.value = e?.data?.message ?? 'Impossible d\'enregistrer la réponse.'
    // 409 : question déjà répondue (ou tentative terminée) -> on laisse passer à la suite
    if (status === 409) alreadyAnswered.value = true
  } finally {
    sending.value = false
  }
}

const next = () => emit('submit', { type: 'matching' })
</script>

<template>
  <div>
    <h5 class="mb-3">{{ quiz.question }}</h5>

    <MatchingQuestion
      v-model="answers"
      :lefts="quiz.lefts"
      :rights="quiz.rights"
      :disabled="!!result || alreadyAnswered"
      :result="result?.details"
    />

    <p v-if="errorMsg" class="text-danger mt-2">{{ errorMsg }}</p>

    <div v-if="result" class="mt-3">
      <strong>{{ result.correct }} / {{ result.total }} paires correctes</strong>
      <ul class="mt-2 mb-0">
        <li v-for="s in result.solution" :key="s.left_id">{{ s.left }} → {{ s.right }}</li>
      </ul>
    </div>

    <div class="mt-3">
      <button
        v-if="!result && !alreadyAnswered"
        class="btn btn-primary"
        :disabled="!complete || sending"
        @click="validate"
      >
        {{ sending ? 'Envoi…' : 'Valider' }}
      </button>

      <button v-else class="btn btn-primary" @click="next">Suivant</button>
    </div>
  </div>
</template>