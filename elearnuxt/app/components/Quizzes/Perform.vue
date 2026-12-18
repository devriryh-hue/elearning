<!-- CourseForm.vue -->
<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import MarkdownIt from 'markdown-it'

const md = new MarkdownIt({ html: true, breaks: true, linkify: true })
const renderMarkdown = (content: string) => md.render(content)

const props = defineProps({
  quiz: {
    type: Object,
    default: () => ({ id: null, question: '', options: [], lesson_id: null })
  }
})

const emit = defineEmits(['submit'])

const form = ref({
  selected_answer: null as string | null,
  selected_array: [] as string[]
})

const validated = ref(false) // true = correction affichée
const imageOf = (option: any): string | null =>
  option?.image_id ? (props.quiz.option_image_urls?.[option.image_id] ?? null) : null

const allImages = computed(
  () => shuffledOptions.value.length > 0 && shuffledOptions.value.every((o: any) => imageOf(o))
)
const isMultiple = computed(
  () => props.quiz.options.filter((o: any) => o.correct === true).length > 1
)

const shuffledOptions = ref<any[]>([])
watch(
  () => props.quiz,
  (quiz) => {
    if (quiz) {
      shuffledOptions.value = [...quiz.options].sort(() => Math.random() - 0.5)
      form.value.selected_answer = null
      form.value.selected_array = []
      validated.value = false
    }
  },
  { immediate: true }
)

// Au moins une réponse choisie ?
const hasSelection = computed(() =>
  isMultiple.value
    ? form.value.selected_array.length > 0
    : form.value.selected_answer !== null
)

const isActive = (text: string) =>
  isMultiple.value
    ? form.value.selected_array.includes(text)
    : form.value.selected_answer === text

// Classes de correction (après validation uniquement)
const optionState = (option: any) => {
  if (!validated.value) return {}
  const selected = isActive(option.text)
  return {
    correct: option.correct,                 // bonne réponse (choisie ou non)
    wrong: selected && !option.correct,      // mauvais choix de l'utilisateur
    missed: option.correct && !selected      // bonne réponse oubliée
  }
}

// Le résultat global (utile pour afficher un message)
/*
const isCorrect = computed(() => {
  if (!validated.value) return false
  return props.quiz.options.every((o: any) => o.correct === isActive(o.text))
})
  */
/*
const isCorrect = ref()

watch(validated.value, ()=>{
  console.log("validated value", validated.value)
  if (!validated.value){
    isCorrect.value = false
  }else{
    isCorrect.value = props.quiz.options.every((o: any) => o.correct === isActive(o.text))
  }
  
})
*/
const isCorrect = ref()
watch(
  () => validated.value,
  (validated) => {
    if (validated) {
      //console.log("validated value", validated)
      if (!validated){
        isCorrect.value = false
      }else{
        let cf = props.quiz.options.every((o: any) => o.correct === isActive(o.text))
        ////console.log("le cf", cf)
        isCorrect.value = cf
        //console.log("le isCorrect", isCorrect.value)
      }
    }
  },
  { immediate: true }
)
const validate = () => {
  if (hasSelection.value) validated.value = true
}

const submit = () => {
  const data = new FormData()
  data.append('quiz_id', props.quiz.id)
  
  if (isMultiple.value) {
    form.value.selected_array.forEach((answer) => {
      data.append('selected_answer[]', answer)
    })
  } else {
    data.append('selected_answer', form.value.selected_answer ?? '')
  }
  //réinitialisation
  validated.value =false
  form.value = {}
  shuffledOptions.value = [...props.quiz.options].sort(() => Math.random() - 0.5)
  emit('submit', data, isCorrect.value)
}

// Un seul handler pour le formulaire
const onSubmit = () => {
  if (!validated.value) validate()
  else submit()
}
</script>

<template>
  <form @submit.prevent="onSubmit">
    <TipRichEditor v-model="props.quiz.question" />
    <img v-if="quiz.question_image_url" :src="quiz.question_image_url" alt="Illustration de la question"
      class="question-img" />

    <div :class="{ 'options-grid': allImages }">
      <div v-for="option in shuffledOptions" :key="option.text" class="mb-2">
        <label class="option-response"
          :class="[{ active: isActive(option.text), locked: validated }, optionState(option)]">
          <!-- tes deux <input> et le <span class="radio|checkbox"> : inchangés -->
          <input v-if="isMultiple" type="checkbox" :value="option.text" v-model="form.selected_array"
            :disabled="validated" />
          <input v-else type="radio" :value="option.text" v-model="form.selected_answer" :disabled="validated" />

          <span :class="isMultiple ? 'checkbox' : 'radio'"></span>
          <div class="option-content">
            <img v-if="imageOf(option)" :src="imageOf(option)!" alt="Option en image" class="option-img"
              loading="lazy" />
            <!-- <div v-else v-html="renderMarkdown(option.text)"></div> -->
            <TipRichEditor v-else class="form-control mb-1" v-model="option.text" />
          </div>
        </label>
      </div>
    </div>


    <!-- Message de résultat -->
    <p v-if="validated" class="result" :class="isCorrect ? 'result-ok' : 'result-ko'">
      {{ isCorrect ? '✅ Bonne réponse !' : '❌ Ce n’est pas la bonne réponse.' }}
    </p>

    <PersonMybutton v-if="!hasSelection" disabled class="disabled">
      Valider
    </PersonMybutton>
    <PersonMybutton v-else type="submit" class="voir">
      {{ validated ? 'Continuer' : 'Valider' }}
    </PersonMybutton>
    <div v-if="validated && quiz.note" class="note" v-html="renderMarkdown(quiz.note)"></div>
  </form>
</template>
<style scoped>
.option-response {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 14px;
  border: 2px solid #ddd;
  border-radius: 10px;
  cursor: pointer;
  transition: .2s;
}

.option-response:hover {
  border-color: var(--couleur-principale);
  background: var(--couleur-quaternaire);
}

.option-response input {
  display: none;
}

/* Faux radio */
.radio {
  width: 20px;
  height: 20px;
  border: 2px solid var(--couleur-principale);
  border-radius: 50%;
  position: relative;
}

.checkbox {
  width: 20px;
  height: 20px;
  border: 2px solid var(--couleur-principale);
  border-radius: 5%;
  position: relative;
}

.option-response.active {
  border-color: var(--couleur-principale);
  background: var(--couleur-quaternaire);
}

.option-response.active .radio::after {
  content: "";
  position: absolute;
  width: 10px;
  height: 10px;
  background: var(--couleur-principale);
  border-radius: 50%;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
}

.option-response.active .checkbox::after {
  content: "";
  position: absolute;
  width: 10px;
  height: 10px;
  background: var(--couleur-principale);
  border-radius: 5%;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
}

.option-response.locked {
  cursor: default;
}

.option-response.locked:hover {
  /* évite l'effet hover après validation */
  background: inherit;
}

/* Correction */
.option-response.correct {
  border-color: #22c55e;
  background: #dcfce7;
}

.option-response.wrong {
  border-color: #ef4444;
  background: #fee2e2;
}

.option-response.missed {
  border-style: dashed;
  /* bonne réponse non cochée */
}

.result {
  margin: 12px 0;
  font-weight: 600;
}

.result-ok {
  color: #16a34a;
}

.result-ko {
  color: #dc2626;
}
.options-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
  gap: 12px;
}
.option-img {
  display: block;
  max-width: 100%;
  max-height: 160px;
  margin: 0 auto;
  border-radius: 6px;
}
.question-img {
  display: block;
  max-width: 100%;
  max-height: 260px;
  margin: 12px 0;
  border-radius: 8px;
}
</style>