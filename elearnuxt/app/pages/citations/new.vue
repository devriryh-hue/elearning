<script setup lang="ts">
definePageMeta({
  layout: 'dashboard',
  middleware: ['auth']
})
const {createCrud} = useCrud('citations')

const lessonId  =ref()

const save = async(data:any)=>{
    await createCrud(data)
    //navigateTo('/citations')
}

</script>
<template>
    <CitationForm @submit="save"/>
</template>