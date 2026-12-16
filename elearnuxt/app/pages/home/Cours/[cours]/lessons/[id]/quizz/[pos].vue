<script setup lang="ts">
import { ref, onMounted } from 'vue'
import QuizHomeForm from '~/components/Quizzes/QuizHomeForm.vue'
import MatchingQuiz from '~/components/Quizzes/MatchingQuiz.vue'   // nouveau
import OrderingQuiz from '~/components/Quizzes/OrderingQuiz.vue'     // nouveau
import TypingQuiz from '~/components/Quizzes/TypingQuiz.vue'

import { useRoute } from 'vue-router'

import { useQuiz } from '~/composables/useQuiz'

import { useAttemptStore } from '~/stores/attempt'
import { useEnrolStore } from '~/stores/enrol'
import { useRancitationStore } from '~/stores/rancitation'

definePageMeta({
  layout: 'home',
  middleware: ['auth']
})
const route = useRoute()
const quiz = ref()

const attemptStore = useAttemptStore()
const citationStore = useCitationStore()
const enrolStore = useEnrolStore()
const rancitationStore=useRancitationStore()

const { saveattempt, finishAttempt, getQuizByLesson, getEnrollments } = useQuiz()
const attemptId = attemptStore.attempt.id


//console.log('citation', citationStore.citation.citation[0]?.citation);

//const lecitation = citationStore.citation?.citation[0]?.citation
const lecitation = ref()
if(citationStore.citation){
  lecitation.value = citationStore.citation?.citation[0]?.citation
  /*if(citationStore.citation?.citation[route.params.pos - 1]){
    lecitation.value = citationStore.citation?.citation[route.params.pos - 1]?.citation
  }else if(rancitationStore.rancitation){
    let tabcitation = citationStore.citation?.citation.map(function(index, item){
      return item.citation!= rancitationStore.rancitation
    })
  }else{
    lecitation.value = citationStore.citation?.citation[0]?.citation
    rancitationStore = setRancitation(lecitation.value)
  }*/
}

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
  pourcentage.value = position.value*100/maxposition.value
})
const save = async (data: any) => {
  if (!SELF_SAVED.includes(quiz.value.type)) {
    if (!attemptId) {
      console.error('attemptId manquant')
      return                                   // on ne navigue pas si l'enregistrement est impossible
    }
    await saveattempt(Number(attemptId), data)
  }

  if (quiz.value.next_position && quiz.value.next_position > 0) {
    navigateTo(`/home/Cours/${route.params.cours}/lessons/${route.params.id}/quizz/${quiz.value.next_position}`)
  } else if (quiz.value.next_position == 0) {
    await finishAttempt(Number(attemptId))
    const enrol = await getEnrollments(Number(coursId))
    enrolStore.setEnrol(enrol)
    navigateTo(`/home/Cours/${route.params.cours}/lessons/fini`)
  }
}
</script>
<template>
  <div>
    <h2 class="titre_lesson">
      {{ lesson_title }}
    </h2>
  </div>
  <div v-if="lecitation" class="lecitation" >
    <div v-html="lecitation"></div>
  </div>
  <div v-else class="lecitationdefault" >
      "Tu seras le meilleur développeur et personne ne doit te dépasser"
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
  <MatchingQuiz v-if="quiz?.type === 'matching'" :quiz="quiz" :attempt-id="Number(attemptId)" @submit="save" />
  <OrderingQuiz v-else-if="quiz?.type === 'ordering'" :quiz="quiz" :attempt-id="Number(attemptId)" @submit="save" />
  <TypingQuiz
    v-else-if="quiz?.type === 'typing'"
    :quiz="quiz" :attempt-id="Number(attemptId)" @submit="save"
  />
  <QuizHomeForm v-else-if="quiz" :quiz="quiz" @submit="save" />
  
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
.progres{
  margin-bottom: 50px;
}
.lecitation, .lecitationdefault{
    text-align: center;
    font-size: x-large;
    margin: 50px;
}
</style>