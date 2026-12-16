<!-- components/Quizzes/MatchingQuestion.vue -->
<script setup lang="ts">
interface Item { id: string | number; text: string }

const props = defineProps<{
  lefts: Item[]
  rights: Item[]
  modelValue: Record<string, string>          // idGauche -> idDroite
  disabled?: boolean
  result?: Record<string, boolean> | null     // idGauche -> correct ?
}>()

const emit = defineEmits<{ (e: 'update:modelValue', v: Record<string, string>): void }>()

const palette = ['#ff5b3a', '#2f80ed', '#27ae60', '#9b51e0', '#f2994a', '#00a6a6', '#d6336c', '#6c757d']
const OK = '#27ae60'
const KO = '#dc3545'

const activeLeft = ref<string | null>(null)

// --- Mesure des positions pour tracer les lignes ---
const box = ref<HTMLElement | null>(null)
const leftEls = new Map<string, HTMLElement>()
const rightEls = new Map<string, HTMLElement>()
const lines = ref<{ key: string; d: string; color: string }[]>([])
const size = ref({ w: 0, h: 0 })

const setEl = (map: Map<string, HTMLElement>, key: string, el: any) => {
  if (el instanceof HTMLElement) map.set(key, el)
  else map.delete(key)
}

const leftIndex = (id: string) => props.lefts.findIndex((l) => String(l.id) === id)
const colorOfLeft = (id: string) => palette[leftIndex(id) % palette.length]

const lineColor = (key: string) => {
  if (props.result && key in props.result) return props.result[key] ? OK : KO
  return colorOfLeft(key)
}

const computeLines = () => {
  const b = box.value
  if (!b) return

  const br = b.getBoundingClientRect()
  size.value = { w: br.width, h: br.height }

  const out: { key: string; d: string; color: string }[] = []

  for (const [key, rid] of Object.entries(props.modelValue)) {
    const l = leftEls.get(key)
    const r = rightEls.get(String(rid))
    if (!l || !r) continue

    const lr = l.getBoundingClientRect()
    const rr = r.getBoundingClientRect()

    const x1 = lr.right - br.left
    const y1 = lr.top + lr.height / 2 - br.top
    const x2 = rr.left - br.left
    const y2 = rr.top + rr.height / 2 - br.top
    const mx = (x1 + x2) / 2

    out.push({
      key,
      d: `M ${x1} ${y1} C ${mx} ${y1}, ${mx} ${y2}, ${x2} ${y2}`,
      color: lineColor(key),
    })
  }

  lines.value = out
}

let observer: ResizeObserver | null = null

onMounted(() => {
  computeLines()
  if (box.value && typeof ResizeObserver !== 'undefined') {
    observer = new ResizeObserver(() => computeLines())
    observer.observe(box.value)
  }
  window.addEventListener('resize', computeLines)
  // la police peut changer la hauteur des boutons après le premier rendu
  ;(document as any).fonts?.ready?.then(computeLines)
})

onBeforeUnmount(() => {
  observer?.disconnect()
  window.removeEventListener('resize', computeLines)
})

watch(
  () => [props.modelValue, props.lefts, props.rights, props.result],
  () => nextTick(computeLines),
  { deep: true },
)

// --- Interactions (inchangées) ---
const ownerOfRight = (rid: string) =>
  Object.keys(props.modelValue).find((k) => props.modelValue[k] === rid)

const rightText = (rid: string) => props.rights.find((r) => String(r.id) === rid)?.text

const dotColor = (side: 'left' | 'right', id: string | number) => {
  const key = String(id)
  if (side === 'left') return props.modelValue[key] ? lineColor(key) : '#ced4da'
  const owner = ownerOfRight(key)
  return owner ? lineColor(owner) : '#ced4da'
}

const clickLeft = (id: string | number) => {
  if (props.disabled) return
  const key = String(id)

  if (props.modelValue[key]) {                    // déjà relié : on délie
    const next = { ...props.modelValue }
    delete next[key]
    emit('update:modelValue', next)
    activeLeft.value = null
    return
  }
  activeLeft.value = activeLeft.value === key ? null : key
}

const clickRight = (id: string | number) => {
  if (props.disabled) return
  const rid = String(id)
  const next = { ...props.modelValue }
  const owner = ownerOfRight(rid)

  if (activeLeft.value === null) {                // réponse déjà reliée : on délie
    if (owner) {
      delete next[owner]
      emit('update:modelValue', next)
    }
    return
  }

  if (owner) delete next[owner]                   // une réponse ne sert qu'une fois
  next[activeLeft.value] = rid
  emit('update:modelValue', next)
  activeLeft.value = null
}
</script>

<template>
  <div>
    <p v-if="!disabled" class="text-muted small mb-2">
      Clique un élément à gauche, puis sa réponse à droite. Clique sur un élément relié pour défaire le lien.
    </p>

    <div ref="box" class="matching">
      <svg class="lines" :width="size.w" :height="size.h" aria-hidden="true">
        <path
          v-for="ln in lines" :key="ln.key" :d="ln.d"
          :stroke="ln.color" fill="none" stroke-width="3" stroke-linecap="round"
        />
      </svg>

      <div class="col-items">
        <button
          v-for="l in lefts" :key="l.id" :ref="(el) => setEl(leftEls, String(l.id), el)"
          type="button" class="item left"
          :class="{ active: activeLeft === String(l.id) }"
          :style="{ '--c': dotColor('left', l.id) }"
          :disabled="disabled"
          :aria-pressed="activeLeft === String(l.id)"
          :aria-label="modelValue[String(l.id)]
            ? `${l.text}, relié à ${rightText(modelValue[String(l.id)])}`
            : l.text"
          @click="clickLeft(l.id)"
        >
          <span v-if="result" class="me-1">{{ result[String(l.id)] ? '✅' : '❌' }}</span>
          {{ l.text }}
        </button>
      </div>

      <div class="gap" />

      <div class="col-items">
        <button
          v-for="r in rights" :key="r.id" :ref="(el) => setEl(rightEls, String(r.id), el)"
          type="button" class="item right"
          :style="{ '--c': dotColor('right', r.id) }"
          :disabled="disabled"
          @click="clickRight(r.id)"
        >
          {{ r.text }}
        </button>
      </div>
    </div>
  </div>
</template>

<style scoped>
.matching {
  position: relative;
  display: grid;
  grid-template-columns: 1fr 48px 1fr;
}
.lines {
  position: absolute;
  inset: 0;
  pointer-events: none;
  overflow: visible;
}
.item {
  position: relative;
  z-index: 1;
  display: block;
  width: 100%;
  margin-bottom: 0.7rem;
  padding: 0.6rem 0.8rem;
  text-align: left;
  background: #fff;
  border: 1px solid #dee2e6;
  border-radius: 8px;
  cursor: pointer;
}
.item:disabled { cursor: default; }
.item.active {
  border-color: #212529;
  box-shadow: 0 0 0 3px rgba(33, 37, 41, 0.15);
}
/* point d'attache, centré sur le bord du bouton */
.item::after {
  content: '';
  position: absolute;
  top: 50%;
  width: 12px;
  height: 12px;
  margin-top: -6px;
  border-radius: 50%;
  background: var(--c, #ced4da);
  border: 2px solid #fff;
}
.item.left::after { right: -6px; }
.item.right::after { left: -6px; }
</style>