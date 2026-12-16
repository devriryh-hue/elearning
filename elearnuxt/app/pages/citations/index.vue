<script setup lang="ts">
definePageMeta({
    layout:'dashboard',
    middleware: ['auth']
})

const {
  page,
  data: citations
} = usePagination('citations')
const { getCrud, deleteCrud } = useCrud('citations')
const search = ref('')

const loadCitations = async () => {
  citations.value = await getCrud({
    search: search.value
  })
}
const editCitation = (id: number) => {
  window.location.href = `/citations/${id}/edit`
}
const removeCitation = async (id: number) => {
  await deleteCrud(id)
  await loadCitations()
}
</script>
<template>
    <input
    v-model="search"
    type="text"
    placeholder="Rechercher un citation..."
    class="form-control searchme"
  />
  <div v-for="citation in citations?.data" :key="citation.id">
    <div>
        <h3>{{ citation.lesson.title }}</h3>
    </div>
    <div v-html="citation.citation"></div>
    <Mybutton @click="editCitation(citation.id)" style="background-color: #ffd100;">
      <Icon name="tabler:edit" />
      Modifier
    </Mybutton>
    <Mybutton @click="removeCitation(citation.id)" style="background-color: red;">
      <Icon name="ant-design:delete-twotone" />
      Supprimer
    </Mybutton>
  </div>
</template>
<style>

.searchme{
  margin: 25px;
}
</style>