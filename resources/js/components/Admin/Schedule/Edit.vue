<template>
<div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              

               <div class="col-md-6">
                  <div class="card">
                    <h5 class="card-header">Edit Class</h5>
                    <Form novalidate @submit="loginUser">
                    <div class="card-body">
                      <div class="mb-4">
                        <label for="exampleFormControlInput1" class="form-label">Type</label>
                            <Field
                                rules="required"
                                v-model="course.course_id"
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
                       <VDatePicker :masks="calConfig"  v-model="course.date" mode="dateTime"   hide-time-header />
                      
                        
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
import { useSneatUI } from '../../../libs/sneat-ui';
import { ref, computed, defineProps, onUpdated, onMounted, watch,defineEmits } from "vue";
import { Form, Field, ErrorMessage, defineRule, configure } from "vee-validate";
import { all as rules } from '@vee-validate/rules';
import Swal from 'sweetalert2';
import { storeToRefs } from "pinia";
import { useLoginStore } from "../../../stores/login";
 import { useRouter,useRoute } from "vue-router";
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
  course_id:null,
  date:null,
  token:null,
  title:null,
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

const getSingleData = async () => {
    await axios
     //.get(`${baseURL}admin-level`,{params:{page:page.value}})
    .get(`${baseURL}admin-course-schedule/`+route.params.id)
    .then((res) => {
        course.value.course_id = res.data.data.course_id
        course.value.date = res.data.data.schedule_time
        course.value.token = res.data.data.number_token
        course.value.title = res.data.data.title
        course.value.no_of_users = res.data.data.no_of_users
        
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
    .put(`${baseURL}admin-course-schedule/`+route.params.id,course.value)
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
  useSneatUI();
  getSingleData();
  getAllList();
});
</script>
