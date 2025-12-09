import './bootstrap';
import { createApp } from 'vue';
import App from './App.vue';
import piniaPluginPersistedstate from "pinia-plugin-persistedstate";
import { createPinia } from "pinia";
import router from './router';
// Import and use v-calendar
import VCalendar from 'v-calendar'
import 'v-calendar/style.css'
import "bootstrap/dist/css/bootstrap.min.css";
import * as bootstrap from 'bootstrap';
import Pagination from 'v-pagination-3';
import Vue3ColorPicker from "vue3-colorpicker";
import "vue3-colorpicker/style.css";
import axios from 'axios';
axios.interceptors.request.use((config) => {
  const token = JSON.parse(localStorage.getItem('login'));
  if (token) {
    config.headers.Authorization = `Bearer ${token.loginToken}`
  }
  return config
})
// Import the components
import Header from './components/Header.vue';
import Footer from './components/Footer.vue';


// Create Vue app and register components globally (or locally in Home.vue)
const pinia = createPinia();
pinia.use(piniaPluginPersistedstate);
const app = createApp(App);
app.use(Vue3ColorPicker);
// Register components globally if needed
app.component('Header', Header);
app.component('Footer', Footer);
app.component('pagination', Pagination);

app.use(router);
app.use(pinia) // Uncomment if you're using Pinia for state management
app.use(VCalendar, {});
// app.use(pinia) // Uncomment if you're using Pinia for state management

app.mount("#app");
