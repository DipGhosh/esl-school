<template>

  <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              <div class="row custom-card-row">
                
                
                <!-- Total Revenue -->
                <div class="col-sm-3 order-2 order-md-3 order-xxl-2 mb-6 total-revenue">
                  <div class="card">
                    <div class="row row-bordered g-0">
                      <div class="col-lg-12">
                        <div class="card-header ">
                          <div class="card-title mb-0">
                            <h5 class="">Total Users</h5>
                          </div>
                          
                        </div>
                        <div id="totalRevenueChart" class="px-3">222</div>
                      </div>
                      
                    </div>
                  </div>
                </div>


                <div class="col-sm-3 col-xxl-8 order-2 order-md-3 order-xxl-2 mb-6 total-revenue">
                  <div class="card">
                    <div class="row row-bordered g-0">
                      <div class="col-lg-12">
                        <div class="card-header ">
                          <div class="card-title mb-0">
                            <h5 class="">Active Teachers</h5>
                          </div>
                          
                        </div>
                        <div id="totalRevenueChart" class="px-3">222</div>
                      </div>
                      
                    </div>
                  </div>
                </div>

                <div class="col-sm-3 order-2 order-md-3 order-xxl-2 mb-6 total-revenue">
                  <div class="card">
                    <div class="row row-bordered g-0">
                      <div class="col-lg-12">
                        <div class="card-header ">
                          <div class="card-title mb-0">
                            <h5 class="">Booking This week</h5>
                          </div>
                          
                        </div>
                        <div id="totalRevenueChart" class="px-3">222</div>
                      </div>
                      
                    </div>
                  </div>
                </div>

                <div class="col-sm-3 order-2 order-md-3 order-xxl-2 mb-6 total-revenue">
                  <div class="card">
                    <div class="row row-bordered g-0">
                      <div class="col-lg-12">
                        <div class="card-header ">
                          <div class="card-title mb-0">
                            <h5 class="">Token Sales</h5>
                          </div>
                          
                        </div>
                        <div id="totalRevenueChart" class="px-3">222</div>
                      </div>
                      
                    </div>
                  </div>
                </div>

                <div class="col-sm-3 order-2 order-md-3 order-xxl-2 mb-6 total-revenue">
                  <div class="card">
                    <div class="row row-bordered g-0">
                      <div class="col-lg-12">
                        <div class="card-header ">
                          <div class="card-title mb-0">
                            <h5 class="">Upcomig Sales</h5>
                          </div>
                          
                        </div>
                        <div id="totalRevenueChart" class="px-3">222</div>
                      </div>
                      
                    </div>
                  </div>
                </div>

                <!--/ Total Revenue -->
              </div>
              

              <div class="card">
                <h5 class="card-header">Upcoming Classes</h5>
                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>Title</th>
                        <th>Time</th>
                        <th>Teacher</th>
                        <th>Students</th>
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
                        <td><span class="badge bg-label-primary me-1">Active</span></td>
                        <td><span class="badge bg-label-primary me-1">Active</span></td>
                        <td>
                          
                            
                            <router-link :to="{ name: 'adminClassEdit',params:{id:course.id} }" class="dropdown-item">
                            <i class="icon-base bx bx-edit-alt me-1"></i> View
                            </router-link>
                            <router-link :to="{ name: 'adminClassEdit',params:{id:course.id} }" class="dropdown-item">
                            <i class="icon-base bx bx-edit-alt me-1"></i> Edit
                            </router-link>
                              
                              <a class="dropdown-item" href="javascript:void(0);"
                                ><i class="icon-base bx bx-trash me-1"></i> Delete</a
                              >
                           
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

              

            </div>  
            <!-- / Content -->

            <!-- Footer -->
            <footer class="content-footer footer bg-footer-theme">

            </footer>
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
          </div>     
</template>


<script setup>

import { useSneatUI } from '../../libs/sneat-ui';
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
const courses = ref([]);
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
//const emit = defineEmits(['getStepResponse'])
const baseURL = import.meta.env.VITE_BASE_URL;
onMounted(() => {
  useSneatUI();
  getAllList();
});


</script>
