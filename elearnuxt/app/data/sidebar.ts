
export const sidebar = [
  {
    title: 'Dashboard',
    icon: 'mdi:chart-bell-curve-cumulative',
    children: [
      {
        title: 'Quizz totalités',
        to: '/dashboard/quiz',
        //icon: 'carbon:course',
        icon: 'carbon:course',
      },
      {
        title: 'Objectif',
        to: '/dashboard/goals',
        icon: 'mdi:bullseye-arrow',
      }
    ]
  },
  {
    title: 'Objectifs',
    icon: 'mdi:bullseye-arrow',
    children: [
      {
        title: 'Liste',
        to: '/goals',
        icon: 'tabler:building-broadcast-tower-filled',
      },
      {
        title: 'Ajouter',
        to: '/goals/new',
        icon: 'mdi:plus-box-multiple',
      }
    ]
  },
  {
    title: 'Cours',
    icon: 'hugeicons:course',
    children: [
      {
        title: 'Liste',
        to: '/courses',
        icon: 'mdi:school',
      },
      {
        title: 'Ajouter',
        to: '/courses/create',
        icon: 'mdi:plus-box-multiple',
      }
    ]
  },
  {
    title: 'Professeurs',
    icon: 'mdi:briefcase-eye',
    children: [
      {
        title: 'Listes',
        to: '/professor',
        icon: 'mdi:briefcase-eye',
      }/*,
      {
        title: 'Ajouter',
        to: '/professor/create',
        icon: 'mdi:plus-box-multiple',
      }*/
    ]
  },
  {
    title: 'Etudiants',
    icon: 'mdi:school',
    children: [
      {
        title: 'Listes',
        to: '/student',
        icon: 'mdi:school',
      }/*,
      {
        title: 'Ajouter',
        to: '/student/create',
        icon: 'mdi:plus-box-multiple',
      }*/
    ]
  },
  {
    title: 'Quizzes',
    icon: 'hugeicons:quiz-03',
    children: [
      {
        title: 'Liste',
        to: '/quizzes',
        icon: 'ic:baseline-list'
      },
      {
        title: 'Ajouter',
        to: '/quizzes/create',
        icon: 'ic:baseline-add'
      }
    ]
  },
  {
    title: 'Lessons',
    icon: 'streamline:class-lesson',
    children: [
      {
        title: 'Liste',
        to: '/lessons',
        icon: 'ic:baseline-list'
      },
      {
        title: 'Ajouter',
        to: '/lessons/create',
        icon: 'ic:baseline-add'
      }
    ]
  },
  {
    title: 'Citation',
    icon: 'fluent:quiz-48-regular',
    children: [
      {
        title: 'Liste',
        to: '/citations',
        icon: 'ic:baseline-list'
      },
      {
        title: 'Ajouter',
        to: '/citations/new',
        icon: 'ic:baseline-add'
      }
    ]
  }
]