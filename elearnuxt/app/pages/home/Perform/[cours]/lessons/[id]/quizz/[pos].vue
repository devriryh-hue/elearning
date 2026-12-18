<script setup lang="ts">
import { ref, onMounted } from 'vue'
import QuizHomeForm from '~/components/Quizzes/QuizHomeForm.vue'
import MatchingPerform from '~/components/Quizzes/MatchingPerform.vue'   // nouveau
import OrderingQuiz from '~/components/Quizzes/OrderingQuiz.vue'     // nouveau
import TypingQuiz from '~/components/Quizzes/TypingQuiz.vue'

import { useRoute } from 'vue-router'

import { useQuiz } from '~/composables/useQuiz'

import { useAttemptStore } from '~/stores/attempt'
import { useEnrolStore } from '~/stores/enrol'

import MarkdownIt from 'markdown-it'

const md = new MarkdownIt({ html: true, breaks: true, linkify: true })
const renderMarkdown = (content: string) => md.render(content)


definePageMeta({
  layout: 'home',
  middleware: ['auth']
})
const route = useRoute()
const quiz = ref()

const attemptStore = useAttemptStore()
const citationStore = useCitationStore()
const enrolStore = useEnrolStore()

const { saveattempt, finishAttempt, getQuizByLesson, getEnrollments } = useQuiz()
const attemptId = attemptStore.attempt.id
const lecitation = ref()
if (citationStore.citation) {
  lecitation.value = citationStore.citation?.citation[0]?.citation

}
const lesson = ref()
const SELF_SAVED = ['matching', 'ordering', 'typing']     // ces types enregistrent eux-mêmes leur réponse

const coursId = route.params.cours
const maxposition = ref(0)
const position = ref(0)
const lesson_title = ref('')
const pourcentage = ref(0)
onMounted(async () => {
  let res: any = await getQuizByLesson(Number(route.params.id), Number(route.params.pos))
  quiz.value = res[0]
  position.value = res[0].position
  maxposition.value = res[1]
  lesson_title.value = res[2]
  lesson.value = res[3]
  console.log("lesson", lesson.value)
  pourcentage.value = position.value * 100 / maxposition.value
})
const save = async (data: any) => {
  //console.log("save")
  if (!SELF_SAVED.includes(quiz.value.type)) {
    if (!attemptId) {
      console.error('attemptId manquant')
      return                                   // on ne navigue pas si l'enregistrement est impossible
    }
    await saveattempt(Number(attemptId), data)
  }

  if (quiz.value.next_position && quiz.value.next_position > 0) {
    navigateTo(`/home/Perform/${route.params.cours}/lessons/${route.params.id}/quizz/${quiz.value.next_position}`)
  } else if (quiz.value.next_position == 0) {
    await finishAttempt(Number(attemptId))
    const enrol = await getEnrollments(Number(coursId))
    enrolStore.setEnrol(enrol)
    navigateTo(`/home/Perform/${route.params.cours}/lessons/fini`)
  }
}
//const isCorrect = ref();
const perform = async (data: any, isCorrect: any) => {
  //console.log("data response", isCorrect)
  if (isCorrect) {
    save(data)
  } else {
    navigateTo(`/home/Perform/${route.params.cours}/lessons/${route.params.id}/quizz/${quiz.value.position}`)
  }
}
const show_desc = ref(false)
const click_show_desc = () => {
  show_desc.value = !show_desc.value
  return show_desc.value
}
const description = computed(() => {
  const value = lesson.value?.description

  if (!value || value === 'null') {
    return ''
  }

  return value
})

const show_pdf = ref(false)
const click_show_pdf = () => {
  show_pdf.value = !show_pdf.value
  return show_pdf.value
}
</script>
<template>
  <div>
    <h2 class="titre_lesson">
      {{ lesson_title }}
    </h2>
  </div>
  <div v-if="lecitation" class="lecitation">
    <div v-html="lecitation"></div>
  </div>
  <div v-else class="lecitationdefault">
    <p> "Tu seras le meilleur" </p>
  </div>
  <div class="idea" >
  <div>
    <PersonMyButton @click="click_show_pdf" class="voir">
      <Icon name="mdi:lightbulb-alert" /> Voir le PDF
    </PersonMyButton>

  </div>
  <div v-if="description">
    <PersonMyButton @click="click_show_desc" class="voir">
      <Icon name="mdi:lightbulb-on" /> Voir le description
    </PersonMyButton>
  </div>
  </div>
  
  <div v-if="description">

    <div v-if="show_desc">
      <div v-if="description">
        <div  class="description-body">
          <div v-html="renderMarkdown(description)"></div>
        </div>
      </div>
    </div>
  </div>


  <div v-if="show_pdf">
    <div v-for="(pdf, index) in lesson.pdf_urls" :key="index">
      <iframe :src="pdf" width="100%" height="500">
      </iframe>
    </div>
  </div>
  <div class="position">
    <div class="div_position">
      <span class="position_actuelle">
        {{ position }}
      </span>
      <span class="position_max">
        <span>{{ maxposition }}</span>
      </span>
    </div>
  </div>
  <div class="progres">
    <div class="progress">
      <div class="progress-bar" :style="{ width: pourcentage + '%' }">{{ pourcentage }}%</div>
    </div>
  </div>
  <div></div>
  <MatchingPerform v-if="quiz?.type === 'matching'" :quiz="quiz" :attempt-id="Number(attemptId)" @submit="save" />
  <OrderingQuiz v-else-if="quiz?.type === 'ordering'" :quiz="quiz" :attempt-id="Number(attemptId)" @submit="save" />
  <TypingQuiz v-else-if="quiz?.type === 'typing'" :quiz="quiz" :attempt-id="Number(attemptId)" @submit="save" />
  <QuizzesPerform v-else-if="quiz" :quiz="quiz" @submit="perform" />

</template>
<style>
.position {
  position: relative;
  margin-bottom: 50px;
}

.div_position {
  float: right;
}

.position_actuelle {
  padding: 5px;
  background-color: var(--couleur-secondaire);
  border-radius: 5px 0px 0 5px;
}

.position_max {
  padding: 5px;
  background-color: var(--couleur-principale);
  border-radius: 0px 5px 5px 0px;
}

.titre_lesson {
  color: var(--couleur-principale);
}

.progres {
  margin-bottom: 50px;
}

.lecitation,
.lecitationdefault {
  text-align: center;
  font-size: x-large;
  margin: 50px;
}

.voir {
  padding: 5px;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 5px;
  color: var(--couleur-quaternaire);
  transition: color 0.3s, background-color 0.3s;
  margin: 15px;
}

.voir:hover {
  color: var(--couleur-principale);
  background-color: var(--couleur-quaternaire) !important;
}
.idea{
  display: flex;
    border-top: 5px solid var(--Grayish-Blue);
    border-bottom: 5px solid var(--Grayish-Blue);
}
.description-body {
  padding: 15px;
  border: 1px solid var(--Grayish-Blue);
  border-radius: 5px;
  margin: 15px 0;
  height: 250px;
  overflow-y: scroll;
}
</style>