<template>
<div class="left-sidebar">
  <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
          <router-link :to="{ name: 'adminDashboard' }" class="app-brand-link">
            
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
              <router-link :to="{ name: 'adminDashboard' }" class="menu-link">
                <i class="ri-dashboard-line menu-icon"></i>
                <div class="text-truncate" data-i18n="Dashboards">Dashboard</div>
                <!-- <span class="badge rounded-pill bg-danger ms-auto">5</span> -->
              </router-link>
            </li>

            <li class="menu-item">
              <router-link :to="{ name: 'adminTokenList' }" class="menu-link">
                <i class="ri-dashboard-line menu-icon"></i>
                <div class="text-truncate" data-i18n="Dashboards">Token Management</div>
                <!-- <span class="badge rounded-pill bg-danger ms-auto">5</span> -->
              </router-link>
            </li>

            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="ri-user-line menu-icon"></i>
                <div class="text-truncate" data-i18n="Dashboards">Users</div>
                <!-- <span class="badge rounded-pill bg-danger ms-auto">5</span> -->
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <router-link :to="{ name: 'adminStudentsList' }" class="menu-link">
                    <div class="text-truncate" data-i18n="Analytics">Students</div>
                  </router-link>
                </li>
               
                <li class="menu-item">
                 <router-link :to="{ name: 'adminUserList' }" class="menu-link">
                    <div class="text-truncate" data-i18n="eCommerce">Admins</div>
                  </router-link>
                </li>
                
              </ul>
            </li>

            <!-- Layouts -->
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="ri-calendar-schedule-line menu-icon"></i>
                <div class="text-truncate" data-i18n="Layouts">Booking & Classes</div>
              </a>

              <ul class="menu-sub">
                <li class="menu-item">
                <router-link :to="{ name: 'adminClass' }" class="menu-link">
                    <div class="text-truncate" data-i18n="Without menu">Type</div>
                  </router-link>
                </li>
                <!-- <li class="menu-item">
                <router-link :to="{ name: 'adminClassAdd' }" class="menu-link">
                    <div class="text-truncate" data-i18n="Without menu">Add Class</div>
                  </router-link>
                </li> -->

                <!-- <li class="menu-item">
                <router-link :to="{ name: 'adminScheduleAdd' }" class="menu-link">
                    <div class="text-truncate" data-i18n="Without menu">Schedule Class</div>
                  </router-link>
                </li> -->

                <li class="menu-item">
                <router-link :to="{ name: 'adminScheduleList' }" class="menu-link">
                    <div class="text-truncate" data-i18n="Without menu">Schedule Class List</div>
                  </router-link>
                </li>

                
              </ul>
            </li>

            <!-- Front Pages -->
            <!-- <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="ri-money-dollar-circle-line menu-icon"></i>
                <div class="text-truncate" data-i18n="Front Pages">Payments</div>
                
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a
                    href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/html/front-pages/landing-page.html"
                    class="menu-link"
                    target="_blank">
                    <div class="text-truncate" data-i18n="Landing">Landing</div>
                  </a>
                </li>
                
              </ul>
            </li> -->


            <!-- <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="ri-global-line menu-icon"></i>
                <div class="text-truncate" data-i18n="Front Pages">Multilingual Content</div>
                
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a
                    href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/html/front-pages/landing-page.html"
                    class="menu-link"
                    target="_blank">
                    <div class="text-truncate" data-i18n="Landing">Landing</div>
                  </a>
                </li>
                
              </ul>
            </li> -->

            <li class="menu-item">
              <router-link :to="{ name: 'adminPaymentList' }" class="menu-link">
              <i class="ri-currency-fill menu-icon"></i>
                    <div class="text-truncate" data-i18n="Without menu">Payment</div>
                  </router-link>
            </li>


            <li class="menu-item">
              <router-link :to="{ name: 'adminSettings' }" class="menu-link">
              <i class="ri-settings-line menu-icon"></i>
                    <div class="text-truncate" data-i18n="Without menu">Settings</div>
                  </router-link>
            </li>

            <!-- <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="ri-file-list-3-line menu-icon"></i>
                <div class="text-truncate" data-i18n="Front Pages">Reports & Logs</div>
                
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a
                    href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/html/front-pages/landing-page.html"
                    class="menu-link"
                    target="_blank">
                    <div class="text-truncate" data-i18n="Landing">Landing</div>
                  </a>
                </li>
                
              </ul>
            </li> -->

            <!-- <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="ri-notification-line menu-icon"></i>
                <div class="text-truncate" data-i18n="Front Pages">Notifications & Alerts</div>
                
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a
                    href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/html/front-pages/landing-page.html"
                    class="menu-link"
                    target="_blank">
                    <div class="text-truncate" data-i18n="Landing">Landing</div>
                  </a>
                </li>
                
              </ul>
            </li> -->
            
            
           

            
          </ul>
        </aside>
        </div>
</template>

