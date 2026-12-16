import { defineStore } from 'pinia'

export const useCitationStore = defineStore('citation', {
  state: () => ({
    citation: null as any
  }),
  persist: true,

  actions: {
    setCitation(citation: any) {
      this.citation = citation
    },

    clear() {
      this.citation = null
    }
  }
})