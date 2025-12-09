<template>
  <header class="main-header">
    <div class="container">
      <div class="row align-items-center">
        <div class="col col-md-3 nav-brand order-md-1 order-1">
          <a class="logo" href="#">
            <img src="../images/logo.png" alt="Logo">
          </a>
        </div>
        <div class="col col-md-6 header-menu order-md-2 order-3">
          <ul class="no-show-mobile">
            
         
  <li><router-link class="nav-link" :to="{ name: 'Home' }">Home</router-link></li>
  <li><router-link class="nav-link" :to="{ name: 'Membership' }">Membership</router-link></li>
</ul>

          
          <div class="menu-icon-area">
            <a href="javascript:;" class="hummenu" id="hummenu"><i class="ri-menu-2-fill"></i></a>
          </div>
        </div>
        <div class="col col-md-3 header-login order-md-3 order-2">
          <ul>
          <template v-if="userLogin.checkIsLoggedIn == true && userLogin.checkUserRole == 'user'">
          <li><router-link class="btn btn-primary" :to="{ name: 'userDashboard' }">Dashboard</router-link></li>
           
          </template>
          <template v-else>
           <li class="login"><router-link class="nav-link" :to="{ name: 'LoginForm' }">Sign In</router-link></li>
            <li><router-link class="btn btn-primary" :to="{ name: 'SignupForm' }">Register for Free</router-link></li>
            
          </template>
           
          </ul>
        </div>
      </div>
    </div>
  </header>

  <!-- Mobile Menu -->
  <div class="slidemenu-overlay"></div>
  <div class="slidemenu" id="slidemenu">
    <div class="slidemenu-header">
      <a href="javascript:;" class="close-menu" id="closemenu"><i class="ri-close-fill"></i></a>
    </div>
    <div class="slidemenu-menu-area">
      <ul class="list-unstyled slidemenu-items">
        <li><a href="javascript: ;">Home</a></li>
        <li><a href="javascript: ;">Membership</a></li>
        <li><a href="javascript: ;">FAQ</a></li>
        <li><a href="javascript: ;">Sign In</a></li>
        <li><a href="javascript: ;">Register for Free</a></li>
      </ul>
    </div>
  </div>
</template>



<script setup>
import { ref, computed, defineProps, onUpdated, onMounted, watch,defineEmits } from "vue";
import axios from "axios";
import { useRouter,useRoute } from "vue-router";
import { useLoginStore } from "../stores/login";
const baseURL = import.meta.env.VITE_BASE_URL;

const userLogin = useLoginStore();
</script>

<style scoped>
/* Add your custom styles for the header */
</style>
