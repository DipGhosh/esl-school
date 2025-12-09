<template>
  <!-- ✅ ADMIN layout -->
  <template v-if="userLogin.checkIsLoggedIn && userLogin.checkUserRole == 'admin' && isAdminRoute">
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->
        <SidebarDashboard></SidebarDashboard>
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->
          <HeaderDashboard></HeaderDashboard>
          <!-- / Navbar -->

          <!-- Content wrapper -->
          <router-view></router-view>
          <!-- / Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>
      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
  </template>

  <!-- ✅ USER layout -->
<template v-else-if="isUserRoute">
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      <!-- Menu -->
      <UserSidebarDashboard></UserSidebarDashboard>
      <!-- / Menu -->

      <!-- Layout container -->
      <div class="layout-page">
        <!-- Navbar -->
        <UserHeaderDashboard></UserHeaderDashboard>
        <!-- / Navbar -->

        <!-- Content wrapper -->
        <router-view></router-view>
        <!-- / Content wrapper -->
      </div>
      <!-- / Layout page -->
    </div>
    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
  </div>
</template>


  <template v-else>
    <div>
      <router-view></router-view>
    </div>
  </template>
</template>

<script setup>
import { computed, watch, onMounted } from "vue";
import { useRouter, useRoute } from "vue-router";
import { useLoginStore } from "./stores/login";
import HeaderDashboard from "./components/Admin/Header.vue";
import SidebarDashboard from "./components/Admin/SidebarAdmin.vue";

import UserHeaderDashboard from "./components/User/Header.vue";
import UserSidebarDashboard from "./components/User/SidebarUser.vue";

import { useSneatUI } from './libs/sneat-ui';

const userLogin = useLoginStore();
const router = useRouter();
const route = useRoute();

const isAdminRoute = computed(() => route.path.includes('/admin'));
const isUserRoute = computed(() => route.path.startsWith("/user"));

watch(() => route.path, (newVal) => {
  console.log('New path:', newVal);
  console.log('Is admin route?', isAdminRoute.value);
});

const logOut = async () => {
  userLogin.resetUserLoggedIn();
  router.push({ name: "login" });
};

onMounted(() => {
  useSneatUI();
});
</script>

<script>
export default {
  data() {
    return {
      openMenu: null,
    };
  },
  methods: {
    toggle(menuName) {
      this.openMenu = this.openMenu === menuName ? null : menuName;
    },
  },
};
</script>

<style scoped>
ul {
  list-style: none;
  padding: 0;
}
.text {
  cursor: pointer;
  font-weight: bold;
  display: inline-block;
  margin: 5px 0;
}
</style>
