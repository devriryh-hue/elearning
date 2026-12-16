// composables/useCourses.ts
type Id = string | number

export const useQuiz = () => {
  const { $api } = useNuxtApp()

  const start = async (id: number) =>
    await $api(`/lessons/${id}/attempts`, {
      method: 'POST',
    })
  const saveattempt = async (id: number, formData: FormData) =>
    await $api(`/attempts/${id}/answers`, {
      method: 'POST',
      body: formData
    })

  const finishAttempt = (id: number) =>
    $api(`/attempts/${id}/finish`, {
      method: 'POST'
    })
const getAttemptAnswers = (id: number) =>
    $api(`/attempts/${id}/details`, {
      method: 'GET'
    })
  const getAttempt = (id: number) =>
    $api(`/attempts/${id}`, {
      method: 'GET'
    })
  //'/cours/{courses}/alllessons'
  const getLessonByCours = async (id: number) =>
    await $api(`/cours/${id}/alllessons`);
  const getQuizByLesson = async (id: number, pos: number) =>
    await $api(`/lessons/${id}/quizzes/${pos}`);
  const getEnrollments = async (course: number) =>
    await $api(`/cours/${course}/competence`);

  // composables/useQuiz.ts
const saveMatching = async (
  attemptId: number,
  quizId: number,
  pairs: Record<string, string>,
) => {
  return await $api(`/quiz-attempts/${attemptId}/quizzes/${quizId}/matching`, {
    method: 'POST',
    body: { pairs },
  })
}
const saveOrdering = async (attemptId: number, quizId: number, order: string[]) => {
  return await $api(`/quiz-attempts/${attemptId}/quizzes/${quizId}/ordering`, {
    method: 'POST',
    body: { order },
  })
}
const saveTyping = async (attemptId: number, quizId: number, answer: string) => {
  return await $api(`/quiz-attempts/${attemptId}/quizzes/${quizId}/typing`, {
    method: 'POST',
    body: { answer },
  })
}
  /*const takeEnrollments = async (course: number) =>
    await $api(`/cours/${course}/competence`);*/
  return {
    start,
    saveattempt,
    finishAttempt,
    getAttempt,
    getLessonByCours,
    getQuizByLesson,
    getEnrollments,
    getAttemptAnswers,
    saveMatching,
    saveOrdering,
    saveTyping
  }
}