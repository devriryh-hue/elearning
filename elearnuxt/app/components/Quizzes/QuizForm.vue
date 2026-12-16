<!-- QuizForm.vue -->
<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue'
import { useGetAll } from '~/composables/useGetAll'

import { useQuizImages } from '~/composables/useQuizImages'
const { getAll } = useGetAll('allLessons')

const props = defineProps({
  quiz: {
    type: Object,
    default: () => ({
      question: '',
      note: '',
      type: 'single',
      options: [],
      position: 0,
      next_position: 0,
      points: 0,
      lesson_id: null
    })
  },
  idlesson: {
    type: [Number, String],
    default: null
  },
})

const emit = defineEmits(['submit', 'create'])

//const maxItems = 12
const MAX_BY_TYPE: Record<string, number> = { matching: 8, ordering: 12, typing: 10 }
const maxItems = computed(() => MAX_BY_TYPE[form.value.type] ?? Infinity)
const canAdd = computed(() => isSingle.value || form.value.options.length < maxItems.value)

const TYPES = [
  { value: 'single', label: 'Choix de réponses' },
  { value: 'matching', label: 'Relier les réponses' },
  { value: 'ordering', label: 'Remettre dans l\'ordre' },
  { value: 'typing', label: 'Réponse à taper' },
]

// options peut arriver en tableau ou en chaîne JSON
const toList = (v: any): any[] => {
  if (Array.isArray(v)) return v
  if (typeof v === 'string') {
    try {
      const p = JSON.parse(v)
      return Array.isArray(p) ? p : []
    } catch {
      return []
    }
  }
  return []
}

const emptyOptions = (type: string): any[] => {
  if (type === 'matching') return [{ left: '', right: '' }, { left: '', right: '' }]
  if (type === 'ordering') return ['', '']
  if (type === 'typing') return ['']
  return []
}

const lessons = ref()
onMounted(async () => {
  lessons.value = await getAll()
})

const isEdit = computed(() => !!props.quiz?.id)
console.log('isEdit', isEdit.value)
const form = ref({
  question: props.quiz.question,
  note: props.quiz.note,
  type: props.quiz.type ?? 'single',
  options: toList(props.quiz.options),
  position: props.quiz.position,
  next_position: props.quiz.next_position,
  points: props.quiz.points,
  lesson_id: props.idlesson ? Number(props.idlesson) : (props.quiz.lesson_id ? Number(props.quiz.lesson_id) : null)
})

const typeLabel = computed(() => TYPES.find((t) => t.value === form.value.type)?.label)

// Nouveau quiz : changer de type repart d'un modèle d'options adapté
watch(
  () => form.value.type,
  (t, old) => {
    if (isEdit.value || t === old) return
    form.value.options = emptyOptions(t)
  }
)

const isSingle = computed(() => form.value.type === 'single')
const minItems = computed(() => (form.value.type === 'typing' ? 1 : 2))
//const canAdd = computed(() => isSingle.value || form.value.options.length < maxItems.value)
//const canRemove = computed(() => isSingle.value || form.value.options.length > 2)
const canRemove = computed(() => isSingle.value || form.value.options.length > minItems.value)
const addOption = () => {
  if (!canAdd.value) return
  if (form.value.type === 'matching') form.value.options.push({ left: '', right: '' })
  else if (form.value.type === 'ordering') form.value.options.push('')
  else if (form.value.type === 'typing') form.value.options.push('')
  else form.value.options.push({ text: '', correct: false })
}

const removeOption = (index: number) => {
  if (!canRemove.value) return
  form.value.options.splice(index, 1)
}

const moveOption = (index: number, delta: number) => {
  const to = index + delta
  const list = form.value.options
  if (to < 0 || to >= list.length) return
  const [x] = list.splice(index, 1)
  list.splice(to, 0, x)
}

// Contrôle rapide avant envoi (le serveur revalide de toute façon)
const error = ref('')
const validate = (): string => {
  const o = form.value.options
  if (form.value.type === 'matching') {
    if (o.length < 2) return 'Il faut au moins 2 paires.'
    if (o.some((p: any) => !String(p?.left ?? '').trim() || !String(p?.right ?? '').trim()))
      return 'Chaque paire doit avoir un élément à gauche et une réponse à droite.'
  }
  if (form.value.type === 'ordering') {
    if (o.length < 2) return 'Il faut au moins 2 étapes.'
    if (o.some((s: any) => !String(s ?? '').trim())) return 'Aucune étape ne doit être vide.'
  }
  if (form.value.type === 'typing') {
    if (form.value.options.length < 1) return 'Il faut au moins une réponse acceptée.'
    if (form.value.options.some((a: any) => !String(a ?? '').trim()))
      return 'Aucune réponse acceptée ne doit être vide.'
  }
  return ''
}

const submit = () => {
  error.value = validate()
  if (error.value) return
  emit('submit', form.value)
}
const create = () => {
  error.value = validate()
  if (error.value) return
  emit('create', form.value)
}

