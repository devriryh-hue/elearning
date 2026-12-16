// app/utils/goal.ts
export const GOAL_STATUS: Record<string, { label: string; cls: string }> = {
  not_started: { label: 'Pas commencé', cls: 'bg-secondary' },
  learning:    { label: 'En apprentissage', cls: 'bg-info' },
  to_review:   { label: 'À revoir', cls: 'bg-warning text-dark' },
  stale:       { label: 'À rafraîchir', cls: 'bg-dark' },
  mastered:    { label: 'Maîtrisé', cls: 'bg-success' },
}

export const goalReason = (l: any): string => {
  switch (l.status) {
    case 'not_started': return 'Jamais fait'
    case 'learning':    return `${l.attempts} / ${l.required} tentatives`
    case 'to_review':   return `Moyenne ${l.recent_avg}% pour une cible de ${l.target}%`
    //case 'stale':       return 'Non revu depuis plus de 30 jours'
    case 'stale':
      return l.days_since != null
              ? `Dernier quiz il y a ${l.days_since} j (rafraîchissement tous les ${l.refresh_days} j)`
              : `Non revu depuis plus de ${l.refresh_days} jours`
    case 'mastered':    return 'Maîtrisé'
    default:            return ''
  }
}

export const goalDeadlineText = (d: number | null | undefined): string => {
  if (d === null || d === undefined) return 'Sans délai'
  return d < 0 ? `En retard de ${Math.abs(d)} j` : `${d} j restants`
}
export const goalDeadlineByDevRiryh = (d: number | null | undefined, f: number | null | undefined): string => {
  if (d === null || d === undefined) return 'Sans délai'
  if (f === null || f === undefined) return 'Sans pourcentage'
  if (d<0 && f <100) {
    return d < 0 ? `En retard de ${Math.abs(d)} j` : `${d} j restants`
  } else if(d==0 && f <100){
    return `Aujourd'hui!!!`
  }else if(d<0){
    return `Déjà ${Math.abs(d)} j`
  }else if(d>0){
    return `${d} j restants`
  }
}
export const trendText = (t: number) => (t > 0 ? `▲ +${t} pts` : t < 0 ? `▼ ${t} pts` : '= stable')
export const trendClass = (t: number) => (t > 0 ? 'text-success' : t < 0 ? 'text-danger' : 'text-muted')
export const commencer = (courseId: number, lessonId: number) => {
  navigateTo(`/home/Cours/${courseId}/lessons/${lessonId}/voir`)
}
export const performer = (courseId: number, lessonId: number) => {
  navigateTo(`/home/Perform/${courseId}/lessons/${lessonId}/voir`)
}
// app/utils/goal.ts : ajoute cette fonction (texte lisible sur une couleur de fond)
export const readableTextColor = (hex: string): string => {
  const n = parseInt((hex || '#6c757d').slice(1), 16)
  const r = n >> 16, g = (n >> 8) & 255, b = n & 255
  return (r * 299 + g * 587 + b * 114) / 1000 > 150 ? '#212529' : '#ffffff'
}