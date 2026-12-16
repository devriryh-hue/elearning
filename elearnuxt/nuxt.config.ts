// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  compatibilityDate: '2025-07-15',
  devtools: { enabled: true },
  css: [
    'bootstrap/dist/css/bootstrap.min.css'
  ],
  runtimeConfig: {
    public: {
      //a changer en mode phone ou partage réseau
      apiUrl: 'http://localhost:8001/api',
      apiBase: 'http://localhost:8001/api', // valeur par défaut
      // apiUrl: 'http://192.168.1.170:8001/api'
    }
  },
  /*
  icon: {
    serverBundle: 'local',          // utilise les packages @iconify-json installés
    clientBundle: {
      scan: true,                   // embarque dans le client les icônes réellement utilisées
    },
    fallbackToApi: false,           // évite de dépendre de l'API distante (à retirer si vous voulez un filet de sécurité)
  },
  */
 icon: {
  serverBundle: 'local',

  clientBundle: {
    scan: {
      globInclude: [
        '**/*.{vue,js,ts,jsx,tsx,md,mdc,mdx}'
      ],
    },
  },

  fallbackToApi: false,
  //FORCING ICONE LOCALE
  /**
   icons: [
      'mdi:chart-bell-curve-cumulative',
      'carbon:course',
      'mdi:bullseye-arrow',
      'tabler:building-broadcast-tower-filled',
      'mdi:plus-box-multiple',
      'hugeicons:course',
      'mdi:school',
      'mdi:briefcase-eye',
      'hugeicons:quiz-03',
      'ic:baseline-list',
      'ic:baseline-add',
      'streamline:class-lesson',
      'fluent:quiz-48-regular',
    ],
   */
},
  modules: [
    '@pinia/nuxt',
    '@nuxt/icon',
    //'@nuxt/fonts',
    '@nuxt/image',
    'pinia-plugin-persistedstate/nuxt'
  ],
  /*icon: {
    provider: 'iconify'
  },*/
  
  /*fonts: {
    families: [
      { name: 'Poppins' }
    ]
  },*/
  //à décommenter pour utiliser le proxy
  /*devServer: {
    host: '192.168.1.170',
    port: 3000
  }*/
 devServer: {
  port: 3001
  }
})