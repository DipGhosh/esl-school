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
    <div class="row " style="justify-content: center;">

    
      <div class="col-sm-6 col-md-offset-3">
        <div class="flexible-box custom-box">
          <div class="label">Package</div>
          <h3><img src="../images/token-icon.png" alt=""> {{ memberTokenData.token_title }}</h3>
          <h5><strong>{{ memberTokenData.amount }} USD</strong></h5>
          <h6>(VAT included)</h6>
          <form @submit.prevent="handlePayment">
          <label class="flex items-center gap-2 mb-4">
            <input type="checkbox" v-model="isRecurring" />
            Subscribe (recurring)
          </label>

          <div id="card-element" class="p-2 border rounded mb-4"></div>
          <template v-if="userLogin.checkIsLoggedIn == true && userLogin.checkUserRole == 'user'">
            <button type="submit" class="px-4 py-2 bg-blue-500 custom-btn rounded">
            {{ isRecurring ? "Subscribe" : "Pay" }}
          </button>
          </template>
          <template v-else>
          <router-link :to="{ name: 'LoginForm' }" class="btn btn-primary">{{ isRecurring ? "Subscribe" : "Pay" }}</router-link>
          </template>
        </form>
          
        </div>
      </div>
    
      
      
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

const route = useRoute();
const router = useRouter();


let elements, cardElement, clientSecret;
const memberTokenData = ref({
token_title:null,
amount:null,
id:null,
token_credit:null
});
// 🔹 Function to (re)create one-time PaymentIntent
const createPaymentIntent = async () => {
  //console.log("memberTokenData",memberTokenData.value.amount);
  const { data } = await axios.post("/api/payment/intent", {
    amount: Math.round(Number(memberTokenData.value.amount) * 100),
    product: memberTokenData.value.token_title,
  });
  clientSecret = data.clientSecret;
};

onMounted(async () => {
  getAllList();
  stripe.value = await loadStripe(import.meta.env.VITE_STRIPE_KEY);

  // Always create an initial one-time intent
  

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
    .get(`${baseURL}get-single-membership-token/`+route.params.id)
    .then((res) => {
        //page.value = res.data.data.current_page;
        //total.value = res.data.data.total;
        //courses.value = res.data.data.data;
        memberTokenData.value = res.data.data;
        console.log("res.data",res.data);
         createPaymentIntent();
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
      user_credit_token_id:memberTokenData.value.id,amount:memberTokenData.value.amount,
      number_token:memberTokenData.value.token_credit
    });

    if (data.status === "success") {
      console.log("data",data);
      alert("✅ Subscription started!");
    } else if (data.status === "incomplete") {
      const { error } = await stripe.value.confirmCardPayment(data.client_secret);
      if (error) {
        alert("❌ Auth failed: " + error.message)
      }
      else{
        console.log("data",data);
        alert("✅ Subscription confirmed after authentication!");
      } 
    }
  } else {
    // 💳 One-time payment flow
    const { error, paymentIntent } = await stripe.value.confirmCardPayment(clientSecret, {
      payment_method: paymentMethod.id,
    });

    if (error) {
      alert("❌ " + error.message);
    } else if (paymentIntent.status === "succeeded") {
      console.log("paymentIntent",paymentIntent);
      await axios
      .post(`${baseURL}one-time-payment`,{user_credit_token_id:memberTokenData.value.id,amount:memberTokenData.value.amount,
      payment_id:paymentIntent.id,number_token:memberTokenData.value.token_credit
      })
      .then((res) => {
          alert("✅ One-time payment successful!");
      })
      .catch((err) => {
      
        console.log(err);
      })
      .finally(() => {
        //loading = false;
      });
      
    }
  }
};
</script>
<style scoped>
.custom-box{
  background:#f2f2f2;
  box-shadow:0 2px 10px rgba(0,0,0,0.2);
  border:2px solid #fff;
}
.custom-box .custom-btn{
  background:#0a58ca;
  color:#fff;
  border-color:#0a58ca;
}
</style>