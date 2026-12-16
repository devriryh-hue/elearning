// composables/useQuizImages.ts
export const useQuizImages = () => {
  const { $api } = useNuxtApp()

  const uploadQuizImage = async (
    quizId: number,
    file: File,
    collection: 'question_image' | 'option_images',
  ) => {
    const body = new FormData()
    body.append('image', file)
    body.append('collection', collection)
    return (await $api(`/quizzes/${quizId}/images`, { method: 'POST', body })) as { id: number; url: string }
  }

  const deleteQuizOptionImage = (quizId: number, mediaId: number) =>
    $api(`/quizzes/${quizId}/images/${mediaId}`, { method: 'DELETE' })

  const deleteQuizQuestionImage = (quizId: number) =>
    $api(`/quizzes/${quizId}/question-image`, { method: 'DELETE' })

  return { uploadQuizImage, deleteQuizOptionImage, deleteQuizQuestionImage }
}