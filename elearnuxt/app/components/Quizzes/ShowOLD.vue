<script setup lang="ts">
import { useRouter } from 'vue-router'
const router = useRouter()
const props = defineProps({
  quiz: {
    type: Array,
    default: () => []
  }
})
// options peut arriver en tableau ou en chaîne JSON
const asList = (v: any): any[] => {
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

const TYPE_LABELS: Record<string, string> = {
  matching: 'Relier les réponses',
  ordering: 'Remettre dans l\'ordre',
}
</script>
<template>
  <div v-for="quizItem in quiz" :key="quizItem.id" class="quizzes">
    <div class="questionposition">
      <span class="boutonposition">
        {{ quizItem.position }}

      </span>
    </div>
    <hr class="hr">
    <div>
      <span class="champform">
        Question:
      </span>
      <!-- <div >{{ quizItem.question }}</div> -->
      <TipRichEditor v-model="quizItem.question" />
    </div>
    <hr class="hr">
    <div class="reponse ">
      <div class="haveIcon">
        <Icon name="tabler:circle-check" class="icon" style="background-color: var(--couleur-principale);" />
      </div>
      <div class="champform">
        {{ quizItem.type === 'matching' ? 'Associations:' : quizItem.type === 'ordering' ? 'Bon ordre:' : 'Réponse:' }}
      </div>
    </div>

    <!-- Matching : paires gauche → droite -->
    <ul v-if="quizItem.type === 'matching'" class="list-unstyled mb-3">
      <li v-for="(pair, i) in asList(quizItem.options)" :key="i">
        <strong>{{ pair.left }}</strong> → {{ pair.right }}
      </li>
    </ul>

    <!-- Ordering : étapes dans le bon ordre -->
    <ol v-else-if="quizItem.type === 'ordering'" class="mb-3">
      <li v-for="(step, i) in asList(quizItem.options)" :key="i">{{ step }}</li>
    </ol>

    <!-- Question simple : affichage d'origine -->
    <template v-else>
      <div class="mb-3" v-for="option in quizItem.options" :key="option.id">
        <div v-if="option.correct" class="correct-option">
          <TipRichEditor v-model="option.text" />
        </div>
      </div>
    </template>
    <hr v-if="quizItem.note" class="hr">
    <div v-if="quizItem.note">
      <span class="champform">
        Note:
      </span>
      <div v-html="quizItem.note"></div>
    </div>
    <hr class="hr">
    <div class="mb-3">
      <span class="champform">
        Position:
      </span>
      {{ quizItem.position }},
      <span class="champform">
        Next Position:
      </span>
      <span v-if="quizItem.next_position !== null">
        {{ quizItem.next_position }}
      </span>
      <span v-else class="" style="background-color: red; color: white; padding: 2px 5px; border-radius: 3px;">
        Aucun
      </span>
    </div>
    <hr class="hr">
    <div class="mb-3">
      <span class="champform">
        Point:
      </span>
      {{ quizItem.points }}

    </div>
    <hr class="hr">
    <Mybutton @click="router.push(`/quizzes/${quizItem.id}/edit`)" class="boutonediter_back">
      <Icon name="tabler:edit" />
      Editer
    </Mybutton>
  </div>
</template>