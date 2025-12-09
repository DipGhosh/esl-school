<template>
<div>
  <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
          <router-link :to="{ name: 'userDashboard' }" class="app-brand-link">
            
              <span class="app-brand-logo demo">
                <span class="text-primary">
                  
                </span>
              </span>
              <span class="app-brand-text demo menu-text fw-bold ms-2"><img src="@/images/logo.png"></span>
            </router-link>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
              <i class="bx bx-chevron-left d-block d-xl-none align-middle"></i>
            </a>
          </div>

          <div class="menu-divider mt-0"></div>

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">
            <!-- Dashboards -->
            <li class="menu-item active">
              <a href="javascript:void(0);" class="menu-link">
                <!-- <i class="menu-icon tf-icons bx bx-home-smile"></i> -->
                <div class="text-truncate" data-i18n="Dashboards">Dashboard</div>
                <!-- <span class="badge rounded-pill bg-danger ms-auto">5</span> -->
              </a>
            </li>

             <li class="menu-item" style="background-color: #cfe2ff;color: #0000;">
             <router-link :to="{ name: 'userScheduleList' }" class="menu-link">
                <i class="ri-calendar-schedule-line menu-icon"></i>
                <div class="text-truncate" data-i18n="Layouts">Booking & Classes</div>
                </router-link>
       
              </li>

            <li class="menu-item" style="background-color: #cfe2ff;color: #0000;">
             <router-link :to="{ name: 'userPaymenyList' }" class="menu-link">
                <i class="menu-icon tf-icons bx bx-store"></i>
                <div class="text-truncate" data-i18n="Layouts">Payments</div>
                </router-link>
       
              </li>


            <!-- Front Pages -->
            <!-- <li class="menu-item" style="background-color: #cfe2ff;color: #0000;">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-store"></i>
                <div class="text-truncate" data-i18n="Front Pages">Payments</div>
                
              </a>
          
            </li> -->


            
            <li class="menu-item" style="background-color: #cfe2ff;color: #0000;">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-store"></i>
                <div class="text-truncate" data-i18n="Front Pages">Settings</div>
                
              </a>
       
            </li>
          </ul>
        </aside>
        </div>
</template>

