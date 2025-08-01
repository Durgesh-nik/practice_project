import { createRouter, createWebHistory } from 'vue-router'
import Register from '../Pages/Register.vue'
import Login from '../Pages/Login.vue'
import Dashboard from '../Pages/Dashboard.vue'
import AppLayout from '../layouts/AppLayout.vue'
import Home from '../Pages/Home.vue'
import Categories from '../Pages/Categories.vue'
import Products from '../Pages/Products.vue'
import ProductItems from '../Pages/ProductItems.vue'
import Leads from '../../../Modules/Leads/resources/assets/js/Pages/Leads.vue'
import Productsview from '../Pages/Productsview.vue'



const routes = [
    {
        path: '/',
        redirect: '/login',
    },
    {
        path: '/register',
        name: 'register',
        component: Register,
        meta: { guestOnly: true },
    },
    {
        path: '/login',
        name: 'login',
        component: Login,
        meta: { guestOnly: true },
    },
    {
        path: '/logout',
        redirect: '/login'
    },
    {
        path: '/home',
        name: 'home',
        component: Home,
        meta: {requiresAuth: true},
    },
    {
    path: '/admin',
    component: AppLayout,
    meta: { requiresAuth: true },
    children: [
        {
            path: 'dashboard',
            name: 'dashboard',
            component: Dashboard,
            meta : { requiresAuth: true, role : 'admin' },
        },
        {
            path: 'categories',
            name: 'categories',
            component: Categories,
            meta : { requiresAuth: true, role : 'admin'},
        },
        {
            path: 'products',
            name: 'products',
            component: Products,
            meta : { requiresAuth: true, role : 'admin'}
        },
        {
            path: '/products/:slug/items',
            name: 'ProductItems',
            component: ProductItems,
            meta : { requiresAuth: true, role: 'admin'}
        },
        {
            path: 'leads',
            name: 'leads',
            component: Leads,
            meta : { requiresAuth: true, role: 'admin'}
        },
        {
            path: 'subcategories/:id/products',
            name: 'productsview',
            component: Productsview,
            meta : {requiresAuth: true, role: 'admin'}
        }
    ],
  },
]


const router = createRouter({
  history: createWebHistory(),
  routes,
})

export default router
