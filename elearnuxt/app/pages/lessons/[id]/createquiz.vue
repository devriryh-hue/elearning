<!-- create.vue -->
<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useCrud } from '~/composables/useCrud'
import QuizForm from '~/components/Quizzes/QuizForm.vue'
definePageMeta({
  layout: 'dashboard',
  middleware: ['auth']
})
const router = useRouter()

const { createCrud } = useCrud('quizzes')

const route = useRoute()
const save = async (data: any) => {
  await createCrud(data)
  if (data.lesson_id) {
    router.push(`/lessons/${data.lesson_id}/quiz`)
  }else{
    router.push(`/lessons/${route.params.id}/quiz`)
  }
}

const idlesson = ref(route.params.id)

</script>

<template>
  <QuizForm @submit="save" :idlesson="idlesson"/>
</template>