// app/composables/useGoals.ts
export const useGoals = () => {
  const { $api } = useNuxtApp()
// app/composables/useGoals.ts : ajoute dans l'objet retourné

  return {
    list: () => $api('/goals'),
    get: (id: string | number) => $api(`/goals/${id}`),
    create: (payload: any) => $api('/goals', { method: 'POST', body: payload }),
    //update: (payload: any,id: string | number) => $api(`/goals/${id}/update`, { method: 'POST', body: payload }),
    remove: (id: number) => $api(`/goals/${id}`, { method: 'DELETE' }),
    update: (id: number, payload: any) => $api(`/goals/${id}`, { method: 'PATCH', body: payload }),
categories: () => $api('/goal-categories'),
createCategory: (payload: { name: string; color?: string }) =>
  $api('/goal-categories', { method: 'POST', body: payload }),
removeCategory: (id: number) => $api(`/goal-categories/${id}`, { method: 'DELETE' }),
  }
}