<script setup lang="ts">
import { useRouter } from 'vue-router'
const router = useRouter()
const props = defineProps({
  quiz: {
    type: Array,
    default: () => []
  }
})

// NOUVEAU : options peut arriver en tableau ou en chaîne JSON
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

// NOUVEAU : libellés des types spéciaux (le badge à côté de la position)
const TYPE_LABELS: Record<string, string> = {
  matching: 'Relier les réponses',
  ordering: 'Remettre dans l\'ordre',
  typing: 'Réponse à taper',
}

// NOUVEAU : titre du bloc « Réponse » selon le type
const ANSWER_LABELS: Record<string, string> = {
  matching: 'Associations:',
  ordering: 'Bon ordre:',
  typing: 'Réponses acceptées:',
}
</script>

<template>
  <div v-for="quizItem in quiz" :key="quizItem.id" class="quizzes">
    <div class="questionposition">
      <span class="boutonposition">
        {{ quizItem.position }}
      </span>
      <!-- NOUVEAU : badge du type, seulement pour les types spéciaux -->
      <span v-if="TYPE_LABELS[quizItem.type]" class="badge bg-info text-dark ms-2">
        {{ TYPE_LABELS[quizItem.type] }}
      </span>
    </div>
    <hr class="hr">
    <div>
      <span class="champform">
        Question:
      </span>
      <TipRichEditor v-model="quizItem.question"/>
    </div>
    <hr class="hr">

    <div class="reponse ">
      <div class="haveIcon">
        <Icon name="tabler:circle-check" class="icon" style="background-color: var(--couleur-principale);" />
      </div>
      <div class="champform">
        <!-- NOUVEAU : le libellé dépend du type -->
        {{ ANSWER_LABELS[quizItem.type] ?? 'Réponse:' }}
      </div>
    </div>

    <!-- NOUVEAU : matching, paires gauche → droite -->
    <ul v-if="quizItem.type === 'matching'" class="list-unstyled mb-3">
      <li v-for="(pair, i) in asList(quizItem.options)" :key="i">
        <strong>{{ pair.left }}</strong> → {{ pair.right }}
      </li>
    </ul>

    <!-- NOUVEAU : ordering, étapes dans le bon ordre -->
    <ol v-else-if="quizItem.type === 'ordering'" class="mb-3">
      <li v-for="(step, i) in asList(quizItem.options)" :key="i">{{ step }}</li>
    </ol>

    <!-- NOUVEAU : typing, réponses acceptées -->
    <ul v-else-if="quizItem.type === 'typing'" class="list-unstyled mb-3">
      <li v-for="(a, i) in asList(quizItem.options)" :key="i"><code>{{ a }}</code></li>
    </ul>

    <!-- Question simple : ton affichage d'origine, dans un v-else -->
    <template v-else>
      <div class="mb-3" v-for="option in quizItem.options" :key="option.id">
        <div v-if="option.correct" class="correct-option">
          <TipRichEditor v-model="option.text"/>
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

    <!-- Bouton Editer : inchangé -->
    <Mybutton @click="router.push(`/quizzes/${quizItem.id}/edit`)" class="boutonediter_back">
      <Icon name="tabler:edit" />
      Editer
    </Mybutton>
  </div>
</template>