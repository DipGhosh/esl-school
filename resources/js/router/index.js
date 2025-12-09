import { createRouter, createWebHistory } from 'vue-router';
import Home from '../components/Home.vue';
import Membership from '../components/Membership.vue';
import SignupForm from '../components/SignupForm.vue';
import LoginForm from '../components/LoginForm.vue';
import About from '../components/About.vue';
import Blog from '../components/Blog.vue';
//import AdminDashboard from '../components/Blog.vue';
import AdminLogin from '../components/Admin/Login.vue';
import AdminDashboard from '../components/Admin/Dashboard.vue';
import AdminClass from '../components/Admin/Class/ClassList.vue';
import AdminClassEdit from '../components/Admin/Class/ClassEdit.vue';
import AdminClassAdd from '../components/Admin/Class/ClassAdd.vue';
import AdminScheduleAdd from '../components/Admin/Schedule/Add.vue';
import AdminScheduleList from '../components/Admin/Schedule/List.vue';
import AdminScheduleEdit from '../components/Admin/Schedule/Edit.vue';
import AdminTokenEditdminPaymentList from '../components/Admin/Payment/List.vue';

// Users 
import AdminStudentsList from '../components/Admin/Users/List.vue';
import AdminUserList from '../components/Admin/Users/ListAdmin.vue';
import AdminTokenList from '../components/Admin/Token/List.vue';
import AdminTokenEdit from '../components/Admin/Token/Edit.vue';
import AdminSettings from '../components/Admin/Settings.vue';
import Payment from '../components/Payment.vue';
import PaymentSingle from '../components/PaymentSingle.vue';


// usersdash

import UserDashboard from '../components/User/Dashboard.vue';
import UserScheduleList from '../components/User/Schedule/List.vue';
import UserTokenList from '../components/User/Token/List.vue';
import UserSettings from '../components/User/Settings.vue';
import UserPaymentList from '../components/User/Payment/List.vue';


const routes = [
    { 
        path: '/', 
        name:"Home",
        component: Home 
    },
     { 
        path: '/membership', 
        name:"Membership",
        component: Membership 
    },
     { 
        path: '/signup', 
        name:"SignupForm",
        component: SignupForm 
    },
      { 
        path: '/login', 
        name:"LoginForm",
        component: LoginForm 
    },
    { 
        path: '/about-us', 
        name:"About",
        component: About 
    },
    { 
        path: '/blogs', 
        name:"Blog",
        component: Blog 
    },
    {

        path: '/admin-login', 
        name:"AdminLogin",
        component: AdminLogin 

        
    },
    {

        path: '/payment', 
        name:"AdminPayment",
        component: Payment 

        
    },
     {
        path: '/select-payment/:id',
        name: 'paymentSingle',
        component: PaymentSingle,
        
    },
    {
        path: '/admin',
        name: 'admin',
        //component: AdminLogin,
        meta: {
            requiresAuth: true,
        },
        children: [
            {
                path: 'dashboard',
                name: 'adminDashboard',
                component: AdminDashboard,
                meta: {
                    requiresAuth: true,
                },
            },
            {
                path: 'class',
                name: 'adminClass',
                component: AdminClass,
                meta: {
                    requiresAuth: true,
                },
            },

            {
                path: 'class/:id',
                name: 'adminClassEdit',
                component: AdminClassEdit,
                meta: {
                    requiresAuth: true,
                },
            },
            {
                path: 'class/add',
                name: 'adminClassAdd',
                component: AdminClassAdd,
                meta: {
                    requiresAuth: true,
                },
            },
            {
                path: 'add-schedule',
                name: 'adminScheduleAdd',
                component: AdminScheduleAdd,
                meta: {
                    requiresAuth: true,
                },
            },
            {
                path: 'list-schedule',
                name: 'adminScheduleList',
                component: AdminScheduleList,
                meta: {
                    requiresAuth: true,
                },
            },
            {
                path: 'edit-schedule/:id',
                name: 'adminScheduleEdit',
                component: AdminScheduleEdit,
                meta: {
                    requiresAuth: true,
                },
            },

            {
                path: 'list-students',
                name: 'adminStudentsList',
                component: AdminStudentsList,
                meta: {
                    requiresAuth: true,
                },
            },
            {
                path: 'list-admin',
                name: 'adminUserList',
                component: AdminUserList,
                meta: {
                    requiresAuth: true,
                },
            },

            {
                path: 'list-token',
                name: 'adminTokenList',
                component: AdminTokenList,
                meta: {
                    requiresAuth: true,
                },
            },

            {
                path: 'edit-token/:id',
                name: 'adminTokenEdit',
                component: AdminTokenEdit,
                meta: {
                    requiresAuth: true,
                },
            },
            {
                path: 'settings',
                name: 'adminSettings',
                component: AdminSettings,
                meta: {
                    requiresAuth: true,
                },
            },
            {
                path: 'payment-list',
                name: 'adminPaymentList',
                component: AdminTokenEditdminPaymentList,
                meta: {
                    requiresAuth: true,
                },
            },


            
        ]
    },

    {
        path: '/user',
        name: 'user',
        //component: AdminLogin,
        meta: {
            requiresAuth: true,
        },
        children: [
            {
                path: 'dashboard',
                name: 'userDashboard',
                component: UserDashboard,
                meta: {
                    requiresAuth: true,
                },
            },
            

            
            {
                path: 'list-schedule',
                name: 'userScheduleList',
                component: UserScheduleList,
                meta: {
                    requiresAuth: true,
                },
            },
            
            {
                path: 'payment-list',
                name: 'userPaymenyList',
                component: UserPaymentList,
                meta: {
                    requiresAuth: true,
                },
            },

            {
                path: 'list-token',
                name: 'userTokenList',
                component: UserTokenList,
                meta: {
                    requiresAuth: true,
                },
            },

            
            {
                path: 'settings',
                name: 'userSettings',
                component: UserSettings,
                meta: {
                    requiresAuth: true,
                },
            },


            
        ]
    }
];

const router = createRouter({
    history: createWebHistory("/"),
	routes
});

export default router;