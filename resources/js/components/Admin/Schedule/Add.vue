<template>
<div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              

               <div class="col-md-6">
                  <div class="card">
                    <h5 class="card-header">Add Class Schedule</h5>
                    <Form novalidate @submit="loginUser">
                    <div class="card-body">
                      <div class="mb-4">
                        <label for="exampleFormControlInput1" class="form-label">Type</label>
                    <Field
                        rules="required"
                        v-model="course.id"
                        as="select"
                        class="form-control"
                        name="class"
                        
                    >

                  <template v-for="(courseData,index) in courses">
                    <option :value="courseData.id">{{ courseData.course_title }}</option>
                  </template>
                </Field>
                <ErrorMessage name="class" />
                      </div>
                      <div class="mb-4">
                        <label for="exampleFormControlInput1" class="form-label">Title</label>
                          <Field
                            type="text"
                            v-model="course.title"
                            name="title"
                            class="form-control"
                            rules="required"
                            placeholder="Title"
                        />
                        <ErrorMessage name="title" />
                        
                      </div>

                      <div class="mb-4">
                        <label for="exampleFormControlInput1" class="form-label">No of Users</label>
                          <Field
                            type="text"
                            v-model="course.no_of_users"
                            name="no_of_user"
                            class="form-control"
                            rules="required|numeric"
                            placeholder="No of Users"
                        />
                        <ErrorMessage name="no_of_user" />
                        
                      </div>
                      
                      <div class="mb-4">
                       <VDatePicker :masks="calConfig"  v-model="course.date" mode="dateTime"  :min-date='new Date()' hide-time-header />
                       <!-- <VDatePicker v-model="course.date">
                        <template #default="{ inputValue, inputEvents }">
                          <BaseInput :value="inputValue" v-on="inputEvents" />
                        </template>
                      </VDatePicker>

                       <VDatePicker v-model="course.date">
                        <template #default="{ togglePopover }">
                          <button
                            class="px-3 py-2 bg-blue-500 text-sm text-white font-semibold rounded-md"
                            @click="togglePopover"
                          >
                            Select date
                          </button>
                        </template>
                      </VDatePicker> -->
                        
                      </div>
                        <!-- <div class="mb-4">
                        <label for="exampleFormControlInput1" class="form-label">Token</label>
                          <Field
                            type="text"
                            v-model="course.token"
                            name="token"
                            class="form-control"
                            rules="required"
                            placeholder="Number of Token"
                        />
                        <ErrorMessage name="token" />
                        </div> -->
                      
                      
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
import { useLoginStore } from "../../../stores/login";
 import { useRouter,useRoute } from "vue-router";
 import { useSneatUI } from '../../../libs/sneat-ui';
const userLogin = useLoginStore();
Object.keys(rules).forEach(rule => {
  defineRule(rule, rules[rule]);
});
//const emit = defineEmits(['getStepResponse'])
const baseURL = import.meta.env.VITE_BASE_URL;
const calConfig = { input: ['YYYY-MM-DD'], data: ['YYYY-MM-DD hh:m: A']};
const login = ref({
  email:null,
  password:null
});
const courses = ref([]);
const course = ref({
  id:null,
  date:new Date(),
  token:null,
  no_of_users:null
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
    .get(`${baseURL}admin-courses-list`)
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
    .post(`${baseURL}admin-course-schedule`,course.value)
    .then((res) => {
        
      if(res.data.errorMessage == null){
       // alert("sssssssssssssd");
        // console.log("res",res.data.errorMessage);
        // userLogin.resetUserLoggedIn();
        // userLogin.loginSetData(res.data);

        router.push({
            name: "adminScheduleList"
          });
        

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
  getAllList();
  useSneatUI();
});
</script>
