<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useQuiz } from '~/composables/useQuiz'
import MarkdownIt from 'markdown-it'

const props = defineProps<{
  attemptId: number
}>()

const { getAttempt, getAttemptAnswers } = useQuiz()

const quiz = ref<any>(null)
const quizanswers = ref<any>(null)
const answers = ref<any[]>([])

const md = new MarkdownIt({
  html: true,
  breaks: true,
  linkify: true
})

// Normaliser les réponses
const normalizeAnswers = (value: any): any[] => {
  if (!value) return []

  if (Array.isArray(value)) {
    return value
  }

  if (typeof value === 'string') {
    try {
      const parsed = JSON.parse(value)

      if (Array.isArray(parsed)) {
        return parsed
      }
    } catch (error) {
      // Ce n'est pas du JSON
    }

    return [value]
  }

  return []
}

// Convertir Markdown en HTML
const renderMarkdown = (content: any) => {
  return md.render(String(content ?? ''))
}

// Parser JSON
const parseJson = (value: any) => {
  if (typeof value !== 'string') return value

  try {
    return JSON.parse(value)
  } catch {
    return null
  }
}

// Convertir en tableau
const asArray = (value: any): any[] => {
  if (Array.isArray(value)) return value

  const parsed = parseJson(value)

  return Array.isArray(parsed) ? parsed : []
}

// Construire les détails des questions matching et ordering
const buildDetails = (answer: any) => {
  const type = answer.quiz?.type
  if (type === 'typing') {
    const parsed = parseJson(answer.selected_answer)
    return {
      type,
      typed: Array.isArray(parsed) ? (parsed[0] ?? '') : String(answer.selected_answer ?? ''),
      accepted: asArray(answer.quiz?.options).map(String),
      ok: !!answer.is_correct,
    }
  }
  if (type !== 'matching' && type !== 'ordering') {
    return null
  }

  const options = asArray(answer.quiz?.options)
  const parsed = parseJson(answer.selected_answer)

  const rows = type === 'matching'
    ? options.map((p: any, i: number) => {
      const chosen = Array.isArray(parsed)
        ? parsed[i]
        : parsed?.[p.left]

      return {
        label: p.left,
        chosen: chosen ?? null,
        expected: p.right,
        ok: chosen === p.right
      }
    })
    : options.map((text: any, i: number) => {
      const chosen = Array.isArray(parsed) ? parsed[i] : null

      return {
        label: String(i + 1),
        chosen: chosen ?? null,
        expected: String(text),
        ok: chosen === String(text)
      }
    })

  return {
    type,
    rows,
    ok: rows.filter((r: any) => r.ok).length,
    total: rows.length
  }
}
const notesurvingt=ref()
// Récupérer les résultats
onMounted(async () => {
  try {
    quiz.value = await getAttempt(props.attemptId)
    let scores = quiz.value?.score
    let max_scores = quiz.value?.max_score
    notesurvingt.value = (scores*20)/max_scores
    quizanswers.value = await getAttemptAnswers(props.attemptId)

    answers.value = (quizanswers.value.answers ?? []).map((a: any) => ({
      ...a,
      details: buildDetails(a)
    }))
  } catch (error) {
    console.error('Erreur lors du chargement du résultat :', error)
  }
})
</script>