const ilcopie = ref(false)
watch(
  () => form.value.lesson_id,
  (lesson_id) => {
    if (lesson_id != props.idlesson) {
      ilcopie.value = true
    }
  },
  { immediate: true }
)
const { uploadQuizImage, deleteQuizOptionImage, deleteQuizQuestionImage } = useQuizImages()

const questionImageUrl = ref<string | null>(props.quiz.question_image_url ?? null)
const optionUrls = ref<Record<string, string>>({ ...(props.quiz.option_image_urls ?? {}) })
const uploading = ref(false)
const imageError = ref('')

const pickedFile = (e: Event) => (e.target as HTMLInputElement).files?.[0] ?? null
const resetInput = (e: Event) => { (e.target as HTMLInputElement).value = '' }

const onQuestionImage = async (e: Event) => {
  const file = pickedFile(e)
  if (!file || !props.quiz?.id) return
  imageError.value = ''
  uploading.value = true
  try {
    const res = await uploadQuizImage(props.quiz.id, file, 'question_image')
    questionImageUrl.value = res.url
  } catch (err: any) {
    imageError.value = err?.data?.message ?? 'Impossible d\'envoyer l\'image.'
  } finally {
    uploading.value = false
    resetInput(e)
  }
}

const clearQuestionImage = async () => {
  await deleteQuizQuestionImage(props.quiz.id)
  questionImageUrl.value = null
}

const onOptionImage = async (e: Event, index: number) => {
  const file = pickedFile(e)
  if (!file || !props.quiz?.id) return
  imageError.value = ''
  uploading.value = true
  try {
    const res = await uploadQuizImage(props.quiz.id, file, 'option_images')
    optionUrls.value[String(res.id)] = res.url

    const opt = form.value.options[index]
    opt.image_id = res.id
    // le texte sert d'identifiant et doit rester neutre : on le remplit s'il est vide
    if (!String(opt.text ?? '').replace(/<[^>]*>/g, '').trim()) opt.text = `Image ${index + 1}`
  } catch (err: any) {
    imageError.value = err?.data?.message ?? 'Impossible d\'envoyer l\'image.'
  } finally {
    uploading.value = false
    resetInput(e)
  }
}

const clearOptionImage = async (index: number) => {
  const opt = form.value.options[index]
  if (!opt?.image_id) return
  await deleteQuizOptionImage(props.quiz.id, opt.image_id)
  delete optionUrls.value[String(opt.image_id)]
  opt.image_id = null
}
</script>

