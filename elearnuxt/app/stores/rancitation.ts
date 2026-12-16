import { defineStore } from 'pinia'

export const useRancitationStore = defineStore('rancitation', {
  state: () => ({
    rancitation: null as any
  }),
  persist: true,

  actions: {
    setRancitation(rancitation: any) {
      this.rancitation = rancitation
    },

    clear() {
      this.rancitation = null
    }
  }
})