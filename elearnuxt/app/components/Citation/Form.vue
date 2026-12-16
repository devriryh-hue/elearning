<script setup lang="ts">
const props = defineProps({
    citation: {
        type: Object,
        default: () => ({
            citation: '',
            lesson_id: null
        })
    }
})
const { getAll } = useGetAll('allLessons')
const emit = defineEmits(['submit'])
const form = ref(
    {
        lesson_id: props.citation.lesson_id,
        citation: props.citation.citation
    }
)
const lessons = ref()

onMounted(async () => {
    lessons.value = await getAll()
})

const submit = () => {
    emit('submit', form.value)
}
</script>
<template>
    <form @submit.prevent="submit">
        <div class="form-group">
            <label for="users" class="form-label">
                Leçon:
            </label>
        </div>
        <div class="form-group mb-2">
            <select v-model="form.lesson_id" id="">
                <option v-for="lesson in lessons" :value="lesson.id">
                    {{ lesson.title }}
                </option>
            </select>
        </div>
        <div class="form-group">
            <label for="question" class="form-label">
                Citation:
            </label>
        </div>
        <div class="form-group mb-2">
            <TipRichEditor v-model="form.citation" />
        </div>
        <div class="col-auto">
            <PersonMybutton type="submit"
                style="background-color: red;">
                Ajouter
            </PersonMybutton>
        </div>
    </form>
</template>