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

const DRAG_THRESHOLD = 4      // px avant de démarrer un glissement à la souris
const LONG_PRESS_MS = 300     // appui long pour démarrer au doigt (hors poignée)
const MOVE_TOLERANCE = 8      // si le doigt bouge avant : c'est un défilement

const itemEls = new Map<string, HTMLElement>()
const draggingId = ref<string | null>(null)
let stopDrag: (() => void) | null = null
let pressing = false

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

// Replace l'élément glissé selon la position verticale du pointeur
const reorder = (id: string, y: number) => {
  const list = props.modelValue
  const from = list.indexOf(id)
  if (from < 0) return

  let to = from
  // vers le bas : le plus bas élément dont le milieu est dépassé
  for (let i = list.length - 1; i > from; i--) {
    const m = midY(list[i])
    if (m !== null && y > m) { to = i; break }
  }
  // vers le haut : le plus haut élément dont le milieu est dépassé
  if (to === from) {
    for (let i = 0; i < from; i++) {
      const m = midY(list[i])
      if (m !== null && y < m) { to = i; break }
    }
  }
  move(from, to)
}

const onPointerDown = (e: PointerEvent, id: string) => {
  if (props.disabled) return
  if (e.pointerType === 'mouse' && e.button !== 0) return

  const target = e.target as HTMLElement
  if (target.closest('button')) return            // flèches ▲ ▼ : clic normal

  stopDrag?.()

  const isTouch = e.pointerType === 'touch'
  const needsHold = isTouch && !target.closest('.grip')   // poignée : départ immédiat
  const start = { x: e.clientX, y: e.clientY }
  let active = false
  let timer: ReturnType<typeof setTimeout> | null = null

  // Pendant un glissement tactile, on empêche la page de défiler
  const block = (ev: TouchEvent) => { if (ev.cancelable) ev.preventDefault() }

  const activate = () => {
    active = true
    draggingId.value = id
    if (isTouch) window.addEventListener('touchmove', block, { passive: false })
    ;(navigator as any).vibrate?.(10)
  }

  const onMove = (ev: PointerEvent) => {
    const dist = Math.hypot(ev.clientX - start.x, ev.clientY - start.y)

    if (!active) {
      if (needsHold) {
        if (dist > MOVE_TOLERANCE) cleanup()      // le doigt bouge : c'est un défilement
        return
      }
      if (dist < DRAG_THRESHOLD) return
      activate()
    }
    reorder(id, ev.clientY)
  }

  const cleanup = () => {
    if (timer) clearTimeout(timer)
    window.removeEventListener('pointermove', onMove)
    window.removeEventListener('pointerup', cleanup)
    window.removeEventListener('pointercancel', cleanup)
    window.removeEventListener('touchmove', block)
    draggingId.value = null
    pressing = false
    stopDrag = null
  }

  window.addEventListener('pointermove', onMove)
  window.addEventListener('pointerup', cleanup)
  window.addEventListener('pointercancel', cleanup)
  stopDrag = cleanup

  pressing = needsHold
  if (needsHold) timer = setTimeout(activate, LONG_PRESS_MS)
}

// Évite le menu contextuel pendant un appui long ou un glissement
const onContextMenu = (e: Event) => {
  if (pressing || draggingId.value) e.preventDefault()
}

onBeforeUnmount(() => stopDrag?.())
</script>

<template>
  <div>
    <p v-if="!disabled" class="text-muted small mb-2">
      Glisse les étapes pour les remettre dans le bon ordre
      (sur téléphone : appui long puis glisse, ou utilise la poignée ⋮⋮ ou les flèches).
    </p>

    <TransitionGroup name="order" tag="ol" class="order-list">
      <li
        v-for="(id, pos) in modelValue" :key="id"
        :ref="(el) => setEl(id, el)"
        class="order-item"
        :class="{
          dragging: draggingId === id,
          locked: disabled,
          ok: result?.[pos] === true,
          ko: result?.[pos] === false,
        }"
        @pointerdown="onPointerDown($event, id)"
        @contextmenu="onContextMenu"
      >
        <span class="num">{{ pos + 1 }}</span>

        <span v-if="!disabled" class="grip" aria-hidden="true">⋮⋮</span>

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
  cursor: grab;
  user-select: none;
  -webkit-user-select: none;
  -webkit-touch-callout: none;
  touch-action: pan-y;      /* le défilement vertical de la page reste possible */
}
.order-item.locked { cursor: default; }
.order-move { transition: transform 0.2s ease; }
.order-item.dragging {
  position: relative;
  z-index: 2;
  cursor: grabbing;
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
  touch-action: none;       /* la poignée capte le glissement tactile sans appui long */
  padding: 0 0.3rem;
  font-size: 1.2rem;
  line-height: 1;
  color: #868e96;
}
.label { flex: 1; }
.arrows { flex: none; display: flex; gap: 0.25rem; }
</style>