<template>
  <form @submit.prevent="submit">
    <!-- Type de question -->
    <div class="form-group">
      <label class="form-label">Type de question:</label>
    </div>
    <div class="form-group mb-2">
      <select v-if="!isEdit" v-model="form.type">
        <option v-for="t in TYPES" :key="t.value" :value="t.value">{{ t.label }}</option>
      </select>
      <span v-else>
        <span class="badge bg-info text-dark">{{ typeLabel }}</span>
        <small class="text-muted ms-2">Le type ne peut pas être modifié.</small>
      </span>
    </div>

    <div class="form-group">
      <label for="users" class="form-label">
        Leçon:
      </label>
    </div>
    <div class="form-group mb-2">
      <select v-model="form.lesson_id" id="">
        <option v-for="lesson in lessons" :value="lesson.id">
          {{ lesson.title }}
        </option>
      </select>
    </div>

    <div class="form-group">
      <label for="points" class="form-label">
        Points:
      </label>
    </div>
    <div class="form-group mb-2">
      <input v-model="form.points" type="number" class="form-control" placeholder="Points">
    </div>

    <div class="form-group">
      <label for="question" class="form-label">
        Question:
      </label>
    </div>
    <div class="form-group mb-2">
      <TipRichEditor v-model="form.question" />
      <div v-if="isEdit" class="form-group mb-3">
        <label class="form-label">Image de la question (facultative) :</label>
        <div v-if="questionImageUrl" class="mb-2">
          <img :src="questionImageUrl" alt="Illustration de la question" style="max-width: 240px; max-height: 180px;">
          <PersonMybutton type="button" @click="clearQuestionImage" style="background-color: red;">
            Retirer l'image
          </PersonMybutton>
        </div>
        <input type="file" accept="image/jpeg,image/png,image/webp" class="form-control" :disabled="uploading"
          @change="onQuestionImage">
      </div>
      <p v-else class="text-muted small">
        Enregistre d'abord la question pour pouvoir lui ajouter des images.
      </p>
      <p v-if="imageError" class="text-danger">{{ imageError }}</p>
    </div>
    <div class="form-group">
      <label for="note" class="form-label">
        Note:
      </label>
    </div>
    <div class="form-group mb-2">
      <TipRichEditor v-model="form.note" />
    </div>

    <!-- Question simple (inchangé) -->
    <div v-if="form.type === 'single'" class="form-group mb-2">
      <div v-for="(option, index) in form.options" :key="index" class="mb-2">
        <TipRichEditor class="form-control mb-1" v-model="option.text" />

        <label>
          <input type="checkbox" v-model="option.correct">
          Bonne réponse
        </label>
        
        <div v-if="isEdit" class="mb-1">
          <!--  -->
          <div v-if="option.image_id && optionUrls[option.image_id]" class="mb-1">
            <img :src="optionUrls[option.image_id]" alt="Image de l'option" style="max-height: 100px;">
            <button type="button" class="btn btn-sm btn-outline-danger ms-2" @click="clearOptionImage(index)">
              Retirer l'image
            </button>
          </div>
          <input type="file" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm"
            :disabled="uploading" @change="onOptionImage($event, index)">
        </div>
        <PersonMybutton type="button" @click="removeOption(index)" style="background-color: red;">
          Supprimer
        </PersonMybutton>
      </div>

      <PersonMybutton type="button" @click="addOption" style="background-color: green;">
        Ajouter une option
      </PersonMybutton>
    </div>

    <!-- Relier les réponses -->
    <div v-else-if="form.type === 'matching'" class="form-group mb-2">
      <p class="text-muted small">
        Chaque ligne est une paire : l'élément à gauche et sa bonne réponse à droite.
        Les réponses sont mélangées automatiquement pour l'étudiant ({{ maxItems }} paires maximum).
      </p>

      <div v-for="(pair, index) in form.options" :key="index" class="row g-2 mb-2 align-items-center">
        <div class="col">
          <input v-model="pair.left" class="form-control" placeholder="Élément (gauche)">
        </div>
        <div class="col-auto">→</div>
        <div class="col">
          <input v-model="pair.right" class="form-control" placeholder="Réponse (droite)">
        </div>
        <div class="col-auto">
          <PersonMybutton type="button" :disabled="!canRemove" @click="removeOption(index)"
            style="background-color: red;">
            Supprimer
          </PersonMybutton>
        </div>
      </div>

      <PersonMybutton v-if="canAdd" type="button" @click="addOption" style="background-color: green;">
        Ajouter une paire
      </PersonMybutton>
    </div>

    <!-- Remettre dans l'ordre -->
    <div v-else-if="form.type === 'ordering'" class="form-group mb-2">
      <p class="text-muted small">
        Écris les étapes <strong>dans le bon ordre</strong>. Elles sont mélangées automatiquement
        pour l'étudiant ({{ maxItems }} étapes maximum).
      </p>

      <div v-for="(step, index) in form.options" :key="index" class="row g-2 mb-2 align-items-center">
        <div class="col-auto fw-bold">{{ index + 1 }}.</div>
        <div class="col">
          <input v-model="form.options[index]" class="form-control" placeholder="Étape">
        </div>
        <div class="col-auto">
          <button type="button" class="btn btn-sm btn-light" :disabled="index === 0" aria-label="Monter"
            @click="moveOption(index, -1)">▲</button>
          <button type="button" class="btn btn-sm btn-light" :disabled="index === form.options.length - 1"
            aria-label="Descendre" @click="moveOption(index, 1)">▼</button>
        </div>
        <div class="col-auto">
          <PersonMybutton type="button" :disabled="!canRemove" @click="removeOption(index)"
            style="background-color: red;">
            Supprimer
          </PersonMybutton>
        </div>
      </div>

      <PersonMybutton v-if="canAdd" type="button" @click="addOption" style="background-color: green;">
        Ajouter une étape
      </PersonMybutton>
    </div>
    <!-- à placer après le bloc ordering -->
    <div v-else-if="form.type === 'typing'" class="form-group mb-2">
      <p class="text-muted small">
        Liste toutes les réponses acceptées, variantes équivalentes comprises
        (par exemple « docker images » et « docker image ls »).
        Les espaces en trop sont ignorés, mais la casse compte. Maximum {{ maxItems }}.
      </p>

      <div v-for="(a, index) in form.options" :key="index" class="row g-2 mb-2 align-items-center">
        <div class="col">
          <input v-model="form.options[index]" class="form-control font-monospace" placeholder="Réponse acceptée">
        </div>
        <div class="col-auto">
          <PersonMybutton type="button" :disabled="!canRemove" @click="removeOption(index)"
            style="background-color: red;">
            Supprimer
          </PersonMybutton>
        </div>
      </div>

      <PersonMybutton v-if="canAdd" type="button" @click="addOption" style="background-color: green;">
        Ajouter une variante
      </PersonMybutton>
    </div>
    <p v-if="error" class="text-danger">{{ error }}</p>

    <div v-if="ilcopie">
      <button type="button" @click="create" class="btn btn-primary">
        Copie vers la leçon
      </button>
    </div>
    <div v-else>
      <button type="submit" class="btn btn-primary">
        Enregistrer
      </button>
    </div>
  </form>
</template>