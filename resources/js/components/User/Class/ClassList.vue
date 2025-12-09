<template>
<div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              <!-- Basic Bootstrap Table -->
              <div class="card">
                <h5 class="card-header">Class</h5>
                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                    <template v-if="courses.length > 0">
                        <tr v-for="(course,index) in courses">
                        <td>
                          <i class="icon-base bx bxl-angular icon-md text-danger me-4"></i> <span>{{course.course_title}}</span>
                        </td>
                        
                       
                        <td><span class="badge bg-label-primary me-1">Active</span></td>
                        <td>
                          <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="icon-base bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                            <router-link :to="{ name: 'adminClassEdit',params:{id:course.id} }" class="dropdown-item">
                            <i class="icon-base bx bx-edit-alt me-1"></i> Edit
                            </router-link>
                              
                              <a class="dropdown-item" href="javascript:void(0);"
                                ><i class="icon-base bx bx-trash me-1"></i> Delete</a
                              >
                            </div>
                          </div>
                        </td>
                      </tr>

                    </template>
                    <template v-else>
                        <tr>
                         <td colspan="3">No data</td>
                        </tr>
                    </template>
                      
                      
                    </tbody>
                  </table>
                </div>
              </div>
              <!--/ Basic Bootstrap Table -->

             
              
            </div>
            
            

            
          </div>
    
</template>

<script setup>
import { ref, computed, defineProps, onUpdated, onMounted, watch,defineEmits } from "vue";
import { Form, Field, ErrorMessage, defineRule, configure } from "vee-validate";
import { all as rules } from '@vee-validate/rules';
import Swal from 'sweetalert2';
import { storeToRefs } from "pinia";
import { useLoginStore } from "../../../stores/login";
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
const courses = ref([]);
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
    .get(`${baseURL}admin-courses`)
    .then((res) => {
        courses.value = res.data.data;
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
    .post(`${baseURL}admin-login`,login.value)
    .then((res) => {
        
      if(res.data.errorMessage == null){
        alert("sssssssssssssd");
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
  getAllList();
});
</script>
