<template>
    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                <a href="index.html" class="logo d-flex align-items-center w-auto">
                  <img src="@/images/logo.png" alt="">
                  <span class="d-none d-lg-block">NiceAdmin</span>
                </a>
              </div><!-- End Logo -->

              <div class="card mb-3">

                <div class="card-body">

                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Login to Your Account</h5>
                    <p class="text-center small">Enter your username & password to login</p>
                  </div>

                  <Form novalidate @submit="loginUser">

                    <div class="col-12">
                      <label for="yourUsername" class="form-label">Username</label>
                      <div class="input-group has-validation">
                        <Field
                            type="text"
                            v-model="login.email"
                            name="email"
                            class="form-control"
                            rules="email|required"
                            placeholder="Email"
                        />
                        <ErrorMessage name="email" />
                      </div>
                    </div>

                    <div class="col-12">
                      <label for="yourPassword" class="form-label">Password</label>
                       <Field
                        
                        v-model="login.password"
                        type="password"
                        name="password"
                        rules="required"
                        class="form-control"
                        placeholder="Password"
                    ></Field>
                     <ErrorMessage name="password" />
                    </div>

                    
                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit">Login</button>
                    </div>
                    
                  </Form>

                </div>
              </div>

             

            </div>
          </div>
        </div>

      </section>

    </div>
</template>

<script setup>
import { ref, computed, defineProps, onUpdated, onMounted, watch,defineEmits } from "vue";
import { Form, Field, ErrorMessage, defineRule, configure } from "vee-validate";
import { all as rules } from '@vee-validate/rules';
import Swal from 'sweetalert2';
import { storeToRefs } from "pinia";
import { useLoginStore } from "../../stores/login";
 import { useRouter } from "vue-router";
const userLogin = useLoginStore();
Object.keys(rules).forEach(rule => {
  defineRule(rule, rules[rule]);
});
//const emit = defineEmits(['getStepResponse'])
const baseURL = import.meta.env.VITE_BASE_URL;
const login = ref({
  email:null,
  password:null
});
const router = useRouter();
const tutor = ref(true);
const tutorStep1 = ref(false);
const teacher = ref(false);
const requestTutor = async (val) => {
    //alert(val);
    tutor.value = val;
    teacher.value = false;
}

const requestTeacher = async (val) => {
    //alert(val);
    teacher.value = val;
    tutor.value = false;
}
const formSubmittedHandler = async () => {
    //alert("getStepResponse");
    tutorStep1.value = true;
    tutor.value = false;
}

const loginUser = async () => {
    await axios
    .post(`${baseURL}admin-login`,login.value)
    .then((res) => {
        
      if(res.data.errorMessage == null){
        
        console.log("res",res.data.errorMessage);
        userLogin.resetUserLoggedIn();
        userLogin.loginSetData(res.data);

        router.push({
            name: "adminDashboard"
          });
        

      }
      else{
        alert("d");
         Swal.fire({
                title: 'Error!',
                text: res.data.errorMessage,
                icon: 'error',
                button: false,
                timer: 2500,
            })
      }
      

      
       //console.log("formLevels ", res.data.data);
    })
    .catch((err) => {
    // alert("dd");
        Swal.fire({
            title: 'Error!',
            text: err.response.data.message,
            icon: 'error',
            button: false,
            timer: 2500,
        })
      console.log(err.response.data.message);
    })
    .finally(() => {
      //loading = false;
    });
    
}


onMounted(() => {
  
});
</script>
