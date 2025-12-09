<template>
<div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              <!-- Basic Bootstrap Table -->
              <div class="card">
                <div class="card-header custom-title"><h5>Class Schedule List</h5> 
                <router-link :to="{ name: 'adminScheduleAdd' }" class="menu-link">
                <i class="ri-add-circle-line"></i>  Add Schedule Class
                </router-link>
                <!-- <a href="#" class="add-btn"><i class="ri-add-circle-line"></i></a> -->
                
                </div>
                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>Type</th>
                        <th>Title</th>
                        <th>Time</th>
                        <th>No of Users</th>
                        <th>Meeting Link</th>
                        <th>Meeting Host Link</th>
                        <!-- <th>Token</th> -->
                        <th style="width: 100px;">Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                    <template v-if="courses.length > 0">
                        <tr v-for="(course,index) in courses">
                        <td>
                           <span>{{course.course.course_title}}</span>
                        </td>
                        <td>{{course.title}}</td>
                       
                        <td><span class="badge bg-label-primary me-1">{{ course.schedule_time }}</span></td>
                        <td><span class="badge bg-label-primary me-1">{{ course.no_of_users }}</span></td>
                        <td><span class="badge bg-label-primary me-1">
                        <template v-if="course.meeting_link">
                        <a target="_blank" :href="course.meeting_link">Click</a>
                        </template>
                        <template v-else>
                        
                        </template>
                        
                        </span></td>
                        <td><span class="badge bg-label-primary me-1">
                        <template v-if="course.meeting_start">
                        <a target="_blank" :href="course.meeting_start">Click</a>
                        </template>
                        <template v-else>
                        
                        </template>

                        
                        
                        </span></td>
                        <!-- <td><span class="badge bg-label-primary me-1">{{ course.number_token }}</span></td> -->
                        <td><router-link :to="{ name: 'adminScheduleEdit',params:{id:course.id} }" class="edit-btn">
                            <i class="ri-edit-line"></i> Edit
                            </router-link></td>
                       
                      </tr>

                    </template>
                    <template v-else>
                        <tr>
                         <td colspan="3">No data</td>
                        </tr>
                    </template>
                      
                      
                    </tbody>
                  </table>
                  <pagination v-model="page" :options=" {hideCount : true}" :records="total" :per-page="perPage" @paginate="getAllList"/>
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
 import { useSneatUI } from '../../../libs/sneat-ui';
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
const configOptions = {
  hideCount : true
}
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

const page = ref(1);
const perPage = 15;
const total = ref(0);

const getAllList = async () => {
    await axios
     //.get(`${baseURL}admin-level`,{params:{page:page.value}})
    .get(`${baseURL}admin-course-schedule`,{params:{page:page.value}})
    .then((res) => {
        page.value = res.data.data.current_page;
        total.value = res.data.data.total;
        courses.value = res.data.data.data;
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




onMounted(() => {
  getAllList();
  useSneatUI();
});
</script>
