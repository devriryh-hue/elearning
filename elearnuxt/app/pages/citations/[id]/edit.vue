<script setup lang="ts">
definePageMeta({
  layout: 'dashboard',
  middleware: ['auth']
})
const {updateCrud} = useCrud('citations')
const route = useRoute()
const lessonId  =ref()
const { $api } = useNuxtApp()

const save = async(data:any)=>{
    await updateCrud(Number(route.params.id),data)
    navigateTo('/citations')
}
const citation = ref()
onMounted(async () => {
  citation.value = await $api(`/citations/${route.params.id}`)
  lessonId.value = citation.value.lesson_id
  //console.log("quiz", quiz.value)
})

</script>
<template>
    <CitationForm 
        v-if="citation"
        :citation="citation"
        @submit="save"
        :idlesson="lessonId"
    />
</template>