import { createPinia, defineStore } from "pinia";
export const useCommonStore = defineStore("common", {
  state: () => ({
    bookingPending:null
  }),
  persist: true,
  getters: {
    
    getPendingBooking: (state) => state.bookingPending,
    
  },
  actions: {
    addPendingBooking(data){
        this.bookingPending = data;
    },
    removePendingBooking(){
      
        this.signUpData = null;
    },
    
  },
});
