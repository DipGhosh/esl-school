<template>
<div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              

               <div class="col-md-6">
                  <div class="card">
                    <h5 class="card-header">Settings</h5>
                    <Form novalidate @submit="loginUser">
                    <div class="card-body">
                      <div class="mb-4">
                        <label for="exampleFormControlInput1" class="form-label">Name</label>
                        <Field
                            type="text"
                            v-model="course.name"
                            name="name"
                            class="form-control"
                            rules="required"
                            placeholder="Name"
                        />
                        <ErrorMessage name="name" />
                      </div>
                      
                      
                      <div class="mb-4">
                        <label for="exampleFormControlSelect1" class="form-label">Email</label>
                        <input class="form-control" type="text" :value="course.email" readonly>
                        
                        
                      </div>


                      <div class="mb-4">
                        <label for="yourPassword" class="form-label">Password</label>
                        <Field
                          
                          v-model="course.password"
                          type="password"
                          name="password"
                          
                          class="form-control"
                          placeholder="Password"
                      ></Field>
                      <ErrorMessage name="password" />
                        
                        
                      </div>

                      

                      

                      
                      <button class="btn btn-primary btn-lg" type="submit">Submit</button>
                    </div>
                    </Form>
                  </div>
                </div>

                              
            </div>
            
            

            
          </div>
    
</template>

<script setup>
import { ref, computed, defineProps, onUpdated, onMounted, watch,defineEmits } from "vue";
import { Form, Field, ErrorMessage, defineRule, configure } from "vee-validate";
import { all as rules } from '@vee-validate/rules';
import Swal from 'sweetalert2';
import { storeToRefs } from "pinia";
import { useLoginStore } from "../../stores/login";
 import { useRouter,useRoute } from "vue-router";
 import { useSneatUI } from '../../libs/sneat-ui';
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
const courses = ref([]);
const course = ref({
  name:null,
  course_title:null,
  status:null
});
const route = useRoute();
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

const getAllList = async () => {
    await axios
     //.get(`${baseURL}admin-level`,{params:{page:page.value}})
    .get(`${baseURL}user-details`)
    .then((res) => {
        course.value = res.data.data;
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

const loginUser = async () => {
    await axios
    .post(`${baseURL}user-details-save`,course.value)
    .then((res) => {
        
      if(res.data.errorMessage == null){
        getAllList();
       Swal.fire({
                title: 'Success',
                text: "Settings Updated",
                icon: 'success',
                button: false,
                timer: 2500,
            })
        

      }
      else{
        //alert("d");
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
  useSneatUI();
  getAllList();
});
</script>
