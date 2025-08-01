<!-- AppLayout.vue -->
<template>
    <v-app>
        <v-app-bar color="indigo-darken-3" dark flat app>
            <v-toolbar-title>My Dashboard</v-toolbar-title>
            <v-spacer></v-spacer>

                <Notificationdropdown v-if="currentUserId" :userId="currentUserId" />
            <!-- Logout Button -->
            <v-btn color="red-lighten-1" variant="text" @click="logout">
                Logout
            </v-btn>

        </v-app-bar>

        <v-navigation-drawer v-model="drawer" app>
            <v-list nav>
                <!-- <v-list-item to="/" title="Home" /> -->
                <v-list-item to="/admin/dashboard" title="Dashboard" />
                <v-list-item to="/admin/categories" title="Category" />
                <v-list-item to="/admin/products" title="Products" />
                <v-list-item to="/admin/leads" title="Leads" />
                <!-- <v-list-item to="/profile" title="Profile" /> -->
            </v-list>
        </v-navigation-drawer>

        <v-main class="pa-4" app>
            <router-view />
        </v-main>
    </v-app>
</template>

<script setup>
import Notificationdropdown from '../components/Notificationdropdown.vue'
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'

const drawer = ref(true)

const router = useRouter()

const currentUser = computed(() => {
  const raw = localStorage.getItem('user')
  try {
    return raw ? JSON.parse(raw) : null
  } catch {
    return null
  }
})

const currentUserId = computed(() => currentUser.value?.id ?? null)

function logout() {
    localStorage.removeItem('access_token')
    localStorage.removeItem('user')
    router.push('/login')
}
</script>