<template>
  <div class="container mt-5">
    <div class="containequizz">
      <div class="txtermine" >
        <h1 class="terminatequizz">Quiz terminé</h1>
        <p>Félicitations ! Vous avez terminé le quiz.</p>
      </div>
      <div class="mention" >
        <div class="lenote">
          <div class="notesurvingt" >
            {{ notesurvingt }}
          </div>
          <div class="slach">
            /
          </div>
          <div class="maxvingt" >
            20
          </div>
        </div>
      </div>
      
    </div>
    
  </div>

  <div>
    <div class="containh3">
      <h3>
        Leçon: {{ quizanswers?.quizz?.lesson?.title }}
      </h3>
    </div>

    <div class="containscore">
      <div>
        Score: {{ quizanswers?.quizz?.score }} /
        {{ quizanswers?.quizz?.max_score }}
      </div>

      <div>
        Date:
        {{ quizanswers?.quizz?.created_at
          ? new Date(quizanswers.quizz.created_at).toLocaleString()
          : ''
        }}
      </div>

      <hr>
    </div>
  </div>

  <div>
    <div class="containanswer" v-for="answer in answers" :key="answer.id">
      <div>
        <div class="bxtxt txt">Question:</div>
        <div class="answer" v-html="answer.quiz.question"></div>
      </div>
      <!-- Réponse à taper -->
      <div v-if="answer.details?.type === 'typing'">
        <div class="bxtxt txt">Votre réponse: </div>
        <div class="answer">
          <span>{{ answer.details.ok ? '✅' : '❌' }}</span>
          <code>{{ answer.details.typed || '—' }}</code>
          <div v-if="!answer.details.ok" class="small text-success ms-4">
            Attendu : <code>{{ answer.details.accepted.join('  ou  ') }}</code>
          </div>
        </div>
      </div>
      <!-- Matching et ordering -->
      <div v-if="answer.details">
        <div class="bxtxt txt">
          {{ answer.details.type === 'matching'
            ? 'Vos associations'
            : 'Votre ordre'
          }}

          ({{ answer.details.ok }} / {{ answer.details.total }}
          {{ answer.details.type === 'matching'
            ? 'correctes'
            : 'bien placées'
          }}):
        </div>

        <ul class="list-unstyled answer mb-0">
          <li v-for="(row, i) in answer.details.rows" :key="i" class="mb-2">
            <span>{{ row.ok ? '✅' : '❌' }}</span>

            <template v-if="answer.details.type === 'matching'">
              <strong>{{ row.label }}</strong>
              → {{ row.chosen ?? 'non relié' }}
            </template>

            <template v-else>
              {{ i + 1 }}. {{ row.chosen ?? '—' }}
            </template>

            <div v-if="!row.ok" class="small text-success ms-4">
              Attendu :

              <template v-if="answer.details.type === 'matching'">
                {{ row.label }} → {{ row.expected }}
              </template>

              <template v-else>
                {{ i + 1 }}. {{ row.expected }}
              </template>
            </div>
          </li>
        </ul>
      </div>

      <!-- Questions simples -->
      <div v-else>
        <div class="bxtxt txt">Réponse:</div>

        <div class="vhtml answer">
          <div v-for="(selected, index) in normalizeAnswers(answer.selected_answer)" :key="index"
            v-html="renderMarkdown(selected)"></div>
        </div>
      </div>

      <div class="greatbx">
        <span class="bxtxt txt">Correct:</span>

        {{
          answer.is_correct
            ? 'Yes'
            : (answer.details && answer.details.ok > 0 ? 'Partiel' : 'No')
        }}
      </div>

      <!-- Réponse exacte -->
      <div class="greatbx" v-if="!answer.is_correct && !answer.details">
        <div v-for="(option, index) in asArray(answer.quiz.options)" :key="index">
          <div v-if="option.correct">
            <div class="bxtxtwo txtsecondaire">
              Réponse exacte:
            </div>

            <div class="answer" v-html="option.text"></div>
          </div>
        </div>
      </div>

      <div class="greatbx">
        <span class="bxtxt txt">Points:</span>
        {{ answer.points_earned }}/{{ answer.quiz.points }}
      </div>
    </div>
  </div>
</template>
<style>
  .mention{
        display: flex;
    justify-content: center;
  }
  .lenote{
    padding: 15px;
    /*background: linear-gradient(to right,var(--couleur-secondaire), var(--couleur-tertiaire), var(--couleur-principale));*/
       /* background: linear-gradient(to right, var(--couleur-quaternaire) 41%, var(--couleur-quaternaire) 5%,var(--couleur-tertiaire) 5%, var(--couleur-principale) 70%);*/
       background-color: var(--couleur-quaternaire); 
    display: flex;
    justify-content: center;
  }
  .notesurvingt, .maxvingt, .slach{
    font-size: x-large;
    font-weight: 700;
  }
  .notesurvingt{
        color: var(--couleur-principale);
  }
  .maxvingt{
    color: var(--couleur-secondaire);
  }
</style>