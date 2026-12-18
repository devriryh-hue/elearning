<!-- CourseForm.vue -->
<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useGetAll } from '~/composables/useGetAll'
import { useCrud } from '~/composables/useCrud'

const props = defineProps({
  lesson: {
    type: Object,
    default: () => ({
      title: '',
      video_url: '',
      course_id: null,
      pdf_urls: ''
    })
  }
})
const { getAll } = useGetAll('allCourses')
const course = ref()
const emit = defineEmits(['submit'])
const { deletePdf } = useCrud('lessons')


const form = ref({
  title: props.lesson.title,
  video_url: props.lesson.video_url,
  course_id: props.lesson.course_id,
  description: props.lesson.description,
  pdfs: null as File | null,
  pdf_urls: props.lesson.pdf_urls
})

const submit = () => {
  const data = new FormData()
  data.append('title', form.value.title)
  data.append('description', form.value.description)
  data.append('course_id', form.value.course_id)
  data.append('video_url', form.value.video_url)
  if (form.value.pdfs) {
    data.append('pdfs', form.value.pdfs)
  }
  emit('submit', data)
  //emit('submit', form.value)
}

onMounted(async () => {
  course.value = await getAll()
  console.log('lesson', props.lesson)
})
const fileName = ref('')
const onFileChange = (event: Event) => {
  const target = event.target as HTMLInputElement
  if (target.files?.length) {
    form.value.pdfs = target.files[0]
    fileName.value = target.files[0].name
  }
}
const deletePdfHandler = (lessonId: number, mediaId: number) => {
  deletePdf(lessonId, mediaId)
}
</script>

<template>
  <form @submit.prevent="submit">
    <div class="form-group">
      <label for="users" class="form-label">
        Cours:
      </label>
    </div>
    <div class="form-group mb-2">
      <select v-model="form.course_id" id="">
        <option v-for="course in course" :value="course.id">
          {{ course.title }}
        </option>
      </select>
    </div>
    <div class="form-group">
      <label for="title" class="form-label">
        Titre:
      </label>
    </div>
    <div class="form-group mb-2">
      <input v-model="form.title" class="form-control" placeholder="titre">
    </div>
    <div class="form-group">
      <label for="description" class="form-label">
        description:
      </label>
    </div>
    <div class="form-group mb-2">
      <TipRichEditor v-model="form.description" />
    </div>
    <div class="form-group">
      <label for="video_url" class="form-label">
        Url de la vidéo:
      </label>
    </div>
    <div class="form-group mb-2">
      <input v-model="form.video_url" class="form-control" placeholder="Url de la vidéo">
    </div>
    <input id="pdfs-upload" type="file" accept=".pdf" class="d-none" @change="onFileChange">
    <div class="form-group mb-2">
      <label for="pdfs-upload" class="btn btn-outline-danger">
        <Icon name="tabler:file-type-pdf" />
        Sélectionner un pdfs
      </label>

      <span v-if="fileName" class="ms-2">
        {{ fileName }}
      </span>
    </div>
    <div>
      <div v-for="pf in props.lesson.media">
        <div class="forpdf" >
          <div>
            <span>{{ pf.name }}</span>
          </div>
          <div>
            <button type="button" class="btn btn-outline-danger" @click="deletePdfHandler(props.lesson.id, pf.id)">
              Supprimer
            </button>
          </div>
        </div>

        <iframe :src="pf.original_url" width="100%" height="500">
        </iframe>
      </div>

    </div>

    <button type="submit" class="btn btn-primary">
      Enregistrer
    </button>
  </form>
</template>
<style>
.forpdf {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 10px;
}
</style>