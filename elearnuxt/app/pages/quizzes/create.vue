<!-- create.vue -->
<script setup lang="ts">
import { useRouter } from 'vue-router'
import { useCrud } from '~/composables/useCrud'
import QuizForm from '~/components/Quizzes/QuizForm.vue'
definePageMeta({
  layout: 'dashboard',
  middleware: ['auth']
})
const router = useRouter()

const { createCrud } = useCrud('quizzes')
const lessonId = ref()
const save = async (data: any) => {
  console.log("SUBMIT E=> UPDATE")
  if (data.position != data.next_position) {
    await createCrud(data)
    router.push('/quizzes')
  }else{
    alert('le position doit être différente de next position, sinon on aura une boucle')
  }

}
const lecopie = async (data: any) => {
  console.log("LECOPI E=> CREER")
  await createCrud( data)
  //const lessonId = quiz.value.lesson_id
  //router.push(`/lessons/${lessonId}/quiz`)*/
  //console.log("ito e")
  }
</script>

<template>
  <QuizForm @submit="save" 
  @create="lecopie"
    :idlesson="lessonId"
  />
</template>