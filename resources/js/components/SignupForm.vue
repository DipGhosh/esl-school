<template>
      <div class="wrapper">
    <!-- Include Header Component -->
    <Header></Header>
  <div class="signup-wrapper">
    <!-- Left Section -->
    <div class="left-side">
     <!--  <div class="branding">
        <img src="@/assets/logo.svg" alt="English with Hector Logo" />
        <h1>Ph.D.</h1>
        <h2>ENGLISH WITH HECTOR</h2>
        <p>LEARN EFFICIENTLY,<br />SPEAK WITH CONFIDENCE</p>
      </div> -->
      <h3 class="join-text">Join the English with Hector community</h3>
    </div>

    <!-- Right Section -->
    <div class="right-side">
      <h2>Create Your Account</h2>
      <form @submit.prevent="handleSubmit">
        <div class="form-group">
          <label>Full Name</label>
          <input type="text" v-model="form.fullName" placeholder="John Doe" />
        </div>

        <div class="form-group">
          <label>Email</label>
          <input type="email" v-model="form.email" placeholder="you@example.com" />
        </div>

        <div class="form-group">
          <label>Create Password</label>
          <input type="password" v-model="form.password" placeholder="Enter password" />
        </div>

        <div class="form-group">
          <label>Confirm Password</label>
          <input type="password" v-model="form.confirmPassword" placeholder="Confirm password" />
        </div>

    <div class="form-group">
      <label>Select Your English Level</label>
      <select v-model="form.level" class="form-control">
        <option disabled value="">--Choose Level--</option>
        <option value="1">Beginner</option>
        <option value="2">Intermediate</option>
        <option value="3">Advanced</option>
      </select>
    </div>

       <div class="form-group checkbox-group">
  <input type="checkbox" id="terms" v-model="form.agree" />
  <label for="terms">
    I agree to the <a href="#">Terms and Conditions</a>
  </label>
</div>



        <button type="submit">Create Account</button>
      </form>

      <p class="login-text">
        Already have an account? <a href="#">Log In</a>
      </p>
    </div>
  </div>
  <!-- Include Footer Component -->
  <Footer></Footer> 
  </div>
</template>

<!-- <script>
import axios from "axios";
import { useRouter } from "vue-router";
import { useLoginStore } from "../stores/login";

export default {
  name: "SignupForm",
  data() {
    return {
      form: {
        fullName: "",
        email: "",
        password: "",
        confirmPassword: "",
        level: "",
        agree: false,
      },
    };
  },
  setup() {
    const router = useRouter();
    const userLogin = useLoginStore();
    return { router,userLogin };
  },
  methods: {
    async handleSubmit() {
      if (!this.form.agree) {
        alert("You must agree to the terms and conditions.");
        return;
      }

      if (this.form.password !== this.form.confirmPassword) {
        alert("Passwords do not match.");
        return;
      }

      const loginStore = useLoginStore(); // Pinia store

      try {
        const response = await axios.post("/api/register", {
          name: this.form.fullName,
          email: this.form.email,
          password: this.form.password,
          password_confirmation: this.form.confirmPassword,
          level: this.form.level,
        }, {
          headers: { Accept: "application/json" },
        });

        userLogin.resetUserLoggedIn();
        console.log(response.data);
       userLogin.userLoggedIn({
   
  token: response.data.access_token,
  user: response.data.data, // or response.data.user if that's what backend sendstoken: { access_token: response.data.access_token }, // ✅ wrap
  user_type: response.data.data.user_type,
  user_role: response.data.data.user_role,
});


        this.$router.push("/payment");
      } catch (error) {
        console.error(error.response?.data || error.message);
        alert("Registration failed.");
      }
    },
  },
};
</script> -->

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import axios from "axios";
import { useLoginStore } from "../stores/login";

const router = useRouter();
const userLogin = useLoginStore();

const form = ref({
  fullName: "",
  email: "",
  password: "",
  confirmPassword: "",
  level: "",
  agree: false,
});

async function handleSubmit() {
  if (!form.value.agree) {
    alert("You must agree to the terms and conditions.");
    return;
  }

  if (form.value.password !== form.value.confirmPassword) {
    alert("Passwords do not match.");
    return;
  }

  try {
    const response = await axios.post(
      "/api/register",
      {
        name: form.value.fullName,
        email: form.value.email,
        password: form.value.password,
        password_confirmation: form.value.confirmPassword,
        level: form.value.level,
      },
      {
        headers: { Accept: "application/json" },
      }
    );
    console.log('response',response.data);
    // Reset and store login info
    userLogin.resetUserLoggedIn();
    userLogin.loginSetData(response.data);
    // userLogin.loginSetData({
    //   access_token: response.data.access_token, // adjust if API returns differently
    //   user: response.data.data,
    //   user_type: response.data.user_type,
    //   user_role: response.data.user_role
    // });

    router.push("/payment");
  } catch (error) {
    console.error(error.response?.data || error.message);
    alert("Registration failed.");
  }
}
</script>

<style scoped>
.signup-wrapper {
  display: flex;
  min-height: 100vh;
  font-family: 'Arial', sans-serif;
}

/* Left Side */
.left-side {
  flex: 1;
  background: url('../images/Lft_image.jpg') center/cover no-repeat;
  color: white;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  text-align: center;
  padding: 40px;
}

.left-side img {
  max-width: 120px;
  margin-bottom: 20px;
}

.left-side h1,
.left-side h2 {
  margin: 5px 0;
}

.join-text {
  margin-top: auto;
  font-size: 20px;
  font-weight: bold;
}

/* Right Side */
.right-side {
  flex: 1;
  padding: 60px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.right-side h2 {
  font-size: 28px;
  font-weight: bold;
  margin-bottom: 30px;
}

.form-group {
  margin-bottom: 20px;
}

input,
select {
  width: 100%;
  padding: 10px;
  margin-top: 5px;
  box-sizing: border-box;
}

.checkbox-group {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 20px;
  flex-wrap: wrap;
}

.checkbox-group input[type="checkbox"] {
  margin: 0;
  width: 16px;
  height: 16px;
}




button {
  width: 100%;
  padding: 12px;
  background-color: #1a56db;
  color: white;
  border: none;
  font-weight: bold;
  font-size: 16px;
  border-radius: 4px;
  cursor: pointer;
}

.login-text {
  margin-top: 20px;
  font-size: 14px;
}
.signup-wrapper {
  display: flex;
  min-height: 100vh;
  font-family: 'Arial', sans-serif;
  flex-wrap: wrap;
}

/* Stack on small screens */
@media (max-width: 768px) {
  .signup-wrapper {
    flex-direction: column;
  }

  .left-side,
  .right-side {
    flex: 1 1 100%;
    padding: 30px;
    min-height: auto;
  }

  .left-side {
    background-position: center;
    background-size: cover;
  }

  .right-side h2 {
    font-size: 22px;
    text-align: center;
  }

  .login-text {
    text-align: center;
  }
}

</style>
