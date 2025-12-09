<template>
  <div class="max-w-4xl mx-auto p-4">
    <h2 class="text-2xl font-bold mb-4">Month of {{ currentMonth }}</h2>

    <vue-cal
      style="height: 500px"
      :time="false"
      default-view="month"
      :disable-views="['years', 'year', 'week', 'day']"
      @cell-click="showClassesPopup"
      hide-title-bar
    />

    <!-- Light Overlay Modal -->
    <transition name="fade">
      <div
        v-if="showModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-white bg-opacity-90"
      >
        <div class="bg-white w-[90%] max-w-md rounded-xl shadow-xl p-6 relative animate-scale">
          <!-- Close Button -->
          <button
            @click="closeModal"
            class="absolute top-3 right-4 text-gray-400 hover:text-red-500 text-xl font-bold"
          >
            &times;
          </button>

          <!-- Modal Content -->
          <h2 class="text-center text-xl font-bold mb-4">
            Classes on {{ selectedDate }}
          </h2>

          <ul v-if="classes.length" class="space-y-4 max-h-[400px] overflow-y-auto">
            <li
              v-for="(cls, i) in classes"
              :key="i"
              class="border p-3 rounded shadow-sm bg-gray-50"
              :style="{ backgroundColor: cls.color }"
            >
              <p class="font-medium">{{ cls.course_title }}</p>
               <p class="font-medium">{{ cls.title }}</p>
              <p class="text-sm text-gray-600">
                Class Time: {{ cls.time }}<br />
                Credits: {{ cls.credits }}
              </p>
              <button
                class="w-full mt-2 py-2 px-4 rounded text-white"
                style="background-color: #5226D2;"
            
                @click="handleBooking(cls)"
              >
                Book Now
              </button>
            </li>
          </ul>

          <p v-else class="text-center text-gray-500">No classes available.</p>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import VueCal from 'vue-cal'
import 'vue-cal/dist/vuecal.css'
import { ref, computed } from 'vue'
import axios from 'axios'
import { useRouter } from "vue-router";
import { useLoginStore } from "../stores/login";
import { useCommonStore } from "../stores/common";
import Swal from 'sweetalert2';
const showModal = ref(false)
const selectedDate = ref('');
const userBalance = ref('');
const today = new Date()
const classes = ref([])
const userLogin = useLoginStore();
const pendingBooking = useCommonStore();
const router = useRouter();
const baseURL = import.meta.env.VITE_BASE_URL;
const currentMonth = computed(() =>
  today.toLocaleDateString('en-US', { month: 'long', year: 'numeric' })
)

async function showClassesPopup(day) {
  const dateObj = day?.startDate || day?.date || day
  selectedDate.value = new Date(dateObj).toLocaleDateString('en-CA') // YYYY-MM-DD

  try {
    const res = await axios.get('/api/admin-course-schedule-by-date', {
      params: { date: selectedDate.value },
      //headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
    })

    classes.value = res.data.data.map(item => ({
  schedule_id: item.id,   // correct schedule ID
  course_id: item.course_id, // real course ID
  course_title: item.course_title || 'Untitled Class',
  title: item.title || 'No Class',
  credits: item.number_token || 0,
  time: new Date(item.schedule_time).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
  color: item.course_color || '#ffff'

    }))
  } catch (err) {
    console.error(err)
    classes.value = []
  }

  showModal.value = true
}

function closeModal() {
  showModal.value = false
}

function handleBooking(cls) {
   console.log("Book Now clicked!", cls); 

  const token = localStorage.getItem("token");
  console.log("Token found:", token); 

  const bookingIntent = {
    schedule_id: cls.schedule_id,
    course_id: cls.course_id,
    credits: cls.credits,
    date: selectedDate.value,
    time: cls.time
  };
  console.log("Booking intent:", bookingIntent); 
  pendingBooking.removePendingBooking();
  pendingBooking.addPendingBooking(bookingIntent);

  if (userLogin.checkIsLoggedIn == true && userLogin.checkUserRole == 'user') {

    
    console.log("log in booking pending",pendingBooking.getPendingBooking);

     axios
    .get(`${baseURL}get-user-token`)
    .then((res) => {
        
        console.log("res.data",res.data);
        userBalance.value = res.data.data;
        console.log("userBalance.value",userBalance.value);
        if(userBalance.value > 0){
          saveBooking(bookingIntent)
        }
        else{
          Swal.fire({
                title: 'Error!',
                text: "You do not have credit. Please purchase credit.",
                icon: 'error',
                button: false,
                timer: 2500,
            })
        }


        
    })
    .catch((err) => {
    
      console.log(err);
    })
    .finally(() => {
      //loading = false;
    });

    // let pendingBookings = JSON.parse(localStorage.getItem("pendingBookings") || "[]");

    // // Prevent duplicates
    // const exists = pendingBookings.some(
    //   b => b.schedule_id === bookingIntent.schedule_id
    // );
    // if (!exists) pendingBookings.push(bookingIntent);

    // localStorage.setItem("pendingBookings", JSON.stringify(pendingBookings));
    // //alert("Your selected class has been saved! Please sign up to confirm your booking."); 

    // window.location.href = "/signup";
 } else {
    // Logged-in user → call API directly
    // bookClass(cls)
     router.push({
            name: "SignupForm"
          });
  }  
}

function saveBooking(payload){
    axios
    .post(`${baseURL}book-class`,payload)
    .then((res) => {
        
      if(res.data.errorMessage == null){
        
        console.log("saveBooking",res.data);
        // userLogin.resetUserLoggedIn();
        // userLogin.loginSetData(res.data);
      Swal.fire({
                title: 'Success',
                text: "Booking is successfull.",
                icon: 'success',
                button: false,
                timer: 2500,
            })
        router.push({
            name: "userScheduleList"
          });
        

      }
      else{
        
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

</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

@keyframes scaleUp {
  from {
    opacity: 0;
    transform: scale(0.95);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

.animate-scale {
  animation: scaleUp 0.3s ease-out;
}
</style>
