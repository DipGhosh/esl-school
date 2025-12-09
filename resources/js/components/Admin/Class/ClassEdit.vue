<template>
<div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              

               <div class="col-md-6">
                  <div class="card">
                    <h5 class="card-header">Edit Type</h5>
                    <Form novalidate @submit="loginUser">
                    <div class="card-body">
                      <div class="mb-4">
                        <label for="exampleFormControlInput1" class="form-label">Title</label>
                        <Field
                            type="text"
                            v-model="course.course_title"
                            name="title"
                            class="form-control"
                            rules="required"
                            placeholder="Title"
                        />
                        <ErrorMessage name="title" />
                      </div>
                      
                      
                      <div class="mb-4">
                        <label for="exampleFormControlSelect1" class="form-label">Status</label>
                        <Field
                    rules="required"
                    v-model="course.status"
                    as="select"
                    class="form-control"
                    name="status"
                    
                >
                
                    
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                   
                
                </Field>
                <ErrorMessage name="status" />
                        
                      </div>


                      <div class="mb-4">
                        <label for="exampleFormControlInput1" class="form-label">Token</label>
                          <Field
                            type="text"
                            v-model="course.number_token"
                            name="token"
                            class="form-control"
                            rules="required"
                            placeholder="Number of Token"
                        />
                        <ErrorMessage name="token" />
                        </div>

                      <div class="mb-4">
                        <label for="exampleFormControlSelect1" class="form-label">Color </label>
                        <color-picker  pickerType="chrome" format="hex"  class="form-control"  v-model:pureColor="course.course_color"/>
                        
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
import { useLoginStore } from "../../../stores/login";
 import { useRouter,useRoute } from "vue-router";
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
const courses = ref([]);
const course = ref({
  course_title:null,
  status:null,
  number_token:""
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
    .get(`${baseURL}admin-courses/`+route.params.id)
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
    .put(`${baseURL}admin-courses/`+route.params.id,course.value)
    .then((res) => {
        
      if(res.data.errorMessage == null){
       // alert("sssssssssssssd");
        // console.log("res",res.data.errorMessage);
        // userLogin.resetUserLoggedIn();
        // userLogin.loginSetData(res.data);

        router.push({
            name: "adminClass"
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
  getAllList();
});
</script>
