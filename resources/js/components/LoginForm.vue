<template>
    <div class="wrapper">
    <!-- Include Header Component -->
    <Header></Header>
  <div class="login-wrapper">
    <!-- Left Section -->
    <div class="left-side">
     
      <h3 class="quote-text">
        Real learning happens<br />
        when you show up —<br />
        let’s begin!
      </h3>
    </div>

    <!-- Right Section -->
    <div class="right-side">
      <h2>Log In to Your Account</h2>
      <form @submit.prevent="handleLogin">
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" v-model="form.email" placeholder="you@example.com" />
        </div>

        <div class="form-group">
          <label>Password</label>
          <input type="password" v-model="form.password" placeholder="Enter your password" />
        </div>

        <div class="form-group remember-row">
          <label class="checkbox-inline">
            <input type="checkbox" v-model="form.remember" />
            Remember me
          </label>
          <a href="#" class="forgot-link">Forgot your password?</a>
        </div>

        <button type="submit">Login</button>
      </form>

      <p class="signup-text">
        Don’t have an account? <a href="#">Sign Up</a>
      </p>
    </div>
  </div>
    <!-- Include Footer Component -->
  <Footer></Footer> 
  </div>
</template>

<!-- <script>
export default {
  name: "LoginForm",
  data() {
    return {
      form: {
        email: '',
        password: '',
        remember: false
      }
    };
  },
  methods: {
  async handleLogin() {
    console.log("Logging in with:", this.form);
    try {
      const response = await fetch("/api/login", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "Accept": "application/json"
        },
        body: JSON.stringify(this.form)
      });

      if (!response.ok) {
        const error = await response.json();
        alert(error.message || "Login failed");
        return;
      }

      const data = await response.json();
      console.log("Login success:", data);

      // Store token in localStorage
      localStorage.setItem("auth_token", data.access_token);

      // Redirect to dashboard
      this.$router.push("/user/dashboard");
    } catch (err) {
      console.error("Login error:", err);
      alert("Something went wrong. Try again later.");
    }
  }
}

};
</script> -->

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import { useLoginStore } from "../stores/login";
const userLogin = useLoginStore();
const router = useRouter();

const form = ref({
  email: "",
  password: "",
  remember: false,
});

const handleLogin = async () => {
  console.log("Logging in with:", form.value);

  try {
    const response = await fetch("/api/login", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
      },
      body: JSON.stringify(form.value),
    });

    if (!response.ok) {
      const error = await response.json();
      alert(error.message || "Login failed");
      return;
    }

    const data = await response.json();
    console.log("Login success:", data);
    userLogin.resetUserLoggedIn();
    userLogin.loginSetData(data);
    // Store token in localStorage
    //localStorage.setItem("auth_token", data.access_token);

    // Redirect to dashboard
    router.push("/user/dashboard");
  } catch (err) {
    console.error("Login error:", err);
    alert("Something went wrong. Try again later.");
  }
};
</script>


<style scoped>
.login-wrapper {
  display: flex;
  min-height: 100vh;
  font-family: 'Arial', sans-serif;
  flex-wrap: wrap;
}

/* Left Side */
.left-side {
  flex: 1;
  background:  url('../images/Lft_image.jpg') center/cover no-repeat;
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

.quote-text {
  margin-top: auto;
  font-size: 22px;
  font-weight: bold;
  line-height: 1.5;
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

input[type="email"],
input[type="password"] {
  width: 100%;
  padding: 10px;
  margin-top: 5px;
  box-sizing: border-box;
}

.remember-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 14px;
}

.checkbox-inline {
  display: flex;
  align-items: center;
  gap: 8px;
}

.forgot-link {
  text-decoration: none;
  color: #1a56db;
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

.signup-text {
  margin-top: 20px;
  font-size: 14px;
  text-align: center;
}
@media (max-width: 768px) {
  .login-wrapper {
    flex-direction: column;
  }

  .left-side,
  .right-side {
    flex: 1 1 100%;
    padding: 30px;
    min-height: auto;
  }

  .quote-text {
    font-size: 18px;
    margin-top: 30px;
  }

  .right-side h2 {
    font-size: 22px;
    text-align: center;
  }

  .signup-text {
    text-align: center;
  }
}
</style>
