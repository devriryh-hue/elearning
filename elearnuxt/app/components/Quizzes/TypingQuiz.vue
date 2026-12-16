<!-- components/Quizzes/TypingQuiz.vue -->
<script setup lang="ts">
import { useQuiz } from '~/composables/useQuiz'

const props = defineProps<{ quiz: any; attemptId: number }>()
const emit = defineEmits<{ (e: 'submit', payload: any): void }>()

const { saveTyping } = useQuiz()

const answer = ref('')
const result = ref<any>(null)
const alreadyAnswered = ref(false)
const errorMsg = ref('')
const sending = ref(false)
const input = ref<HTMLInputElement | null>(null)

// Réinitialise l'état quand on passe à une autre question
watch(
  () => props.quiz?.id,
  () => {
    answer.value = ''
    result.value = null
    alreadyAnswered.value = false
    errorMsg.value = ''
    nextTick(() => input.value?.focus())
  },
  { immediate: true },
)

onMounted(() => input.value?.focus())

const canValidate = computed(() => answer.value.trim().length > 0 && !sending.value)

const validate = async () => {
  if (!canValidate.value || result.value || alreadyAnswered.value) return
  errorMsg.value = ''
  sending.value = true
  try {
    result.value = await saveTyping(props.attemptId, props.quiz.id, answer.value)
  } catch (e: any) {
    const status = e?.response?.status ?? e?.statusCode
    errorMsg.value = e?.data?.message ?? 'Impossible d\'enregistrer la réponse.'
    if (status === 409) alreadyAnswered.value = true
  } finally {
    sending.value = false
  }
}

const next = () => emit('submit', { type: 'typing' })
</script>

<template>
  <div>
    <h5 class="mb-3">{{ quiz.question }}</h5>

    <div class="terminal" :class="{ ok: result?.correct === true, ko: result?.correct === false }">
      <span class="prompt" aria-hidden="true">$</span>
      <input
        ref="input" v-model="answer" type="text" class="cmd"
        :disabled="!!result || alreadyAnswered"
        autocomplete="off" autocapitalize="off" autocorrect="off" spellcheck="false"
        maxlength="500" placeholder="Tape ta réponse…" aria-label="Ta réponse"
        @keydown.enter.prevent="validate"
      />
    </div>

    <p v-if="errorMsg" class="text-danger mt-2">{{ errorMsg }}</p>

    <div v-if="result" class="mt-3">
      <strong>{{ result.correct ? '✅ Bonne réponse !' : '❌ Pas tout à fait.' }}</strong>
      <p class="mb-1 mt-2 small text-muted">
        {{ result.accepted.length > 1 ? 'Réponses acceptées :' : 'Réponse attendue :' }}
      </p>
      <ul class="mb-0">
        <li v-for="(a, i) in result.accepted" :key="i"><code>{{ a }}</code></li>
      </ul>
    </div>

    <div class="mt-3">
      <button
        v-if="!result && !alreadyAnswered"
        class="btn btn-primary" :disabled="!canValidate" @click="validate"
      >
        {{ sending ? 'Envoi…' : 'Valider' }}
      </button>
      <button v-else class="btn btn-primary" @click="next">Suivant</button>
    </div>
  </div>
</template>

<style scoped>
.terminal {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  padding: 0.7rem 0.9rem;
  background: #1e1e2e;
  border: 2px solid #1e1e2e;
  border-radius: 8px;
  font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
}
.terminal.ok { border-color: #27ae60; }
.terminal.ko { border-color: #dc3545; }
.prompt { color: #50fa7b; font-weight: 700; }
.cmd {
  flex: 1;
  min-width: 0;
  background: transparent;
  border: 0;
  outline: 0;
  color: #f8f8f2;
  font: inherit;
  font-size: 16px;          /* évite le zoom automatique sur iOS */
}
.cmd::placeholder { color: #6272a4; }
.cmd:disabled { color: #f8f8f2; opacity: 1; }
</style>