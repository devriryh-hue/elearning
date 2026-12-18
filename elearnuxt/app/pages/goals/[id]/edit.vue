<!-- edit.vue -->
<script setup lang="ts">
definePageMeta({
  layout: 'dashboard',
  middleware: ['auth']
})

const route = useRoute()
const { $api } = useNuxtApp()
const { get, update, categories: loadCategories } = useGoals()

const { data, pending, error } = await useAsyncData(
  `goal-${route.params.id}`,
  () => get(route.params.id as string),
  { server: false },
)

type CourseSetting = { required_attempts: number; target_percent: number; weight: number }

const goalId = ref<number | null>(null)
const categories = ref<{ id: number; name: string; color: string }[]>([])
const selected = ref<Record<number, CourseSetting>>({})
const errors = ref<Record<string, string[]>>({})
const submitting = ref(false)

const recordselected = ref<Record<number, CourseSetting>>({})

const form = reactive({
  title: '',
  description: '',
  deadline: '',
  goal_category_id: null as number | null,
  refresh_days: 30 as number | string,
})

// Remplit le formulaire dès que l'objectif est disponible (tout de suite ou après le chargement)
watch(
  data,
  (d: any) => {
    if (!d?.goal) return

    goalId.value = d.goal.id
    form.title = d.goal.title ?? ''
    form.description = d.goal.description ?? ''
    form.deadline = d.goal.deadline ? String(d.goal.deadline).slice(0, 10) : ''
    form.goal_category_id = d.category?.id ?? null
    form.refresh_days = d.goal.refresh_days ?? 30
    const map: Record<number, CourseSetting> = {}
    for (const c of d.courses ?? []) {
      map[c.course_id] = {
        required_attempts: c.required_attempts ?? 3,
        target_percent: c.target_percent ?? 80,
        weight: c.weight ?? 1,
      }
    }
    selected.value = map
  },
  { immediate: true },
)

onMounted(async () => {
  categories.value = await loadCategories()
  const pull: Record<number, CourseSetting> = {}
    for (const c of data.value?.courses ?? []) {
      pull[c.course_id] = {
        required_attempts: c.required_attempts ?? 3,
        target_percent: c.target_percent ?? 80,
        weight: c.weight ?? 1,
      }
    }
    recordselected.value = pull
    console.log("recordselected", recordselected.value)
})

const selectedCategory = computed(
  () => categories.value.find((c) => c.id === form.goal_category_id) ?? null,
)

// Adapte si ton endpoint /allCourses est paginé
const { data: courses } = await useAsyncData('goal-courses', async () => {
  const res: any = await $api('/allCourses')
  return (Array.isArray(res) ? res : res.data) as { id: number; title: string }[]
}, { server: false })

const toggle = (id: number) => {
  if (selected.value[id]) delete selected.value[id]
  else selected.value[id] = { required_attempts: 3, target_percent: 80, weight: 1 }
}

const submit = async () => {
  errors.value = {}

  const days = Number(form.refresh_days)
  if (form.refresh_days === '' || !Number.isInteger(days) || days < 0 || days > 365) {
    errors.value = { refresh_days: ['Indique un nombre de jours entre 0 et 365.'] }
    return
  }

  if (!form.title.trim() || Object.keys(selected.value).length === 0) {
    errors.value = { title: ['Un titre et au moins un cours sont requis.'] }
    return
  }

  submitting.value = true
  try {
    await update(goalId.value as number, {                     // id d'abord, puis les données
      title: form.title,
      description: form.description || null,
      deadline: form.deadline || null,
      goal_category_id: form.goal_category_id,
      courses: Object.entries(selected.value).map(([id, v]) => ({ course_id: Number(id), ...v })),
      refresh_days: days
    })
    await navigateTo(`/goals/${goalId.value}`)
  } catch (e: any) {
    errors.value = e?.data?.errors ?? { form: ['Une erreur est survenue.'] }
  } finally {
    submitting.value = false
  }
}
</script>

<template>
  <div class="container py-4" style="max-width: 760px">
    <h2 class="mb-4">Objectif</h2>

    <p v-if="pending">Chargement…</p>
    <p v-else-if="error" class="text-danger">Objectif introuvable.</p>

    <template v-else-if="data">
      <div v-if="Object.keys(errors).length" class="alert alert-danger">
        <ul class="mb-0">
          <li v-for="(msgs, field) in errors" :key="field">{{ msgs[0] }}</li>
        </ul>
      </div>

      <div class="d-flex align-items-center gap-2 mb-3">
        <CategoryBadge :category="selectedCategory" />
        <select v-model="form.goal_category_id" class="form-select form-select-sm w-auto">
          <option :value="null">Sans catégorie</option>
          <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Titre</label>
        <input v-model="form.title" class="form-control" placeholder="Ex : Poste développeur AZMG" />
      </div>

      <div class="mb-3">
        <label class="form-label">Description / notes</label>
        <textarea v-model="form.description" rows="2" class="form-control"
          placeholder="Ex : Laravel, Nuxt, Nginx, intégration IA…" />
      </div>

      <div class="mb-4">
        <label class="form-label">Date limite (optionnelle)</label>
        <input v-model="form.deadline" type="date" class="form-control" />
      </div>
      <div class="mb-4">
        <label class="form-label">Rafraîchir tous les (jours)</label>
        <input v-model.number="form.refresh_days" type="number" min="0" max="365" class="form-control" />
        <div class="form-text">
          Au bout de ce délai sans quiz, une leçon maîtrisée repasse « à rafraîchir ».
          Mets <strong>0</strong> pour ne jamais rafraîchir.
          Exemples : 7 (révision serrée), 15, 30, 90.
        </div>
      </div>
      <h5>Cours liés à cet objectif</h5>
      <p class="text-muted small">
        Pour chaque cours : combien de tentatives par leçon, quel score à atteindre, et son importance.
        Un cours décoché est retiré de l'objectif (tes tentatives ne sont pas supprimées).
      </p>

      <p v-if="!courses">Chargement des cours…</p>

      <div v-for="c in courses" :key="c.id" class="card mb-2 p-2">
        <div class="form-check">
          <input :id="`c${c.id}`" class="form-check-input" type="checkbox" :checked="!!selected[c.id]"
            @change="toggle(c.id)" />
          <label class="form-check-label fw-bold" :for="`c${c.id}`">{{ c.title }}</label>
        </div>

        <div v-if="selected[c.id]" class="row g-2 mt-1">
          <div class="col-4">
            <label class="form-label small mb-0">Tentatives / leçon</label>
            <input v-model.number="selected[c.id].required_attempts" type="number" :min="recordselected[c.id]?.required_attempts" max="20"
              class="form-control form-control-sm" />
          </div>
          <div class="col-4">
            <label class="form-label small mb-0">Score cible (%)</label>
            <input v-model.number="selected[c.id].target_percent" type="number" min="1" max="100"
              class="form-control form-control-sm" />
          </div>
          <div class="col-4">
            <label class="form-label small mb-0">Importance (1-10)</label>
            <input v-model.number="selected[c.id].weight" type="number" min="1" max="10"
              class="form-control form-control-sm" />
          </div>
        </div>
      </div>

      <button class="btn btn-primary mt-3" :disabled="submitting" @click="submit">
        {{ submitting ? 'Enregistrement…' : 'Mise à jour' }}
      </button>
    </template>
  </div>
</template>