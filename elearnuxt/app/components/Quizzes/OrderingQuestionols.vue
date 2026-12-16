<!-- components/Quizzes/OrderingQuestion.vue -->
<script setup lang="ts">
interface Item { id: string; text: string }

const props = defineProps<{
  items: Item[]
  modelValue: string[]                 // ids dans l'ordre courant
  disabled?: boolean
  result?: boolean[] | null            // par position : bien placé ?
}>()

const emit = defineEmits<{ (e: 'update:modelValue', v: string[]): void }>()

const itemEls = new Map<string, HTMLElement>()
const draggingId = ref<string | null>(null)
let stopDrag: (() => void) | null = null

const setEl = (id: string, el: any) => {
  if (el instanceof HTMLElement) itemEls.set(id, el)
  else itemEls.delete(id)
}

const textOf = (id: string) => props.items.find((i) => i.id === id)?.text ?? ''

const move = (from: number, to: number) => {
  if (props.disabled || from === to || to < 0 || to >= props.modelValue.length) return
  const next = [...props.modelValue]
  const [x] = next.splice(from, 1)
  next.splice(to, 0, x)
  emit('update:modelValue', next)
}

const midY = (id: string) => {
  const r = itemEls.get(id)?.getBoundingClientRect()
  return r ? r.top + r.height / 2 : null
}

const onPointerDown = (e: PointerEvent, id: string) => {
  if (props.disabled) return
  if (e.pointerType === 'mouse' && e.button !== 0) return
  e.preventDefault()

  stopDrag?.()
  draggingId.value = id

  const onMove = (ev: PointerEvent) => {
    const list = props.modelValue
    const from = list.indexOf(id)
    if (from < 0) return

    let to = from
    // vers le bas : on prend le plus bas élément dont le milieu est dépassé
    for (let i = list.length - 1; i > from; i--) {
      const m = midY(list[i])
      if (m !== null && ev.clientY > m) { to = i; break }
    }
    // vers le haut : on prend le plus haut élément dont le milieu est dépassé
    if (to === from) {
      for (let i = 0; i < from; i++) {
        const m = midY(list[i])
        if (m !== null && ev.clientY < m) { to = i; break }
      }
    }
    move(from, to)
  }

  const end = () => {
    window.removeEventListener('pointermove', onMove)
    window.removeEventListener('pointerup', end)
    window.removeEventListener('pointercancel', end)
    draggingId.value = null
    stopDrag = null
  }

  window.addEventListener('pointermove', onMove)
  window.addEventListener('pointerup', end)
  window.addEventListener('pointercancel', end)
  stopDrag = end
}

onBeforeUnmount(() => stopDrag?.())
</script>

<template>
  <div>
    <p v-if="!disabled" class="text-muted small mb-2">
      Glisse les étapes par la poignée ⋮⋮ (ou utilise les flèches) pour les remettre dans le bon ordre.
    </p>

    <TransitionGroup name="order" tag="ol" class="order-list">
      <li
        v-for="(id, pos) in modelValue" :key="id"
        :ref="(el) => setEl(id, el)"
        class="order-item"
        :class="{
          dragging: draggingId === id,
          ok: result?.[pos] === true,
          ko: result?.[pos] === false,
        }"
      >
        <span class="num">{{ pos + 1 }}</span>

        <span
          v-if="!disabled" class="grip" aria-hidden="true"
          @pointerdown="onPointerDown($event, id)"
        >⋮⋮</span>

        <span class="label">{{ textOf(id) }}</span>

        <span v-if="result" class="mark">{{ result[pos] ? '✅' : '❌' }}</span>
        <span v-else-if="!disabled" class="arrows">
          <button type="button" class="btn btn-sm btn-light" :disabled="pos === 0"
            :aria-label="`Monter : ${textOf(id)}`" @click="move(pos, pos - 1)">▲</button>
          <button type="button" class="btn btn-sm btn-light" :disabled="pos === modelValue.length - 1"
            :aria-label="`Descendre : ${textOf(id)}`" @click="move(pos, pos + 1)">▼</button>
        </span>
      </li>
    </TransitionGroup>
  </div>
</template>

<style scoped>
.order-list { list-style: none; padding: 0; margin: 0; }
.order-item {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  margin-bottom: 0.6rem;
  padding: 0.6rem 0.8rem;
  background: #fff;
  border: 1px solid #dee2e6;
  border-radius: 8px;
  user-select: none;
  -webkit-user-select: none;
}
.order-move { transition: transform 0.2s ease; }
.order-item.dragging {
  position: relative;
  z-index: 2;
  border-color: #2f80ed;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
}
.order-item.ok { border-color: #27ae60; background: #eafaf1; }
.order-item.ko { border-color: #dc3545; background: #fdecee; }
.num {
  flex: none;
  min-width: 1.6rem;
  text-align: center;
  font-weight: 600;
  color: #6c757d;
}
.grip {
  flex: none;
  cursor: grab;
  touch-action: none;       /* la poignée capte le glissement, le reste de la page défile */
  padding: 0 0.3rem;
  font-size: 1.2rem;
  line-height: 1;
  color: #868e96;
}
.order-item.dragging .grip { cursor: grabbing; }
.label { flex: 1; }
.arrows { flex: none; display: flex; gap: 0.25rem; }
</style>