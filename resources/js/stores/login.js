import { createPinia, defineStore } from "pinia";
export const useLoginStore = defineStore("login", {
  state: () => ({
    isLoggedIn: false,
    userType: null,
    userRole: null,
    loginToken: null,
    userCountry: null,
    userData: null,
    userUrlName: null,
    userPlanStatus:null,
    userUrlInfoData: {
      enrolling_sponsor_name: null,
      id: null,
      user_type: null,
    },
    signUpData:null,
    signUpFormData:null,
    referal_id: null,
  }),
  persist: true,
  getters: {
    checkIsLoggedIn: (state) => state.isLoggedIn,
    loggedToken: (state) => state.loginToken,
    checkUserType: (state) => state.userType,
    checkUserRole: (state) => state.userRole,
    getUserCountry: (state) => state.userCountry,
    getUserUrlName: (state) => state.userUrlName,
    getUserUrlInfoData: (state) => state.userUrlInfoData,
    getUserUserData: (state) => state.userData,
    getReferalId: (state) => state.referal_id,
    getGetPlanStatus: (state) => state.userPlanStatus,
    getGetSignUpData: (state) => state.signUpData,
    getGetSignUpFormData: (state) => state.signUpFormData,
  },
  actions: {
    addSignUpData(signup){
        this.signUpData = signup;
    },
    addSignUpFormData(signup){
        this.signUpFormData = signup;
    },
    removeSignUpData(){
      
        this.signUpData = null;
    },
    removeSignUpFormData(){
        this.signUpFormData = null;
    },
    addReferralId(referalId) {
      this.referal_id = referalId;
    },
    addUserPlanStatus(status) {
      this.userPlanStatus = status;
    },
    userLoggedIn(userData) {

      console.log("logged data ",userData);
      this.isLoggedIn = true;
      this.loginToken = userData.token.access_token;
      this.userData = userData;
      // if (userData.user) {
      //   this.userPlanStatus = userData.user.plan_status;
      //   this.userData = userData.user;
      // }
      this.userType = userData.user_type;
      this.userRole = userData.user_role;
    },
    loginSetData(userData){
      this.isLoggedIn = true;
      this.loginToken = userData.access_token;
      this.userData = userData.data;
      this.userType = userData.data.user_role;
      this.userRole = userData.data.user_role;
    },
    resetUserLoggedIn(userData) {
      this.isLoggedIn = false;
      this.userType = null;
      this.loginToken = null;
      this.userData = null;
    },
    addUserCountry(country) {
      this.userCountry = country;
    },
    addUserUrlInfoData(infoData) {
      this.userUrlInfoData.enrolling_sponsor_name =
        infoData.enrolling_sponsor_name;
      this.userUrlInfoData.id = infoData.id;
      this.userUrlInfoData.user_type = infoData.user_type;
      this.referal_id = infoData.id;
    },
    addUserUrlName(urlName) {
      this.userUrlName = urlName;
    },
    restUserUrlName() {
      this.userUrlInfoData = null;
      this.referal_id = null;
    },
  },
});
