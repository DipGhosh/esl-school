<template>

<div class="wrapper">
    <!-- Include Header Component -->
    <Header></Header>

    <!-- Main Content Section -->
<section class="banner membership-banner">
  <div class="banner-content">
    <div class="container">
      <div class="row">
        <div class="col-md-7">
          <h1>Become a Member</h1>
          <p>Unlock Exclusive Benefits & Premium Content</p>
          <!-- <a href="#" class="btn btn-primary">View Plans <img src="../images/btn-arw.png" alt=""></a> -->
        </div>
      </div>
    </div>
  </div>
</section>



<section class="section flexible-sec membership-flexable">
  <div class="container">
    <div class="row">
      <div class="col-12 title">
        <h2>Flexible Learning with Tokens</h2>
        <p>Buy tokens once and use them to book any class you like — whenever it works for you. Whether it's a general or reduced group, or private class, your tokens give you full control to mix, match, and learn at your own pace. No rigid schedules. Just language learning, your way.</p>
      </div>
    </div>
    <div class="row row-cols-2 row-cols-lg-3 row-cols-xl-5 g-2 g-lg-3">

    <template v-for="(memberShip,index) in memberTokenData">
      <div class="col">
        <div class="flexible-box">
          <div class="label">Package {{ index + 1 }}</div>
          <h3><img src="../images/token-icon.png" alt=""> {{ memberShip.token_title }}</h3>
          <h5><strong>{{ memberShip.amount }} USD</strong></h5>
          <h6>(VAT included)</h6>
          <template v-if="userLogin.checkIsLoggedIn == true && userLogin.checkUserRole == 'user'">
            <router-link :to="{ name: 'paymentSingle',params:{id:memberShip.id} }" class="btn btn-primary">Select</router-link>
          </template>
          <template v-else>
            <router-link :to="{ name: 'LoginForm' }" class="btn btn-primary">Select</router-link>
          </template>
          
          
        </div>
      </div>
    </template>
      
      
    </div>
  </div>
</section>

 <!-- Include Footer Component -->
  <Footer></Footer> 
  </div>


  
</template>

<script setup>
import { ref, computed, defineProps, onUpdated, onMounted, watch,defineEmits } from "vue";
import { loadStripe } from "@stripe/stripe-js";
import axios from "axios";
 import { useRouter,useRoute } from "vue-router";
 import { useLoginStore } from "../stores/login";
const baseURL = import.meta.env.VITE_BASE_URL;

const userLogin = useLoginStore();

const stripe = ref(null);
const isRecurring = ref(false);
let elements, cardElement, clientSecret;
const memberTokenData = ref([]);
// Function to (re)create one-time PaymentIntent
const createPaymentIntent = async () => {
  const { data } = await axios.post("/api/payment/intent", {
    amount: 1000, // $10.00
    product: "Test product",
  });
  clientSecret = data.clientSecret;
};

const route = useRoute();
const router = useRouter();

onMounted(async () => {
  getAllList();
  stripe.value = await loadStripe(import.meta.env.VITE_STRIPE_KEY);

  // Always create an initial one-time intent
  await createPaymentIntent();

  elements = stripe.value.elements();
  cardElement = elements.create("card", {
  hidePostalCode: true
});
  cardElement.mount("#card-element");
});

// 🔹 Watch for recurring toggle
watch(isRecurring, async (newVal) => {
  if (!newVal) {
    // User unchecked → regenerate fresh one-time intent
    await createPaymentIntent();
  }
});

const getAllList = async () => {
    await axios
     //.get(`${baseURL}admin-level`,{params:{page:page.value}})
    .get(`${baseURL}get-membership-token`)
    .then((res) => {
        //page.value = res.data.data.current_page;
        //total.value = res.data.data.total;
        //courses.value = res.data.data.data;
        memberTokenData.value = res.data.data;
        console.log("res.data",res.data);
        // page.value = res.data.data.current_page;
        // total.value = res.data.data.total;
        // users.value = res.data.data.data
        // console.log("page.value",page.value)
        // console.log("user data ", res.data.data);
    })
    .catch((err) => {
    
      console.log(err);
    })
    .finally(() => {
      //loading = false;
    });
    
}

const handlePayment = async () => {
  const { paymentMethod, error: pmError } = await stripe.value.createPaymentMethod({
    type: "card",
    card: cardElement,
  });

  if (pmError) {
    alert("❌ " + pmError.message);
    return;
  }

  if (isRecurring.value) {
    // 🔁 Subscription flow
    const { data } = await axios.post("/api/subscription", {
      payment_method: paymentMethod.id,
    });

    if (data.status === "success") {
      alert("✅ Subscription started!");
    } else if (data.status === "incomplete") {
      const { error } = await stripe.value.confirmCardPayment(data.client_secret);
      if (error) alert("❌ Auth failed: " + error.message);
      else alert("✅ Subscription confirmed after authentication!");
    }
  } else {
    // 💳 One-time payment flow
    const { error, paymentIntent } = await stripe.value.confirmCardPayment(clientSecret, {
      payment_method: paymentMethod.id,
    });

    if (error) {
      alert("❌ " + error.message);
    } else if (paymentIntent.status === "succeeded") {
      alert("✅ One-time payment successful!");
    }
  }
};
</script>
